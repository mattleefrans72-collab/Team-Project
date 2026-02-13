<?php
namespace App\Core;

use Exception;

class Upload {
    public string $uploadDir;
    public array $allowed = ['jpg', 'jpeg', 'png', 'gif'];

    public function __construct($uploadDir) {
        $this->uploadDir = rtrim($uploadDir, '/') . '/';
    }

    public function upload(array $file) {
        if (empty($file['name'])) {
            return null;
        }

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, $this->allowed)) {
            throw new Exception('Invalid image type');
        }

        $fileName = 'user_' . $_SESSION['user']['id'] . '.' . $ext; 

        if (file_exists($this->uploadDir . $fileName)) {
            unlink($this->uploadDir . $fileName);
        }

        if (!move_uploaded_file($file['tmp_name'], $this->uploadDir . $fileName)) {
            throw new Exception('Upload failed');
        }

        return $fileName;
    }
    public function unlink($fileName) {
        if (file_exists($this->uploadDir . $fileName)) {
            unlink($this->uploadDir . $fileName);
        }
    }
}
