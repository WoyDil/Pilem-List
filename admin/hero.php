<?php
// Mengatur film yang tampil sebagai teaser (hero) di halaman Home.
// id > 0 : jadikan film tersebut teaser.  id = 0 : kembali ke otomatis (rating tertinggi).
require __DIR__ . '/../config.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }
csrf_check();

$id = (int)($_POST['id'] ?? 0);
if ($id > 0) {
    $st = $pdo->prepare("SELECT title FROM films WHERE id = ?");
    $st->execute([$id]);
    $film = $st->fetch();
    if (!$film) {
        flash('Film tidak ditemukan.', 'err');
    } else {
        set_setting('hero_film_id', $id);
        flash('"' . $film['title'] . '" sekarang menjadi teaser di Home.');
    }
} else {
    set_setting('hero_film_id', null);
    flash('Teaser Home dikembalikan ke otomatis (rating tertinggi).');
}
header('Location: index.php');
exit;
