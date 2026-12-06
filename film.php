<?php
$base = ''; $page = 'film';
require __DIR__ . '/config.php';

// Ambil ID film dari URL
$st = $pdo->prepare("SELECT * FROM films WHERE id = ?");
$st->execute([(int)($_GET['id'] ?? 0)]);
$f = $st->fetch();

// Kalau film nggak ada
if (!$f) {
    http_response_code(404);
    $title = 'Tidak ditemukan';
    require __DIR__ . '/includes/header.php';
    echo '<div class="page" style="text-align:center; padding-top:150px;">
            <h1 style="color:#f1c40f; font-family:\'Cinzel\', serif;">Film tidak ditemukan</h1>
            <a class="btn" href="index.php" style="margin-top:20px;">Kembali ke Home</a>
          </div>';
    require __DIR__ . '/includes/footer.php';
    exit;
}
$is_saved = false;
if (is_logged_in()) {
    $check = $pdo->prepare("SELECT id FROM watchlist WHERE user_id = ? AND film_id = ?");
    $check->execute([$_SESSION['user_id'], $f['id']]);
    $is_saved = $check->fetch() !== false;

    // Jika tombol simpan ditekan
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_watchlist'])) {
        if ($is_saved) {
            // Hapus dari watchlist
            $del = $pdo->prepare("DELETE FROM watchlist WHERE user_id = ? AND film_id = ?");
            $del->execute([$_SESSION['user_id'], $f['id']]);
        } else {
            // Tambah ke watchlist
            $ins = $pdo->prepare("INSERT INTO watchlist (user_id, film_id) VALUES (?, ?)");
            $ins->execute([$_SESSION['user_id'], $f['id']]);
        }
        // Refresh halaman biar tombolnya berubah
        header("Location: film.php?id=" . $f['id']);
        exit;
    }
}
$title = $f['title'];
// Pecah string pemeran menjadi array
$cast = array_filter(array_map('trim', explode(',', (string)$f['cast_list'])));

require __DIR__ . '/includes/header.php';
?>

<!-- Container utama tanpa pembungkus .page agar full width -->
<div class="det-container">
  <div class="det">
    
    <!-- KOLOM KIRI: POSTER (Pakai Bingkai Emas) -->
    <div class="poster">
      <?php if (!empty($f['poster_url'])): ?>
        <img src="<?= e($f['poster_url']) ?>" alt="<?= e($f['title']) ?>">
      <?php else: ?>
        <!-- Huruf inisial jika belum ada gambar -->
        <span style="font-size: 5rem; font-family: 'Cinzel', serif; color: rgba(255,255,255,0.4);">
          <?= e(mb_strtoupper(mb_substr($f['title'], 0, 1))) ?>
        </span>
      <?php endif; ?>
    </div>

    <!-- KOLOM KANAN: INFO FILM -->
    <div class="det-info">
      <h1><?= e($f['title']) ?></h1>
      
      <div class="meta">
       <span class="star">★ <?= e($f['rating']) ?></span>
        <span>·</span>
        <span><?= e($f['genre']) ?></span>
        <?php if ($f['year']): ?>
          <span>·</span>
          <span><?= e($f['year']) ?></span>
        <?php endif; ?>
      </div>

      <!-- --- TOMBOL AKSI (WATCHLIST & KEMBALI) --- -->
      <div class="action-buttons" style="display: flex; gap: 10px; margin-bottom: 25px; flex-wrap: wrap;">
        <?php if (is_logged_in()): ?>
          <form method="POST" style="margin: 0;">
            <button type="submit" name="toggle_watchlist" class="btn" style="background-color: <?= $is_saved ? '#ef4444' : '#10b981' ?> !important; border-color: transparent !important; height: 45px; padding: 10px 20px;">
              <?= $is_saved ? '❌ Hapus dari Watchlist' : '➕ Tambah ke Watchlist' ?>
            </button>
          </form>
        <?php else: ?>
          <a href="login.php" class="btn g" style="height: 45px; padding: 10px 20px;">Login untuk Watchlist</a>
        <?php endif; ?>
        
        <a class="btn g" href="index.php" style="height: 45px; padding: 10px 20px;">← Kembali ke Home</a>
      </div>
 <?php 
      // Cek apakah film ini punya trailer
      $trailer = trim($f['trailer_url'] ?? '');
      
      // Kalau admin input link lengkap (youtu.be/xxx), kita ekstrak ID-nya
      if (strpos($trailer, 'youtu') !== false) {
          $parts = explode('/', rtrim($trailer, '/'));
          $video_id = end($parts);
          $video_id = explode('?', $video_id)[0];
      } else {
          // Kalau admin cuma input ID (misal: JfVOs4VSpmA)
          $video_id = $trailer;
      }
      ?>

      <!-- --- VIDEO PREVIEW (TRAILER) --- -->
      <?php if (!empty($video_id)): ?>
      <div class="trailer-container" style="margin-bottom: 30px;">
        <h3>Preview / Trailer</h3>
        <div style="position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden; border-radius: 8px; border: 1px solid var(--ln); box-shadow: 0 4px 15px rgba(0,0,0,0.3);">
          <iframe 
            src="https://www.youtube.com/embed/<?= e($video_id) ?>?rel=0&showinfo=0" 
            style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; border: none;" 
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
            allowfullscreen>
          </iframe>
        </div>
      </div>
      <?php endif; ?>
      <h3>Sinopsis</h3>
      <p><?= nl2br(e($f['synopsis'])) ?></p>

      <h3>Pemeran</h3>
      <div class="cast">
        <?php if (empty($cast)): ?>
          <span>Belum ada data pemeran</span>
        <?php else: ?>
          <?php foreach ($cast as $c): ?>
            <span><?= e($c) ?></span>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
      
      <div style="margin-top: 40px;">
        <a class="btn" href="index.php">← Kembali ke Home</a>
      </div>
    </div>

  </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>