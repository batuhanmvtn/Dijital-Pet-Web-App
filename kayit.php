<?php
// ============================================================
//  kayit.php — BunnyPet Yeni Kullanıcı Kaydı
// ============================================================

session_start();

if (isset($_SESSION['user_id'])) {
    header('Location: bunny.php');
    exit;
}

// ---- DB Bağlantısı (index.php ile aynı) ----
define('DB_HOST', '127.0.0.1');
define('DB_PORT', '8889');
define('DB_NAME', 'bunnypet');
define('DB_USER', 'root');
define('DB_PASS', 'root');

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
</pre>');
        }
    }
    return $pdo;
}

// ---- POST İşlemi ----
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    require __DIR__ . '/kayit.html';
    exit;
}

$username   = trim($_POST['username']         ?? '');
$password   = trim($_POST['password']         ?? '');
$password2  = trim($_POST['password_confirm'] ?? '');
$bunnyName  = trim($_POST['bunny_name']       ?? 'Bunny');

// ---- Doğrulama ----
$errors = [];

if (!preg_match('/^[a-zA-Z0-9_]{3,30}$/', $username)) {
    $errors[] = 'Kullanıcı adı 3-30 karakter, sadece harf, rakam ve _ içerebilir.';
}

if (strlen($password) < 6) {
    $errors[] = 'Şifre en az 6 karakter olmalıdır.';
}

if ($password !== $password2) {
    $errors[] = 'Şifreler eşleşmiyor.';
}

if (empty($bunnyName)) {
    $bunnyName = 'Bunny';
}

if (!empty($errors)) {
    header('Location: kayit.php?error=' . urlencode(implode(' | ', $errors)));
    exit;
}

$pdo = getDB();

// Kullanıcı adı benzersizlik kontrolü
$check = $pdo->prepare('SELECT id FROM kullanicilar WHERE kullanici_adi = :username LIMIT 1');
$check->execute([':username' => $username]);
if ($check->fetch()) {
    header('Location: kayit.php?error=' . urlencode('Bu kullanıcı adı zaten kullanılıyor.'));
    exit;
}

// ---- Kayıt işlemi (transaction) ----
try {
    $pdo->beginTransaction();

    // 1. Kullanıcı oluştur
    $hashedPw = password_hash($password, PASSWORD_BCRYPT);
    $ins = $pdo->prepare('
        INSERT INTO kullanicilar (kullanici_adi, sifre, kayit_tarihi)
        VALUES (:username, :sifre, NOW())
    ');
    $ins->execute([
        ':username' => $username,
        ':sifre'    => $hashedPw,
    ]);
    $userId = $pdo->lastInsertId();

    // 2. Pet oluştur (başlangıç: kilo=1.00 kg, açlık=50)
    $insPet = $pdo->prepare('
        INSERT INTO petler (kullanici_id, ad, kilo, aclik, olusturma_tar, son_etkilesim)
        VALUES (:uid, :ad, 1.00, 50, NOW(), NOW())
    ');
    $insPet->execute([
        ':uid' => $userId,
        ':ad'  => $bunnyName,
    ]);
    $petId = $pdo->lastInsertId();

    // 3. İlk kayıt satırını tavsankayit tablosuna ekle (gün 0)
    $insLog = $pdo->prepare('
        INSERT INTO tavsankayit (pet_id, tarih, kilo, aclik, yas_gun)
        VALUES (:pet_id, NOW(), 1.00, 50, 0)
    ');
    $insLog->execute([':pet_id' => $petId]);

    $pdo->commit();

} catch (Exception $e) {
    $pdo->rollBack();
    // Yönlendirme yapmak yerine hatayı direkt ekrana basıp kodu durduruyoruz:
    echo "<h1>Veritabanı Hatası Yakalandı!</h1>";
    echo "<p>" . $e->getMessage() . "</p>";
    exit;
}

// ---- Otomatik giriş ----
session_regenerate_id(true);
$_SESSION['user_id']  = $userId;
$_SESSION['username'] = $username;

header('Location: bunny.php');
exit;
