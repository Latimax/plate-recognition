<?php
ob_start();
$pageTitle = "My Profile";
include "header.php";
include "sidebar.php";

if (!isset($_SESSION['admin'])) {
  header("Location: admin/"); // or your login page
  exit();
}

$errors = [];
$success = false;

$adminId = (int) $_SESSION['admin'];

// Fetch current admin
$admin = $db->read("admins", "WHERE id = '$adminId'");
if (!$admin) {
  $errors['general'] = "Admin record not found.";
}

// Helpers
function h($v){ return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }
function dtfmt($v) {
  if (empty($v)) return '';
  try { return (new DateTime($v))->format('Y-m-d H:i'); } catch (Throwable $e) { return $v; }
}

// Sticky values
$username = $_POST['username'] ?? ($admin['username'] ?? '');
$role     = $admin['role'] ?? 'user';

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $admin) {
  $username = trim($username);
  $current_password = $_POST['current_password'] ?? '';
  $new_password     = $_POST['new_password'] ?? '';
  $confirm_password = $_POST['confirm_password'] ?? '';

  // Username validation
  if ($username === '') {
    $errors['username'] = "Username is required.";
  } else {
    // Uniqueness (other admins)
    $exists = $db->read("admins", "WHERE username = '$username' AND id != '$adminId'");
    if ($exists) {
      $errors['username'] = "This username is already taken.";
    }
  }

  // Password change flow (optional)
  $shouldChangePassword = ($new_password !== '' || $confirm_password !== '');
  if ($shouldChangePassword) {
    if ($new_password === '' || $confirm_password === '') {
      $errors['password'] = "Enter both new password and confirmation.";
    } elseif ($new_password !== $confirm_password) {
      $errors['password'] = "New password and confirmation do not match.";
    }
    // verify current password
    if (empty($errors['password'])) {
      if ($current_password === '') {
        $errors['password'] = "Current password is required to change your password.";
      } else {
        // verify hash
        $storedHash = $admin['password'] ?? '';
        if (!$storedHash || !password_verify($current_password, $storedHash)) {
          $errors['password'] = "Current password is incorrect.";
        }
      }
    }
  }

  // If no errors, update
  if (empty($errors)) {
    try {
      $payload = [
        'username'   => $username,
        'updated_at' => date('Y-m-d H:i:s'),
      ];
      if ($shouldChangePassword) {
        $payload['password'] = password_hash($new_password, PASSWORD_BCRYPT);
      }
      $db->update("admins", $payload, "id = '$adminId'");
      $_SESSION['success'] = "Profile updated successfully.";
      header("Location: my-profile.php");
      exit();
    } catch (Exception $e) {
      $errors['general'] = "Failed to update profile. Please try again.";
    }
  }
}
?>

<div class="container-fluid">
  <div class="card">
    <div class="card-body">
      <h5 class="card-title fw-semibold mb-4">My Profile</h5>

      <?php if (!empty($_SESSION['success'])): ?>
        <div class="alert alert-success"><?php echo h($_SESSION['success']); unset($_SESSION['success']); ?></div>
      <?php endif; ?>

      <?php if (!empty($errors['general'])): ?>
        <div class="alert alert-danger"><?php echo h($errors['general']); ?></div>
      <?php endif; ?>

      <?php if ($admin): ?>
      <div class="row g-4">
        <!-- Account Card -->
        <div class="col-lg-6">
          <div class="card h-100">
            <div class="card-body">
              <h6 class="text-muted mb-3">Account</h6>
              <form method="POST" action="<?php echo h($_SERVER['PHP_SELF']); ?>">
                <div class="mb-3">
                  <label class="form-label" for="username">Username</label>
                  <input type="text" class="form-control" id="username" name="username"
                         value="<?php echo h($username); ?>" required>
                  <?php if (!empty($errors['username'])): ?>
                    <div class="text-danger"><?php echo h($errors['username']); ?></div>
                  <?php endif; ?>
                </div>

                <div class="mb-3">
                  <label class="form-label">Role</label>
                  <input type="text" class="form-control" value="<?php echo h($role); ?>" disabled>
                  <small class="text-muted">Role cannot be changed.</small>
                </div>

                <div class="row">
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Created</label>
                    <input type="text" class="form-control" value="<?php echo h(dtfmt($admin['created_at'] ?? '')); ?>" disabled>
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Last Updated</label>
                    <input type="text" class="form-control" value="<?php echo h(dtfmt($admin['updated_at'] ?? '')); ?>" disabled>
                  </div>
                </div>

                <hr class="my-4">

                <h6 class="text-muted mb-3">Change Password (optional)</h6>

                <div class="mb-3">
                  <label class="form-label" for="current_password">Current Password</label>
                  <input type="password" class="form-control" id="current_password" name="current_password"
                         placeholder="Required to change password">
                </div>

                <div class="mb-3">
                  <label class="form-label" for="new_password">New Password</label>
                  <input type="password" class="form-control" id="new_password" name="new_password" placeholder="Enter new password">
                </div>

                <div class="mb-3">
                  <label class="form-label" for="confirm_password">Confirm New Password</label>
                  <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Retype new password">
                  <?php if (!empty($errors['password'])): ?>
                    <div class="text-danger"><?php echo h($errors['password']); ?></div>
                  <?php endif; ?>
                </div>

                <button type="submit" class="btn btn-primary">Update Profile</button>
              </form>
            </div>
          </div>
        </div>

        <!-- Info / Tips Card -->
        <div class="col-lg-6">
          <div class="card h-100">
            <div class="card-body">
              <h6 class="text-muted mb-3">Security Tips</h6>
              <ul class="mb-0">
                <li>Use a unique, strong password you don’t reuse elsewhere.</li>
                <li>Change your password regularly and after any security concern.</li>
                <li>Do not share your account or leave sessions open on shared devices.</li>
              </ul>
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
