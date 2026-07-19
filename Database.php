<?php
/**
 * PHP PDO Master Boilerplate (Production Ready)
 * Menggunakan Arsitektur Kelas Singleton
 * 
 * @author Rusmawan Abdullah Sani
 * @link   https://github.com/admininfokoding/php-pdo-master-boilerplate
 */
class Database {
    // Properti penyimpan memori instansi koneksi tunggal
    private static $instance = null;
    
    // Properti wadah antarmuka PDO yang sesungguhnya
    private $pdo;

    // Konstruktor dilarang (private) untuk mencegah pemanggilan "new Database()" dari luar kelas!
    private function __construct() {
        $host    = '127.0.0.1';
        $db      = 'nama_database_anda';
        $user    = 'root';
        $pass    = 'password_super_rahasia';
        $port    = '3306';
        $charset = 'utf8mb4';

        // Merangkai DSN (Data Source Name)
        $dsn = "mysql:host=$host;port=$port;dbname=$db;charset=$charset";
        
        // Parameter Keamanan & Ketangguhan Standar Master
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Menyalakan interupsi peringatan bahaya (Exception)
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Menarik data dalam format Array Kolom (mudah dibaca)
            PDO::ATTR_EMULATE_PREPARES   => false,                  // Menolak kueri pura-pura (Memblokir total SQL Injection tingkat atas)
            PDO::ATTR_PERSISTENT         => true,                   // Memperbolehkan sesi koneksi berkelanjutan untuk server lalu-lintas padat
        ];

        try {
            // Memicu koneksi pertama
            $this->pdo = new PDO($dsn, $user, $pass, $options);
        } catch (\PDOException $e) {
            // Pada level Production (server nyata yang dipakai pelanggan), error dilarang tampil di layar!
            // Error wajib dikirim diam-diam ke log server agar peretas tak bisa melihatnya.
            error_log("GAGAL KONEK DB: " . $e->getMessage());
            
            // Melempar pesan error sederhana untuk konsumsi mata pengguna
            throw new \PDOException("Terjadi masalah sistem saat menghubungi brankas data. Mohon kembali nanti.", (int)$e->getCode());
        }
    }

    /**
     * Memanggil Fungsi Pintu Akses Instansi Tunggal (Singleton)
     */
    public static function getInstance() {
        // Jika antarmuka belum pernah dibuat di memori, buat sekarang (Lazy Loading)
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Mengembalikan objek PDO bersih yang sudah terhubung siap pakai
     */
    public function getConnection() {
        return $this->pdo;
    }
}
