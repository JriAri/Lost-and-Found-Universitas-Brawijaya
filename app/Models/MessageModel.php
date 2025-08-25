<?php

namespace App\Models;

use CodeIgniter\Model;

class MessageModel extends Model
{
    protected $table = 'messages';
    protected $primaryKey = 'id';
    protected $allowedFields = ['conversation_id', 'sender_id', 'recipient_id', 'message', 'attachment_path', 'attachment_type', 'is_read', 'related_item_type', 'related_item_id', 'created_at', 'updated_at'];
    
    public function getConversationMessages($conversationId)
    {
        $db = \Config\Database::connect();
        
        $builder = $db->table('messages m');
        $builder->select('m.*, u.fullname as sender_name');
        $builder->join('users u', 'm.sender_id = u.id');
        $builder->where('m.conversation_id', $conversationId);
        $builder->orderBy('m.created_at', 'ASC');
        
        return $builder->get()->getResultArray();
    }
    
    public function markConversationAsRead($conversationId, $userId)
    {
        $db = \Config\Database::connect();
        
        $builder = $db->table('messages');
        $builder->where('conversation_id', $conversationId);
        $builder->where('recipient_id', $userId);
        $builder->where('is_read', 0);
        $builder->update(['is_read' => 1]);
        
        return true;
    }
    
    public function countUnreadMessages($userId)
    {
        return $this->where('recipient_id', $userId)
                    ->where('is_read', 0)
                    ->countAllResults();
    }
}