<?php
// Read-only database viewer for demonstration (not linked from the app menu).
// Open: http://localhost:8000/db-view.php
ini_set('display_errors', '0');
require __DIR__ . '/config.php';

function h($s): string
{
    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
}

function render_table(array $rows): string
{
    if (!$rows) {
        return '<p class="mu">No rows.</p>';
    }
    $o = '<div class="tw"><table><tr>';
    foreach (array_keys($rows[0]) as $c) {
        $o .= '<th>' . h($c) . '</th>';
    }
    $o .= '</tr>';
    foreach ($rows as $r) {
        $o .= '<tr>';
        foreach ($r as $k => $v) {
            if ($k === 'pin_hash' && $v !== null) {
                $v = substr((string) $v, 0, 12) . '...';
            }
            $o .= '<td>' . ($v === null ? '<i class="mu">NULL</i>' : h($v)) . '</td>';
        }
        $o .= '</tr>';
    }
    return $o . '</table></div>';
}

$error = '';
$pdo = null;
try {
    $pdo = db();
} catch (PDOException $e) {
    $error = 'Cannot connect to the MySQL database. Start MySQL, import database/bloodlink.sql and check config.php.';
}

$sql = trim((string) ($_POST['sql'] ?? ''));
$result = null;
$queryError = '';
if ($pdo && $sql !== '') {
    $one = rtrim($sql, "; \t\r\n");
    if (preg_match('/^\s*select\b/i', $one) !== 1
        || strpos($one, ';') !== false
        || preg_match('/\b(into\s+(outfile|dumpfile)|load_file|sleep\s*\()/i', $one) === 1) {
        $queryError = 'Only a single SELECT statement is allowed here.';
    } else {
        try {
            $result = $pdo->query($one)->fetchAll();
            if (count($result) > 500) {
                $result = array_slice($result, 0, 500);
            }
        } catch (PDOException $e) {
            $queryError = 'SQL error: ' . $e->getMessage();
        }
    }
}

$tables = ['blood_group', 'blood_compatibility', 'area', 'hospital', 'donor', 'donation_history', 'blood_request', 'admin_user', 'v_donor_status'];
$example = "SELECT bg.group_name, COUNT(*) AS donors\nFROM donor d JOIN blood_group bg ON bg.group_id = d.group_id\nGROUP BY bg.group_name ORDER BY donors DESC";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>BloodLink - Database viewer</title>
<style>
  body { font-family: system-ui, sans-serif; margin: 0; background: #faf6f6; color: #222; }
  header { background: #c4161c; color: #fff; padding: 14px 24px; }
  header a { color: #fff; margin-left: 16px; }
  main { max-width: 1100px; margin: 0 auto; padding: 20px; }
  h2 { margin: 28px 0 8px; font-size: 18px; }
  .mu { color: #777; }
  .tw { overflow-x: auto; background: #fff; border: 1px solid #e5d5d5; border-radius: 8px; max-height: 360px; overflow-y: auto; }
  table { border-collapse: collapse; width: 100%; font-size: 13px; }
  th, td { padding: 6px 10px; border-bottom: 1px solid #f0e4e4; text-align: left; white-space: nowrap; }
  th { background: #f7e9e9; position: sticky; top: 0; }
  textarea { width: 100%; box-sizing: border-box; min-height: 90px; font-family: ui-monospace, monospace; font-size: 13px; padding: 8px; }
  button { background: #c4161c; color: #fff; border: 0; padding: 8px 18px; border-radius: 6px; cursor: pointer; margin-top: 8px; }
  .err { color: #a32d2d; background: #fcebeb; padding: 10px; border-radius: 6px; }
  nav a { margin-right: 10px; font-size: 13px; }
</style>
</head>
<body>
<header><b>BloodLink - MySQL database viewer</b> <a href="index.html">Back to the app</a></header>
<main>
<?php if ($error): ?>
  <p class="err"><?= h($error) ?></p>
<?php else: ?>
  <h2>Run a SELECT query (read only)</h2>
  <form method="post">
    <textarea name="sql" placeholder="SELECT ..."><?= h($sql !== '' ? $sql : $example) ?></textarea>
    <button>Run query</button>
  </form>
  <?php if ($queryError): ?><p class="err"><?= h($queryError) ?></p><?php endif; ?>
  <?php if ($result !== null): ?>
    <h2>Result (<?= count($result) ?> rows)</h2>
    <?= render_table($result) ?>
  <?php endif; ?>

  <h2>Tables</h2>
  <nav>
    <?php foreach ($tables as $t): ?><a href="#t-<?= h($t) ?>"><?= h($t) ?></a><?php endforeach; ?>
  </nav>
  <?php foreach ($tables as $t):
      $count = (int) $pdo->query("SELECT COUNT(*) FROM `$t`")->fetchColumn();
      $rows = $pdo->query("SELECT * FROM `$t` LIMIT 200")->fetchAll();
  ?>
    <h2 id="t-<?= h($t) ?>"><?= h($t) ?> <span class="mu">(<?= $count ?> rows<?= $count > 200 ? ', first 200 shown' : '' ?>)</span></h2>
    <?= render_table($rows) ?>
  <?php endforeach; ?>
<?php endif; ?>
</main>
</body>
</html>
