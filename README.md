# PHP PDO Master Boilerplate

Boilerplate (cetakan siap pakai) koneksi database MySQL menggunakan PHP Data Objects (PDO) yang dirancang khusus untuk lingkungan **Production**. Menggunakan pola desain **Singleton Pattern** untuk memastikan efisiensi memori tingkat tinggi dan mencegah kebocoran koneksi (connection leaks).

## Fitur Unggulan

- **Singleton Architecture**: Hanya membuka 1 jalur koneksi MySQL per *request* pengguna.
- **Strict Exception Handling**: Pesan error disembunyikan dari pengguna dan dicatat ke log server secara diam-diam (mencegah eksploitasi informasi oleh peretas).
- **Anti SQL Injection**: Menggunakan *Prepared Statements* murni dengan menonaktifkan simulasi kueri (`PDO::ATTR_EMULATE_PREPARES => false`).
- **Persistent Connection**: Siap menahan gempuran ribuan *request* tanpa harus membuka dan menutup sesi TCP berulang kali.
- **Array Assosiatif**: Data ditarik dalam format array murni (`PDO::FETCH_ASSOC`) sehingga sangat ringan dan mudah diolah.

## Cara Penggunaan

Cukup sertakan berkas `Database.php` ke dalam logika proyek utama Anda.

```php
require_once 'Database.php';

try {
    // Meminta koneksi (Singleton menjamin hanya 1 instansi PDO yang aktif)
    $db = Database::getInstance()->getConnection();
    
    // Menjalankan kueri aman dengan parameter
    $stmt = $db->prepare("SELECT id, nama, email FROM pengguna WHERE status = :status");
    $stmt->execute([':status' => 'aktif']);
    
    // Menarik seluruh data
    $pengguna = $stmt->fetchAll();
    
    foreach ($pengguna as $row) {
        echo $row['nama'] . " - " . $row['email'] . "<br>";
    }
} catch (PDOException $e) {
    echo "Terjadi masalah sistem. Mohon ulangi kembali nanti.";
}
```

## Konfigurasi Kredensial

Buka file `Database.php` dan sesuaikan blok konfigurasi berikut dengan kredensial server Anda:

```php
$host    = '127.0.0.1';
$db      = 'nama_database_anda';
$user    = 'root';
$pass    = 'password_super_rahasia';
```

Disarankan pada aplikasi modern untuk memindahkan kredensial ini ke dalam file `.env`.

---
*Dibuat oleh Rusmawan Abdullah Sani. Bebas disalin, dimodifikasi, dan digunakan untuk keperluan komersial maupun pembelajaran.*
