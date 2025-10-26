<?php
$pageTitle = "Users";
include "header.php";
include "sidebar.php";

$errors = [];
$success = false;

/* Handle deletion */
if (isset($_GET['delete']) && isset($_GET['id'])) {
  $uid = (int)$_GET['id'];
  try {
    // (Optional) Prevent deleting yourself
    if (isset($_SESSION['admin']) && (int)$_SESSION['admin'] === $uid) {
      $errors[] = "You cannot delete your own account.";
    } else {
      $db->delete("users", "id = '$uid'");
      $success = true;
    }
  } catch (Exception $e) {
    $errors[] = "Failed to delete user.";
  }
}

/* Fetch all users */
$users = $db->readAll("users ORDER BY created_at DESC") ?? [];

/* Helpers */
function h($v){ return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }
function dtfmt($v){ if(empty($v))return ''; try{return (new DateTime($v))->format('Y-m-d H:i');}catch(Throwable $e){return $v;} }
?>

<link rel="stylesheet" href="assets/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="assets/css/buttons.dataTables.min.css">

<div class="container-fluid">
  <div class="card">
    <div class="card-body">
      <h5 class="card-title fw-semibold mb-4">
        Users
        <a href="add-user.php" class="btn btn-primary btn-sm float-end">Add New User</a>
      </h5>

      <?php if ($success): ?>
        <div class="alert alert-success">User deleted successfully.</div>
      <?php endif; ?>

      <?php if (!empty($errors)): ?>
        <div class="alert alert-danger"><?php echo implode('<br>', array_map('h',$errors)); ?></div>
      <?php endif; ?>

      <div class="table-responsive">
        <table id="usersTable" class="table text-nowrap align-middle mb-0">
          <thead>
            <tr class="border-2 border-bottom border-primary border-0">
              <th class="ps-0">S/N</th>
              <th>Full Name</th>
              <th>Email</th>
              <th>Role</th>
              <th>Created</th>
              <th class="text-center">Actions</th>
            </tr>
          </thead>
          <tbody class="table-group-divider">
            <?php if (!empty($users)): $sn=1; foreach($users as $u): ?>
              <tr>
                <td class="ps-0 fw-medium"><?php echo $sn++; ?></td>
                <td><?php echo h($u['name']); ?></td>
                <td><?php echo h($u['email']); ?></td>
                <td><span class="badge bg-secondary text-uppercase"><?php echo h($u['role'] ?: 'user'); ?></span></td>
                <td><?php echo h(dtfmt($u['created_at'] ?? '')); ?></td>
                <td class="text-center">
                  <a href="view-user.php?id=<?php echo (int)$u['id']; ?>" class="btn btn-info btn-sm">View</a>
                  <a href="edit-user.php?id=<?php echo (int)$u['id']; ?>" class="btn btn-primary btn-sm">Edit</a>
                  <button class="btn btn-danger btn-sm" onclick="confirmDelete(<?php echo (int)$u['id']; ?>)">Delete</button>
                </td>
              </tr>
            <?php endforeach; else: ?>
              <tr><td colspan="7" class="text-center text-muted py-4">No users found.</td></tr>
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
$(function() {
  $('#usersTable').DataTable({
    dom: 'Bfrtip',
    buttons: ['csv','excel','pdf','print'],
    order: [[5, 'desc']]
  });
});
function confirmDelete(id) {
  if (confirm('This will permanently delete the user. Continue?')) {
    window.location.href = '?delete&id=' + id;
  }
}
</script>
