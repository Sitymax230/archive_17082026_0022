<?php
namespace App\Helpers;

class ImageGenerator
{
    public function generateShareImage($photoPath, $text, $logoPath)
    {
        if (!file_exists($photoPath)) {
            return null;
        }

        // Определяем тип изображения
        $info = getimagesize($photoPath);
        $mime = $info['mime'];
        switch ($mime) {
            case 'image/jpeg':
                $image = imagecreatefromjpeg($photoPath);
                break;
            case 'image/png':
                $image = imagecreatefrompng($photoPath);
                break;
            case 'image/gif':
                $image = imagecreatefromgif($photoPath);
                break;
            default:
                return null;
        }

        $width = imagesx($image);
        $height = imagesy($image);

        // Добавляем полупрозрачный фон для текста (внизу)
        $overlay = imagecreatetruecolor($width, 80);
        $black = imagecolorallocate($overlay, 0, 0, 0);
        imagefilledrectangle($overlay, 0, 0, $width, 80, $black);
        imagecopymerge($image, $overlay, 0, $height - 80, 0, 0, $width, 80, 60);

        // Текст
        $fontPath = __DIR__ . '/../../public/assets/fonts/arial.ttf';
        if (!file_exists($fontPath)) {
            // fallback
            $fontPath = 5; // встроенный шрифт
        }
        $white = imagecolorallocate($image, 255, 255, 255);
        imagettftext($image, 20, 0, 20, $height - 30, $white, $fontPath, $text);

        // Логотип (в правом нижнем углу)
        if (file_exists($logoPath)) {
            $logo = imagecreatefrompng($logoPath);
            if ($logo) {
                $logoWidth = imagesx($logo);
                $logoHeight = imagesy($logo);
                // Масштабируем до 120px ширины
                $scale = 120 / $logoWidth;
                $newWidth = 120;
                $newHeight = $logoHeight * $scale;
                $logoResized = imagecreatetruecolor($newWidth, $newHeight);
                imagecopyresampled($logoResized, $logo, 0, 0, 0, 0, $newWidth, $newHeight, $logoWidth, $logoHeight);
                imagecopy($image, $logoResized, $width - $newWidth - 20, $height - $newHeight - 10, 0, 0, $newWidth, $newHeight);
                imagedestroy($logo);
                imagedestroy($logoResized);
            }
        }

        // Сохраняем
        $tempDir = __DIR__ . '/../../public/assets/uploads/temp/';
        if (!is_dir($tempDir)) mkdir($tempDir, 0777, true);
        $filename = 'share_' . uniqid() . '.jpg';
        $savePath = $tempDir . $filename;
        imagejpeg($image, $savePath, 90);
        imagedestroy($image);

        return 'assets/uploads/temp/' . $filename;
    }
}