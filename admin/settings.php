<?php
require '../includes/functions.php';
require_admin();
$page_title = 'Public API'; $active = 'admin';
include '../includes/header.php'; include 'menu.php';
?>
<div class="container" style="max-width:700px">
  <h4>Public JSON API</h4>
  <div class="card card-body">
    <strong>API endpoints (read-only, public)</strong>
    <code><?= BASE_URL ?>api/events.php</code>
    <code><?= BASE_URL ?>api/events.php?id=1</code>
    <code><?= BASE_URL ?>api/events.php?q=music&amp;city=Lahore&amp;when=upcoming</code>
    <a class="mt-2" target="_blank" href="<?= BASE_URL ?>api/events.php">Open API in new tab</a>
  </div>
</div>
<?php include '../includes/footer.php'; ?>
