<?php
$base = ''; $page = 'home'; $title = 'Home';
require __DIR__ . '/config.php';

$all    = $pdo->query("SELECT * FROM films ORDER BY id")->fetchAll();
$top    = $pdo->query("SELECT * FROM films ORDER BY rating DESC LIMIT 6")->fetchAll();
$newest = $pdo->query("SELECT * FROM films ORDER BY created_at DESC, id DESC LIMIT 6")->fetchAll();
// Teaser di atas: film pilihan admin. Jika belum dipilih (atau filmnya sudah dihapus),
// otomatis memakai film dengan rating tertinggi.
$hero = null;
$heroId = (int)get_setting('hero_film_id', 0);
if ($heroId) {
    $st = $pdo->prepare("SELECT * FROM films WHERE id = ?");
    $st->execute([$heroId]);
    $hero = $st->fetch() ?: null;
}
if (!$hero) $hero = $top[0] ?? null;
$hero_video_id = '';
if ($hero && !empty($hero['trailer_url'])) {
    $trailer = trim($hero['trailer_url']);
    if (strpos($trailer, 'youtu') !== false) {
        $parts = explode('/', rtrim($trailer, '/'));
        $hero_video_id = end($parts);
        $hero_video_id = explode('?', $hero_video_id)[0];
    } else {
        $hero_video_id = $trailer;
    }
}
$flash  = flash();

require __DIR__ . '/includes/header.php';
?>
<?php if ($flash): ?><div class="alert <?= e($flash['type']) ?> toast"><?= e($flash['msg']) ?></div><?php endif; ?>

<?php if ($hero): ?>
<!-- HANYA ADA SATU DIV HERO DI SINI -->
<div class="hero" style="--hc:<?= e($hero['color']) ?>">
  
  <!-- Video YouTube -->
  <?php if (!empty($hero_video_id)): ?>
  <!-- Video hanya muncul kalau film hero punya trailer -->
  <iframe class="hero-video" 
    src="https://www.youtube.com/embed/<?= e($hero_video_id) ?>?autoplay=1&mute=1&loop=1&playlist=<?= e($hero_video_id) ?>&controls=0&showinfo=0&rel=0&modestbranding=1" 
    frameborder="0" 
    allow="autoplay; encrypted-media" 
    allowfullscreen>
  </iframe>
  <?php endif; ?>

  <div class="hero-content">
    <h1><?= e($hero['title']) ?></h1>
    <p><span class="star">★ <?= e($hero['rating']) ?></span> · <?= e($hero['genre']) ?></p>
    <p><?= e($hero['synopsis']) ?></p>
    
    <div class="hero-actions">
      <a class="btn" href="film.php?id=<?= (int)$hero['id'] ?>">Lihat detail</a>
      <a class="btn" href="rating.php">Lihat rating</a>
    </div>
  </div>

</div>
<?php else: ?>
<div class="page"><h1>Belum ada film</h1><p class="mu">Login sebagai admin untuk menambahkan film.</p></div>
<?php endif; ?>

<?php foreach ([['Film pilihan', $all], ['Rating tertinggi', $top], ['Baru ditambahkan', $newest]] as [$label, $rows]): ?>
  <?php if ($rows): ?>
  <div class="rowt">
    <h2 class="judul-bergaris"><?= e($label) ?></h2>
    <div class="sc"><?php foreach ($rows as $f) echo tile($f); ?></div>
  </div>
  <?php endif; ?>
<?php endforeach; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>