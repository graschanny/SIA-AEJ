<?php
class Controller {
    public function view($view, $data = []) {
        $file_path = '../app/views/' . $view . '.php';
        
        // Cek dulu apakah filenya beneran ada atau salah ketik
        if (file_exists($file_path)) {
            require_once $file_path;
        } else {
            // Jika file tidak ditemukan, munculkan pesan error yang jelas
            die("<b>Error Jalur File:</b> File view tidak ditemukan di jalur: <code style='color:red;'>" . realpath('../app/views/') . '/' . $view . '.php</code>. Periksa kembali nama folder atau huruf kapitalnya!');
        }
    }

    public function model($model) {
        require_once '../app/models/' . $model . '.php';
        return new $model;
    }

    public function requireAuth($allowedRoles = []) {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASEURL . '/login');
            exit;
        }

        if (!empty($allowedRoles) && !in_array($_SESSION['role'], $allowedRoles)) {
            // Bisa diarahkan ke error 403 atau dashboard
            header('Location: ' . BASEURL . '/dashboard');
            exit;
        }
    }
}