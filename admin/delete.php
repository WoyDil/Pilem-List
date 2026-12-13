<?php
require __DIR__ . '/../config.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }
csrf_check();
$delId = (int)($_POST['id'] ?? 0);
$st = $pdo->prepare("DELETE FROM films WHERE id = ?");
$st->execute([$delId]);
if ((int)get_setting('hero_film_id', 0) === $delId) set_setting('hero_film_id', null);
flash('Film berhasil dihapus.');
header('Location: index.php');
exit;
