<?php

namespace App\Models;

use CodeIgniter\Model;

class FoundItemModel extends Model
{
    protected $table      = 'found_items';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    
    protected $allowedFields = [
        'user_id', 'category_id', 'location_id', 'item_name', 
        'description', 'image', 'found_date', 'location_detail', 
        'status', 'admin_notes'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getFoundItemsWithDetails($userId = null, $status = null)
    {
        $builder = $this->db->table('found_items fi')
            ->select('fi.*, c.name as category_name, l.name as location_name, u.fullname as user_name')
            ->join('categories c', 'fi.category_id = c.id')
            ->join('locations l', 'fi.location_id = l.id')
            ->join('users u', 'fi.user_id = u.id');
        
        if ($userId !== null) {
            $builder->where('fi.user_id', $userId);
        }
        
        if ($status !== null) {
            $builder->where('fi.status', $status);
        }
        
        return $builder->orderBy('fi.created_at', 'DESC')->get()->getResultArray();
    }

    public function getFoundItemDetails($id)
    {
        return $this->db->table('found_items fi')
            ->select('fi.*, c.name as category_name, l.name as location_name, u.fullname as user_name')
            ->join('categories c', 'fi.category_id = c.id')
            ->join('locations l', 'fi.location_id = l.id')
            ->join('users u', 'fi.user_id = u.id')
            ->where('fi.id', $id)
            ->get()
            ->getRowArray();
    }

    public function countByStatus($status = null)
    {
        if ($status !== null) {
            return $this->where('status', $status)->countAllResults();
        }
        return $this->countAllResults();
    }

    public function getFoundItemsWithStatusFilter($search = null, $categoryId = null, $locationId = null)
    {
        $builder = $this->db->table('found_items li')
            ->select('li.*, c.name as category_name, l.name as location_name, u.fullname as user_name')
            ->join('categories c', 'li.category_id = c.id')
            ->join('locations l', 'li.location_id = l.id')
            ->join('users u', 'li.user_id = u.id')
            ->where('li.status IN ("verified", "found")');
        
        if ($search) {
            $builder->groupStart()
                ->like('li.item_name', $search)
                ->orLike('li.description', $search)
                ->groupEnd();
        }
        
        if ($categoryId) {
            $builder->where('li.category_id', $categoryId);
        }
        
        if ($locationId) {
            $builder->where('li.location_id', $locationId);
        }
        
        return $builder->orderBy('li.created_at', 'DESC')->get()->getResultArray();
    }
}