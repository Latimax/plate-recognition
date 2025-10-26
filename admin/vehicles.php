<?php
$pageTitle = "Vehicles";
include "header.php";
include "sidebar.php";

$errors = [];
$success = false;

// Handle deletion
if (isset($_GET['delete']) && isset($_GET['id'])) {
    $vehicleId = (int)$_GET['id'];
    try {
        $db->delete("vehicles", "id = '$vehicleId'");
        $success = true;
    } catch (Exception $e) {
        $errors[] = "Failed to delete vehicle.";
    }
}

// Fetch all vehicles
$vehicles = $db->readAll("vehicles ORDER BY created_at DESC");
?>

<link rel="stylesheet" href="assets/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="assets/css/buttons.dataTables.min.css">

<div class="container-fluid">
  <div class="card">
    <div class="card-body">
      <h5 class="card-title fw-semibold mb-4">
        Vehicle List
        <a href="add-vehicle.php" class="btn btn-primary btn-sm float-end">Add New Vehicle</a>
      </h5>

      <?php if ($success): ?>
        <div class="alert alert-success">Vehicle deleted successfully.</div>
      <?php endif; ?>

      <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
          <?php echo implode('<br>', $errors); ?>
        </div>
      <?php endif; ?>

      <div class="table-responsive">
        <table id="vehiclesTable" class="table text-nowrap align-middle mb-0">
          <thead>
            <tr class="border-2 border-bottom border-primary border-0">
              <th scope="col" class="ps-0">S/N</th>
              <th scope="col">Plate Number</th>
              <th scope="col">Make</th>
              <th scope="col">Model</th>
              <th scope="col">Color</th>
              <th scope="col">Owner</th>
              <th scope="col">Contact</th>
              <th scope="col" class="text-center">Actions</th>
            </tr>
          </thead>
          <tbody class="table-group-divider">
            <?php $sn = 1; ?>
            <?php if (!empty($vehicles)): ?>
              <?php foreach ($vehicles as $vehicle): ?>
                <tr>
                  <td class="ps-0 fw-medium"><?php echo $sn++; ?></td>
                  <td>
                    <?php
                    $plate = '';
                    if (!empty($vehicle['plate_id'])) {
                        $plateData = $db->read("plates", "WHERE id = " . (int)$vehicle['plate_id']);
                        $plate = $plateData['plate_text'] ?? 'N/A';
                    }
                    echo htmlspecialchars($plate);
                    ?>
                  </td>
                  <td><?php echo htmlspecialchars($vehicle['make']); ?></td>
                  <td><?php echo htmlspecialchars($vehicle['model']); ?></td>
                  <td><?php echo htmlspecialchars($vehicle['color']); ?></td>
                  <td><?php echo htmlspecialchars($vehicle['owner_name']); ?></td>
                  <td><?php echo htmlspecialchars($vehicle['owner_contact']); ?></td>
                  <td class="text-center">
                    <a href="view-vehicle.php?id=<?php echo $vehicle['id']; ?>" class="btn btn-info btn-sm">View</a>
                    <button class="btn btn-danger btn-sm" onclick="confirmDelete(<?php echo $vehicle['id']; ?>)">Delete</button>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="8" class="text-center text-muted py-4">No vehicles found.</td>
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
  $('#vehiclesTable').DataTable({
    dom: 'Bfrtip',
    buttons: ['csv', 'excel', 'pdf', 'print']
  });
});

function confirmDelete(id) {
  if (confirm('Are you sure you want to delete this vehicle?')) {
    window.location.href = '?delete&id=' + id;
  }
}
</script>
