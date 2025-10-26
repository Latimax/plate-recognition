<?php
ob_start();
$pageTitle = "Edit Vehicle";
include "header.php";
include "sidebar.php";

$errors = [];
$success = false;

// --- Helpers ---
function h($v){ return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }
function normalize_plate($s) { return preg_replace('/[^A-Z0-9]/', '', strtoupper(trim($s ?? ''))); }

// --- Vehicle ID ---
$vehicleId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($vehicleId <= 0) { $errors['general'] = "Invalid vehicle ID."; }

// --- Fetch vehicle ---
$vehicle = empty($errors) ? $db->read("vehicles", "WHERE id = '$vehicleId'") : null;
if (!$vehicle && empty($errors['general'])) {
  $errors['general'] = "Vehicle not found.";
}

// --- Preload plates for dropdown ---
$plates = $db->readAll("plates ORDER BY created_at DESC");

// --- Sticky values (defaults from DB) ---
$selected_plate_id = isset($_POST['plate_id']) ? (int)$_POST['plate_id'] : (int)($vehicle['plate_id'] ?? 0);
$new_plate_text    = $_POST['new_plate_text'] ?? '';

$make         = $_POST['make']          ?? ($vehicle['make'] ?? '');
$model        = $_POST['model']         ?? ($vehicle['model'] ?? '');
$color        = $_POST['color']         ?? ($vehicle['color'] ?? '');
$year         = $_POST['year']          ?? ($vehicle['year'] ?? '');
$owner_name   = $_POST['owner_name']    ?? ($vehicle['owner_name'] ?? '');
$owner_contact= $_POST['owner_contact'] ?? ($vehicle['owner_contact'] ?? '');
$notes        = $_POST['notes']         ?? ($vehicle['notes'] ?? '');

// --- Handle submit ---
if ($_SERVER["REQUEST_METHOD"] === "POST" && $vehicle) {

  // Validate plate source
  if ($selected_plate_id <= 0 && trim($new_plate_text) === '') {
    $errors['plate'] = "Select an existing plate or enter a new plate number.";
  }

  // Validate core fields
  if (trim($make) === '')        { $errors['make'] = "Make is required."; }
  if (trim($model) === '')       { $errors['model'] = "Model is required."; }
  if (trim($color) === '')       { $errors['color'] = "Color is required."; }
  if ($year !== '' && !preg_match('/^\d{4}$/', $year)) {
    $errors['year'] = "Year must be a 4-digit number (e.g., 2023).";
  }
  if (trim($owner_name) === '')  { $errors['owner_name'] = "Owner name is required."; }
  if (trim($owner_contact) === '') { $errors['owner_contact'] = "Owner contact is required."; }

  // Resolve plate_id (create if new plate entered)
  $plate_id = $selected_plate_id;
  if (empty($errors) && trim($new_plate_text) !== '') {
    $norm = normalize_plate($new_plate_text);
    if ($norm === '') {
      $errors['plate'] = "New plate is empty after normalization.";
    } else {
      $existing = $db->read("plates", "WHERE plate_text = '$norm'");
      if ($existing && isset($existing['id'])) {
        $plate_id = (int)$existing['id'];
      } else {
        // Create new plate as 'unknown' status
        try {
          $plate_id = (int)$db->create("plates", [
            'plate_text'   => $norm,
            'status'       => 'unknown',
            'country_code' => null,
            'state_code'   => null
          ]);
        } catch (Exception $e) {
          $errors['plate'] = "Failed to create new plate.";
        }
      }
    }
  }

  // Perform update
  if (empty($errors)) {
    try {
      $data = [
        'plate_id'      => ($plate_id > 0 ? $plate_id : null),
        'make'          => trim($make),
        'model'         => trim($model),
        'color'         => trim($color),
        'year'          => ($year !== '' ? (int)$year : null),
        'owner_name'    => trim($owner_name),
        'owner_contact' => trim($owner_contact),
        'notes'         => ($notes !== '' ? trim($notes) : null),
      ];
      $db->update("vehicles", $data, "id = '$vehicleId'");
      $_SESSION['success'] = 'Vehicle updated successfully';
      header("Location: view-vehicle.php?id=".$vehicleId);
      exit();
    } catch (Exception $e) {
      $errors['general'] = "Failed to update vehicle. Please try again.";
    }
  }
}
?>

