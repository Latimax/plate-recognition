<?php
ob_start();
$pageTitle = "Edit Plate";
include "header.php";
include "sidebar.php";

$errors = [];
$success = false;

$plateId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($plateId <= 0) { $errors['general'] = "Invalid plate ID."; }

// Fetch existing
$plate = empty($errors) ? $db->read("plates", "WHERE id = '$plateId'") : null;
if (!$plate && empty($errors['general'])) {
  $errors['general'] = "Plate not found.";
}

// Helper: normalize plate text (A–Z, 0–9 only)
function normalize_plate($s) {
  return preg_replace('/[^A-Z0-9]/', '', strtoupper(trim($s ?? '')));
}

// Sticky values (from DB as defaults)
$plate_text   = $_POST['plate_text']   ?? ($plate['plate_text'] ?? '');
$status       = $_POST['status']       ?? ($plate['status'] ?? 'unknown');
$country_code = $_POST['country_code'] ?? ($plate['country_code'] ?? '');
$state_code   = $_POST['state_code']   ?? ($plate['state_code'] ?? '');
$notes        = $_POST['notes']        ?? ($plate['notes'] ?? '');

if ($_SERVER["REQUEST_METHOD"] === "POST" && $plate) {
  $plate_text_norm = normalize_plate($plate_text);
  if ($plate_text_norm === '') {
    $errors['plate_text'] = "Plate number is required.";
  }

  $allowed_status = ['unknown','whitelist','blacklist','watchlist'];
  if (!in_array($status, $allowed_status, true)) {
    $errors['status'] = "Invalid status.";
  }

  // Uniqueness check if text changed
  if (empty($errors) && $plate_text_norm !== $plate['plate_text']) {
    $dupe = $db->read("plates", "WHERE plate_text = '{$plate_text_norm}' AND id != '$plateId'");
    if ($dupe) {
      $errors['general'] = "Another record already uses this plate number.";
    }
  }

  // Update
  if (empty($errors)) {
    try {
      $db->update("plates", [
        'plate_text'   => $plate_text_norm,
        'status'       => $status,
        'country_code' => ($country_code !== '' ? strtoupper(trim($country_code)) : null),
        'state_code'   => ($state_code !== '' ? strtoupper(trim($state_code)) : null),
        'notes'        => ($notes !== '' ? trim($notes) : null),
      ], "id = '$plateId'");

      $_SESSION['success'] = 'Plate updated successfully';
      header("Location: view-plate.php?id=".$plateId);
      exit();
    } catch (Exception $e) {
      $errors['general'] = "Failed to update plate. Please try again.";
    }
  }
}

// Helpers
function h($v){ return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }
?>

<div class="container-fluid">
  <div class="card">
    <div class="card-body">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="card-title fw-semibold mb-0">Edit Plate</h5>
        <div>
          <a href="view-plate.php?id=<?php echo (int)$plateId; ?>" class="btn btn-outline-secondary btn-sm">Cancel</a>
        </div>
      </div>

      <?php if (!empty($_SESSION['success'])): ?>
        <div class="alert alert-success"><?php echo h($_SESSION['success']); unset($_SESSION['success']); ?></div>
      <?php endif; ?>

      <?php if (!empty($errors['general'])): ?>
        <div class="alert alert-danger"><?php echo h($errors['general']); ?></div>
      <?php endif; ?>

      <?php if ($plate): ?>
        <div class="card">
          <div class="card-body">
            <form method="POST" action="<?php echo h($_SERVER["PHP_SELF"]).'?id='.(int)$plateId; ?>">
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label for="plate_text" class="form-label">Plate Number</label>
                  <input type="text" class="form-control" id="plate_text" name="plate_text"
                         value="<?php echo h($plate_text); ?>" required>
                  <small class="text-muted">Stored as A–Z and 0–9 (no spaces/hyphens).</small>
                  <?php if (!empty($errors['plate_text'])): ?>
                    <div class="text-danger"><?php echo h($errors['plate_text']); ?></div>
                  <?php endif; ?>
                </div>

                <div class="col-md-6 mb-3">
                  <label for="status" class="form-label">Status</label>
                  <select class="form-select" id="status" name="status" required>
                    <option value="unknown"  <?php echo $status==='unknown'  ? 'selected' : ''; ?>>Unknown</option>
                    <option value="whitelist"<?php echo $status==='whitelist'? 'selected' : ''; ?>>Whitelist</option>
                    <option value="blacklist"<?php echo $status==='blacklist'? 'selected' : ''; ?>>Blacklist</option>
                    <option value="watchlist"<?php echo $status==='watchlist'? 'selected' : ''; ?>>Watchlist</option>
                  </select>
                  <?php if (!empty($errors['status'])): ?>
                    <div class="text-danger"><?php echo h($errors['status']); ?></div>
                  <?php endif; ?>
                </div>
              </div>

              <div class="row">
                <div class="col-md-6 mb-3">
                  <label for="country_code" class="form-label">Country Code (optional)</label>
                  <input type="text" class="form-control" id="country_code" name="country_code"
                         value="<?php echo h($country_code); ?>" placeholder="e.g., NG">
                </div>
                <div class="col-md-6 mb-3">
                  <label for="state_code" class="form-label">State Code (optional)</label>
                  <input type="text" class="form-control" id="state_code" name="state_code"
                         value="<?php echo h($state_code); ?>" placeholder="e.g., KD">
                </div>
              </div>

              <div class="mb-3">
                <label for="notes" class="form-label">Notes (optional)</label>
                <textarea class="form-control" id="notes" name="notes" rows="3"
                          placeholder="Remarks…"><?php echo h($notes); ?></textarea>
              </div>

              <button type="submit" class="btn btn-primary">Save Changes</button>
              <a href="view-plate.php?id=<?php echo (int)$plateId; ?>" class="btn btn-outline-secondary ms-2">Cancel</a>
            </form>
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
