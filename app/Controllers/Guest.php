<?php
namespace App\Controllers;

use App\Models\LostItemModel;
use App\Models\FoundItemModel;
use App\Models\CategoryModel;
use App\Models\LocationModel;

class Guest extends BaseController
{
    public function index()
    {
        $lostItemModel = new LostItemModel();
        $foundItemModel = new FoundItemModel();
        
        $data = [
            'recent_lost_items' => $lostItemModel->getLostItemsWithDetails(null, 'verified'),
            'recent_found_items' => $foundItemModel->getFoundItemsWithDetails(null, 'verified'),
            'stats' => [
                'total_lost' => $lostItemModel->countByStatus('verified'),
                'total_found' => $foundItemModel->countByStatus('verified')
            ]
        ];
        
        return view('guest/dashboard', $data);
    }
    
    public function laporanKehilangan()
    {
        $categoryModel = new CategoryModel();
        $locationModel = new LocationModel();
        $lostItemModel = new LostItemModel();
        
        $search = $this->request->getGet('search');
        $categoryFilter = $this->request->getGet('category');
        $locationFilter = $this->request->getGet('location');
        
        $lost_items = $lostItemModel->getLostItemsWithStatusFilter($search, $categoryFilter, $locationFilter, 'verified');
        
        $data = [
            'categories' => $categoryModel->getCategoriesForDropdown(),
            'locations' => $locationModel->getLocationsForDropdown(),
            'lost_items' => $lost_items
        ];
        
        return view('guest/laporan-kehilangan', $data);
    }
    
    public function laporanTemuan()
    {
        $categoryModel = new CategoryModel();
        $locationModel = new LocationModel();
        $foundItemModel = new FoundItemModel();
        
        $search = $this->request->getGet('search');
        $categoryFilter = $this->request->getGet('category');
        $locationFilter = $this->request->getGet('location');
        
        $found_items = $foundItemModel->getFoundItemsWithStatusFilter($search, $categoryFilter, $locationFilter, 'verified');
        
        $data = [
            'categories' => $categoryModel->getCategoriesForDropdown(),
            'locations' => $locationModel->getLocationsForDropdown(),
            'found_items' => $found_items
        ];
        
        return view('guest/laporan-temuan', $data);
    }
}