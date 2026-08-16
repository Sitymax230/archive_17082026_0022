<?php
// app/Helpers/UploadHelper.php
namespace App\Helpers;

class UploadHelper
{
    private $uploadDir;

    public function __construct()
    {
        $this->uploadDir = __DIR__ . '/../../public/assets/uploads/';
    }

    public function uploadCarPhoto($file, $userId)
    {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        if (!in_array($file['type'], $allowedTypes)) {
            return false;
        }
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = 'car_' . $userId . '_' . time() . '.' . $ext;
        $target = $this->uploadDir . 'cars/' . $filename;
        if (move_uploaded_file($file['tmp_name'], $target)) {
            return 'assets/uploads/cars/' . $filename;
        }
        return false;
    }
}