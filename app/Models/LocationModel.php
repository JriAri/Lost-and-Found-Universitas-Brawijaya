<?php

namespace App\Models;

use CodeIgniter\Model;

class LocationModel extends Model
{
    protected $table      = 'locations';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = ['name'];

    public function getLocationsForDropdown()
    {
        $locations = $this->findAll();
        $dropdown = [];
        
        foreach ($locations as $location) {
            $dropdown[$location['id']] = $location['name'];
        }
        
        return $dropdown;
    }
}