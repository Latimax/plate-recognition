<?php
// api/dashboard_metrics_basic.php
header('Content-Type: application/json');

require_once __DIR__ . '/../../Database.php';
$db = new Database();

/** helper: run a scalar COUNT/AVG with your readAllCondition signature */
function scalar(Database $db, string $sql, $default = 0) {
  // pass SQL as the 2nd argument (the method uses $condition)
  $rows = $db->readAllCondition('', $sql);
  if (!$rows || !isset($rows[0])) return $default;
  $row = $rows[0];
  return $row['c'] ?? $row['avgc'] ?? $default;
}

try {
  // --- KPIs ---
  $kpis = [
    'total_plates' => (int) scalar($db, "SELECT COUNT(*) AS c FROM plates"),
    'whitelist'    => (int) scalar($db, "SELECT COUNT(*) AS c FROM plates WHERE status='whitelist'"),
    'blacklist'    => (int) scalar($db, "SELECT COUNT(*) AS c FROM plates WHERE status='blacklist'"),
    'vehicles'     => (int) scalar($db, "SELECT COUNT(*) AS c FROM vehicles"),
    'users'        => (int) scalar($db, "SELECT COUNT(*) AS c FROM users"),
  ];

  // --- Series: plates status breakdown ---
  $labels = ['unknown','whitelist','blacklist','watchlist'];
  $vals   = array_fill(0, count($labels), 0);

  $rows = $db->readAllCondition('', "
    SELECT COALESCE(NULLIF(TRIM(status),''),'unknown') AS status, COUNT(*) AS c
    FROM plates
    GROUP BY status
  ");
  if ($rows) {
    foreach ($rows as $r) {
      $st = strtolower($r['status']);
      $i = array_search($st, $labels, true);
      if ($i !== false) $vals[$i] = (int)$r['c'];
    }
  }

  // --- Series: vehicles by make (top 8) ---
  $makeLabels = []; $makeValues = [];
  $rows = $db->readAllCondition('', "
    SELECT COALESCE(NULLIF(TRIM(make),''),'Unknown') AS mk, COUNT(*) AS c
    FROM vehicles
    GROUP BY mk
    ORDER BY c DESC
    LIMIT 8
  ");
  if ($rows) {
    foreach ($rows as $r) { $makeLabels[] = $r['mk']; $makeValues[] = (int)$r['c']; }
  }

  // --- Series: users by role ---
  $roleLabels = []; $roleValues = [];
  $rows = $db->readAllCondition('', "
    SELECT COALESCE(NULLIF(TRIM(role),''),'user') AS rl, COUNT(*) AS c
    FROM users
    GROUP BY rl
    ORDER BY c DESC
  ");
  if ($rows) {
    foreach ($rows as $r) { $roleLabels[] = $r['rl']; $roleValues[] = (int)$r['c']; }
  }

  echo json_encode([
    'kpis' => $kpis,
    'series' => [
      'plates_status'  => ['labels' => $labels, 'values' => $vals],
      'vehicles_make'  => ['labels' => $makeLabels,  'values' => $makeValues],
      'users_role'     => ['labels' => $roleLabels,  'values' => $roleValues],
    ],
  ]);
} catch (Throwable $e) {
  http_response_code(500);
  echo json_encode(['error' => 'Failed to load metrics', 'details' => $e->getMessage()]);
}
