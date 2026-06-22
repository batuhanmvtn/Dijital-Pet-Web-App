<?php
// ============================================================
//  index.php — BunnyPet Giriş İşlemi
//  Veritabanı: MAMP / phpMyAdmin → localhost:3306
//  DB: bunnypet | Tablo: kullanicilar
// ============================================================

session_start();

// Zaten giriş yapılmışsa bunny sayfasına yönlendir
if (isset($_SESSION['user_id'])) {
    header('Location: bunny.php');
    exit;
}

// ---- DB Bağlantısı ----
// PLACEHOLDER: MAMP'ta veritabanı oluşturduktan sonra
// aşağıdaki bilgileri kendi ayarlarınıza göre düzenleyin.
define('DB_HOST', '127.0.0.1');
define('DB_PORT', '8889');      // MAMP varsayılan portu (veya 8889)
define('DB_NAME', 'bunnypet');
define('DB_USER', 'root');
define('DB_PASS', 'root');      // MAMP varsayılan şifresi

function getDB() {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT
             . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        } catch (PDOException $e) {
            die('<pre style="font:12px monospace;padding:20px">
[BunnyPet] Veritabanı bağlantısı kurulamadı.
Hata: ' . htmlspecialchars($e->getMessage()) . '

MAMP çalışıyor mu? DB adı "bunnypet" oluşturuldu mu?
Kullanıcı adı / şifre doğru mu?
</pre>');
        }
    }
    return $pdo;
}

// ---- POST İşlemi ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    // Basit doğrulama
    if (empty($username) || empty($password)) {
        header('Location: index.php?error=' . urlencode('Kullanıcı adı ve şifre boş bırakılamaz.'));
        exit;
    }

    $pdo = getDB();

    // Kullanıcıyı bul
    $stmt = $pdo->prepare('SELECT * FROM kullanicilar WHERE kullanici_adi = :username LIMIT 1');
    $stmt->execute([':username' => $username]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['sifre'])) {
        header('Location: index.php?error=' . urlencode('Kullanıcı adı veya şifre hatalı.'));
        exit;
    }

    // Session oluştur
    session_regenerate_id(true);
    $_SESSION['user_id']  = $user['id'];
    $_SESSION['username'] = $user['kullanici_adi'];

    // Son giriş tarihini güncelle
    $upd = $pdo->prepare('UPDATE kullanicilar SET son_giris = NOW() WHERE id = :id');
    $upd->execute([':id' => $user['id']]);

    header('Location: bunny.php');
    exit;
}

// GET isteği ise HTML'e yönlendir
require __DIR__ . '/index.html';
exit;
