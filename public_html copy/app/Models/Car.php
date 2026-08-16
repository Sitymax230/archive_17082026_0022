<?php
namespace App\Models;

class Car extends Model
{
    protected $table = 'cars';

    public function getByUser($userId)
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE user_id = ? ORDER BY id DESC");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function getDefaultPhoto()
    {
        return $GLOBALS['config']['site']['url'] . 'assets/images/default-car.png';
    }
}