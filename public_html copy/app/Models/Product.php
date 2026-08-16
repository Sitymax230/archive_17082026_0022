<?php
namespace App\Models;

class Product extends Model
{
    protected $table = 'products';

    public function getByBranch($branchId)
    {
        $stmt = $this->db->prepare("SELECT * FROM products WHERE branch_id = ? AND is_active = 1");
        $stmt->execute([$branchId]);
        return $stmt->fetchAll();
    }
}