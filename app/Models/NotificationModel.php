<?php

namespace App\Models;

use CodeIgniter\Model;

class NotificationModel extends Model
{
    protected $table      = 'notifications';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    
    protected $allowedFields = [
        'user_id', 'title', 'message', 'is_read', 
        'related_item_id', 'related_item_type'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = '';

    public function getUserNotifications($userId, $limit = null, $unreadOnly = false)
    {
        $builder = $this->where('user_id', $userId)
                        ->orderBy('created_at', 'DESC');
        
        if ($unreadOnly) {
            $builder->where('is_read', 0);
        }
        
        if ($limit !== null) {
            $builder->limit($limit);
        }
        
        return $builder->findAll();
    }

    public function countUnreadNotifications($userId)
    {
        return $this->where('user_id', $userId)
                    ->where('is_read', 0)
                    ->countAllResults();
    }

    public function markAsRead($id)
    {
        return $this->update($id, ['is_read' => 1]);
    }

    public function markAllAsRead($userId)
    {
        return $this->where('user_id', $userId)
                    ->set(['is_read' => 1])
                    ->update();
    }

    public function createNotification($userId, $title, $message, $itemId = null, $itemType = null)
    {
        $data = [
            'user_id' => $userId,
            'title' => $title,
            'message' => $message,
            'is_read' => 0
        ];
        
        if ($itemId !== null) {
            $data['related_item_id'] = $itemId;
        }
        
        if ($itemType !== null) {
            $data['related_item_type'] = $itemType;
        }
        
        return $this->insert($data);
    }
}