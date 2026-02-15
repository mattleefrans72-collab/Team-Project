<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Forgot Password - Make-It-All</title>

  <!-- Same libs as your login page -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="\..\TeamProjectManage\public\style\session\session.view.css">
</head>

<body>
  <div class="login-container">
    <div class="login-left">
      <div class="login-illustration">
        <i class="fas fa-unlock-alt"></i>
      </div>
      <h1>Make-It-All</h1>
      <p>Productivity &amp; Knowledge Management System</p>
    </div>

    <div class="login-right">
      <div class="login-header">
        <h2>Forgot Password</h2>
        <p>Enter your email and we'll send a reset request to your manager.</p>
      </div>
      <?php if (!empty($success)): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
      <?php endif; ?>

      <form method="post" action="/TeamProjectManage/public/index.php/forgot-password">
        <div class="mb-3">
          <label class="form-label">Corporate Email Address</label>
          <div class="input-group">
            <span class="input-group-text">
              <i class="fas fa-envelope"></i>
            </span>
            <input type="email" name="email" class="form-control" placeholder="name@make-it-all.co.uk" required autocomplete="email" value="<?= old('email') ?>">
          </div>
          <?php if (isset($errors["email"])) : ?>
              <p class="error-message mt-1 mb-2"><?= $errors["email"]?></p>
            <?php endif; ?>
          <small class="text-muted d-block mt-2">
            If the email exists, we'll send a request to your manager for password reset.
          </small>
        </div>

        <button type="submit" class="btn btn-login w-100">
          <i class="fas fa-paper-plane me-2"></i> Send Reset Request To Manager
        </button>
      </form>

      <div class="text-center mt-4">
        <a href="/TeamProjectManage/public/" class="forgot-password">
          <i class="fas fa-arrow-left me-2"></i> Back to Login
        </a>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
