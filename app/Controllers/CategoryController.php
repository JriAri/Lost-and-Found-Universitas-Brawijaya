<?php
namespace App\Controllers;

use App\Models\CategoryModel;

class CategoryController extends BaseController
{
    protected $categoryModel;
    
    public function __construct()
    {
        $this->categoryModel = new CategoryModel();
    }
    
    public function index()
    {
        $data['categories'] = $this->categoryModel->findAll();
        
        $db = \Config\Database::connect();
        $data['itemCounts'] = [];
        
        foreach ($data['categories'] as $category) {
            $query = $db->query("SELECT COUNT(*) as count FROM items WHERE category_id = {$category['id']}");
            $result = $query->getRow();
            $data['itemCounts'][$category['id']] = $result ? $result->count : 0;
        }
        
        $data['totalItems'] = array_sum($data['itemCounts']);
        
        return view('admin/kategori', $data);
    }
    
    public function add()
    {
        if ($this->request->getMethod() === 'post') {
            $rules = [
                'name' => 'required|min_length[3]|max_length[50]|is_unique[categories.name]',
                'icon' => 'required',
                'description' => 'permit_empty|max_length[255]'
            ];
            
            if ($this->validate($rules)) {
                $data = [
                    'name' => $this->request->getPost('name'),
                    'icon' => $this->request->getPost('icon'),
                    'description' => $this->request->getPost('description')
                ];
                
                
                if ($this->categoryModel->insert($data)) {
                    return redirect()->to(base_url('admin/kategori'))->with('success', 'Kategori berhasil ditambahkan.');
                } else {
                    return redirect()->back()->withInput()->with('error', 'Gagal menambahkan kategori.');
                }
            } else {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }
        }
        
        return redirect()->to(base_url('admin/kategori'));
    }
    
    public function edit($id = null)
    {
        if ($this->request->getMethod() === 'post') {
            $rules = [
                'name' => "required|min_length[3]|max_length[50]|is_unique[categories.name,id,$id]",
                'icon' => 'required',
                'description' => 'permit_empty|max_length[255]'
            ];
            
            if ($this->validate($rules)) {
                $data = [
                    'name' => $this->request->getPost('name'),
                    'icon' => $this->request->getPost('icon'),
                    'description' => $this->request->getPost('description')
                ];
                
                if ($this->categoryModel->update($id, $data)) {
                    return redirect()->to(base_url('admin/kategori'))->with('success', 'Kategori berhasil diperbarui.');
                } else {
                    return redirect()->back()->withInput()->with('error', 'Gagal memperbarui kategori.');
                }
            } else {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }
        }
        
        if ($this->request->isAJAX()) {
            $category = $this->categoryModel->find($id);
            return $this->response->setJSON($category);
        }
        
        return redirect()->to(base_url('admin/kategori'));
    }
    
    public function delete($id = null)
    {
        $category = $this->categoryModel->find($id);
        
        if (!$category) {
            return redirect()->to(base_url('admin/kategori'))->with('error', 'Kategori tidak ditemukan.');
        }
        
        if ($this->categoryModel->delete($id)) {
            return redirect()->to(base_url('admin/kategori'))->with('success', 'Kategori berhasil dihapus.');
        } else {
            return redirect()->to(base_url('admin/kategori'))->with('error', 'Gagal menghapus kategori.');
        }
    }
}