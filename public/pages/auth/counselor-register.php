
<?php

ini_set('display_errors', '0');
ini_set('log_errors', '1');

require_once dirname(__DIR__, 3) . '/config/app.php';
require_once dirname(__DIR__, 3) . '/config/database.php';

$token = $_GET['token'] ?? '';

if (
    !is_string($token) ||
    !preg_match('/^[a-f0-9]{64}$/', $token)
) {
    header('Location: counselor-invite-expired.php');
    exit;
}

$tokenHash = hash('sha256', $token);

$stmt = $pdo->prepare(
    "SELECT email
     FROM counselor_invitations
     WHERE token_hash = :token_hash
       AND used_at IS NULL
       AND expires_at > CURRENT_TIMESTAMP
     LIMIT 1"
);

$stmt->execute([
    'token_hash' => $tokenHash
]);

$invitation = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$invitation) {
    header('Location: counselor-invite-expired.php');
    exit;
}

$email = $invitation['email'];
?>

<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CampusPulse — Counselor Registration</title>

  <script>
    (function () {
      const theme = localStorage.getItem("campulse_theme") || "light";
      document.documentElement.setAttribute("data-theme", theme);
    })();
  </script>

  <link rel="stylesheet" href="../../assets/css/app.css" />
</head>
<body>
  <div class="auth-shell">
    <header class="auth-header">
      <div class="brand-badge">
        <span class="brand-dot">~</span>
        <span>CampusPulse</span>
      </div>
      <a href="login.php" class="btn" style="text-decoration: none; padding: 8px 14px;">
        Back to Sign In
      </a>
    </header>

    <main class="screen active">
      <div class="center-box">
        <div class="status-card" style="text-align: left;">
          <h1 style="font-size: 1.6rem; margin-bottom: 6px;">
            Counselor Registration
          </h1>

          <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 18px;">
            Complete your counselor account registration using the invitation sent to your email.
          </p>

          <div
            id="registerMessage"
            style="display: none; margin-bottom: 14px; padding: 10px 12px; border-radius: 8px; font-size: 0.85rem;"
          ></div>

          <form id="counselorRegisterForm">
            <div class="field-group">
              <label for="regName">Full Name</label>
              <input
                id="regName"
                name="display_name"
                type="text"
                placeholder="Your full name"
                maxlength="100"
                required
              />
            </div>

            <div class="field-group">
              <label for="regEmail">Invited Email</label>
              <input
                id="regEmail"
                type="email"
                value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"
                readonly
              />
            </div>

            <div class="field-group">
              <label for="regPassword">Password</label>
              <input
                id="regPassword"
                name="password"
                type="password"
                minlength="8"
                placeholder="Create a password"
                required
              />
            </div>

            <div class="field-group">
              <label for="regConfirmPassword">Confirm Password</label>
              <input
                id="regConfirmPassword"
                name="confirm_password"
                type="password"
                minlength="8"
                placeholder="Re-enter your password"
                required
              />
            </div>

            <input
              type="hidden"
              id="invitationToken"
              value="<?= htmlspecialchars($token, ENT_QUOTES, 'UTF-8') ?>"
            />

            <button
              id="btnCounselorRegister"
              type="submit"
              class="btn btn-primary"
              style="width: 100%; margin-top: 6px;"
            >
              Create Counselor Account
            </button>
          </form>

          <p style="color: var(--text-muted); font-size: 0.85rem; margin-top: 16px; text-align: center;">
            Already registered? 
            <a href="login.php" style="color: var(--text-primary); font-weight: 600;">
              Sign in
            </a>
          </p>
        </div>
      </div>
    </main>

    <footer class="auth-footer">
      <span>Compliant with RA 10173, the Data Privacy Act</span>
      <span>Counselor Portal Registration</span>
    </footer>
  </div>

    <script src="../../assets/javascript/jquery.js"></script>
    <script src="../../assets/javascript/counselor-register.js"></script>
</body>
</html>
