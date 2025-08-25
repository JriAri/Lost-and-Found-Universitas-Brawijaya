<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\ConversationModel;
use App\Models\MessageModel;
use App\Models\NotificationModel;
use App\Models\LostItemModel;
use App\Models\FoundItemModel;

class Message extends BaseController
{
    public function index()
    {
        $conversationModel = new ConversationModel();
        $notificationModel = new NotificationModel();
        
        $userId = session()->get('user_id');
        
        $conversations = $conversationModel->getUserConversations($userId);
        
        $data = [
            'notification_count' => $notificationModel->countUnreadNotifications($userId),
            'notifications' => $notificationModel->getUserNotifications($userId, 5),
            'conversations' => $conversations
        ];
        
        return view('user/messages/index', $data);
    }
    
    public function view($conversationId = null)
    {
        if (!$conversationId) {
            return redirect()->to('user/messages')->with('error', 'Percakapan tidak ditemukan');
        }
        
        $conversationModel = new ConversationModel();
        $messageModel = new MessageModel();
        $notificationModel = new NotificationModel();
        $userModel = new UserModel();
        
        $userId = session()->get('user_id');
        
        $conversation = $conversationModel->getConversationDetails($conversationId, $userId);
        
        if (!$conversation) {
            return redirect()->to('user/messages')->with('error', 'Percakapan tidak ditemukan');
        }
        
        $messageModel->markConversationAsRead($conversationId, $userId);
        
        $messages = $messageModel->getConversationMessages($conversationId);
        
        $otherUserId = ($conversation['user1_id'] == $userId) ? $conversation['user2_id'] : $conversation['user1_id'];
        $otherUser = $userModel->find($otherUserId);

        $otherUser['name'] = $otherUser['fullname'] ?? $otherUser['username'] ?? 'Unknown User';
        
        $data = [
            'notification_count' => $notificationModel->countUnreadNotifications($userId),
            'notifications' => $notificationModel->getUserNotifications($userId, 5),
            'conversation' => $conversation,
            'messages' => $messages,
            'other_user' => $otherUser
        ];
        
        return view('user/messages/view', $data);
    }
    
    public function create($recipientId = null, $itemType = null, $itemId = null)
    {
        helper('form');
        
        $notificationModel = new NotificationModel();
        $userModel = new UserModel();
        $conversationModel = new ConversationModel();
        $lostItemModel = new LostItemModel();
        $foundItemModel = new FoundItemModel();
        
        $userId = session()->get('user_id');
        
        $recipient = $userModel->find($recipientId);
        if (!$recipient) {
            return redirect()->to('user/messages')->with('error', 'Pengguna tidak ditemukan');
        }
        
        $existingConversation = $conversationModel->getExistingConversation($userId, $recipientId);
        
        if ($existingConversation) {
            return redirect()->to('user/messages/view/' . $existingConversation['id'])->with('info', 'Percakapan sudah ada');
        }
        
        $subject = $this->request->getGet('subject') ?? 'Pesan Baru';
        
        if ($itemType && $itemId) {
            if ($itemType == 'lost') {
                $item = $lostItemModel->find($itemId);
                if ($item) {
                    $subject = 'Mengenai barang hilang: ' . $item['item_name'];
                }
            } elseif ($itemType == 'found') {
                $item = $foundItemModel->find($itemId);
                if ($item) {
                    $subject = 'Mengenai barang temuan: ' . $item['item_name'];
                }
            }
        }

        $recipient['name'] = $recipient['fullname'];
        
        $data = [
            'notification_count' => $notificationModel->countUnreadNotifications($userId),
            'notifications' => $notificationModel->getUserNotifications($userId, 5),
            'recipient' => $recipient,
            'subject' => $subject,
            'item_type' => $itemType,
            'item_id' => $itemId
        ];
        
        return view('user/messages/create', $data);
    }
    
    public function send()
    {
        helper('form');
        
        $conversationModel = new ConversationModel();
        $messageModel = new MessageModel();
        $notificationModel = new NotificationModel();
        
        $userId = session()->get('user_id');
        $recipientId = $this->request->getPost('recipient_id');
        $subject = $this->request->getPost('subject');
        $message = $this->request->getPost('message');
        $itemType = $this->request->getPost('item_type');
        $itemId = $this->request->getPost('item_id');
        
        $rules = [
            'recipient_id' => 'required|integer',
            'subject' => 'required|min_length[3]|max_length[255]',
            'message' => 'required|min_length[1]'
        ];
        
        $attachment_path = null;
        $attachment_type = null;

        $uploadPath = FCPATH . 'uploads/messages/';
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }

