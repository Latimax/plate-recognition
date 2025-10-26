<?php
ob_start();
$pageTitle = "Settings";
include "header.php";
include "sidebar.php";

$errors = [];
$success = false;

// Load current settings (id=1)
$settings = $db->read("setting", "WHERE id=1");
if (!$settings) {
  $errors['general'] = "Settings record not found (id=1).";
  // Create a blank shell to avoid notices in the form
  $settings = [
    'smtp_user' => '', 'smtp_host' => '', 'smtp_password' => '',
    'symbol' => '', 'site_name' => '', 'site_email' => '',
    'livechat' => '', 'phone' => '', 'call_phone' => '',
    'website' => '', 'address' => '', 'owner' => '',
    'facebook' => '', 'tiktok' => '', 'instagram' => '',
    'youtube' => '', 'twitter' => '', 'discord' => '', 'telegram' => ''
  ];
}

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Required
  $site_name  = trim($_POST['site_name'] ?? '');
  $site_email = trim($_POST['site_email'] ?? '');

  if ($site_name === '')  { $errors['site_name'] = "Site name is required."; }
  if ($site_email === '' || !filter_var($site_email, FILTER_VALIDATE_EMAIL)) {
    $errors['site_email'] = "A valid site email is required.";
  }

  // Optional fields
  $smtp_user  = trim($_POST['smtp_user'] ?? '');
  $smtp_host  = trim($_POST['smtp_host'] ?? '');
  $smtp_password = $_POST['smtp_password'] ?? ''; // do not trim so blank stays blank
  $symbol     = trim($_POST['symbol'] ?? '');
  $livechat   = $_POST['livechat'] ?? ''; // can be HTML/code
  $phone      = trim($_POST['phone'] ?? '');
  $call_phone = trim($_POST['call_phone'] ?? '');
  $website    = trim($_POST['website'] ?? '');
  $address    = trim($_POST['address'] ?? '');
  $owner      = trim($_POST['owner'] ?? '');
  $facebook   = trim($_POST['facebook'] ?? '');
  $tiktok     = trim($_POST['tiktok'] ?? '');
  $instagram  = trim($_POST['instagram'] ?? '');
  $youtube    = trim($_POST['youtube'] ?? '');
  $twitter    = trim($_POST['twitter'] ?? '');
  $discord    = trim($_POST['discord'] ?? '');
  $telegram   = trim($_POST['telegram'] ?? '');

  if (empty($errors)) {
    try {
      $payload = [
        'smtp_user'   => $smtp_user,
        'smtp_host'   => $smtp_host,
        // 'smtp_password' handled below
        'symbol'      => $symbol,
        'site_name'   => $site_name,
        'site_email'  => $site_email,
        'livechat'    => $livechat,
        'phone'       => $phone,
        'call_phone'  => $call_phone,
        'website'     => $website,
        'address'     => $address,
        'owner'       => $owner,
        'facebook'    => $facebook,
        'tiktok'      => $tiktok,
        'instagram'   => $instagram,
        'youtube'     => $youtube,
        'twitter'     => $twitter,
        'discord'     => $discord,
        'telegram'    => $telegram,
      ];

      // Only update smtp_password if a new value is provided
      if ($smtp_password !== '') {
        $payload['smtp_password'] = $smtp_password;
      }

      $db->update("setting", $payload, "id='1'");
      $_SESSION['success'] = "Settings updated successfully.";
      header("Location: settings.php");
      exit();
    } catch (Exception $e) {
      $errors['general'] = "Failed to update settings. Please try again.";
    }
  }
}

// Helper for safe output
function h($v){ return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }
?>

