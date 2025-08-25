<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\LocationModel;
use App\Models\LostItemModel;
use App\Models\FoundItemModel;
use App\Models\NotificationModel;
use App\Models\UserModel;
use App\Models\FaqModel;

class User extends BaseController
{
    public function index()
    {
        $lostItemModel = new LostItemModel();
        $foundItemModel = new FoundItemModel();
        $notificationModel = new NotificationModel();
        $userModel = new UserModel();
        
        $userId = session()->get('user_id');
        
        $user = $userModel->find($userId);
        
        $userLostItems = $lostItemModel->where('user_id', $userId)->findAll();
        $userFoundItems = $foundItemModel->where('user_id', $userId)->findAll();
        
        $data = [
            'pending_lost' => $lostItemModel->countByStatus('pending'),
            'verified_lost' => $lostItemModel->countByStatus('verified'),
            'found_items' => $foundItemModel->countByStatus('verified'),
            'my_reports' => count($userLostItems) + count($userFoundItems),
            'user_lost_items' => $userLostItems,
            'user_found_items' => $userFoundItems,
            'notification_count' => $notificationModel->countUnreadNotifications($userId),
            'notifications' => $notificationModel->getUserNotifications($userId, 5),
            'recent_lost_items' => $lostItemModel->getLostItemsWithDetails(null, 'verified'),
            'recent_found_items' => $foundItemModel->getFoundItemsWithDetails(null, 'verified'),
            'user' => $user
        ];
        
        return view('user/dashboard', $data);
    }

    public function laporanKehilangan()
    {
        helper('form');
        
        $categoryModel = new CategoryModel();
        $locationModel = new LocationModel();
        $lostItemModel = new LostItemModel();
        $notificationModel = new NotificationModel();
        
        $userId = session()->get('user_id');

        $search = $this->request->getGet('search');
        $categoryFilter = $this->request->getGet('category');
        $locationFilter = $this->request->getGet('location');
        
        $lost_items = $lostItemModel->getLostItemsWithStatusFilter($search, $categoryFilter, $locationFilter);

        $data = [
            'notification_count' => $notificationModel->countUnreadNotifications($userId),
            'notifications' => $notificationModel->getUserNotifications($userId, 5),
            'categories' => $categoryModel->getCategoriesForDropdown(),
            'locations'  => $locationModel->getLocationsForDropdown(),
            'lost_items' => $lost_items
        ];

        return view('user/laporan-kehilangan', $data);
    }

    public function laporanTemuan()
    {
        helper('form');
        
        $categoryModel = new CategoryModel();
        $locationModel = new LocationModel();
        $foundItemModel = new FoundItemModel();
        $notificationModel = new NotificationModel();
        
        $userId = session()->get('user_id');

        $search = $this->request->getGet('search');
        $categoryFilter = $this->request->getGet('category');
        $locationFilter = $this->request->getGet('location');
        
        $found_items = $foundItemModel->getFoundItemsWithStatusFilter($search, $categoryFilter, $locationFilter);

        $data = [
            'notification_count' => $notificationModel->countUnreadNotifications($userId),
            'notifications' => $notificationModel->getUserNotifications($userId, 5),
            'categories' => $categoryModel->getCategoriesForDropdown(),
            'locations'  => $locationModel->getLocationsForDropdown(),
            'found_items' => $found_items
        ];

        return view('user/laporan-temuan', $data);
    }