<div class="container-fluid">
  <div class="card">
    <div class="card-body">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="card-title fw-semibold mb-0">Edit Vehicle</h5>
        <div>
          <a href="view-vehicle.php?id=<?php echo (int)$vehicleId; ?>" class="btn btn-outline-secondary btn-sm">Cancel</a>
        </div>
      </div>

      <?php if (!empty($_SESSION['success'])): ?>
        <div class="alert alert-success"><?php echo h($_SESSION['success']); unset($_SESSION['success']); ?></div>
      <?php endif; ?>

      <?php if (!empty($errors['general'])): ?>
        <div class="alert alert-danger"><?php echo h($errors['general']); ?></div>
      <?php endif; ?>

      <?php if ($vehicle): ?>
      <div class="card">
        <div class="card-body">
          <form method="POST" action="<?php echo h($_SERVER["PHP_SELF"]).'?id='.(int)$vehicleId; ?>">

            <!-- Plate selection or new plate -->
            <div class="row">
              <div class="col-md-6 mb-3">
                <label for="plate_id" class="form-label">Select Existing Plate</label>
                <select class="form-select" id="plate_id" name="plate_id">
                  <option value="0">— None —</option>
                  <?php if (!empty($plates)): ?>
                    <?php foreach ($plates as $p): ?>
                      <option value="<?php echo (int)$p['id']; ?>" <?php echo ((int)$p['id'] === (int)$selected_plate_id ? 'selected' : ''); ?>>
                        <?php
                          $label = $p['plate_text'];
                          if (!empty($p['status']) && $p['status'] !== 'unknown') $label .= " ({$p['status']})";
                          echo h($label);
                        ?>
                      </option>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </select>
              </div>
              <div class="col-md-6 mb-3">
                <label for="new_plate_text" class="form-label">Or Enter New Plate</label>
                <input type="text" class="form-control" id="new_plate_text" name="new_plate_text"
                       placeholder="e.g., ABC123XY" value="<?php echo h($new_plate_text); ?>">
                <small class="text-muted">Normalized to A–Z and 0–9 automatically.</small>
              </div>
            </div>
            <?php if (!empty($errors['plate'])): ?>
              <div class="text-danger mb-3"><?php echo h($errors['plate']); ?></div>
            <?php endif; ?>

            <!-- Vehicle fields -->
            <div class="row">
              <div class="col-md-6 mb-3">
                <label for="make" class="form-label">Make</label>
                <input type="text" class="form-control" id="make" name="make" value="<?php echo h($make); ?>" required>
                <?php if (!empty($errors['make'])): ?><div class="text-danger"><?php echo h($errors['make']); ?></div><?php endif; ?>
              </div>
              <div class="col-md-6 mb-3">
                <label for="model" class="form-label">Model</label>
                <input type="text" class="form-control" id="model" name="model" value="<?php echo h($model); ?>" required>
                <?php if (!empty($errors['model'])): ?><div class="text-danger"><?php echo h($errors['model']); ?></div><?php endif; ?>
              </div>
            </div>

            <div class="row">
              <div class="col-md-4 mb-3">
                <label for="color" class="form-label">Color</label>
                <input type="text" class="form-control" id="color" name="color" value="<?php echo h($color); ?>" required>
                <?php if (!empty($errors['color'])): ?><div class="text-danger"><?php echo h($errors['color']); ?></div><?php endif; ?>
              </div>
              <div class="col-md-4 mb-3">
                <label for="year" class="form-label">Year (optional)</label>
                <input type="text" class="form-control" id="year" name="year" placeholder="e.g., 2023" value="<?php echo h($year); ?>">
                <?php if (!empty($errors['year'])): ?><div class="text-danger"><?php echo h($errors['year']); ?></div><?php endif; ?>
              </div>
              <div class="col-md-4 mb-3">
                <label for="owner_name" class="form-label">Owner Name</label>
                <input type="text" class="form-control" id="owner_name" name="owner_name" value="<?php echo h($owner_name); ?>" required>
                <?php if (!empty($errors['owner_name'])): ?><div class="text-danger"><?php echo h($errors['owner_name']); ?></div><?php endif; ?>
              </div>
            </div>

            <div class="mb-3">
              <label for="owner_contact" class="form-label">Owner Contact</label>
              <input type="text" class="form-control" id="owner_contact" name="owner_contact" value="<?php echo h($owner_contact); ?>" required>
              <?php if (!empty($errors['owner_contact'])): ?><div class="text-danger"><?php echo h($errors['owner_contact']); ?></div><?php endif; ?>
            </div>

            <div class="mb-3">
              <label for="notes" class="form-label">Notes (optional)</label>
              <textarea class="form-control" id="notes" name="notes" rows="3" placeholder="Remarks…"><?php echo h($notes); ?></textarea>
            </div>

            <button type="submit" class="btn btn-primary">Save Changes</button>
            <a href="view-vehicle.php?id=<?php echo (int)$vehicleId; ?>" class="btn btn-outline-secondary ms-2">Cancel</a>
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
