<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\CategoryModel;
use App\Models\LostItemModel;
use App\Models\FoundItemModel;
use App\Models\NotificationModel;
use App\Models\LocationModel;

class Admin extends BaseController
{
    protected $categoryModel;
    protected $userModel;
    protected $lostItemModel;
    protected $foundItemModel;
    protected $notificationModel;

    protected $locationModel;
    
    public function __construct()
    {
        $this->categoryModel = new CategoryModel();
        $this->userModel = new UserModel();
        $this->lostItemModel = new LostItemModel();
        $this->foundItemModel = new FoundItemModel();
        $this->notificationModel = new NotificationModel();
        $this->locationModel = new LocationModel();
    }
    
    public function index()
    {
        $data['totalLostItems'] = $this->lostItemModel->countByStatus();
        $data['totalFoundItems'] = $this->foundItemModel->countByStatus();
        $data['pendingVerification'] = $this->lostItemModel->countByStatus('pending') + $this->foundItemModel->countByStatus('pending');
        $data['totalUsers'] = $this->userModel->countAll();
        
        $data['recentLostItems'] = $this->lostItemModel->getLostItemsWithDetails(null, null);
        $data['recentLostItems'] = array_slice($data['recentLostItems'], 0, 5);
        
        $data['recentFoundItems'] = $this->foundItemModel->getFoundItemsWithDetails(null, null);
        $data['recentFoundItems'] = array_slice($data['recentFoundItems'], 0, 5);
        
        $data['adminName'] = session()->get('fullname') ?? 'Administrator';
        
        return view('admin/dashboard', $data);
    }

    public function laporanBarangHilang()
    {
        $search = $this->request->getGet('search');
        $status = $this->request->getGet('status');
        $category = $this->request->getGet('category');
        $startDate = $this->request->getGet('start_date');
        $endDate = $this->request->getGet('end_date');
        
        $db = \Config\Database::connect();
        
        $builder = $db->table('lost_items li')
            ->select('li.*, c.name as category_name, l.name as location_name, u.fullname as user_name')
            ->join('categories c', 'li.category_id = c.id')
            ->join('locations l', 'li.location_id = l.id')
            ->join('users u', 'li.user_id = u.id');
        
        if ($search) {
            $builder->groupStart()
                ->like('li.item_name', $search)
                ->orLike('li.description', $search)
                ->orLike('u.fullname', $search)
                ->groupEnd();
        }
        
        if ($status !== null && $status !== '') {
            $builder->where('li.status', $status);
        }
        
        if ($category !== null && $category !== '') {
            $builder->where('li.category_id', $category);
        }
        
        if ($startDate) {
            $builder->where('li.lost_date >=', $startDate);
        }
        
        if ($endDate) {
            $builder->where('li.lost_date <=', $endDate);
        }
        
        $builder->orderBy('li.created_at', 'DESC');
        
        $perPage = 10;
        
        $pager = \Config\Services::pager();
        
        $page = $this->request->getVar('page_li') ?? 1;
        
        $total = $builder->countAllResults(false);
        
        $pager->setPath('admin/laporan-barang-hilang');
        $pager->makeLinks($page, $perPage, $total);
        
        $data['lostItems'] = $builder->get($perPage, ($page - 1) * $perPage)->getResultArray();
        $data['pager'] = $pager;
        
        $data['categories'] = $this->categoryModel->findAll();
        
        return view('admin/laporan-barang-hilang', $data);
    }

