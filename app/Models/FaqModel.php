<?php

namespace App\Models;

use CodeIgniter\Model;

class FaqModel extends Model
{
    protected $table = 'faq';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'question',
        'answer', 
        'category',
    ];

    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'question' => 'required|max_length[500]',
        'answer' => 'required',
        'category' => 'required|in_list[general,lost_report,found_report,claim,notification,account]'
    ];

    protected $validationMessages = [
        'question' => [
            'required' => 'Pertanyaan harus diisi',
            'max_length' => 'Pertanyaan maksimal 500 karakter'
        ],
        'answer' => [
            'required' => 'Jawaban harus diisi'
        ],
        'category' => [
            'required' => 'Kategori harus dipilih',
            'in_list' => 'Kategori tidak valid'
        ]
    ];

    public function getFaqsByCategory($category)
    {
        return $this->where('category', $category)
                   ->orderBy('created_at', 'ASC')
                   ->findAll();
    }

    public function getCategories()
    {
        return [
            'general' => 'Umum',
            'lost_report' => 'Laporan Kehilangan',
            'found_report' => 'Laporan Temuan',
            'claim' => 'Klaim Barang',
            'notification' => 'Notifikasi',
            'account' => 'Akun'
        ];
    }

    public function getFaqWithUser($id)
    {
        // Simplified without user joins since created_by/updated_by columns don't exist
        return $this->where('id', $id)->first();
    }

    public function getAdminFaqs($perPage = 10, $category = null, $search = null)
    {
        // Removed join with users table since created_by column doesn't exist
        $builder = $this->select('faq.*');

        if ($category) {
            $builder->where('faq.category', $category);
        }

        if ($search) {
            $builder->groupStart()
                   ->like('faq.question', $search)
                   ->orLike('faq.answer', $search)
                   ->groupEnd();
        }

        // Removed order_position since column doesn't exist
        return $builder->orderBy('faq.created_at', 'DESC')
                      ->paginate($perPage);
    }

    public function updateOrder($id, $newOrder)
    {
        // This method won't work since order_position column doesn't exist
        // You can either remove this method or add the column to database
        throw new \Exception('order_position column does not exist in faq table');
    }

    public function searchFaq($keyword)
    {
        return $this->like('question', $keyword)
                   ->orLike('answer', $keyword)
                   ->orderBy('created_at', 'ASC')
                   ->findAll();
    }

    public function getPopularFaqs($limit = 5)
    {
        return $this->orderBy('created_at', 'ASC')
                   ->limit($limit)
                   ->findAll();
    }

    /**
     * Get all active FAQs (since there's no is_active column, we get all FAQs)
     * 
     * @return array
     */
    public function getActiveFaqs()
    {
        return $this->orderBy('created_at', 'ASC')
                   ->findAll();
    }

    /**
     * Get FAQs grouped by category
     * 
     * @return array
     */
    public function getFaqsGroupedByCategory()
    {
        $allFaqs = $this->getActiveFaqs();
        $categories = $this->getCategories();
        $faqsByCategory = [];
        
        foreach ($allFaqs as $faq) {
            $categoryName = $categories[$faq['category']] ?? 'Lainnya';
            if (!isset($faqsByCategory[$categoryName])) {
                $faqsByCategory[$categoryName] = [];
            }
            $faqsByCategory[$categoryName][] = $faq;
        }
        
        return $faqsByCategory;
    }

    /**
     * Get FAQ statistics
     * 
     * @return array
     */
    public function getFaqStats()
    {
        $categories = $this->getCategories();
        $stats = [];
        
        foreach ($categories as $categoryKey => $categoryName) {
            $count = $this->where('category', $categoryKey)->countAllResults();
            $stats[$categoryName] = $count;
        }
        
        $stats['total'] = $this->countAll();
        
        return $stats;
    }
}