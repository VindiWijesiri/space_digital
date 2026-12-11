<?php
/**
 * Space Digital — Client Inquiries Viewer (MySQL / phpMyAdmin)
 */
declare(strict_types=1);

require_once __DIR__ . '/../config/site.php';
require_once __DIR__ . '/../config/database.php';

$pdo = getDbConnection();
$inquiries = [];
$dbError = false;

if ($pdo !== null) {
    try {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'], $_POST['inquiry_id'])) {
            if (verifyCsrfToken($_POST['csrf_token'] ?? '')) {
                $allowedStatuses = ['new', 'contacted', 'in_progress', 'completed', 'archived'];
                $newStatus = $_POST['update_status'];
                $id = (int) $_POST['inquiry_id'];
                if ($id > 0 && in_array($newStatus, $allowedStatuses, true)) {
                    $stmt = $pdo->prepare("UPDATE `inquiries` SET `status` = :status WHERE `id` = :id");
                    $stmt->execute([':status' => $newStatus, ':id' => $id]);
                }
            }
            header('Location: inquiries.php');
            exit;
        }

        $stmt = $pdo->query("SELECT * FROM `inquiries` ORDER BY `created_at` DESC LIMIT 100");
        $inquiries = $stmt->fetchAll();
    } catch (PDOException $e) {
        $dbError = true;
    }
} else {
    $dbError = true;
}

$csrfToken = getCsrfToken();
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inquiries Portal | Space Digital</title>
  <link rel="icon" type="image/jpeg" href="../<?= e(LOGO_PATH) ?>">
  <link rel="stylesheet" href="../assets/css/style.css">
  <style>
    .sd-admin-wrap { padding: 48px 0 80px; }
    .sd-admin-head { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px; margin-bottom: 28px; }
    .sd-table-wrap { overflow-x: auto; background: var(--bg-card); border: 1px solid var(--border-strong); border-radius: 16px; }
    table.sd-table { width: 100%; border-collapse: collapse; min-width: 820px; }
    .sd-table th, .sd-table td { padding: 14px 16px; text-align: left; border-bottom: 1px solid var(--border-color); font-size: 0.9rem; vertical-align: top; }
    .sd-table th { font-family: var(--font-heading); font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.08em; color: var(--text-muted); background: var(--bg-secondary); }
    .sd-badge { display: inline-block; padding: 4px 10px; border-radius: 999px; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; background: var(--sd-red-soft); color: var(--sd-red); }
  </style>
</head>
<body>
  <div class="sd-container sd-admin-wrap">
    <div class="sd-admin-head">
      <div style="display: flex; align-items: center; gap: 14px;">
        <div class="sd-logo-frame"><img src="../<?= e(LOGO_PATH) ?>" alt="Space Digital Logo" class="sd-logo-img"></div>
        <div>
          <h1 style="font-family: var(--font-display); font-size: 1.65rem;">Client Inquiries Portal</h1>
          <p style="color: var(--text-muted); font-size: 0.88rem;">Connected to MySQL database <code>space_digital</code> (phpMyAdmin)</p>
        </div>
      </div>
      <a href="../index.php" class="sd-btn sd-btn-outline sd-btn-sm">&larr; Back to Website</a>
    </div>

    <?php if ($dbError): ?>
      <div class="sd-card">
        <h3>MySQL Server Not Connected</h3>
        <p class="sd-card-summary" style="margin-top: 8px;">
          Start <strong>MySQL</strong> in your XAMPP Control Panel and import <code>database.sql</code> in phpMyAdmin (or refresh this page once MySQL is running — the <code>space_digital</code> database and <code>inquiries</code> table will be created automatically).
        </p>
      </div>
    <?php elseif (empty($inquiries)): ?>
      <div class="sd-card">
        <h3>No Inquiries Yet</h3>
        <p class="sd-card-summary" style="margin-top: 8px;">
          Submissions from the Contact form, Quote Builder, and Quick Quote modal will appear here automatically.
        </p>
      </div>
    <?php else: ?>
      <div class="sd-table-wrap">
        <table class="sd-table">
          <thead>
            <tr>
              <th>#</th>
              <th>Client</th>
              <th>Contact</th>
              <th>Service &amp; Plan</th>
              <th>Message</th>
              <th>Status</th>
              <th>Date</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($inquiries as $row): ?>
              <tr>
                <td><?= (int) $row['id'] ?></td>
                <td>
                  <strong><?= e($row['name']) ?></strong><br>
                  <span style="color: var(--text-muted); font-size: 0.82rem;"><?= e($row['business_name'] ?? '—') ?></span>
                </td>
                <td>
                  <a href="tel:<?= e($row['phone']) ?>"><?= e($row['phone']) ?></a><br>
                  <a href="mailto:<?= e($row['email']) ?>" style="font-size: 0.82rem; color: var(--text-muted);"><?= e($row['email']) ?></a>
                </td>
                <td>
                  <span class="sd-badge"><?= e($row['service_interest']) ?></span><br>
                  <small style="color: var(--text-muted);"><?= e($row['plan_type'] ?? '') ?> <?= !empty($row['platforms']) ? '• ' . e($row['platforms']) : '' ?></small>
                </td>
                <td style="max-width: 280px;"><?= e($row['message']) ?></td>
                <td>
                  <form method="POST">
                    <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                    <input type="hidden" name="inquiry_id" value="<?= (int) $row['id'] ?>">
                    <select name="update_status" onchange="this.form.submit()" style="padding: 6px 10px; border-radius: 6px; background: var(--input-bg); color: var(--text-primary); border: 1px solid var(--border-strong);">
                      <?php foreach (['new', 'contacted', 'in_progress', 'completed', 'archived'] as $st): ?>
                        <option value="<?= $st ?>" <?= $row['status'] === $st ? 'selected' : '' ?>><?= ucfirst(str_replace('_', ' ', $st)) ?></option>
                      <?php endforeach; ?>
                    </select>
                  </form>
                </td>
                <td style="white-space: nowrap; font-size: 0.82rem; color: var(--text-muted);"><?= e($row['created_at']) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</body>
</html>