    public function laporanBarangTemuan()
    {
        $search = $this->request->getGet('search');
        $status = $this->request->getGet('status');
        $category = $this->request->getGet('category');
        $startDate = $this->request->getGet('start_date');
        $endDate = $this->request->getGet('end_date');
        
        $db = \Config\Database::connect();
        
        $builder = $db->table('found_items li')
            ->select('li.*, c.name as category_name, l.name as location_name, u.fullname as user_name')
            ->join('categories c', 'li.category_id = c.id')
            ->join('locations l', 'li.location_id = l.id')
            ->join('users u', 'li.user_id = u.id');
        
        if ($search) {
            $builder->groupStart()
                ->like('li.item_name', $search)
                ->orLike('li.description', $search)
                ->orLike('u.fullname', $search)
                ->groupEnd();
        }
        
        if ($status !== null && $status !== '') {
            $builder->where('li.status', $status);
        }
        
        if ($category !== null && $category !== '') {
            $builder->where('li.category_id', $category);
        }
        
        if ($startDate) {
            $builder->where('li.found_date >=', $startDate);
        }
        
        if ($endDate) {
            $builder->where('li.found_date <=', $endDate);
        }
        
        $builder->orderBy('li.created_at', 'DESC');
        
        $perPage = 10;
        
        $pager = \Config\Services::pager();
        
        $page = $this->request->getVar('page_li') ?? 1;
        
        $total = $builder->countAllResults(false);
        
        $pager->setPath('admin/laporan-barang-hilang');
        $pager->makeLinks($page, $perPage, $total);
        
        $data['foundItems'] = $builder->get($perPage, ($page - 1) * $perPage)->getResultArray();
        $data['pager'] = $pager;
        
        $data['categories'] = $this->categoryModel->findAll();
        
        return view('admin/laporan-barang-temuan', $data);
    }

    public function verifikasi()
    {
        $data['pendingLostItems'] = $this->lostItemModel->getLostItemsWithDetails(null, 'pending');
        $data['pendingFoundItems'] = $this->foundItemModel->getFoundItemsWithDetails(null, 'pending');
        
        $data['pendingVerification'] = count($data['pendingLostItems']) + count($data['pendingFoundItems']);
        
        $today = date('Y-m-d');
        $db = \Config\Database::connect();
        
        $todayVerifiedLost = $db->table('lost_items')
            ->where('status', 'verified')
            ->where('DATE(updated_at)', $today)
            ->countAllResults();
        
        $todayVerifiedFound = $db->table('found_items')
            ->where('status', 'verified')
            ->where('DATE(updated_at)', $today)
            ->countAllResults();
        
        $data['todayVerified'] = $todayVerifiedLost + $todayVerifiedFound;
        
        $rejectedLost = $this->lostItemModel->countByStatus('rejected');
        $rejectedFound = $this->foundItemModel->countByStatus('rejected');
        $data['rejectedCount'] = $rejectedLost + $rejectedFound;
        
        $processedLost = $this->lostItemModel->countByStatus('verified') + $rejectedLost;
        $processedFound = $this->foundItemModel->countByStatus('verified') + $rejectedFound;
        $data['totalProcessed'] = $processedLost + $processedFound;
        
        return view('admin/verifikasi', $data);
    }

    public function pengguna()
    {
        $search = $this->request->getGet('search');
        $status = $this->request->getGet('status');
        
        if ($search) {
            $this->userModel->like('fullname', $search)->orLike('email', $search);
        }
        
        if ($status !== null && $status !== '') {
            $this->userModel->where('status', $status);
        }
        
        $data['users'] = $this->userModel->paginate(10, 'users');
        $data['pager'] = $this->userModel->pager;
        
        return view('admin/pengguna', $data);
    }

    public function kategori()
    {
        $data['categories'] = $this->categoryModel->findAll();
        
        $data['totalItems'] = 0;
        $data['categoryStats'] = [];
        
        $db = \Config\Database::connect();
        foreach ($data['categories'] as &$category) {
            $lostCount = $db->table('lost_items')
                ->where('category_id', $category['id'])
                ->countAllResults();
                
            $foundCount = $db->table('found_items')
                ->where('category_id', $category['id'])
                ->countAllResults();
                
            $category['item_count'] = $lostCount + $foundCount;
            $data['totalItems'] += $category['item_count'];
            
            $data['categoryStats'][] = [
                'name' => $category['name'],
                'count' => $category['item_count']
            ];
        }
        
        usort($data['categoryStats'], function($a, $b) {
            return $b['count'] - $a['count'];
        });
        
        $data['totalCategories'] = count($data['categories']);
        
        return view('admin/kategori', $data);
    }