    public function laporanSaya()
    {
        $lostItemModel = new LostItemModel();
        $foundItemModel = new FoundItemModel();
        $notificationModel = new NotificationModel();
        
        $userId = session()->get('user_id');
        
        $page = $this->request->getVar('page') ?? 1;
        $perPage = 10;
        
        $allLostItems = $lostItemModel->getLostItemsWithDetails($userId);
        $allFoundItems = $foundItemModel->getFoundItemsWithDetails($userId);
        
        $allReports = [];
        
        if(is_array($allLostItems)) {
            foreach($allLostItems as $item) {
                $item['report_type'] = 'lost';
                $allReports[] = $item;
            }
        }
        
        if(is_array($allFoundItems)) {
            foreach($allFoundItems as $item) {
                $item['report_type'] = 'found';
                $allReports[] = $item;
            }
        }
        
        usort($allReports, function($a, $b) {
            return strtotime($b['created_at']) - strtotime($a['created_at']);
        });
        
        $totalReports = count($allReports);
        $totalPages = ceil($totalReports / $perPage);
        $offset = ($page - 1) * $perPage;
        
        $paginatedReports = array_slice($allReports, $offset, $perPage);
        
        $data = [
            'notification_count' => $notificationModel->countUnreadNotifications($userId),
            'notifications' => $notificationModel->getUserNotifications($userId, 5),
            'reports' => $paginatedReports,
            'pagination' => [
                'current_page' => (int)$page,
                'total_pages' => $totalPages,
                'per_page' => $perPage,
                'total_items' => $totalReports,
                'has_prev' => $page > 1,
                'has_next' => $page < $totalPages
            ]
        ];
        
        return view('user/laporan-saya', $data);
    }

    
    public function notifikasi()
    {
        helper('time');

        $notificationModel = new NotificationModel();
        $userId = session()->get('user_id');
        
        $perPage = 10;
        
        $filter = $this->request->getGet('filter');
        $page = $this->request->getGet('page') ?? 1;
        
        if ($filter == 'unread') {
            $notifications = $notificationModel->getUserNotifications($userId, null, true);
            $notification_count = count($notifications);
        } elseif (in_array($filter, ['lost', 'found', 'system'])) {
            if ($filter == 'system') {
                $notifications = $notificationModel->where('user_id', $userId)
                                                ->where('related_item_type IS NULL OR related_item_type = ""')
                                                ->orderBy('created_at', 'DESC')
                                                ->findAll();
            } else {
                $notifications = $notificationModel->where('user_id', $userId)
                                                ->where('related_item_type', $filter)
                                                ->orderBy('created_at', 'DESC')
                                                ->findAll();
            }
            $notification_count = $notificationModel->countUnreadNotifications($userId);
        } else {
            $notifications = $notificationModel->getUserNotifications($userId);
            $notification_count = $notificationModel->countUnreadNotifications($userId);
        }
        
        $total = count($notifications);
        
        $data = [
            'notification_count' => $notification_count,
            'notifications' => $notifications,
            'pager' => null,
        ];
        
        return view('user/notifikasi', $data);
    }

    public function bantuan()
    {
        $notificationModel = new NotificationModel();
        $faqModel = new FaqModel();
        $userId = session()->get('user_id');
        
        $faqsByCategory = $faqModel->getFaqsGroupedByCategory();
        
        $popularFaqs = $faqModel->getPopularFaqs(5);
        
        $categories = $faqModel->getCategories();
        
        $notifications = $notificationModel->getUserNotifications($userId, 5);
        $notificationCount = $notificationModel->countUnreadNotifications($userId);
        
        $data = [
            'notification_count' => $notificationCount,
            'notifications' => $notifications,
            'faqsByCategory' => $faqsByCategory,
            'popularFaqs' => $popularFaqs,
            'categories' => $categories,
            'title' => 'Bantuan',
            'unread_messages' => 0
        ];
        
        return view('user/bantuan', $data);
    }

    public function getLostItemDetail($id)
    {
        $lostItemModel = new LostItemModel();
        $item = $lostItemModel->getLostItemDetails($id);
        
        return $this->response->setJSON($item);
    }

    public function getFoundItemDetail($id)
    {
        $foundItemModel = new FoundItemModel();
        $item = $foundItemModel->getFoundItemDetails($id);
        
        return $this->response->setJSON($item);
    }

    public function buatLaporanKehilangan()
    {
        helper('form');
        
        $categoryModel = new CategoryModel();
        $locationModel = new LocationModel();
        $notificationModel = new NotificationModel();
        
        $userId = session()->get('user_id');

        $data = [
            'notification_count' => $notificationModel->countUnreadNotifications($userId),
            'notifications' => $notificationModel->getUserNotifications($userId, 5),
            'categories' => $categoryModel->getCategoriesForDropdown(),
            'locations'  => $locationModel->getLocationsForDropdown(),
        ];

        return view('user/buat-laporan-kehilangan', $data);
    }

    public function buatLaporanTemuan()
    {
        helper('form');
        
        $categoryModel = new CategoryModel();
        $locationModel = new LocationModel();
        $notificationModel = new NotificationModel();
        
        $userId = session()->get('user_id');

        $data = [
            'notification_count' => $notificationModel->countUnreadNotifications($userId),
            'notifications' => $notificationModel->getUserNotifications($userId, 5),
            'categories' => $categoryModel->getCategoriesForDropdown(),
            'locations'  => $locationModel->getLocationsForDropdown(),
        ];

        return view('user/buat-laporan-temuan', $data);
    }

