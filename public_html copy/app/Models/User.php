<?php
namespace App\Models;

class User extends Model
{
    protected $table = 'users';

    public function findByEmail($email)
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    public function create($data)
    {
        $data['password_hash'] = password_hash($data['password'], PASSWORD_DEFAULT);
        unset($data['password']);
        return $this->insert($data);
    }

    public function verifyPassword($email, $password)
    {
        $user = $this->findByEmail($email);
        if ($user && password_verify($password, $user['password_hash'])) {
            return $user;
        }
        return false;
    }
    // В app/Models/User.php добавить
public function updateRole($userId, $role, $branchId = null)
{
    $data = ['role' => $role];
    if ($branchId !== null) {
        $data['branch_id'] = $branchId;
    }
    return $this->update($userId, $data);
}
}