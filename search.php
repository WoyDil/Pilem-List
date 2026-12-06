<?php
$base = ''; $page = 'search'; $title = 'Pencarian';
require __DIR__ . '/config.php';

// Ambil kata kunci dari URL (misal: search.php?q=spider)
$q = trim($_GET['q'] ?? '');

$films = [];
if ($q !== '') {
    // Gunakan LIKE untuk mencari judul atau genre yang mirip
    // Tambahkan % di kiri dan kanan agar mencari di tengah kata juga bisa
    $searchTerm = "%" . $q . "%";
    
    $st = $pdo->prepare("SELECT * FROM films WHERE title LIKE ? OR genre LIKE ? ORDER BY rating DESC");
    $st->execute([$searchTerm, $searchTerm]);
    $films = $st->fetchAll();
}

require __DIR__ . '/includes/header.php';
?>

<div class="page">
  <h1>Hasil Pencarian: "<?= e($q) ?>"</h1>
  
  <?php if ($q === ''): ?>
    <p class="mu">Silakan ketik judul film atau genre di kolom pencarian di atas.</p>
  <?php elseif (empty($films)): ?>
    <p class="mu">Yah, film dengan kata kunci "<strong><?= e($q) ?></strong>" nggak ditemukan. Coba kata kunci lain.</p>
  <?php else: ?>
    <p class="mu" style="margin-bottom: 20px;">Ditemukan <strong><?= count($films) ?></strong> film yang cocok.</p>
    
    <!-- Tampilkan hasil pakai grid yang sama dengan halaman genre -->
    <div class="gr">
      <?php foreach ($films as $f) echo tile($f); ?>
    </div>
  <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>