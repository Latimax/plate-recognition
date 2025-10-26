<?php
$pageTitle = "Plates";
include "header.php";
include "sidebar.php";

$errors = [];
$success = false;

/* Handle deletion */
if (isset($_GET['delete']) && isset($_GET['id'])) {
    $plateId = (int)$_GET['id'];
    try {
        // Optional: prevent delete if vehicles are linked (safer)
        $hasVehicles = $db->readAllCondition('', "SELECT 1 FROM vehicles WHERE plate_id = {$plateId} LIMIT 1");
        if ($hasVehicles) {
            $errors[] = "Cannot delete plate: it is linked to one or more vehicles.";
        } else {
            $db->delete("plates", "id = '{$plateId}'");
            $success = true;
        }
    } catch (Exception $e) {
        $errors[] = "Failed to delete plate.";
    }
}

/* Fetch plates with vehicles count */
$sql = "
  SELECT
    p.id,
    p.plate_text,
    COALESCE(NULLIF(TRIM(p.status),''),'unknown') AS status,
    p.country_code,
    p.state_code,
    p.created_at,
    COUNT(v.id) AS vehicles_count
  FROM plates p
  LEFT JOIN vehicles v ON v.plate_id = p.id
  GROUP BY p.id, p.plate_text, p.status, p.country_code, p.state_code, p.created_at
  ORDER BY p.created_at DESC
";
$plates = $db->readAllCondition('', $sql) ?? [];

/* Helper */
function h($v){ return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }
?>

<link rel="stylesheet" href="assets/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="assets/css/buttons.dataTables.min.css">

<div class="container-fluid">
  <div class="card">
    <div class="card-body">
      <h5 class="card-title fw-semibold mb-4">
        Plates
        <a href="add-plate.php" class="btn btn-primary btn-sm float-end">Add New Plate</a>
      </h5>

      <?php if ($success): ?>
        <div class="alert alert-success">Plate deleted successfully.</div>
      <?php endif; ?>

      <?php if (!empty($errors)): ?>
        <div class="alert alert-danger mb-3">
          <?php echo implode('<br>', array_map('h', $errors)); ?>
        </div>
      <?php endif; ?>

      <div class="table-responsive">
        <table id="platesTable" class="table text-nowrap align-middle mb-0">
          <thead>
            <tr class="border-2 border-bottom border-primary border-0">
              <th class="ps-0">S/N</th>
              <th>Plate</th>
              <th>Status</th>
              <th>Country/State</th>
              <th>Vehicles</th>
              <th>Created</th>
              <th class="text-center">Actions</th>
            </tr>
          </thead>
          <tbody class="table-group-divider">
            <?php if (!empty($plates)): ?>
              <?php $sn = 1; foreach ($plates as $p): ?>
                <?php
                  $status = strtolower($p['status'] ?? 'unknown');
                  $badge =
                    $status === 'blacklist' ? 'danger' :
                    ($status === 'whitelist' ? 'success' :
                    ($status === 'watchlist' ? 'warning' : 'secondary'));
                  // Format created_at
                  $created = $p['created_at'] ?? '';
                  if ($created) {
                    try { $created = (new DateTime($created))->format('Y-m-d H:i'); } catch (Throwable $e) {}
                  }
                ?>
                <tr>
                  <td class="ps-0 fw-medium"><?php echo $sn++; ?></td>
                  <td><strong><?php echo h($p['plate_text']); ?></strong></td>
                  <td><span class="badge bg-<?php echo $badge; ?> text-uppercase"><?php echo h($status); ?></span></td>
                  <td><?php echo h($p['country_code']); ?><?php echo !empty($p['state_code']) ? ' / '.h($p['state_code']) : ''; ?></td>
                  <td><?php echo (int)$p['vehicles_count']; ?></td>
                  <td><?php echo h($created); ?></td>
                  <td class="text-center">
                    <a href="view-plate.php?id=<?php echo (int)$p['id']; ?>" class="btn btn-info btn-sm">View</a>
                    <a href="edit-plate.php?id=<?php echo (int)$p['id']; ?>" class="btn btn-primary btn-sm">Edit</a>
                    <button class="btn btn-danger btn-sm" onclick="confirmDelete(<?php echo (int)$p['id']; ?>)">Delete</button>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="7" class="text-center text-muted py-4">No plates found.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?php include "footer.php"; ?>

<!-- DataTables JS -->
<script src="assets/js/jquery.dataTables.min.js"></script>
<script src="assets/js/dataTables.buttons.min.js"></script>
<script src="assets/js/jszip.min.js"></script>
<script src="assets/js/pdfmake.min.js"></script>
<script src="assets/js/vfs_fonts.js"></script>
<script src="assets/js/buttons.html5.min.js"></script>
<script src="assets/js/buttons.print.min.js"></script>

<script>
$(document).ready(function() {
  $('#platesTable').DataTable({
    dom: 'Bfrtip',
    buttons: ['csv', 'excel', 'pdf', 'print'],
    order: [[5, 'desc']] // sort by Created desc by default
  });
});

function confirmDelete(id) {
  if (confirm('This will permanently delete the plate. Continue?')) {
    window.location.href = '?delete&id=' + id;
  }
}
</script>
