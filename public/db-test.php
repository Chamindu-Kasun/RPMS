<?php
$config = require __DIR__ . '/../config/config.php';
require __DIR__ . '/../app/Core/Database.php';
date_default_timezone_set($config['app']['timezone']);

try {
    $pdo = Database::connection($config['db']);
    $version = $pdo->query('SELECT VERSION()')->fetchColumn();
    $tables  = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
    $stmt    = $pdo->prepare('SELECT role, COUNT(*) AS total FROM users WHERE is_active = ? GROUP BY role');
    $stmt->execute([1]);
    $roles   = $stmt->fetchAll();
    $ok = true;
} catch (PDOException $e) {
    $ok = false;
    $error = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>RPMS - database check</title>
  <style>
    body { font-family: system-ui, sans-serif; margin: 2rem; color: #1f2629; background: #f5f4ef; }
    .card { background: #fff; border: 1px solid #dedad0; border-radius: 8px; padding: 1.5rem; max-width: 40rem; }
    .ok { color: #1c6235; } .fail { color: #9a1d1a; }
    td, th { padding: .25rem .75rem; text-align: left; border-bottom: 1px solid #eee; }
  </style>
</head>
<body>
<div class="card">
  <h1>RPMS database check</h1>
<?php if ($ok): ?>
  <p class="ok"><strong>Connected</strong> to <code><?= htmlspecialchars($config['db']['name']) ?></code>
     as <code><?= htmlspecialchars($config['db']['user']) ?></code>.</p>
  <p>Server: <?= htmlspecialchars($version) ?> &middot; PHP <?= PHP_VERSION ?> &middot;
     <?= count($tables) ?> tables &middot; Time zone <?= date_default_timezone_get() ?></p>
  <table>
    <tr><th>Role</th><th>Active users</th></tr>
<?php foreach ($roles as $r): ?>
    <tr><td><?= htmlspecialchars($r['role']) ?></td><td><?= (int) $r['total'] ?></td></tr>
<?php endforeach; ?>
  </table>
<?php else: ?>
  <p class="fail"><strong>Connection failed:</strong> <?= htmlspecialchars($error) ?></p>
<?php endif; ?>
</div>
</body>
</html>
