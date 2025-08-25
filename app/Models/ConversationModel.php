<?php

namespace App\Models;

use CodeIgniter\Model;

class ConversationModel extends Model
{
    protected $table = 'conversations';
    protected $primaryKey = 'id';
    protected $allowedFields = ['subject', 'user1_id', 'user2_id', 'last_message_time', 'created_at', 'updated_at'];
    
    public function getUserConversations($userId)
    {
        $db = \Config\Database::connect();
        
        $builder = $db->table('conversations c');
        $builder->select('c.*, u1.fullname as user1_name, u2.fullname as user2_name, m.message as last_message, m.created_at as last_message_date, COUNT(CASE WHEN m.is_read = 0 AND m.recipient_id = ' . $userId . ' THEN 1 END) as unread_count');
        $builder->join('users u1', 'c.user1_id = u1.id');
        $builder->join('users u2', 'c.user2_id = u2.id');
        $builder->join('messages m', 'm.conversation_id = c.id', 'left');
        $builder->where('c.user1_id', $userId);
        $builder->orWhere('c.user2_id', $userId);
        $builder->groupBy('c.id');
        $builder->orderBy('c.last_message_time', 'DESC');
        
        return $builder->get()->getResultArray();
    }
    
    public function getConversationDetails($conversationId, $userId)
    {
        $db = \Config\Database::connect();
        
        $builder = $db->table('conversations c');
        $builder->select('c.*, u1.fullname as user1_name, u2.fullname as user2_name');
        $builder->join('users u1', 'c.user1_id = u1.id');
        $builder->join('users u2', 'c.user2_id = u2.id');
        $builder->where('c.id', $conversationId);
        $builder->groupStart();
        $builder->where('c.user1_id', $userId);
        $builder->orWhere('c.user2_id', $userId);
        $builder->groupEnd();
        
        return $builder->get()->getRowArray();
    }
    
    public function getExistingConversation($user1Id, $user2Id)
    {
        $db = \Config\Database::connect();
        
        $builder = $db->table('conversations');
        $builder->groupStart();
        $builder->where('user1_id', $user1Id);
        $builder->where('user2_id', $user2Id);
        $builder->groupEnd();
        $builder->orGroupStart();
        $builder->where('user1_id', $user2Id);
        $builder->where('user2_id', $user1Id);
        $builder->groupEnd();
        
        return $builder->get()->getRowArray();
    }
}