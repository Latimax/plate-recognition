<?php
ob_start(); // Start output buffering
$pageTitle = "Add Plate";
include "header.php";
include "sidebar.php";

$errors = [];
$success = false;

// Helper: normalize plate (A–Z, 0–9 only)
function normalize_plate($s) {
  return preg_replace('/[^A-Z0-9]/', '', strtoupper(trim($s ?? '')));
}

// Defaults for sticky form
$plate_text   = $_POST['plate_text']   ?? '';
$status       = $_POST['status']       ?? 'unknown';
$country_code = $_POST['country_code'] ?? '';
$state_code   = $_POST['state_code']   ?? '';
$notes        = $_POST['notes']        ?? '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  // Sanitize / normalize
  $plate_text_norm = normalize_plate($plate_text);

  // Validate
  if ($plate_text_norm === '') {
    $errors['plate_text'] = "Plate number is required.";
  }
  // Optional: simple format expectation (loose). Adjust as needed.
  // if ($plate_text_norm !== '' && !preg_match('/^[A-Z0-9]{4,12}$/', $plate_text_norm)) {
  //   $errors['plate_text'] = "Plate must be 4–12 characters (A–Z, 0–9).";
  // }

  $allowed_status = ['unknown','whitelist','blacklist','watchlist'];
  if (!in_array($status, $allowed_status, true)) {
    $errors['status'] = "Invalid status.";
  }

  // Uniqueness check
  if (empty($errors)) {
    $existing = $db->read("plates", "WHERE plate_text = '{$plate_text_norm}'");
    if ($existing) {
      $errors['general'] = "This plate already exists.";
    }
  }

  // Insert
  if (empty($errors)) {
    try {
      $db->create("plates", [
        'plate_text'   => $plate_text_norm,
        'status'       => $status,
        'country_code' => ($country_code !== '' ? strtoupper(trim($country_code)) : null),
        'state_code'   => ($state_code !== '' ? strtoupper(trim($state_code)) : null),
        'notes'        => ($notes !== '' ? trim($notes) : null),
      ]);
      $_SESSION['success'] = 'Plate added successfully';
      header("Location: plates.php");
      exit();
    } catch (Exception $e) {
      $errors['general'] = "Failed to add plate. Please try again.";
    }
  }
}
?>

<div class="container-fluid">
  <div class="card">
    <div class="card-body">
      <h5 class="card-title fw-semibold mb-4">Add New Plate</h5>

      <?php if (!empty($errors['general'])): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($errors['general']); ?></div>
      <?php endif; ?>

      <div class="card">
        <div class="card-body">
          <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
            <div class="row">
              <div class="col-md-6 mb-3">
                <label for="plate_text" class="form-label">Plate Number</label>
                <input
                  type="text"
                  class="form-control"
                  id="plate_text"
                  name="plate_text"
                  placeholder="e.g., ABC-123-XY"
                  value="<?php echo htmlspecialchars($plate_text); ?>"
                  required
                />
                <small class="text-muted">We’ll normalize to A–Z and 0–9 (no spaces/hyphens) before saving.</small>
                <?php if (!empty($errors['plate_text'])): ?>
                  <div class="text-danger"><?php echo htmlspecialchars($errors['plate_text']); ?></div>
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
                  <div class="text-danger"><?php echo htmlspecialchars($errors['status']); ?></div>
                <?php endif; ?>
              </div>
            </div>

            <div class="row">
              <div class="col-md-6 mb-3">
                <label for="country_code" class="form-label">Country Code (optional)</label>
                <input
                  type="text"
                  class="form-control"
                  id="country_code"
                  name="country_code"
                  placeholder="e.g., NG"
                  value="<?php echo htmlspecialchars($country_code); ?>"
                />
                <small class="text-muted">Use ISO alpha-2 if possible (e.g., NG, US, GB).</small>
              </div>

              <div class="col-md-6 mb-3">
                <label for="state_code" class="form-label">State Code (optional)</label>
                <input
                  type="text"
                  class="form-control"
                  id="state_code"
                  name="state_code"
                  placeholder="e.g., KD"
                  value="<?php echo htmlspecialchars($state_code); ?>"
                />
              </div>
            </div>

            <div class="mb-3">
              <label for="notes" class="form-label">Notes (optional)</label>
              <textarea class="form-control" id="notes" name="notes" rows="3"
                placeholder="Add any remarks (e.g., estate permit, vehicle type, etc.)"><?php echo htmlspecialchars($notes); ?></textarea>
            </div>

            <button type="submit" class="btn btn-primary">Add Plate</button>
            <a href="plates.php" class="btn btn-outline-secondary ms-2">Cancel</a>
          </form>
        </div>
      </div>

    </div>
  </div>
</div>

<?php
include "footer.php";
ob_end_flush(); // End output buffering and flush the output
?>
