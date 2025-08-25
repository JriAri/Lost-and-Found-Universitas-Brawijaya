<?php

namespace App\Models;

use CodeIgniter\Model;

class LostItemModel extends Model
{
    protected $table      = 'lost_items';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    
    protected $allowedFields = [
        'user_id', 'category_id', 'location_id', 'item_name', 
        'description', 'image', 'lost_date', 'location_detail', 
        'status', 'admin_notes', 'custom_category'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getLostItemsWithDetails($userId = null, $status = null)
    {
        $builder = $this->db->table('lost_items li')
        ->select('li.*', false)
        ->select('
            CASE 
                WHEN li.custom_category IS NOT NULL AND li.custom_category != "" THEN li.custom_category 
                ELSE c.name 
            END as category_name', false)
        ->select('l.name as location_name', false)
        ->select('u.fullname as user_name', false)
        ->join('categories c', 'li.category_id = c.id', 'left')
        ->join('locations l', 'li.location_id = l.id')
        ->join('users u', 'li.user_id = u.id');

        
        if ($userId !== null) {
            $builder->where('li.user_id', $userId);
        }
        
        if ($status !== null) {
            $builder->where('li.status', $status);
        }
        
        return $builder->orderBy('li.created_at', 'DESC')->get()->getResultArray();
    }
    
    public function getLostItemDetails($id)
    {
        return $this->db->table('lost_items li')
            ->select('li.*, c.name as category_name, l.name as location_name, u.fullname as user_name')
            ->join('categories c', 'li.category_id = c.id')
            ->join('locations l', 'li.location_id = l.id')
            ->join('users u', 'li.user_id = u.id')
            ->where('li.id', $id)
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

    public function getLostItemsWithStatusFilter($search = null, $categoryId = null, $locationId = null)
    {
        $builder = $this->db->table('lost_items li')
            ->select('li.*, c.name as category_name, l.name as location_name, u.fullname as user_name')
            ->join('categories c', 'li.category_id = c.id')
            ->join('locations l', 'li.location_id = l.id')
            ->join('users u', 'li.user_id = u.id')
            ->where('li.status IN ("verified", "returned")');
        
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