    public function addLokasi()
    {
        log_message('info', 'Method received: ' . $this->request->getMethod());
        log_message('info', 'POST data: ' . json_encode($this->request->getPost()));
        
        if (!$this->request->is('post')) {
            return redirect()->to(base_url('admin/lokasi'))->with('error', 'Method tidak diizinkan. Gunakan POST method.');
        }
        
        $rules = [
            'name' => 'required|min_length[3]|max_length[50]|is_unique[locations.name]'
        ];
        
        if (!$this->validate($rules)) {
            $errors = $this->validator->getErrors();
            $errorString = '';
            foreach ($errors as $error) {
                $errorString .= $error . ' ';
            }
            return redirect()->back()->withInput()->with('error', trim($errorString));
        }
        
        $name = trim($this->request->getPost('name'));
        
        if (empty($name)) {
            return redirect()->back()->withInput()->with('error', 'Nama lokasi tidak boleh kosong.');
        }
        
        $data = [
            'name' => $name,
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        try {
            $result = $this->locationModel->insert($data);
            if ($result) {
                return redirect()->to(base_url('admin/lokasi'))->with('success', 'Lokasi "' . $name . '" berhasil ditambahkan.');
            } else {
                $errors = $this->locationModel->errors();
                $errorString = is_array($errors) ? implode(', ', $errors) : 'Gagal menambahkan lokasi';
                return redirect()->back()->withInput()->with('error', $errorString);
            }
        } catch (\Exception $e) {
            log_message('error', 'Error adding location: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }

    public function updateLokasi($id = null)
    {
        log_message('info', 'Update method received: ' . $this->request->getMethod());
        log_message('info', 'Update POST data: ' . json_encode($this->request->getPost()));
        log_message('info', 'URL parameter ID: ' . $id);
        
        if (!$this->request->is('post')) {
            return redirect()->to(base_url('admin/lokasi'))->with('error', 'Method tidak diizinkan. Gunakan POST method.');
        }
        
        if (!$id) {
            $id = $this->request->getPost('id');
        }
        
        $name = trim($this->request->getPost('name'));
        
        if (!$id || !$name) {
            return redirect()->back()->with('error', 'Data tidak lengkap.');
        }
        
        $existingLocation = $this->locationModel->find($id);
        if (!$existingLocation) {
            return redirect()->to(base_url('admin/lokasi'))->with('error', 'Lokasi tidak ditemukan.');
        }
        
        $rules = [
            'name' => "required|min_length[3]|max_length[50]|is_unique[locations.name,id,{$id}]"
        ];
        
        if (!$this->validate($rules)) {
            $errors = $this->validator->getErrors();
            $errorString = '';
            foreach ($errors as $error) {
                $errorString .= $error . ' ';
            }
            return redirect()->back()->with('error', trim($errorString));
        }
        
        $data = [
            'name' => $name
        ];
        
        try {
            $result = $this->locationModel->update($id, $data);
            if ($result) {
                return redirect()->to(base_url('admin/lokasi'))->with('success', 'Lokasi berhasil diperbarui.');
            } else {
                return redirect()->back()->with('error', 'Gagal memperbarui lokasi.');
            }
        } catch (\Exception $e) {
            log_message('error', 'Error updating location: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }

    public function deleteLokasi($id)
    {
        if (!$id) {
            return redirect()->to(base_url('admin/lokasi'))->with('error', 'ID lokasi tidak valid.');
        }
        
        $location = $this->locationModel->find($id);
        if (!$location) {
            return redirect()->to(base_url('admin/lokasi'))->with('error', 'Lokasi tidak ditemukan.');
        }
        
        $db = \Config\Database::connect();
        $lostCount = $db->table('lost_items')->where('location_id', $id)->countAllResults();
        $foundCount = $db->table('found_items')->where('location_id', $id)->countAllResults();
        
        if ($lostCount > 0 || $foundCount > 0) {
            return redirect()->to(base_url('admin/lokasi'))->with('error', 'Lokasi tidak dapat dihapus karena masih digunakan oleh ' . ($lostCount + $foundCount) . ' item.');
        }
        
        try {
            if ($this->locationModel->delete($id)) {
                return redirect()->to(base_url('admin/lokasi'))->with('success', 'Lokasi "' . $location['name'] . '" berhasil dihapus.');
            } else {
                return redirect()->to(base_url('admin/lokasi'))->with('error', 'Gagal menghapus kategori.');
            }
        } catch (\Exception $e) {
            log_message('error', 'Error deleting location: ' . $e->getMessage());
            return redirect()->to(base_url('admin/lokasi'))->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }

    public function getLokasi($id = null)
    {
        $this->response->setContentType('application/json');
        
        if (!$id) {
            return $this->response->setJSON(['error' => 'ID lokasi tidak valid'])->setStatusCode(400);
        }
        
        try {
            $location = $this->locationModel->find($id);
            if ($location) {
                return $this->response->setJSON($location);
            } else {
                return $this->response->setJSON(['error' => 'Lokasi tidak ditemukan'])->setStatusCode(404);
            }
        } catch (\Exception $e) {
            log_message('error', 'Error fetching location: ' . $e->getMessage());
            return $this->response->setJSON(['error' => 'Terjadi kesalahan sistem'])->setStatusCode(500);
        }
    }

    public function lokasi()
    {
        $data['locations'] = $this->locationModel->findAll();
        
        $data['totalItems'] = 0;
        $data['locationStats'] = [];
        
        $db = \Config\Database::connect();
        foreach ($data['locations'] as &$location) {
            $lostCount = $db->table('lost_items')
                ->where('location_id', $location['id'])
                ->countAllResults();
                
            $foundCount = $db->table('found_items')
                ->where('location_id', $location['id'])
                ->countAllResults();
                
            $location['item_count'] = $lostCount + $foundCount;
            $data['totalItems'] += $location['item_count'];
            
            $data['locationStats'][] = [
                'name' => $location['name'],
                'count' => $location['item_count']
            ];
        }
        
        usort($data['locationStats'], function($a, $b) {
            return $b['count'] - $a['count'];
        });
        
        $data['totalLocations'] = count($data['locations']);
        
        return view('admin/lokasi', $data);
    }
    
    public function addKategori()
    {
        log_message('info', 'Method received: ' . $this->request->getMethod());
        log_message('info', 'POST data: ' . json_encode($this->request->getPost()));
        
        if (!$this->request->is('post')) {
            return redirect()->to(base_url('admin/kategori'))->with('error', 'Method tidak diizinkan. Gunakan POST method.');
        }
        
        $rules = [
            'name' => 'required|min_length[3]|max_length[50]|is_unique[categories.name]'
        ];
        
        if (!$this->validate($rules)) {
            $errors = $this->validator->getErrors();
            $errorString = '';
            foreach ($errors as $error) {
                $errorString .= $error . ' ';
            }
            return redirect()->back()->withInput()->with('error', trim($errorString));
        }
        
        $name = trim($this->request->getPost('name'));
        
        if (empty($name)) {
            return redirect()->back()->withInput()->with('error', 'Nama kategori tidak boleh kosong.');
        }
        
        $data = [
            'name' => $name,
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        try {
            $result = $this->categoryModel->insert($data);
            if ($result) {
                return redirect()->to(base_url('admin/kategori'))->with('success', 'Kategori "' . $name . '" berhasil ditambahkan.');
            } else {
                $errors = $this->categoryModel->errors();
                $errorString = is_array($errors) ? implode(', ', $errors) : 'Gagal menambahkan kategori';
                return redirect()->back()->withInput()->with('error', $errorString);
            }
        } catch (\Exception $e) {
            log_message('error', 'Error adding category: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }

    public function updateKategori()
    {
        log_message('info', 'Update method received: ' . $this->request->getMethod());
        log_message('info', 'Update POST data: ' . json_encode($this->request->getPost()));
        
        if (!$this->request->is('post')) {
            return redirect()->to(base_url('admin/kategori'))->with('error', 'Method tidak diizinkan. Gunakan POST method.');
        }
        
        $id = $this->request->getPost('id');
        $name = trim($this->request->getPost('name'));
        
        if (!$id || !$name) {
            return redirect()->back()->with('error', 'Data tidak lengkap.');
        }
        
        $existingCategory = $this->categoryModel->find($id);
        if (!$existingCategory) {
            return redirect()->to(base_url('admin/kategori'))->with('error', 'Kategori tidak ditemukan.');
        }
        
        $rules = [
            'name' => "required|min_length[3]|max_length[50]|is_unique[categories.name,id,{$id}]"
        ];
        
        if (!$this->validate($rules)) {
            $errors = $this->validator->getErrors();
            $errorString = '';
            foreach ($errors as $error) {
                $errorString .= $error . ' ';
            }
            return redirect()->back()->with('error', trim($errorString));
        }
        
        $data = [
            'name' => $name
        ];
        
        try {
            $result = $this->categoryModel->update($id, $data);
            if ($result) {
                return redirect()->to(base_url('admin/kategori'))->with('success', 'Kategori berhasil diperbarui.');
            } else {
                return redirect()->back()->with('error', 'Gagal memperbarui kategori.');
            }
        } catch (\Exception $e) {
            log_message('error', 'Error updating category: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }

    public function deleteKategori($id)
    {
        if (!$id) {
            return redirect()->to(base_url('admin/kategori'))->with('error', 'ID kategori tidak valid.');
        }
        
        $category = $this->categoryModel->find($id);
        if (!$category) {
            return redirect()->to(base_url('admin/kategori'))->with('error', 'Kategori tidak ditemukan.');
        }
        
        $db = \Config\Database::connect();
        $lostCount = $db->table('lost_items')->where('category_id', $id)->countAllResults();
        $foundCount = $db->table('found_items')->where('category_id', $id)->countAllResults();
        
        if ($lostCount > 0 || $foundCount > 0) {
            return redirect()->to(base_url('admin/kategori'))->with('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh ' . ($lostCount + $foundCount) . ' item.');
        }
        
        try {
            if ($this->categoryModel->delete($id)) {
                return redirect()->to(base_url('admin/kategori'))->with('success', 'Kategori "' . $category['name'] . '" berhasil dihapus.');
            } else {
                return redirect()->to(base_url('admin/kategori'))->with('error', 'Gagal menghapus kategori.');
            }
        } catch (\Exception $e) {
            log_message('error', 'Error deleting category: ' . $e->getMessage());
            return redirect()->to(base_url('admin/kategori'))->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }

    public function getKategori($id = null)
    {
        $this->response->setContentType('application/json');
        
        if (!$id) {
            return $this->response->setJSON(['error' => 'ID kategori tidak valid'])->setStatusCode(400);
        }
        
        try {
            $category = $this->categoryModel->find($id);
            if ($category) {
                return $this->response->setJSON($category);
            } else {
                return $this->response->setJSON(['error' => 'Kategori tidak ditemukan'])->setStatusCode(404);
            }
        } catch (\Exception $e) {
            log_message('error', 'Error fetching category: ' . $e->getMessage());
            return $this->response->setJSON(['error' => 'Terjadi kesalahan sistem'])->setStatusCode(500);
        }
    }
    public function detailBarangHilang($id = null)
    {
        if (!$id) {
            return redirect()->to(base_url('admin/laporan-barang-hilang'))->with('error', 'ID Barang Hilang tidak valid');
        }
        
        $data['item'] = $this->lostItemModel->getLostItemDetails($id);
        
        if (!$data['item']) {
            return redirect()->to(base_url('admin/laporan-barang-hilang'))->with('error', 'Barang Hilang tidak ditemukan');
        }
        
        return view('admin/detail-barang-hilang', $data);
    }

    public function detailBarangTemuan($id = null)
    {
        if (!$id) {
            return redirect()->to(base_url('admin/laporan-barang-temuan'))->with('error', 'ID Barang Temuan tidak valid');
        }
        
        $data['item'] = $this->foundItemModel->getFoundItemDetails($id);
        
        if (!$data['item']) {
            return redirect()->to(base_url('admin/laporan-barang-temuan'))->with('error', 'Barang Temuan tidak ditemukan');
        }
        
        return view('admin/detail-barang-temuan', $data);
    }

    public function faq()
    {
        $faqModel = new \App\Models\FaqModel();
        
        $perPage = 10;
        $category = $this->request->getGet('category');
        $search = $this->request->getGet('search');
        
        $data = [
            'title' => 'Kelola FAQ',
            'faqs' => $faqModel->getAdminFaqs($perPage, $category, $search),
            'pager' => $faqModel->pager,
            'categories' => $faqModel->getCategories(),
            'currentCategory' => $category,
            'currentSearch' => $search
        ];
        
        return view('admin/faq', $data);
    }

    public function faqStore()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Invalid request method'
            ]);
        }

        $faqModel = new \App\Models\FaqModel();
        
        $validation = \Config\Services::validation();
        $validation->setRules([
            'question' => 'required|max_length[500]',
            'answer' => 'required',
            'category' => 'required|in_list[general,lost_report,found_report,claim,notification,account]'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Data tidak valid',
                'errors' => $validation->getErrors()
            ]);
        }
        
        $data = [
            'question' => trim($this->request->getPost('question')),
            'answer' => trim($this->request->getPost('answer')),
            'category' => $this->request->getPost('category')
        ];
        
        try {
            if ($faqModel->save($data)) {
                return $this->response->setJSON([
                    'status' => 'success',
                    'message' => 'FAQ berhasil ditambahkan'
                ]);
            } else {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Gagal menambahkan FAQ',
                    'errors' => $faqModel->errors()
                ]);
            }
        } catch (\Exception $e) {
            log_message('error', 'FAQ Store Error: ' . $e->getMessage());
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage()
            ]);
        }
    }

    public function faqUpdate($id = null)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Invalid request method'
            ]);
        }

        if (!$id) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'ID FAQ tidak ditemukan'
            ]);
        }

        $faqModel = new \App\Models\FaqModel();
        
        $existingFaq = $faqModel->find($id);
        if (!$existingFaq) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'FAQ tidak ditemukan'
            ]);
        }

        $validation = \Config\Services::validation();
        $validation->setRules([
            'question' => 'required|max_length[500]',
            'answer' => 'required',
            'category' => 'required|in_list[general,lost_report,found_report,claim,notification,account]'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Data tidak valid',
                'errors' => $validation->getErrors()
            ]);
        }
        
        $data = [
            'question' => trim($this->request->getPost('question')),
            'answer' => trim($this->request->getPost('answer')),
            'category' => $this->request->getPost('category')
        ];
        
        try {
            if ($faqModel->update($id, $data)) {
                return $this->response->setJSON([
                    'status' => 'success',
                    'message' => 'FAQ berhasil diperbarui'
                ]);
            } else {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Gagal memperbarui FAQ',
                    'errors' => $faqModel->errors()
                ]);
            }
        } catch (\Exception $e) {
            log_message('error', 'FAQ Update Error: ' . $e->getMessage());
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage()
            ]);
        }
    }

    public function faqDelete($id = null)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Invalid request method'
            ]);
        }

        if (!$id) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'ID FAQ tidak ditemukan'
            ]);
        }

        $faqModel = new \App\Models\FaqModel();
        
        if (!$faqModel->find($id)) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'FAQ tidak ditemukan'
            ]);
        }
        
        try {
            if ($faqModel->delete($id)) {
                return $this->response->setJSON([
                    'status' => 'success',
                    'message' => 'FAQ berhasil dihapus'
                ]);
            } else {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Gagal menghapus FAQ'
                ]);
            }
        } catch (\Exception $e) {
            log_message('error', 'FAQ Delete Error: ' . $e->getMessage());
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage()
            ]);
        }
    }

    public function faqGet($id = null)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Invalid request method'
            ]);
        }

        if (!$id) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'ID FAQ tidak ditemukan'
            ]);
        }

        $faqModel = new \App\Models\FaqModel();
        
        try {
            $faq = $faqModel->find($id);
            
            if ($faq) {
                return $this->response->setJSON([
                    'status' => 'success',
                    'data' => $faq
                ]);
            } else {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'FAQ tidak ditemukan'
                ]);
            }
        } catch (\Exception $e) {
            log_message('error', 'FAQ Get Error: ' . $e->getMessage());
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage()
            ]);
        }
    }

    public function updateStatusLostItem($id = null)
    {
        if (!$id) {
            return redirect()->back()->with('error', 'ID Barang Hilang tidak valid');
        }
        
        $status = $this->request->getPost('status');
        $adminNotes = $this->request->getPost('admin_notes');
        
        $data = [
            'status' => $status,
            'admin_notes' => $adminNotes,
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        if ($this->lostItemModel->update($id, $data)) {
            $item = $this->lostItemModel->find($id);
            
            $title = 'Status Laporan Barang Hilang Diperbarui';
            $message = 'Laporan barang hilang Anda telah diperbarui menjadi ' . ucfirst($status);
            
            $this->notificationModel->createNotification(
                $item['user_id'],
                $title,
                $message,
                $id,
                'lost_item'
            );
            
            return redirect()->back()->with('success', 'Status berhasil diperbarui');
        } else {
            return redirect()->back()->with('error', 'Gagal memperbarui status');
        }
    }

    public function updateStatusFoundItem($id = null)
    {
        if (!$id) {
            return redirect()->back()->with('error', 'ID Barang Temuan tidak valid');
        }
        
        $status = $this->request->getPost('status');
        $adminNotes = $this->request->getPost('admin_notes');
        
        $data = [
            'status' => $status,
            'admin_notes' => $adminNotes,
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        if ($this->foundItemModel->update($id, $data)) {
            $item = $this->foundItemModel->find($id);
            
            $title = 'Status Laporan Barang Temuan Diperbarui';
            $message = 'Laporan barang temuan Anda telah diperbarui menjadi ' . ucfirst($status);
            
            $this->notificationModel->createNotification(
                $item['user_id'],
                $title,
                $message,
                $id,
                'found_item'
            );
            
            return redirect()->back()->with('success', 'Status berhasil diperbarui');
        } else {
            return redirect()->back()->with('error', 'Gagal memperbarui status');
        }
    }

    public function hapusBarangHilang($id)
    {
        if (!$id) {
            return redirect()->to(base_url('admin/laporan-barang-hilang'))->with('error', 'ID barang hilang tidak valid.');
        }
        
        $item = $this->lostItemModel->find($id);
        if (!$item) {
            return redirect()->to(base_url('admin/laporan-barang-hilang'))->with('error', 'Barang hilang tidak ditemukan.');
        }
        
        try {
            if (!empty($item['image']) && file_exists(FCPATH . 'uploads/lost_items/' . $item['image'])) {
                unlink(FCPATH . 'uploads/lost_items/' . $item['image']);
            }
            
            if ($this->lostItemModel->delete($id)) {
                return redirect()->to(base_url('admin/laporan-barang-hilang'))->with('success', 'Laporan barang hilang "' . $item['item_name'] . '" berhasil dihapus.');
            } else {
                return redirect()->to(base_url('admin/laporan-barang-hilang'))->with('error', 'Gagal menghapus laporan barang hilang.');
            }
        } catch (\Exception $e) {
            log_message('error', 'Error deleting lost item: ' . $e->getMessage());
            return redirect()->to(base_url('admin/laporan-barang-hilang'))->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }

    public function hapusBarangTemuan($id)
    {
        if (!$id) {
            return redirect()->to(base_url('admin/laporan-barang-temuan'))->with('error', 'ID barang temuan tidak valid.');
        }
        
        $item = $this->foundItemModel->find($id);
        if (!$item) {
            return redirect()->to(base_url('admin/laporan-barang-temuan'))->with('error', 'Barang temuan tidak ditemukan.');
        }
        
        try {
            if (!empty($item['image']) && file_exists(FCPATH . 'uploads/found_items/' . $item['image'])) {
                unlink(FCPATH . 'uploads/found_items/' . $item['image']);
            }
            
            if ($this->foundItemModel->delete($id)) {
                return redirect()->to(base_url('admin/laporan-barang-temuan'))->with('success', 'Laporan barang temuan "' . $item['item_name'] . '" berhasil dihapus.');
            } else {
                return redirect()->to(base_url('admin/laporan-barang-temuan'))->with('error', 'Gagal menghapus laporan barang temuan.');
            }
        } catch (\Exception $e) {
            log_message('error', 'Error deleting found item: ' . $e->getMessage());
            return redirect()->to(base_url('admin/laporan-barang-temuan'))->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }

}