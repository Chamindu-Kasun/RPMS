<?php 
$title = 'Research Period';
$activePage = 'research-period';
require_once __DIR__ . '/../layouts/coordinator-header.php'; 
?>
<div class="page-head">
  <div class="page-head__text">
    <p class="eyebrow">Programme Set-up</p>
    <h1><?= $title ?></h1>
    <p class="lede">Manage the <?= strtolower($title) ?> for the active research period.</p>
  </div>
</div>
<div class="alert alert--info">
    <div class="alert__body">
        <p>This module is currently under construction. The full CRUD functionality will be available in the final release.</p>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/coordinator-footer.php'; ?>