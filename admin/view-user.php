<?php
ob_start();
$pageTitle = "View User";
include "header.php";
include "sidebar.php";

$errors = [];
$uid = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($uid <= 0) $errors['general'] = "Invalid user ID.";

$user = empty($errors) ? $db->read("users", "WHERE id = '$uid'") : null;
if (!$user && empty($errors['general'])) $errors['general'] = "User not found.";

function h($v){ return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }
function dtfmt($v){ if(empty($v))return ''; try{return (new DateTime($v))->format('Y-m-d H:i');}catch(Throwable $e){return $v;} }
?>

<div class="container-fluid">
  <div class="card">
    <div class="card-body">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="card-title fw-semibold mb-0">User Details</h5>
        <div class="d-flex gap-2">
          <a href="users.php" class="btn btn-outline-secondary btn-sm">Back to Users</a>
          <?php if ($user): ?>
            <a href="edit-user.php?id=<?php echo (int)$uid; ?>" class="btn btn-primary btn-sm">Edit User</a>
          <?php endif; ?>
        </div>
      </div>

      <?php if (!empty($errors['general'])): ?>
        <div class="alert alert-danger"><?php echo h($errors['general']); ?></div>
      <?php endif; ?>

      <?php if ($user): ?>
        <div class="row g-4">
          <div class="col-lg-6">
            <div class="card h-100">
              <div class="card-body">
                <h6 class="text-muted mb-3">Profile</h6>
                <div class="mb-2"><span class="text-muted">Full Name:</span> <strong><?php echo h($user['name']); ?></strong></div>
                <div class="mb-2"><span class="text-muted">Email:</span> <strong><?php echo h($user['email']); ?></strong></div>
               <div class="mb-2"><span class="text-muted">Role:</span> <span class="badge bg-secondary text-uppercase"><?php echo h($user['role'] ?: 'user'); ?></span></div>
                <div class="mt-2 small text-muted">Created: <strong><?php echo h(dtfmt($user['created_at'] ?? '')); ?></strong></div>
              </div>
            </div>
          </div>

          <div class="col-lg-6">
            <div class="card h-100">
              <div class="card-body">
                <h6 class="text-muted mb-3">Actions</h6>
                <a href="edit-user.php?id=<?php echo (int)$uid; ?>" class="btn btn-primary btn-sm">Edit</a>
                <button class="btn btn-danger btn-sm ms-2" onclick="confirmDelete(<?php echo (int)$uid; ?>)">Delete</button>
                <p class="text-muted mt-3 mb-0"><small>Deleting a user cannot be undone.</small></p>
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
  if (confirm('This will permanently delete the user. Continue?')) {
    window.location.href = 'users.php?delete=1&id=' + id;
  }
}
</script>
