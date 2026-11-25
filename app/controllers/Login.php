<?php

class Login extends Controller
{

    public function index()
    {
        // Jika sudah login, lempar ke dashboard
        if (isset($_SESSION['user_id'])) {
            header('Location: ' . BASEURL . '/dashboard');
            exit;
        }

        $data['judul'] = 'Login - SIA Aditya Elektronik';

        $this->view('login/index', $data);
    }

    public function authenticate()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = $_POST['username'];
            $password = $_POST['password'];

            $user = $this->model('User_model')->getUserByUsername($username);

            if ($user) {
                // Verifikasi password
                if (password_verify($password, $user['password'])) {
                    // Set session
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['role'] = $user['role'];

                    header('Location: ' . BASEURL . '/dashboard');
                    exit;
                } else {
                    // Password salah
                    echo "<script>alert('Password salah!'); window.location.href='" . BASEURL . "/login';</script>";
                    exit;
                }
            } else {
                // Username tidak ditemukan
                echo "<script>alert('Username tidak ditemukan!'); window.location.href='" . BASEURL . "/login';</script>";
                exit;
            }
        }
    }

    public function logout()
    {
        session_unset();
        session_destroy();
        header('Location: ' . BASEURL . '/login');
        exit;
    }
}
