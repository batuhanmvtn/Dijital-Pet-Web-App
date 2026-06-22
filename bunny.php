<?php
// ============================================================
//  bunny.php — BunnyPet Ana Sayfa (Tamagotchi + Grafik)
// ============================================================

session_start();

// Oturum kontrolü
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

// ---- DB Bağlantısı ----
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
[BunnyPet] Veritabanı bağlantısı kurulamadı: ' . htmlspecialchars($e->getMessage()) . '
</pre>');
        }
    }
    return $pdo;
}

// ============================================================
// AJAX: Besleme İsteği
// ============================================================
if (isset($_GET['action']) && $_GET['action'] === 'feed') {
    header('Content-Type: application/json; charset=utf-8');

    $pdo    = getDB();
    $userId = (int)$_SESSION['user_id'];

    $pet = $pdo->prepare('SELECT * FROM petler WHERE kullanici_id = :uid LIMIT 1');
    $pet->execute([':uid' => $userId]);
    $pet = $pet->fetch();

    if (!$pet) {
        echo json_encode(['success' => false, 'message' => 'Pet bulunamadı.']);
        exit;
    }

    // Geçen süreye göre açlık düşür (1 saat = 5 açlık)
    $sonEtkil   = new DateTime($pet['son_etkilesim']);
    $simdi      = new DateTime();
    $farkSaniye = max(0, $simdi->getTimestamp() - $sonEtkil->getTimestamp());
    $farkSaat   = $farkSaniye / 3600;
    $aclikDusu  = (int)min($pet['aclik'], floor($farkSaat * 5));

    // Besleme: Açlık +30 (maks 100), Kilo +0.1 kg
    $yeniAclik = min(100, max(0, $pet['aclik'] - $aclikDusu) + 30);
    $yeniKilo  = round((float)$pet['kilo'] + 0.1, 2);

    // Pet güncelle
    $upd = $pdo->prepare('
        UPDATE petler
        SET kilo = :kilo, aclik = :aclik, son_etkilesim = NOW()
        WHERE id = :id
    ');
    $upd->execute([':kilo' => $yeniKilo, ':aclik' => $yeniAclik, ':id' => $pet['id']]);

    // Yaşı hesapla (gün cinsinden)
    $olTar  = new DateTime($pet['olusturma_tar']);
    $yasDif = $olTar->diff($simdi);
    $yasGun = (int)$yasDif->days;

    // tavsankayit tablosuna kayıt ekle
    $log = $pdo->prepare('
        INSERT INTO tavsankayit (pet_id, tarih, kilo, aclik, yas_gun)
        VALUES (:pet_id, NOW(), :kilo, :aclik, :yas_gun)
    ');
    $log->execute([
        ':pet_id'  => $pet['id'],
        ':kilo'    => $yeniKilo,
        ':aclik'   => $yeniAclik,
        ':yas_gun' => $yasGun,
    ]);

    echo json_encode([
        'success' => true,
        'kilo'    => $yeniKilo,
        'aclik'   => $yeniAclik,
        'yas_gun' => $yasGun,
    ]);
    exit;
}

// ============================================================
// AJAX: Güncel Pet Durumu
// ============================================================
if (isset($_GET['action']) && $_GET['action'] === 'status') {
    header('Content-Type: application/json; charset=utf-8');

    $pdo    = getDB();
    $userId = (int)$_SESSION['user_id'];

    $petStmt = $pdo->prepare('SELECT * FROM petler WHERE kullanici_id = :uid LIMIT 1');
    $petStmt->execute([':uid' => $userId]);
    $pet = $petStmt->fetch();

    if (!$pet) {
        echo json_encode(['success' => false]);
        exit;
    }

    // Geçen süre hesabı: son etkileşimden bu yana
    $sonEtkil   = new DateTime($pet['son_etkilesim']);
    $simdi      = new DateTime();
    $farkSaniye = max(0, $simdi->getTimestamp() - $sonEtkil->getTimestamp());
    $farkSaat   = $farkSaniye / 3600;
    $aclikDusu  = (int)min($pet['aclik'], floor($farkSaat * 5));
    $guncelAclik = max(0, $pet['aclik'] - $aclikDusu);

    // Eğer açlık değişmişse güncelle
    if ($aclikDusu > 0) {
        $upd = $pdo->prepare('UPDATE petler SET aclik = :aclik WHERE id = :id');
        $upd->execute([':aclik' => $guncelAclik, ':id' => $pet['id']]);
    }

    $olTar  = new DateTime($pet['olusturma_tar']);
    $yasDif = $olTar->diff($simdi);
    $yasGun = (int)$yasDif->days;

    // Grafik verisi: tavsankayit tablosundan
    $chartStmt = $pdo->prepare('
        SELECT tarih, kilo, aclik, yas_gun
        FROM tavsankayit
        WHERE pet_id = :pet_id
        ORDER BY tarih ASC
        LIMIT 100
    ');
    $chartStmt->execute([':pet_id' => $pet['id']]);
    $chartRows = $chartStmt->fetchAll();

    $chartLabels = [];
    $chartKilo   = [];
    foreach ($chartRows as $row) {
        $chartLabels[] = 'Gün ' . $row['yas_gun'];
        $chartKilo[]   = (float)$row['kilo'];
    }

    // Güncel durumu da grafik listesine ekle (son kayıtla fark varsa)
    if (empty($chartLabels) || end($chartKilo) !== (float)$pet['kilo']) {
        $chartLabels[] = 'Gün ' . $yasGun;
        $chartKilo[]   = (float)$pet['kilo'];
    }

    echo json_encode([
        'success'      => true,
        'pet_ad'       => $pet['ad'],
        'kilo'         => $pet['kilo'],
        'aclik'        => $guncelAclik,
        'yas_gun'      => $yasGun,
        'olusturma_tar' => $pet['olusturma_tar'],
        'chart_labels' => $chartLabels,
        'chart_kilo'   => $chartKilo,
    ]);
    exit;
}

// ============================================================
// AJAX: Çıkış
// ============================================================
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_destroy();
    header('Location: index.php');
    exit;
}

// ============================================================
// Normal GET: HTML sayfasını gönder
// ============================================================
$userId = (int)$_SESSION['user_id'];
$pdo    = getDB();
$petStmt = $pdo->prepare('SELECT * FROM petler WHERE kullanici_id = :uid LIMIT 1');
$petStmt->execute([':uid' => $userId]);
$pet = $petStmt->fetch();

if (!$pet) {
    // Pet yoksa (olmamalı ama yine de) oluştur
    $insPet = $pdo->prepare('
        INSERT INTO petler (kullanici_id, ad, kilo, aclik, olusturma_tar, son_etkilesim)
        VALUES (:uid, "Bunny", 1.00, 50, NOW(), NOW())
    ');
    $insPet->execute([':uid' => $userId]);
    $petId = $pdo->lastInsertId();
    $pet = ['id' => $petId, 'ad' => 'Bunny', 'kilo' => 1.00, 'aclik' => 50,
            'olusturma_tar' => date('Y-m-d H:i:s'), 'son_etkilesim' => date('Y-m-d H:i:s')];
}

$petAd = htmlspecialchars($pet['ad']);
$username = htmlspecialchars($_SESSION['username']);

require __DIR__ . '/bunny.html';
