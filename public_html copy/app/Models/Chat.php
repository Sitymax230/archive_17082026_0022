<?php
namespace App\Models;

class Chat extends Model
{
    protected $table = 'chats';

    public function getNewMessages($orderId, $lastId)
    {
        $stmt = $this->db->prepare("SELECT c.*, u.name as sender_name 
                                    FROM chats c 
                                    LEFT JOIN users u ON c.user_id = u.id 
                                    WHERE c.order_id = ? AND c.id > ? 
                                    ORDER BY c.created_at ASC");
        $stmt->execute([$orderId, $lastId]);
        return $stmt->fetchAll();
    }

    public function markAsRead($orderId, $userId)
    {
        $stmt = $this->db->prepare("UPDATE chats SET is_read = 1 
                                    WHERE order_id = ? AND user_id != ?");
        $stmt->execute([$orderId, $userId]);
    }

    public function getByOrder($orderId)
    {
        $stmt = $this->db->prepare("SELECT c.*, u.name as sender_name 
                                    FROM chats c 
                                    LEFT JOIN users u ON c.user_id = u.id 
                                    WHERE c.order_id = ? 
                                    ORDER BY c.created_at ASC");
        $stmt->execute([$orderId]);
        return $stmt->fetchAll();
    }
}