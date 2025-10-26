<?php
ob_start();
$pageTitle = "Add User";
include "header.php";
include "sidebar.php";

$errors = [];
$success = false;

$full_name = $_POST['full_name'] ?? '';
$email     = $_POST['email'] ?? '';
$role      = $_POST['role'] ?? 'user';
$password  = $_POST['password'] ?? '';
$confirm   = $_POST['confirm'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // basic validation
  if (trim($full_name) === '') $errors['full_name'] = "Full name is required.";
  if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = "Valid email is required.";
  if ($password === '' || $confirm === '') $errors['password'] = "Password and confirmation are required.";
  elseif ($password !== $confirm) $errors['password'] = "Passwords do not match.";

  // role
  $allowed_roles = ['user','operator'];
  if (!in_array($role, $allowed_roles, true)) $errors['role'] = "Invalid role.";

  // unique email
  if (empty($errors)) {
    $existing = $db->read("users", "WHERE email = '$email'");
    if ($existing) $errors['email'] = "A user with this email already exists.";
  }

  if (empty($errors)) {
    try {
      $db->create("users", [
        'name'  => trim($full_name),
        'email'      => trim($email),
        'role'       => $role,
        'password_hash'   => password_hash($password, PASSWORD_BCRYPT),
        'created_at' => date('Y-m-d H:i:s'),
      ]);
      $_SESSION['success'] = "User added successfully.";
      header("Location: users.php");
      exit();
    } catch (Exception $e) {
      $errors['general'] = "Failed to add user. Please try again.";
    }
  }
}

function h($v){ return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }
?>

<div class="container-fluid">
  <div class="card">
    <div class="card-body">
      <h5 class="card-title fw-semibold mb-4">Add New User</h5>

      <?php if (!empty($errors['general'])): ?>
        <div class="alert alert-danger"><?php echo h($errors['general']); ?></div>
      <?php endif; ?>

      <div class="card">
        <div class="card-body">
          <form method="POST" action="<?php echo h($_SERVER['PHP_SELF']); ?>">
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
                <label class="form-label" for="password">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label" for="confirm">Confirm Password</label>
                <input type="password" class="form-control" id="confirm" name="confirm" required>
                <?php if (!empty($errors['password'])): ?><div class="text-danger"><?php echo h($errors['password']); ?></div><?php endif; ?>
              </div>
            </div>

            <button type="submit" class="btn btn-primary">Add User</button>
            <a href="users.php" class="btn btn-outline-secondary ms-2">Cancel</a>
          </form>
        </div>
      </div>

    </div>
  </div>
</div>

<?php
include "footer.php";
ob_end_flush();
?>