    public function submitKehilangan()
    {
        helper(['form', 'url']);
        
        $rules = [
            'item_name' => 'required|min_length[3]|max_length[255]',
            'category' => 'required',
            'location_id' => 'required|integer',
            'lost_date' => 'required|valid_date',
            'description' => 'required|min_length[10]',
            'image' => 'uploaded[image]|is_image[image]|max_size[image,5120]'
        ];
        
        // Tambahkan validasi khusus untuk kategori
        $categoryValue = $this->request->getPost('category');
        
        // Jika kategori adalah "custom", maka custom_category harus diisi
        if ($categoryValue === 'custom') {
            $rules['custom_category'] = 'required|min_length[3]|max_length[100]';
        } else {
            // Jika bukan "custom", pastikan kategori adalah integer yang valid
            $rules['category'] = 'required|integer';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', $this->validator->getErrors());
        }
        
        $imageFile = $this->request->getFile('image');
        $newName = $imageFile->getRandomName();
        $imageFile->move(ROOTPATH . 'public/uploads/lost_items', $newName);
        
        $lostItemModel = new LostItemModel();
        $notificationModel = new NotificationModel();
        
        $userId = session()->get('user_id');
        
        // Tentukan category_id berdasarkan pilihan user
        $customCategory = null;
        
        if ($categoryValue === 'custom') {
            // Cari ID kategori "Lainnya" dari database
            $categoryModel = new CategoryModel();
            $lainyaCategory = $categoryModel->where('name', 'Lainnya')->first();
            $categoryId = $lainyaCategory ? $lainyaCategory['id'] : null;
            $customCategory = $this->request->getPost('custom_category');
            
            // Jika tidak ada kategori "Lainnya" di database, buat error
            if (!$categoryId) {
                return redirect()->back()->withInput()->with('error', 'Kategori "Lainnya" tidak ditemukan dalam sistem.');
            }
        } else {
            $categoryId = (int)$categoryValue;
        }
        
        $data = [
            'user_id' => $userId,
            'category_id' => $categoryId,
            'custom_category' => $customCategory,
            'location_id' => $this->request->getPost('location_id'),
            'item_name' => $this->request->getPost('item_name'),
            'description' => $this->request->getPost('description'),
            'image' => $newName,
            'lost_date' => $this->request->getPost('lost_date'),
            'location_detail' => $this->request->getPost('location_detail'),
            'status' => 'pending'
        ];
        
        $lostItemModel->insert($data);
        $itemId = $lostItemModel->getInsertID();
        
        $adminUser = model('UserModel')->where('status', 'admin')->first();

        if ($adminUser) {
            $notificationModel->createNotification(
                $adminUser['id'],
                'Laporan Kehilangan Baru',
                'Laporan kehilangan baru telah dibuat dan menunggu verifikasi.',
                $itemId,
                'lost'
            );
        }
        
        $notificationModel->createNotification(
            $userId,
            'Laporan Kehilangan Terkirim',
            'Laporan kehilangan Anda telah terkirim dan sedang menunggu verifikasi admin.',
            $itemId,
            'lost'
        );
        
        return redirect()->to('user/laporan-saya')->with('success', 'Laporan kehilangan berhasil dibuat dan sedang menunggu verifikasi admin.');
    }

