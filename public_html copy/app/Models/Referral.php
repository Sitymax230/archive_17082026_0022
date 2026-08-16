<?php
namespace App\Models;

class Referral extends Model
{
    protected $table = 'referrals';

    public function getByReferrer($userId)
    {
        $stmt = $this->db->prepare("SELECT r.*, u.name as referee_name 
                                    FROM referrals r 
                                    JOIN users u ON r.referee_id = u.id 
                                    WHERE r.referrer_id = ?");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function create($referrerId, $refereeId)
    {
        return $this->insert([
            'referrer_id' => $referrerId,
            'referee_id' => $refereeId,
            'status' => 'pending'
        ]);
    }

    public function markConverted($refereeId)
    {
        $stmt = $this->db->prepare("UPDATE referrals SET status = 'converted' WHERE referee_id = ?");
        return $stmt->execute([$refereeId]);
    }
}