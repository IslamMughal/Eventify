<?php
require '../includes/functions.php';
require_staff();
$page_title = 'Admin Dashboard'; $active = 'admin';
$count = function ($sql) use ($pdo) { return $pdo->query($sql)->fetchColumn(); };
$stats = [
  ['Users', $count("SELECT COUNT(*) FROM users"), 'bi-people', 'primary'],
  ['Approved Events', $count("SELECT COUNT(*) FROM events WHERE status='approved'"), 'bi-calendar-check', 'success'],
  ['Pending Events', $count("SELECT COUNT(*) FROM events WHERE status='pending'"), 'bi-hourglass-split', 'warning'],
  ['Total RSVPs', $count("SELECT COUNT(*) FROM rsvps"), 'bi-ticket-perforated', 'danger'],
  ['Reviews', $count("SELECT COUNT(*) FROM reviews"), 'bi-star', 'info'],
  ['Saved (favorites)', $count("SELECT COUNT(*) FROM favorites"), 'bi-heart', 'secondary'],
];
include '../includes/header.php'; include 'menu.php';
?>
<div class="container">
  <div class="row g-3 mb-4">
    <?php foreach ($stats as [$t, $n, $i, $c]): ?>
      <div class="col-6 col-lg-2"><div class="card text-bg-<?= $c ?> shadow-sm"><div class="card-body">
        <i class="bi <?= $i ?> fs-3"></i><h2><?= $n ?></h2><small><?= $t ?></small></div></div></div>
    <?php endforeach; ?>
  </div>
</div>
<?php include '../includes/footer.php'; ?>
