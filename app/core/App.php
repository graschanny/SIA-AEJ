<?php
class App {
    protected $controller = 'Dashboard'; // Controller default (halaman awal)
    protected $method = 'index';         // Method default
    protected $params = [];              // Parameter tambahan di URL

    public function __construct() {
        $url = $this->parseURL();

        // 1. Cek apakah ada file Controller yang sesuai dengan URL
        if(isset($url[0]) && file_exists('../app/controllers/' . ucfirst($url[0]) . '.php')) {
            $this->controller = ucfirst($url[0]);
            unset($url[0]);
        }

        // Panggil file controllernya lalu instansiasi
        require_once '../app/controllers/' . $this->controller . '.php';
        $this->controller = new $this->controller;

        // 2. Cek apakah ada method (fungsi) di dalam Controller tersebut
        if(isset($url[1])) {
            if(method_exists($this->controller, $url[1])) {
                $this->method = $url[1];
                unset($url[1]);
            }
        }

        // 3. Ambil sisa URL sebagai parameter (jika ada, misalnya public/barang/edit/1)
        if(!empty($url)) {
            $this->params = array_values($url);
        }

        // Jalankan Controller, Method, dan kirim parameter jika ada
        call_user_func_array([$this->controller, $this->method], $this->params);
    }

    public function parseURL() {
        if(isset($_GET['url'])) {
            // Bersihkan URL dari karakter aneh
            $url = rtrim($_GET['url'], '/');
            $url = filter_var($url, FILTER_SANITIZE_URL);
            $url = explode('/', $url);
            return $url;
        }
    }
}