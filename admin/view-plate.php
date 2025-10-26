<?php
ob_start();
$pageTitle = "View Plate";
include "header.php";
include "sidebar.php";

$errors = [];
$success = false;

$plateId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($plateId <= 0) { $errors['general'] = "Invalid plate ID."; }

// Fetch plate
$plate = empty($errors) ? $db->read("plates", "WHERE id = '$plateId'") : null;
if (!$plate && empty($errors['general'])) {
  $errors['general'] = "Plate not found.";
}

// Optional delete (blocks if linked vehicles exist)
if (isset($_GET['delete']) && $plate) {
  try {
    $linked = $db->readAll("vehicles", "WHERE plate_id = '$plateId' LIMIT 1");
    if (!empty($linked)) {
      $errors['general'] = "Cannot delete: vehicles are linked to this plate.";
    } else {
      $db->delete("plates", "id = '$plateId'");
      $_SESSION['success'] = 'Plate deleted successfully';
      header("Location: plates.php");
      exit();
    }
  } catch (Exception $e) {
    $errors['general'] = "Failed to delete plate. Please try again.";
  }
}

// Fetch linked vehicles (if any)
$vehicles = [];
if ($plate) {
  $vehicles = $db->readAll("vehicles", "WHERE plate_id = '$plateId' ORDER BY created_at DESC");
}

// Helpers
function h($v){ return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }
function statusBadge($st) {
  $st = strtolower($st ?? 'unknown');
  return $st === 'blacklist' ? 'danger' : ($st === 'whitelist' ? 'success' : ($st === 'watchlist' ? 'warning' : 'secondary'));
}

// Format created date
$createdAt = '';
if (!empty($plate['created_at'])) {
  try { $createdAt = (new DateTime($plate['created_at']))->format('Y-m-d H:i'); } catch (Throwable $e) { $createdAt = $plate['created_at']; }
}
?>

<div class="container-fluid">
  <div class="card">
    <div class="card-body">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="card-title fw-semibold mb-0">Plate Details</h5>
        <div class="d-flex gap-2">
          <a href="plates.php" class="btn btn-outline-secondary btn-sm">Back to Plates</a>
          <?php if ($plate): ?>
            <a href="edit-plate.php?id=<?php echo (int)$plateId; ?>" class="btn btn-primary btn-sm">Edit Plate</a>
            <button class="btn btn-danger btn-sm" onclick="confirmDelete(<?php echo (int)$plateId; ?>)">Delete</button>
          <?php endif; ?>
        </div>
      </div>

      <?php if (!empty($_SESSION['success'])): ?>
        <div class="alert alert-success"><?php echo h($_SESSION['success']); unset($_SESSION['success']); ?></div>
      <?php endif; ?>

      <?php if (!empty($errors['general'])): ?>
        <div class="alert alert-danger"><?php echo h($errors['general']); ?></div>
      <?php endif; ?>

      <?php if ($plate): ?>
        <div class="row g-4">
          <div class="col-lg-6">
            <div class="card h-100">
              <div class="card-body">
                <h6 class="text-muted mb-3">Plate</h6>
                <div class="d-flex align-items-center gap-3">
                  <span class="badge bg-secondary text-uppercase fs-6 px-3 py-2"><?php echo h($plate['plate_text']); ?></span>
                  <span class="badge bg-<?php echo statusBadge($plate['status']); ?> text-uppercase"><?php echo h($plate['status'] ?: 'unknown'); ?></span>
                </div>
                <div class="mt-3 small text-muted">
                  Country / State:
                  <strong><?php echo h(($plate['country_code'] ?: '—') . (!empty($plate['state_code']) ? ' / '.$plate['state_code'] : '')); ?></strong>
                </div>
                <?php if (!empty($createdAt)): ?>
                  <div class="mt-1 small text-muted">Created: <strong><?php echo h($createdAt); ?></strong></div>
                <?php endif; ?>
                <?php if (!empty($plate['notes'])): ?>
                  <div class="mt-3">
                    <div class="text-muted mb-1">Notes</div>
                    <div><?php echo nl2br(h($plate['notes'])); ?></div>
                  </div>
                <?php endif; ?>
              </div>
            </div>
          </div>

          <div class="col-lg-6">
            <div class="card h-100">
              <div class="card-body">
                <h6 class="text-muted mb-3">Linked Vehicles (<?php echo count($vehicles); ?>)</h6>
                <?php if (empty($vehicles)): ?>
                  <div class="text-muted">No vehicles linked to this plate.</div>
                <?php else: ?>
                  <div class="table-responsive">
                    <table class="table align-middle mb-0">
                      <thead class="table-light">
                        <tr>
                          <th>Make</th>
                          <th>Model</th>
                          <th>Color</th>
                          <th>Owner</th>
                          <th></th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php foreach ($vehicles as $v): ?>
                          <tr>
                            <td><?php echo h($v['make']); ?></td>
                            <td><?php echo h($v['model']); ?></td>
                            <td><?php echo h($v['color']); ?></td>
                            <td><?php echo h($v['owner_name']); ?></td>
                            <td class="text-end">
                              <a href="view-vehicle.php?id=<?php echo (int)$v['id']; ?>" class="btn btn-sm btn-outline-primary">View</a>
                            </td>
                          </tr>
                        <?php endforeach; ?>
                      </tbody>
                    </table>
                  </div>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php
include "footer.php";
ob_end_flush();
?>

<script>
function confirmDelete(id) {
  if (confirm('This will permanently delete the plate (only if no vehicles are linked). Continue?')) {
    window.location.href = 'view-plate.php?id=' + id + '&delete=1';
  }
}
</script>
