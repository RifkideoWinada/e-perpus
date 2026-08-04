<?php

/**
 * Class App (Router / Front Controller)
 * Bertugas mengelola URL yang masuk (Routing) dan memanggil Controller serta Method yang sesuai,
 * beserta dengan parameter yang dikirimkan melalui URL.
 * 
 * Format URL: http://domain.com/controller/method/param1/param2
 */
class App
{
    // Properti default jika URL kosong
    protected $controller = 'Auth'; // Default mengarah ke login (Auth)
    protected $method = 'index';    // Default method adalah index
    protected array $params = [];          // Default parameter kosong

    public function __construct()
    {
        // 1. Parsing URL menjadi array
        $url = $this->parseURL();

        // 2. Setup Controller
        // Cek apakah ada nama controller pada URL index ke-0
        if (isset($url[0])) {
            // Ubah huruf pertama menjadi kapital untuk penamaan Class Controller (misal: buku -> Buku)
            $controllerName = ucfirst($url[0]);
            
            // Cek apakah file controller tersebut ada di dalam folder controllers
            if (file_exists(APP_PATH . '/controllers/' . $controllerName . '.php')) {
                $this->controller = $controllerName;
                unset($url[0]); // Hapus index ke-0 setelah diproses
            }
        }

        // Memanggil file controller yang terpilih
        require_once APP_PATH . '/controllers/' . $this->controller . '.php';
        
        // Instansiasi class controller tersebut
        $this->controller = new $this->controller;

        // 3. Setup Method
        // Cek apakah ada nama method pada URL index ke-1
        if (isset($url[1])) {
            // Cek apakah method tersebut ada di dalam class controller yang sudah diinstansiasi
            if (method_exists($this->controller, $url[1])) {
                $this->method = $url[1];
                unset($url[1]); // Hapus index ke-1 setelah diproses
            }
        }

        // 4. Setup Parameter
        // Jika masih ada sisa elemen di array $url, maka itu adalah parameter
        if (!empty($url)) {
            // Ambil sisa nilainya dan reindex array
            $this->params = array_values($url);
        }

        // 5. Jalankan Controller, Method, dan kirimkan parameter (jika ada)
        call_user_func_array([$this->controller, $this->method], $this->params);
    }

    /**
     * Memecah URL menjadi array
     *
     * @return array|null
     */
    public function parseURL(): ?array
    {
        if (isset($_GET['url'])) {
            // Hilangkan tanda '/' di akhir URL
            $url = rtrim($_GET['url'], '/');
            // Bersihkan URL dari karakter-karakter aneh yang tidak valid (Sanitasi)
            $url = filter_var($url, FILTER_SANITIZE_URL);
            // Pecah URL berdasarkan tanda '/' menjadi bentuk array
            $url = explode('/', $url);
            
            return $url;
        }
        
        return [];
    }
}