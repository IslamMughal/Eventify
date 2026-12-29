<?php require_admin(); $cur = basename($_SERVER['PHP_SELF']);
$items = ['index.php' => 'Dashboard', 'categories.php' => 'Categories', 'users.php' => 'Users'];
?>
<div class="container mt-3">
  <span class="badge bg-danger mb-2">Administrator</span>
  <ul class="nav nav-pills mb-3 flex-wrap">
    <?php foreach ($items as $f => $t): ?>
      <li class="nav-item"><a class="nav-link <?= $cur == $f ? 'active bg-main' : 'text-main' ?>" href="<?= BASE_URL ?>admin/<?= $f ?>"><?= $t ?></a></li>
    <?php endforeach; ?>
  </ul>
</div>
