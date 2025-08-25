<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoryModel extends Model
{
    protected $table      = 'categories';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = ['name'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $dateFormat    = 'datetime';

    public function getCategoriesForDropdown()
    {
        $categories = $this->findAll();
        $dropdown = [];
        
        foreach ($categories as $category) {
            $dropdown[$category['id']] = $category['name'];
        }
        
        return $dropdown;
    }
}