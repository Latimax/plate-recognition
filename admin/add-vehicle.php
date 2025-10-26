<?php
ob_start(); // Start output buffering
$pageTitle = "Vehicles";
include "header.php";
include "sidebar.php";
$pageTitle = "Add New Vehicle";

$adminId = isset($_SESSION['admin']) ? (int)$_SESSION['admin'] : 0;

$errors = [];
$success = false;

// Helper: normalize plate (A–Z, 0–9)
function normalize_plate($s) {
  return preg_replace('/[^A-Z0-9]/', '', strtoupper(trim($s ?? '')));
}

// Preload plates list for dropdown
$plates = $db->readAll("plates ORDER BY created_at DESC");

// Handle submit
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $selected_plate_id = isset($_POST['plate_id']) ? (int)$_POST['plate_id'] : 0;
    $new_plate_text    = normalize_plate($_POST['new_plate_text'] ?? '');

    $make        = trim($_POST['make'] ?? '');
    $model       = trim($_POST['model'] ?? '');
    $color       = trim($_POST['color'] ?? '');
    $year        = trim($_POST['year'] ?? '');
    $owner_name  = trim($_POST['owner_name'] ?? '');
    $owner_contact = trim($_POST['owner_contact'] ?? '');

    // Validate plate source
    if ($selected_plate_id <= 0 && $new_plate_text === '') {
        $errors['plate'] = "Select an existing plate or enter a new plate number.";
    }

    // Validate other fields
    if ($make === '')        { $errors['make'] = "Vehicle make is required."; }
    if ($model === '')       { $errors['model'] = "Vehicle model is required."; }
    if ($color === '')       { $errors['color'] = "Color is required."; }
    if ($year !== '' && !preg_match('/^\d{4}$/', $year)) {
        $errors['year'] = "Year must be a 4-digit number (e.g., 2023).";
    }
    if ($owner_name === '')  { $errors['owner_name'] = "Owner name is required."; }
    if ($owner_contact === '') { $errors['owner_contact'] = "Owner contact is required."; }

    // Resolve plate_id (create if new plate)
    $plate_id = 0;
    if (empty($errors)) {
        if ($new_plate_text !== '') {
            // Check if plate exists
            $existing = $db->read("plates", "WHERE plate_text = '$new_plate_text'");
            if ($existing && isset($existing['id'])) {
                $plate_id = (int)$existing['id'];
            } else {
                // Create new plate with default status 'unknown'
                $plate_id = (int)$db->create("plates", [
                    'plate_text'   => $new_plate_text,
                    'status'       => 'unknown',
                    'country_code' => null,
                    'state_code'   => null
                ]);
            }
        } else {
            $plate_id = $selected_plate_id;
        }

        if ($plate_id <= 0) {
            $errors['plate'] = "Failed to resolve plate ID.";
        }
    }

    // Insert vehicle
    if (empty($errors)) {
        try {
            $data = [
                'plate_id'      => $plate_id,
                'make'          => $make,
                'model'         => $model,
                'color'         => $color,
                'year'          => ($year !== '' ? (int)$year : null),
                'owner_name'    => $owner_name,
                'owner_contact' => $owner_contact
            ];
            $db->create("vehicles", $data);
            $_SESSION['success'] = 'Vehicle added successfully';
            header("Location: vehicles.php");
            exit();
        } catch (Exception $e) {
            $errors['general'] = "Failed to add vehicle. Please try again.";
        }
    }
}
?>

