<?php
namespace App\Models;

class ShopOrder extends Model
{
    protected $table = 'shop_orders';

    public function getByUser($userId)
    {
        $stmt = $this->db->prepare("SELECT * FROM shop_orders WHERE user_id = ? ORDER BY created_at DESC");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function getWithItems($orderId)
    {
        $stmt = $this->db->prepare("SELECT so.*, 
                                    (SELECT COUNT(*) FROM shop_order_items WHERE shop_order_id = so.id) as items_count
                                    FROM shop_orders so WHERE so.id = ?");
        $stmt->execute([$orderId]);
        return $stmt->fetch();
    }

    public function getItems($orderId)
    {
        $stmt = $this->db->prepare("SELECT soi.*, p.name, p.photo 
                                    FROM shop_order_items soi 
                                    JOIN products p ON soi.product_id = p.id 
                                    WHERE soi.shop_order_id = ?");
        $stmt->execute([$orderId]);
        return $stmt->fetchAll();
    }
}