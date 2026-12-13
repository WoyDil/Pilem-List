<?php
$base = '../'; $page = 'admin'; $title = 'Kelola Film';
require __DIR__ . '/../config.php';
require_admin();

$q = trim($_GET['q'] ?? '');
if ($q !== '') {
    $st = $pdo->prepare("SELECT * FROM films WHERE title LIKE ? OR genre LIKE ? ORDER BY id ASC");
    $st->execute(["%$q%", "%$q%"]);
    $films = $st->fetchAll();
} else {
    $films = $pdo->query("SELECT * FROM films ORDER BY id ASC")->fetchAll();
}
$heroId = (int)get_setting('hero_film_id', 0);
$f = flash();
require __DIR__ . '/../includes/header.php';
?>

<style>
/* ===== Kelola Film (CSS khusus halaman ini, tidak bentrok dengan style.css) ===== */
.kelola .bar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 16px;
  flex-wrap: wrap;
  margin-bottom: 20px;
}

.kelola .search {
  display: flex;
  gap: 10px;
  margin-bottom: 20px;
  align-items: stretch;
}
.kelola .search input[type="search"] {
  flex: 1;
  padding: 12px 16px;
  border-radius: 10px;
  border: 1px solid rgba(255,255,255,.15);
  background: rgba(255,255,255,.04);
  color: inherit;
  font-family: inherit;
  font-size: 15px;
}
.kelola .search input[type="search"]:focus {
  outline: none;
  border-color: #f1c40f;
}
.kelola .search .btn { margin: 0; white-space: nowrap; }

.kelola .tw {
  overflow-x: auto;
  border: 1px solid rgba(255,255,255,.12);
  border-radius: 12px;
}
.kelola table {
  width: 100%;
  border-collapse: collapse;
  min-width: 800px;
}
.kelola th,
.kelola td {
  padding: 12px 16px;
  text-align: left;
  vertical-align: middle;
  border-bottom: 1px solid rgba(255,255,255,.08);
}
.kelola th {
  font-size: 13px;
  text-transform: uppercase;
  letter-spacing: .05em;
  color: #f1c40f;
  white-space: nowrap;
  background: rgba(255,255,255,.04);
}
.kelola tbody tr:hover { background: rgba(255,255,255,.04); }
.kelola tbody tr:last-child td { border-bottom: none; }
.kelola td.ttl { font-weight: 600; }
.kelola td.mu { text-align: center; padding: 28px; }

/* ----- Kolom Aksi ----- */
.kelola td.col-aksi { width: 1%; white-space: nowrap; }

.kelola .aksi-wrap {
  display: flex !important;
  flex-direction: row !important;
  align-items: center;
  gap: 8px;
}
.kelola .aksi-wrap form { margin: 0 !important; display: block; }

.kelola .aksi-wrap .ab {
  display: inline-flex !important;
  align-items: center;
  justify-content: center;
  box-sizing: border-box;
  height: 34px;
  padding: 0 16px !important;
  margin: 0 !important;
  border-radius: 8px;
  border: 1px solid transparent;
  font-family: inherit;
  font-size: 13px;
  font-weight: 600;
  line-height: 1;
  text-decoration: none !important;
  cursor: pointer;
  transition: transform .15s, filter .15s;
}
.kelola .aksi-wrap .ab:hover { transform: translateY(-1px); filter: brightness(1.2); }

.kelola .aksi-wrap .ab-lihat {
  background: rgba(59,130,246,.18) !important;
  color: #60a5fa !important;
  border-color: #3b82f6 !important;
}
.kelola .aksi-wrap .ab-edit {
  background: rgba(241,196,15,.18) !important;
  color: #f1c40f !important;
  border-color: #f1c40f !important;
}
.kelola .aksi-wrap .ab-hapus {
  background: #dc2626 !important;
  color: #fff !important;
  border-color: #dc2626 !important;
}
.kelola .aksi-wrap .ab-hapus:hover { background: #ef4444 !important; }
.kelola .aksi-wrap .ab-teaser {
  background: rgba(34,197,94,.15) !important;
  color: #4ade80 !important;
  border-color: #22c55e !important;
}
.kelola .badge-teaser {
  display: inline-block; margin-left: 8px; padding: 2px 8px;
  border-radius: 999px; font-size: 11px; font-weight: 700;
  background: #f1c40f; color: #111; vertical-align: middle;
}
.kelola .hero-info {
  display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;
  margin-bottom: 20px; padding: 12px 16px; border-radius: 10px;
  border: 1px solid rgba(255,255,255,.12); background: rgba(255,255,255,.04);
}
.kelola .hero-info form { margin: 0; }
</style>

<div class="page wide kelola">
  <div class="bar">
    <h1>Kelola Film</h1>
    <a class="btn" href="form.php">+ Tambah film</a>
  </div>

  <?php if ($f): ?><div class="alert <?= e($f['type']) ?>"><?= e($f['msg']) ?></div><?php endif; ?>

  <div class="hero-info">
    <span>
      Teaser Home:
      <?php if ($heroId): ?>
        <strong>pilihan admin</strong> (ditandai badge “Teaser” di tabel)
      <?php else: ?>
        <strong>otomatis</strong> – memakai film dengan rating tertinggi
      <?php endif; ?>
    </span>
    <?php if ($heroId): ?>
    <form method="post" action="hero.php">
      <?= csrf_field() ?>
      <input type="hidden" name="id" value="0">
      <button class="btn g" type="submit">Kembalikan ke otomatis</button>
    </form>
    <?php endif; ?>
  </div>

  <form class="search" method="get">
    <input type="search" name="q" placeholder="Cari judul atau genre…" value="<?= e($q) ?>">
    <button class="btn g" type="submit">Cari</button>
  </form>

  <div class="tw">
    <table>
      <thead>
        <tr><th>#</th><th>Judul</th><th>Genre</th><th>Rating</th><th>Tahun</th><th>Aksi</th></tr>
      </thead>
      <tbody>
      <?php foreach ($films as $r): ?>
        <tr>
          <td><?= (int)$r['id'] ?></td>
          <td class="ttl"><?= e($r['title']) ?><?php if ((int)$r['id'] === $heroId): ?><span class="badge-teaser">Teaser</span><?php endif; ?></td>
          <td><?= e($r['genre']) ?></td>
          <td>★ <?= e($r['rating']) ?></td>
          <td><?= e($r['year']) ?></td>
          <td class="col-aksi">
            <div class="aksi-wrap">
              <a class="ab ab-lihat" href="../film.php?id=<?= (int)$r['id'] ?>">Lihat</a>
              <a class="ab ab-edit" href="form.php?id=<?= (int)$r['id'] ?>">Edit</a>
              <?php if ((int)$r['id'] !== $heroId): ?>
              <form method="post" action="hero.php">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                <button class="ab ab-teaser" type="submit">Jadikan teaser</button>
              </form>
              <?php endif; ?>
              <form method="post" action="delete.php" onsubmit="return confirm('Hapus film ini?')">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                <button class="ab ab-hapus" type="submit">Hapus</button>
              </form>
            </div>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$films): ?>
        <tr><td colspan="6" class="mu">Tidak ada data.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
