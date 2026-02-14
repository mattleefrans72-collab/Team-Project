<!DOCTYPE html>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title>Confirm Password - Make-It-All</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="\..\TeamProjectManage/public/style/settings/settings.view.css">
  <link rel="stylesheet" href="\..\TeamProjectManage/public/style/session/session.view.css">
</head>

<body>
<div class="login-container">
  <div class="login-left">
    <h1>Make-It-All</h1>
    <p>Productivity & Knowledge Management System</p>
  </div>

  <div class="login-right">
    <div class="login-header">
      <h2>Confirm Password</h2>
      <p>For security reasons, please re-enter your password</p>
    </div>

    <?php if (!empty($error)): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post" action="/TeamProjectManage/public/index.php/settings/confirm-password">
      <div class="mb-3">
        <label class="form-label">Password</label>
        <div class="input-group">
          <span class="input-group-text">
            <i class="fa fa-lock"></i>
          </span>
          <input type="password" name="password" class="form-control" required autofocus id="confirmPassword">
          <span class="input-group-text password-toggle" id="togglePassword">
            <i class="fa fa-eye"></i>
          </span>
        </div>
      </div>

      <button class="btn btn-login w-100">
        Continue
      </button>
    </form>
  </div>
</div>

<script>
const toggle = document.getElementById('togglePassword');
const input = document.getElementById('confirmPassword');

toggle.addEventListener('click', () => {
  const isPassword = input.type === 'password';
  input.type = isPassword ? 'text' : 'password';
  toggle.querySelector('i').classList.toggle('fa-eye');
  toggle.querySelector('i').classList.toggle('fa-eye-slash');
});
</script>
</body>
</html>
