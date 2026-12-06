<?php
$base = ''; $page = 'watchlist'; $title = 'Watchlist Saya';
require __DIR__ . '/config.php';

if (!is_logged_in()) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Ambil film yang ada di watchlist user ini
$st = $pdo->prepare("
    SELECT f.* FROM films f 
    JOIN watchlist w ON f.id = w.film_id 
    WHERE w.user_id = ? 
    ORDER BY w.created_at DESC
");
$st->execute([$user_id]);
$films = $st->fetchAll();

require __DIR__ . '/includes/header.php';
?>

<div class="page">
  <h1>Watchlist Saya</h1>
  
  <?php if (empty($films)): ?>
    <p class="mu">Kamu belum menyimpan film apa pun. Yuk, cari film dan tambahkan ke watchlist!</p>
  <?php else: ?>
    <div class="gr">
      <?php foreach ($films as $f) echo tile($f); ?>
    </div>
  <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>