    public function submitTemuan()
    {
        helper(['form', 'url']);
        
        $rules = [
            'item_name' => 'required|min_length[3]|max_length[255]',
            'category' => 'required',
            'location_id' => 'required|integer',
            'lost_date' => 'required|valid_date',
            'description' => 'required|min_length[10]',
            'image' => 'uploaded[image]|is_image[image]|max_size[image,5120]'
        ];
        
        // Tambahkan validasi khusus untuk kategori
        $categoryValue = $this->request->getPost('category');
        
        // Jika kategori adalah "custom", maka custom_category harus diisi
        if ($categoryValue === 'custom') {
            $rules['custom_category'] = 'required|min_length[3]|max_length[100]';
        } else {
            // Jika bukan "custom", pastikan kategori adalah integer yang valid
            $rules['category'] = 'required|integer';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', $this->validator->getErrors());
        }
        
        $imageFile = $this->request->getFile('image');
        $newName = $imageFile->getRandomName();
        $imageFile->move(ROOTPATH . 'public/uploads/lost_items', $newName);
        
        $lostItemModel = new LostItemModel();
        $notificationModel = new NotificationModel();
        
        $userId = session()->get('user_id');
        
        // Tentukan category_id berdasarkan pilihan user
        $customCategory = null;
        
        if ($categoryValue === 'custom') {
            // Cari ID kategori "Lainnya" dari database
            $categoryModel = new CategoryModel();
            $lainyaCategory = $categoryModel->where('name', 'Lainnya')->first();
            $categoryId = $lainyaCategory ? $lainyaCategory['id'] : null;
            $customCategory = $this->request->getPost('custom_category');
            
            // Jika tidak ada kategori "Lainnya" di database, buat error
            if (!$categoryId) {
                return redirect()->back()->withInput()->with('error', 'Kategori "Lainnya" tidak ditemukan dalam sistem.');
            }
        } else {
            $categoryId = (int)$categoryValue;
        }
        
        $data = [
            'user_id' => $userId,
            'category_id' => $categoryId,
            'custom_category' => $customCategory,
            'location_id' => $this->request->getPost('location_id'),
            'item_name' => $this->request->getPost('item_name'),
            'description' => $this->request->getPost('description'),
            'image' => $newName,
            'lost_date' => $this->request->getPost('lost_date'),
            'location_detail' => $this->request->getPost('location_detail'),
            'status' => 'pending'
        ];
        
        $lostItemModel->insert($data);
        $itemId = $lostItemModel->getInsertID();
        
        $adminUser = model('UserModel')->where('status', 'admin')->first();

        if ($adminUser) {
            $notificationModel->createNotification(
                $adminUser['id'],
                'Laporan Temuan Baru',
                'Laporan Temuan baru telah dibuat dan menunggu verifikasi.',
                $itemId,
                'lost'
            );
        }
        
        $notificationModel->createNotification(
            $userId,
            'Laporan Temuan Terkirim',
            'Laporan Temuan Anda telah terkirim dan sedang menunggu verifikasi admin.',
            $itemId,
            'lost'
        );
        
        return redirect()->to('user/laporan-saya')->with('success', 'Laporan kehilangan berhasil dibuat dan sedang menunggu verifikasi admin.');
    }

    public function markAllNotificationsRead()
    {
        $notificationModel = new NotificationModel();
        $userId = session()->get('user_id');
        
        $notificationModel->markAllAsRead($userId);
        
        return redirect()->back();
    }

    public function markNotificationRead($id)
    {
        $notificationModel = new NotificationModel();
        $userId = session()->get('user_id');
        
        $notification = $notificationModel->where('id', $id)
                                        ->where('user_id', $userId)
                                        ->first();
        
        if (!$notification) {
            return redirect()->to('user/notifikasi')->with('error', 'Notifikasi tidak ditemukan');
        }
        
        $notificationModel->update($id, ['is_read' => 1]);
        
        return redirect()->back()->with('success', 'Notifikasi telah ditandai sebagai dibaca');
    }

    public function viewNotification($id)
    {
        $notificationModel = new NotificationModel();
        $notification = $notificationModel->find($id);
        
        if (!$notification) {
            return redirect()->to('user/notifikasi')->with('error', 'Notifikasi tidak ditemukan');
        }
        
        $notificationModel->markAsRead($id);
        
        if (isset($notification['related_item_id']) && isset($notification['related_item_type'])) {
            if ($notification['related_item_type'] == 'lost') {
                return redirect()->to('user/viewLostItem/'.$notification['related_item_id']);
            } elseif ($notification['related_item_type'] == 'found') {
                return redirect()->to('user/viewFoundItem/'.$notification['related_item_id']);
            }
        }
        
        $userId = session()->get('user_id');
        
        $data = [
            'notification_count' => $notificationModel->countUnreadNotifications($userId),
            'notifications' => $notificationModel->getUserNotifications($userId, 5),
            'notification' => $notification
        ];
        
        return view('user/view-notification', $data);
    }

    public function cancelLostReport($id)
    {
        $lostItemModel = new LostItemModel();
        $notificationModel = new NotificationModel();
        $userId = session()->get('user_id');
        
        $item = $lostItemModel->find($id);
        if (!$item || $item['user_id'] != $userId) {
            return redirect()->to('user/laporan-saya')->with('error', 'Akses ditolak atau item tidak ditemukan.');
        }
        
        $imagePath = ROOTPATH . 'public/uploads/lost_items/' . $item['image'];
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }
        
        $lostItemModel->delete($id);
        
        $notificationModel->createNotification(
            $userId,
            'Laporan Dihapus',
            'Laporan kehilangan Anda telah dihapus dari sistem.',
            null,
            'system'
        );
        