<div class="container-fluid">
  <div class="card">
    <div class="card-body">
      <h5 class="card-title fw-semibold mb-4">Add New Vehicle</h5>

      <?php if (!empty($errors['general'])): ?>
        <div class="alert alert-danger"><?php echo $errors['general']; ?></div>
      <?php endif; ?>

      <div class="card">
        <div class="card-body">
          <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
            <!-- Plate selection or new plate -->
            <div class="row">
              <div class="col-md-6 mb-3">
                <label for="plate_id" class="form-label">Select Existing Plate</label>
                <select class="form-select" id="plate_id" name="plate_id">
                  <option value="0">— None —</option>
                  <?php if (!empty($plates)): ?>
                    <?php foreach ($plates as $p): ?>
                      <option value="<?php echo (int)$p['id']; ?>">
                        <?php
                          $label = $p['plate_text'];
                          if (!empty($p['status']) && $p['status'] !== 'unknown') $label .= " ({$p['status']})";
                          echo htmlspecialchars($label);
                        ?>
                      </option>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </select>
              </div>
              <div class="col-md-6 mb-3">
                <label for="new_plate_text" class="form-label">Or Enter New Plate</label>
                <input type="text" class="form-control" id="new_plate_text" name="new_plate_text"
                       placeholder="e.g., ABC123XY" value="<?php echo htmlspecialchars($_POST['new_plate_text'] ?? $_SESSION['plate'] ?? ''); ?>">
                <small class="text-muted">We’ll normalize to A–Z and 0–9 automatically.</small>
              </div>
            </div>
            <?php if (!empty($errors['plate'])): ?>
              <span class="text-danger d-block mb-3"><?php echo $errors['plate']; ?></span>
            <?php endif; ?>

            <div class="row">
              <div class="col-md-6 mb-3">
                <label for="make" class="form-label">Make</label>
                <input type="text" class="form-control" id="make" name="make"
                       value="<?php echo htmlspecialchars($_POST['make'] ?? ''); ?>" required>
                <?php if (!empty($errors['make'])): ?>
                  <span class="text-danger"><?php echo $errors['make']; ?></span>
                <?php endif; ?>
              </div>

              <div class="col-md-6 mb-3">
                <label for="model" class="form-label">Model</label>
                <input type="text" class="form-control" id="model" name="model"
                       value="<?php echo htmlspecialchars($_POST['model'] ?? ''); ?>" required>
                <?php if (!empty($errors['model'])): ?>
                  <span class="text-danger"><?php echo $errors['model']; ?></span>
                <?php endif; ?>
              </div>
            </div>

            <div class="row">
              <div class="col-md-4 mb-3">
                <label for="color" class="form-label">Color</label>
                <input type="text" class="form-control" id="color" name="color"
                       value="<?php echo htmlspecialchars($_POST['color'] ?? ''); ?>" required>
                <?php if (!empty($errors['color'])): ?>
                  <span class="text-danger"><?php echo $errors['color']; ?></span>
                <?php endif; ?>
              </div>

              <div class="col-md-4 mb-3">
                <label for="year" class="form-label">Year (optional)</label>
                <input type="text" class="form-control" id="year" name="year" placeholder="e.g., 2023"
                       value="<?php echo htmlspecialchars($_POST['year'] ?? ''); ?>">
                <?php if (!empty($errors['year'])): ?>
                  <span class="text-danger"><?php echo $errors['year']; ?></span>
                <?php endif; ?>
              </div>

              <div class="col-md-4 mb-3">
                <label for="owner_name" class="form-label">Owner Name</label>
                <input type="text" class="form-control" id="owner_name" name="owner_name"
                       value="<?php echo htmlspecialchars($_POST['owner_name'] ?? ''); ?>" required>
                <?php if (!empty($errors['owner_name'])): ?>
                  <span class="text-danger"><?php echo $errors['owner_name']; ?></span>
                <?php endif; ?>
              </div>
            </div>

            <div class="mb-3">
              <label for="owner_contact" class="form-label">Owner Contact</label>
              <input type="text" class="form-control" id="owner_contact" name="owner_contact"
                     value="<?php echo htmlspecialchars($_POST['owner_contact'] ?? ''); ?>" required>
              <?php if (!empty($errors['owner_contact'])): ?>
                <span class="text-danger"><?php echo $errors['owner_contact']; ?></span>
              <?php endif; ?>
            </div>

            <button type="submit" class="btn btn-primary">Add Vehicle</button>
            <a href="vehicles.php" class="btn btn-outline-secondary ms-2">Cancel</a>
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
