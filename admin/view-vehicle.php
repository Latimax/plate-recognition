<?php
ob_start(); // Start output buffering
$pageTitle = "View Vehicle";
include "header.php";
include "sidebar.php";

$errors = [];
$success = false;

// Vehicle ID
$vehicleId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($vehicleId <= 0) {
  $errors['general'] = "Invalid vehicle ID.";
}

// Fetch vehicle
$vehicle = $errors ? null : $db->read("vehicles", "WHERE id = '$vehicleId'");
if (!$vehicle && empty($errors['general'])) {
  $errors['general'] = "Vehicle not found.";
}

// Fetch plate (if any)
$plate = null;
if ($vehicle && !empty($vehicle['plate_id'])) {
  $pid = (int)$vehicle['plate_id'];
  $plate = $db->read("plates", "WHERE id = '$pid'");
}

// Handle deletion (optional safety: only via GET with confirm)
if (isset($_GET['delete']) && $vehicle) {
  try {
    $db->delete("vehicles", "id = '$vehicleId'");
    $_SESSION['success'] = 'Vehicle deleted successfully';
    header("Location: vehicles.php");
    exit();
  } catch (Exception $e) {
    $errors['general'] = "Failed to delete vehicle. Please try again.";
  }
}

// Helpers
function h($v) { return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }

$createdAt = '';
if (!empty($vehicle['created_at'])) {
  try {
    $dt = new DateTime($vehicle['created_at']);
    $createdAt = $dt->format('Y-m-d H:i');
  } catch (Throwable $e) {
    $createdAt = $vehicle['created_at'];
  }
}
?>

<div class="container-fluid">
  <div class="card">
    <div class="card-body">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="card-title fw-semibold mb-0">Vehicle Details</h5>
        <div class="d-flex gap-2">
          <a href="vehicles.php" class="btn btn-outline-secondary btn-sm">Back to List</a>
          <?php if ($vehicle): ?>
            <a href="edit-vehicle.php?id=<?php echo (int)$vehicleId; ?>" class="btn btn-primary btn-sm">Edit Vehicle</a>
            <button class="btn btn-danger btn-sm" onclick="confirmDelete(<?php echo (int)$vehicleId; ?>)">Delete</button>
          <?php endif; ?>
        </div>
      </div>

      <?php if (!empty($_SESSION['success'])): ?>
        <div class="alert alert-success"><?php echo h($_SESSION['success']); unset($_SESSION['success']); ?></div>
      <?php endif; ?>

      <?php if (!empty($errors['general'])): ?>
        <div class="alert alert-danger"><?php echo h($errors['general']); ?></div>
      <?php endif; ?>

      <?php if ($vehicle): ?>
        <div class="row g-4">
          <div class="col-lg-6">
            <div class="card h-100">
              <div class="card-body">
                <h6 class="text-muted mb-3">Linked Plate</h6>
                <div class="d-flex align-items-center gap-3">
                  <div>
                    <span class="badge bg-secondary text-uppercase">
                      <?php echo h($plate['plate_text'] ?? 'N/A'); ?>
                    </span>
                  </div>
                  <?php if (!empty($plate['status'])): 
                    $st = strtolower($plate['status']);
                    $badge = ($st === 'blacklist') ? 'danger' : (($st === 'whitelist') ? 'success' : (($st === 'watchlist') ? 'warning' : 'secondary'));
                  ?>
                    <span class="badge bg-<?php echo $badge; ?>"><?php echo h($plate['status']); ?></span>
                  <?php endif; ?>
                </div>

                <div class="mt-3 small text-muted">
                  Country/State:
                  <strong><?php echo h(($plate['country_code'] ?? '—') . (!empty($plate['state_code']) ? ' / '.$plate['state_code'] : '')); ?></strong>
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-6">
            <div class="card h-100">
              <div class="card-body">
                <h6 class="text-muted mb-3">Owner</h6>
                <div class="mb-2">
                  <span class="text-muted">Name:</span>
                  <strong><?php echo h($vehicle['owner_name']); ?></strong>
                </div>
                <div class="mb-2">
                  <span class="text-muted">Contact:</span>
                  <strong><?php echo h($vehicle['owner_contact']); ?></strong>
                </div>
                <div class="mb-2">
                  <span class="text-muted">Created:</span>
                  <strong><?php echo h($createdAt ?: '—'); ?></strong>
                </div>
              </div>
            </div>
          </div>

          <div class="col-12">
            <div class="card">
              <div class="card-body">
                <h6 class="text-muted mb-3">Vehicle Info</h6>
                <div class="row">
                  <div class="col-md-3 mb-3">
                    <div class="text-muted">Make</div>
                    <div class="fw-semibold"><?php echo h($vehicle['make']); ?></div>
                  </div>
                  <div class="col-md-3 mb-3">
                    <div class="text-muted">Model</div>
                    <div class="fw-semibold"><?php echo h($vehicle['model']); ?></div>
                  </div>
                  <div class="col-md-2 mb-3">
                    <div class="text-muted">Color</div>
                    <div class="fw-semibold"><?php echo h($vehicle['color']); ?></div>
                  </div>
                  <div class="col-md-2 mb-3">
                    <div class="text-muted">Year</div>
                    <div class="fw-semibold"><?php echo h($vehicle['year'] ?? '—'); ?></div>
                  </div>
                  <div class="col-md-2 mb-3">
                    <div class="text-muted">ID</div>
                    <div class="fw-semibold">#<?php echo (int)$vehicle['id']; ?></div>
                  </div>
                </div>

                <?php if (!empty($vehicle['notes'])): ?>
                  <div class="mt-3">
                    <div class="text-muted mb-1">Notes</div>
                    <div class="fw-normal"><?php echo nl2br(h($vehicle['notes'])); ?></div>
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
ob_end_flush(); // End output buffering and flush the output
?>

<script>
function confirmDelete(id) {
  if (confirm('Are you sure you want to delete this vehicle?')) {
    window.location.href = 'view-vehicle.php?id=' + id + '&delete=1';
  }
}
</script>