<div class="container-fluid">
  <div class="card">
    <div class="card-body">
      <h5 class="card-title fw-semibold mb-4">Site Settings</h5>

      <?php if (!empty($_SESSION['success'])): ?>
        <div class="alert alert-success"><?php echo h($_SESSION['success']); unset($_SESSION['success']); ?></div>
      <?php endif; ?>

      <?php if (!empty($errors['general'])): ?>
        <div class="alert alert-danger"><?php echo h($errors['general']); ?></div>
      <?php endif; ?>

      <form method="POST" action="<?php echo h($_SERVER['PHP_SELF']); ?>">
        <div class="row">
          <div class="col-lg-6">
            <div class="card mb-4">
              <div class="card-body">
                <h6 class="text-muted mb-3">General</h6>

                <div class="mb-3">
                  <label class="form-label" for="site_name">Site Name <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" id="site_name" name="site_name"
                         value="<?php echo h($_POST['site_name'] ?? $settings['site_name']); ?>" required>
                  <?php if (!empty($errors['site_name'])): ?>
                    <div class="text-danger"><?php echo h($errors['site_name']); ?></div>
                  <?php endif; ?>
                </div>

                <div class="mb-3">
                  <label class="form-label" for="site_email">Site Email <span class="text-danger">*</span></label>
                  <input type="email" class="form-control" id="site_email" name="site_email"
                         value="<?php echo h($_POST['site_email'] ?? $settings['site_email']); ?>" required>
                  <?php if (!empty($errors['site_email'])): ?>
                    <div class="text-danger"><?php echo h($errors['site_email']); ?></div>
                  <?php endif; ?>
                </div>

                <div class="mb-3">
                  <label class="form-label" for="website">Website</label>
                  <input type="text" class="form-control" id="website" name="website"
                         value="<?php echo h($_POST['website'] ?? $settings['website']); ?>">
                </div>

                <div class="mb-3">
                  <label class="form-label" for="owner">Owner</label>
                  <input type="text" class="form-control" id="owner" name="owner"
                         value="<?php echo h($_POST['owner'] ?? $settings['owner']); ?>">
                </div>

                <div class="mb-3">
                  <label class="form-label" for="symbol">Currency Symbol</label>
                  <input type="text" class="form-control" id="symbol" name="symbol" placeholder="e.g., ₦, $, €"
                         value="<?php echo h($_POST['symbol'] ?? $settings['symbol']); ?>">
                </div>

                <div class="mb-3">
                  <label class="form-label" for="address">Address</label>
                  <textarea class="form-control" id="address" name="address" rows="3"><?php echo h($_POST['address'] ?? $settings['address']); ?></textarea>
                </div>

                <div class="mb-3">
                  <label class="form-label" for="livechat">Live Chat Embed (optional)</label>
                  <textarea class="form-control" id="livechat" name="livechat" rows="3"
                            placeholder="Paste widget snippet (e.g., Tawk.to, Crisp)"><?php echo h($_POST['livechat'] ?? $settings['livechat']); ?></textarea>
                  <small class="text-muted">Accepts HTML/JS embed codes.</small>
                </div>

              </div>
            </div>
          </div>

          <div class="col-lg-6">
            <div class="card mb-4">
              <div class="card-body">
                <h6 class="text-muted mb-3">SMTP (Optional)</h6>

                <div class="mb-3">
                  <label class="form-label" for="smtp_host">SMTP Host</label>
                  <input type="text" class="form-control" id="smtp_host" name="smtp_host"
                         value="<?php echo h($_POST['smtp_host'] ?? $settings['smtp_host']); ?>">
                </div>

                <div class="mb-3">
                  <label class="form-label" for="smtp_user">SMTP User</label>
                  <input type="text" class="form-control" id="smtp_user" name="smtp_user"
                         value="<?php echo h($_POST['smtp_user'] ?? $settings['smtp_user']); ?>">
                </div>

                <div class="mb-3">
                  <label class="form-label" for="smtp_password">SMTP Password</label>
                  <div class="input-group">
                    <input type="password" class="form-control" id="smtp_password" name="smtp_password"
                           placeholder="Leave blank to keep current">
                    <button class="btn btn-outline-secondary" type="button" onclick="togglePw()">Show</button>
                  </div>
                  <small class="text-muted">Leave blank to keep the existing password.</small>
                </div>
              </div>
            </div>

            <div class="card mb-4">
              <div class="card-body">
                <h6 class="text-muted mb-3">Contacts (Optional)</h6>

                <div class="mb-3">
                  <label class="form-label" for="phone">Primary Phone</label>
                  <input type="text" class="form-control" id="phone" name="phone"
                         value="<?php echo h($_POST['phone'] ?? $settings['phone']); ?>">
                </div>

                <div class="mb-3">
                  <label class="form-label" for="call_phone">Alternate Phone</label>
                  <input type="text" class="form-control" id="call_phone" name="call_phone"
                         value="<?php echo h($_POST['call_phone'] ?? $settings['call_phone']); ?>">
                </div>

                <h6 class="text-muted mb-3 mt-4">Social Links (Optional)</h6>

                <div class="row g-3">
                  <div class="col-md-6">
                    <label class="form-label" for="facebook">Facebook</label>
                    <input type="text" class="form-control" id="facebook" name="facebook"
                           value="<?php echo h($_POST['facebook'] ?? $settings['facebook']); ?>">
                  </div>
                  <div class="col-md-6">
                    <label class="form-label" for="instagram">Instagram</label>
                    <input type="text" class="form-control" id="instagram" name="instagram"
                           value="<?php echo h($_POST['instagram'] ?? $settings['instagram']); ?>">
                  </div>
                  <div class="col-md-6">
                    <label class="form-label" for="twitter">Twitter/X</label>
                    <input type="text" class="form-control" id="twitter" name="twitter"
                           value="<?php echo h($_POST['twitter'] ?? $settings['twitter']); ?>">
                  </div>
                  <div class="col-md-6">
                    <label class="form-label" for="youtube">YouTube</label>
                    <input type="text" class="form-control" id="youtube" name="youtube"
                           value="<?php echo h($_POST['youtube'] ?? $settings['youtube']); ?>">
                  </div>
                  <div class="col-md-6">
                    <label class="form-label" for="tiktok">TikTok</label>
                    <input type="text" class="form-control" id="tiktok" name="tiktok"
                           value="<?php echo h($_POST['tiktok'] ?? $settings['tiktok']); ?>">
                  </div>
                  <div class="col-md-6">
                    <label class="form-label" for="discord">Discord</label>
                    <input type="text" class="form-control" id="discord" name="discord"
                           value="<?php echo h($_POST['discord'] ?? $settings['discord']); ?>">
                  </div>
                  <div class="col-md-6">
                    <label class="form-label" for="telegram">Telegram</label>
                    <input type="text" class="form-control" id="telegram" name="telegram"
                           value="<?php echo h($_POST['telegram'] ?? $settings['telegram']); ?>">
                  </div>
                </div>

              </div>
            </div>
          </div>
        </div>

        <button type="submit" class="btn btn-primary">Update Settings</button>
      </form>
    </div>
  </div>
</div>

<?php
include "footer.php";
ob_end_flush();
?>

<script>
function togglePw() {
  const el = document.getElementById('smtp_password');
  if (!el) return;
  el.type = (el.type === 'password') ? 'text' : 'password';
}
</script>