        $file = $this->request->getFile('attachment');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
            if (in_array($file->getMimeType(), $allowedTypes)) {
                $newName = $file->getRandomName();
                $file->move(FCPATH . 'uploads/messages/', $newName);
                $attachment_path = 'uploads/messages/' . $newName;
                $attachment_type = 'image';
            }
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', $this->validator->getErrors());
        }
        
        $conversationId = $conversationModel->getExistingConversation($userId, $recipientId);
        
        if (!$conversationId) {
            $conversationData = [
                'subject' => $subject,
                'user1_id' => $userId,
                'user2_id' => $recipientId,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
                'last_message_time' => date('Y-m-d H:i:s')
            ];
            
            $conversationModel->insert($conversationData);
            $conversationId = $conversationModel->getInsertID();
        } else {
            $conversationId = $conversationId['id'];
            $conversationModel->update($conversationId, [
                'last_message_time' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]);
        }
        
        $messageData = [
            'conversation_id' => $conversationId,
            'sender_id' => $userId,
            'recipient_id' => $recipientId,
            'message' => $message,
            'attachment_path' => $attachment_path,
            'attachment_type' => $attachment_type,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
            'is_read' => 0
        ];
        
        if ($itemType && $itemId) {
            $messageData['related_item_type'] = $itemType;
            $messageData['related_item_id'] = $itemId;
        }
        
        $messageModel->insert($messageData);
        
        $notificationModel->createNotification(
            $recipientId,
            'Pesan Baru',
            'Anda menerima pesan baru dari ' . session()->get('user_name'),
            $conversationId,
            'message'
        );
        
        return redirect()->to('user/messages/view/' . $conversationId)->with('success', 'Pesan berhasil dikirim');
    }
    
    public function reply()
    {
        helper('form');
        
        $conversationModel = new ConversationModel();
        $messageModel = new MessageModel();
        $notificationModel = new NotificationModel();
        
        $userId = session()->get('user_id');
        $conversationId = $this->request->getPost('conversation_id');
        $recipientId = $this->request->getPost('recipient_id');
        $message = $this->request->getPost('message');
        
        $rules = [
            'conversation_id' => 'required|integer',
            'recipient_id' => 'required|integer',
            'message' => 'required|min_length[1]'
        ];
        
        $attachment_path = null;
        $attachment_type = null;

        $uploadPath = FCPATH . 'uploads/messages/';
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }
        
        $file = $this->request->getFile('attachment');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
            if (in_array($file->getMimeType(), $allowedTypes)) {
                $newName = $file->getRandomName();
                $file->move(FCPATH . 'uploads/messages/', $newName);
                $attachment_path = 'uploads/messages/' . $newName;
                $attachment_type = 'image';
            }
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', $this->validator->getErrors());
        }
        
        $conversation = $conversationModel->getConversationDetails($conversationId, $userId);
        
        if (!$conversation) {
            return redirect()->to('user/messages')->with('error', 'Percakapan tidak ditemukan');
        }
        
        $conversationModel->update($conversationId, [
            'last_message_time' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);
        
        $messageData = [
            'conversation_id' => $conversationId,
            'sender_id' => $userId,
            'recipient_id' => $recipientId,
            'message' => $message,
            'attachment_path' => $attachment_path,
            'attachment_type' => $attachment_type,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
            'is_read' => 0
        ];
        
        $messageModel->insert($messageData);
        
        $notificationModel->createNotification(
            $recipientId,
            'Pesan Baru',
            'Anda menerima pesan baru dari ' . session()->get('user_name'),
            $conversationId,
            'message'
        );
        
        return redirect()->to('user/messages/view/' . $conversationId)->with('success', 'Pesan berhasil dikirim');
    }
    
    public function markAsRead($messageId)
    {
        $messageModel = new MessageModel();
        $userId = session()->get('user_id');
        
        $message = $messageModel->find($messageId);
        
        if ($message && $message['recipient_id'] == $userId) {
            $messageModel->update($messageId, ['is_read' => 1]);
        }
        
        return $this->response->setJSON(['success' => true]);
    }
}