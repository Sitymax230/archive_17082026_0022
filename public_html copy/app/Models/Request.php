<?php
namespace App\Models;

class Request extends Model
{
    protected $table = 'requests';

    public function getDetailed($id)
    {
        $sql = "SELECT r.*, 
                       u.name as client_name, u.email, u.phone,
                       s.name as service_name, s.price_from,
                       b.name as branch_name, b.address,
                       m.id as master_id, m.user_id as master_user_id,
                       c.brand, c.model, c.plate, c.mileage
                FROM requests r
                JOIN users u ON r.user_id = u.id
                JOIN services s ON r.service_id = s.id
                JOIN branches b ON r.branch_id = b.id
                LEFT JOIN masters m ON r.master_id = m.id
                JOIN cars c ON r.car_id = c.id
                WHERE r.id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getByUser($userId, $status = null)
    {
        $sql = "SELECT r.*, s.name as service_name, b.name as branch_name 
                FROM requests r
                JOIN services s ON r.service_id = s.id
                JOIN branches b ON r.branch_id = b.id
                WHERE r.user_id = ?";
        $params = [$userId];
        if ($status) {
            $sql .= " AND r.status = ?";
            $params[] = $status;
        }
        $sql .= " ORDER BY r.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getPendingForBranch($branchId)
    {
        $stmt = $this->db->prepare("SELECT r.*, u.name as client_name, s.name as service_name 
                                    FROM requests r
                                    JOIN users u ON r.user_id = u.id
                                    JOIN services s ON r.service_id = s.id
                                    WHERE r.branch_id = ? AND r.status = 'new'
                                    ORDER BY r.created_at ASC");
        $stmt->execute([$branchId]);
        return $stmt->fetchAll();
    }

    public function updateStatus($id, $status, $masterId = null)
    {
        $data = ['status' => $status];
        if ($masterId) {
            $data['master_id'] = $masterId;
        }
        return $this->update($id, $data);
    }
}