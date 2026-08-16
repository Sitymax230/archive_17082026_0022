<?php
namespace App\Models;

class Bonus extends Model
{
    protected $table = 'bonuses';

    public function getBalance($userId)
    {
        $stmt = $this->db->prepare("SELECT SUM(amount) as balance FROM bonuses WHERE user_id = ?");
        $stmt->execute([$userId]);
        $result = $stmt->fetch();
        return $result['balance'] ?? 0;
    }

    public function getHistory($userId)
    {
        $stmt = $this->db->prepare("SELECT * FROM bonuses WHERE user_id = ? ORDER BY created_at DESC");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function addBonus($userId, $amount, $description)
    {
        return $this->insert([
            'user_id' => $userId,
            'amount' => $amount,
            'type' => 'accrual',
            'description' => $description
        ]);
    }
}