        return redirect()->to('user/laporan-saya')->with('success', 'Laporan kehilangan berhasil dihapus.');
    }

    public function cancelFoundReport($id)
    {
        $foundItemModel = new FoundItemModel();
        $notificationModel = new NotificationModel();
        $userId = session()->get('user_id');
        
        $item = $foundItemModel->find($id);
        if (!$item || $item['user_id'] != $userId) {
            return redirect()->to('user/laporan-saya')->with('error', 'Akses ditolak atau item tidak ditemukan.');
        }
        
        $imagePath = ROOTPATH . 'public/uploads/found_items/' . $item['image'];
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }
        
        $foundItemModel->delete($id);
        
        $notificationModel->createNotification(
            $userId,
            'Laporan Dihapus',
            'Laporan temuan Anda telah dihapus dari sistem.',
            null,
            'system'
        );
        
        return redirect()->to('user/laporan-saya')->with('success', 'Laporan temuan berhasil dihapus.');
    }

    public function markLostItemResolved($id)
    {
        $lostItemModel = new LostItemModel();
        $notificationModel = new NotificationModel();
        $userId = session()->get('user_id');
        
        $item = $lostItemModel->find($id);
        if (!$item || $item['user_id'] != $userId) {
            return redirect()->to('user/laporan-saya')->with('error', 'Akses ditolak atau item tidak ditemukan.');
        }
        
        if ($item['status'] != 'verified') {
            return redirect()->to('user/laporan-saya')->with('error', 'Hanya laporan yang terverifikasi yang dapat ditandai selesai.');
        }
        
        $lostItemModel->update($id, ['status' => 'returned']);
        
        $notificationModel->createNotification(
            $userId,
            'Barang Dikembalikan',
            'Laporan kehilangan Anda telah ditandai sebagai dikembalikan.',
            $id,
            'lost'
        );
        
        $adminUser = model('UserModel')->where('status', 'admin')->first();
        if ($adminUser) {
            $notificationModel->createNotification(
                $adminUser['id'],
                'Barang Dikembalikan',
                'Laporan kehilangan #' . $id . ' telah ditandai sebagai dikembalikan oleh pengguna.',
                $id,
                'lost'
            );
        }
        
        return redirect()->to('user/laporan-saya')->with('success', 'Laporan berhasil ditandai sebagai dikembalikan.');
    }

    public function markFoundItemResolved($id)
    {
        $foundItemModel = new FoundItemModel();
        $notificationModel = new NotificationModel();
        $userId = session()->get('user_id');
        
        $item = $foundItemModel->find($id);
        if (!$item || $item['user_id'] != $userId) {
            return redirect()->to('user/laporan-saya')->with('error', 'Akses ditolak atau item tidak ditemukan.');
        }
        
        if ($item['status'] != 'verified') {
            return redirect()->to('user/laporan-saya')->with('error', 'Hanya laporan yang terverifikasi yang dapat ditandai selesai.');
        }
        
        $foundItemModel->update($id, ['status' => 'returned']);
        
        $notificationModel->createNotification(
            $userId,
            'Barang Dikembalikan',
            'Laporan temuan Anda telah ditandai sebagai dikembalikan kepada pemilik.',
            $id,
            'found'
        );
        
        $adminUser = model('UserModel')->where('status', 'admin')->first();
        if ($adminUser) {
            $notificationModel->createNotification(
                $adminUser['id'],
                'Barang Dikembalikan',
                'Laporan temuan #' . $id . ' telah ditandai sebagai dikembalikan oleh pengguna.',
                $id,
                'found'
            );
        }
        
        return redirect()->to('user/laporan-saya')->with('success', 'Laporan berhasil ditandai sebagai dikembalikan.');
    }

    public function markResolved($type, $id)
    {
        if ($type === 'lost') {
            return $this->markLostItemResolved($id);
        } elseif ($type === 'found') {
            return $this->markFoundItemResolved($id);
        } else {
            return redirect()->to('user/laporan-saya')->with('error', 'Tipe laporan tidak valid.');
        }
    }

    public function messages($conversationId = null)
    {
        helper('time');
        
        $notificationModel = new NotificationModel();
        $messageModel = new \App\Models\MessageModel();
        $conversationModel = new \App\Models\ConversationModel();
        
        $userId = session()->get('user_id');
        
        $conversations = $conversationModel->getUserConversations($userId);
        
        $data = [
            'notification_count' => $notificationModel->countUnreadNotifications($userId),
            'notifications' => $notificationModel->getUserNotifications($userId, 5),
            'unread_messages' => $messageModel->countUnreadMessages($userId),
            'conversations' => $conversations
        ];
        
        if ($conversationId) {
            $currentConversation = $conversationModel->getConversationDetails($conversationId, $userId);
            
            if ($currentConversation) {
                $messages = $messageModel->getConversationMessages($conversationId);
                $data['current_conversation'] = $currentConversation;
                $data['messages'] = $messages;
                
                $messageModel->markConversationAsRead($conversationId, $userId);
            }
        }
        
        return view('user/messages/index', $data);
    }
}