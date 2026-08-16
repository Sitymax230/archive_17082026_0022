<?php
namespace App\Models;

class Review extends Model
{
    protected $table = 'reviews';

    public function getByUser($userId)
    {
        $stmt = $this->db->prepare("SELECT r.*, s.name as service_name FROM reviews r 
                                    JOIN services s ON r.service_id = s.id 
                                    WHERE r.user_id = ? ORDER BY r.created_at DESC");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function getByMaster($masterId)
    {
        $stmt = $this->db->prepare("SELECT r.*, u.name as client_name FROM reviews r 
                                    JOIN users u ON r.user_id = u.id 
                                    WHERE r.master_id = ? AND r.status = 'approved' 
                                    ORDER BY r.created_at DESC");
        $stmt->execute([$masterId]);
        return $stmt->fetchAll();
    }
    // В app/Models/Review.php добавить:
public function getAverageRating($target, $id)
{
    $field = ($target === 'master') ? 'master_id' : 'branch_id';
    $stmt = $this->db->prepare("SELECT AVG(rating) as avg_rating FROM reviews 
                                WHERE $field = ? AND status = 'approved'");
    $stmt->execute([$id]);
    return $stmt->fetchColumn() ?: 0;
}
}