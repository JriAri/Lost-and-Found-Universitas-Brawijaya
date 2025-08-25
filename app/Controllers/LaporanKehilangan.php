<?php
namespace App\Controllers\User;

use App\Controllers\BaseController;
use App\Models\LostItemModel;
use App\Models\CategoryModel;
use App\Models\LocationModel;

class LaporanKehilangan extends BaseController
{
    protected $lostItemModel;
    protected $categoryModel;
    protected $locationModel;
    
    public function __construct()
    {
        $this->lostItemModel = new LostItemModel();
        $this->categoryModel = new CategoryModel();
        $this->locationModel = new LocationModel();
    }
    
    public function index()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu');
        }
        
        $search = $this->request->getGet('search');
        $categoryFilter = $this->request->getGet('category');
        $locationFilter = $this->request->getGet('location');
        
        $filters = [];
        if (!empty($categoryFilter)) {
            $filters['category'] = $categoryFilter;
        }
        if (!empty($locationFilter)) {
            $filters['location'] = $locationFilter;
        }
        
        $perPage = 9;
        
        $model = $this->lostItemModel;
        $builder = $model->builder();
        $builder->select('lost_items.*, categories.name as category_name, locations.name as location_name, users.name as user_name')
            ->join('categories', 'lost_items.category = categories.id')
            ->join('locations', 'lost_items.location = locations.id')
            ->join('users', 'lost_items.user_id = users.id')
            ->where('lost_items.status', 'active');
            
        if (!empty($filters)) {
            foreach ($filters as $key => $value) {
                $builder->where('lost_items.' . $key, $value);
            }
        }
        
        if (!empty($search)) {
            $builder->groupStart()
                ->like('lost_items.item_name', $search)
                ->orLike('lost_items.description', $search)
                ->groupEnd();
        }
        
        $builder->orderBy('lost_items.created_at', 'DESC');
        
        $lost_items = $model->paginate($perPage, 'lost_items');
        $pager = $model->pager;
        
        $data = [
            'categories' => $this->categoryModel->findAll(),
            'locations' => $this->locationModel->findAll(),
            'lost_items' => $lost_items,
            'pager' => $pager,
            'notification_count' => 3,
        ];
        
        return view('user/laporan_kehilangan', $data);
    }
    
    public function create()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu');
        }
        
        $data = [
            'categories' => $this->categoryModel->findAll(),
            'locations' => $this->locationModel->findAll(),
        ];
        
        return view('user/buat_laporan_kehilangan', $data);
    }
    
    public function save()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu');
        }
        
        $rules = [
            'item_name' => 'required|min_length[3]|max_length[255]',
            'category' => 'required|numeric',
            'location' => 'required|numeric',
            'lost_date' => 'required|valid_date',
            'description' => 'required|min_length[10]',
            'contact_method' => 'required|in_list[email,whatsapp,telegram]',
            'privacy_check' => 'required',
            'image' => 'uploaded[image]|is_image[image]|max_size[image,5120]|mime_in[image,image/jpg,image/jpeg,image/png]',
        ];
        
        switch($this->request->getPost('contact_method')) {
            case 'email':
                $rules['email_contact'] = 'required|valid_email';
                break;
            case 'whatsapp':
                $rules['whatsapp_contact'] = 'required|min_length[10]|numeric';
                break;
            case 'telegram':
                $rules['telegram_contact'] = 'required|min_length[3]';
                break;
        }
        
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', $this->validator->listErrors());
        }
        
        $image = $this->request->getFile('image');
        $imageName = null;
        
        if ($image->isValid() && !$image->hasMoved()) {
            $newName = $image->getRandomName();
            $image->move(ROOTPATH . 'public/uploads/lost_items', $newName);
            $imageName = $newName;
        }
        
        
        $data = [
            'user_id' => session()->get('user_id'),
            'item_name' => $this->request->getPost('item_name'),
            'category' => $this->request->getPost('category'),
            'location' => $this->request->getPost('location'),
            'location_detail' => $this->request->getPost('location_detail'),
            'lost_date' => $this->request->getPost('lost_date'),
            'description' => $this->request->getPost('description'),
            'image_path' => $imageName ? 'uploads/lost_items/' . $imageName : null,
            'status' => 'pending'
        ];
        
        $this->lostItemModel->insert($data);
        
        return redirect()->to('/user/laporan-saya')
            ->with('success', 'Laporan kehilangan berhasil dibuat dan sedang menunggu verifikasi');
    }
    
    public function detail($id = null)
    {
        if (!session()->get('logged_in')) {
            return $this->response->setJSON(['error' => 'Unauthorized']);
        }
        
        if ($id === null) {
            return $this->response->setJSON(['error' => 'Invalid ID']);
        }
        
        $item = $this->lostItemModel->getLostItemDetail($id);
        
        if (!$item) {
            return $this->response->setJSON(['error' => 'Item not found']);
        }
        
        return $this->response->setJSON($item);
    }
}