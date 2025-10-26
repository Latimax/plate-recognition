<?php
ob_start();
$pageTitle = "Edit User";
include "header.php";
include "sidebar.php";

$errors = [];
$uid = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($uid <= 0) $errors['general'] = "Invalid user ID.";

// Fetch existing
$user = empty($errors) ? $db->read("users", "WHERE id = '$uid'") : null;
if (!$user && empty($errors['general'])) $errors['general'] = "User not found.";

function h($v){ return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }

$full_name = $_POST['full_name'] ?? ($user['name'] ?? '');
$email     = $_POST['email'] ?? ($user['email'] ?? '');
$role      = $_POST['role'] ?? ($user['role'] ?? 'user');
$password  = $_POST['password'] ?? '';
$confirm   = $_POST['confirm'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $user) {
  // Validate
  if (trim($full_name) === '') $errors['full_name'] = "Full name is required.";
  if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = "Valid email is required.";
  $allowed_roles = ['user','operator'];
  if (!in_array($role, $allowed_roles, true)) $errors['role'] = "Invalid role.";

  // Unique email (other users)
  if (empty($errors)) {
    $exists = $db->read("users", "WHERE email = '$email' AND id != '$uid'");
    if ($exists) $errors['email'] = "Another user already uses this email.";
  }

  // Password (optional)
  $setPassword = false;
  if ($password !== '' || $confirm !== '') {
    if ($password === '' || $confirm === '') $errors['password'] = "Enter both password and confirmation.";
    elseif ($password !== $confirm) $errors['password'] = "Passwords do not match.";
    else $setPassword = true;
  }

  if (empty($errors)) {
    try {
      $payload = [
        'name'  => trim($full_name),
        'email'      => trim($email),
        'role'       => $role,
      ];
      if ($setPassword) $payload['password'] = password_hash($password, PASSWORD_BCRYPT);

      $db->update("users", $payload, "id = '$uid'");
      $_SESSION['success'] = "User updated successfully.";
      header("Location: view-user.php?id=".$uid);
      exit();
    } catch (Exception $e) {
      $errors['general'] = "Failed to update user. Please try again.";
    }
  }
}
?>

<div class="container-fluid">
  <div class="card">
    <div class="card-body">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="card-title fw-semibold mb-0">Edit User</h5>
        <div>
          <a href="view-user.php?id=<?php echo (int)$uid; ?>" class="btn btn-outline-secondary btn-sm">Cancel</a>
        </div>
      </div>

      <?php if (!empty($errors['general'])): ?>
        <div class="alert alert-danger"><?php echo h($errors['general']); ?></div>
      <?php endif; ?>

      <?php if ($user): ?>
      <div class="card">
        <div class="card-body">
          <form method="POST" action="<?php echo h($_SERVER['PHP_SELF']).'?id='.(int)$uid; ?>">
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label" for="full_name">Full Name</label>
                <input type="text" class="form-control" id="full_name" name="full_name" value="<?php echo h($full_name); ?>" required>
                <?php if (!empty($errors['full_name'])): ?><div class="text-danger"><?php echo h($errors['full_name']); ?></div><?php endif; ?>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label" for="email">Email</label>
                <input type="email" class="form-control" id="email" name="email" value="<?php echo h($email); ?>" required>
                <?php if (!empty($errors['email'])): ?><div class="text-danger"><?php echo h($errors['email']); ?></div><?php endif; ?>
              </div>
            </div>

            <div class="row">
             
              <div class="col-md-6 mb-3">
                <label class="form-label" for="role">Role</label>
                <select class="form-select" id="role" name="role" required>
                  <option value="user" <?php echo $role==='user'?'selected':''; ?>>User</option>
                  <option value="operator" <?php echo $role==='operator'?'selected':''; ?>>Operator</option>
                </select>
                <?php if (!empty($errors['role'])): ?><div class="text-danger"><?php echo h($errors['role']); ?></div><?php endif; ?>
              </div>
            </div>

            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label" for="password">New Password (optional)</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="Leave blank to keep current">
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label" for="confirm">Confirm New Password</label>
                <input type="password" class="form-control" id="confirm" name="confirm" placeholder="Leave blank to keep current">
                <?php if (!empty($errors['password'])): ?><div class="text-danger"><?php echo h($errors['password']); ?></div><?php endif; ?>
              </div>
            </div>

            <button type="submit" class="btn btn-primary">Save Changes</button>
            <a href="view-user.php?id=<?php echo (int)$uid; ?>" class="btn btn-outline-secondary ms-2">Cancel</a>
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
