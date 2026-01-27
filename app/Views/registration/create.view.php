<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login - Make-It-All</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="/TeamProjectManage/public/style/session/session.view.css">
</head>
<body>

<div class="login-container">
    <div class="login-left">
        <div class="login-illustration">
            <i class="fas fa-tasks"></i>
        </div>
        <h1>Make-It-All</h1>
        <p>Productivity & Knowledge Management System</p>
        
    </div>

    <div class="login-right">
        <div class="login-header">
            <h2>Register!</h2>
            <p>Please register to your account</p>
        </div>

        <div class="logout-message" id="logoutMessage">
            <i class="fas fa-check-circle me-2"></i>You have been successfully logged out.
        </div>

        <form id="loginForm" action="" method="POST" autocomplete="off">
            <div class="mb-3">
                <label for="email" class="form-label">Corporate Email Address</label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="fas fa-envelope"></i>
                    </span>
                    <input type="text" class="form-control" id="email" name="email" placeholder="your.name@make-it-all.com" value="<?= old("email")?>">
                </div>
                <small class="text-muted">Must be a @make-it-all.co.uk email address</small>
            </div>
            <?php if (isset($errors["email"])) : ?>
              <p class="error-message"><?= $errors["email"]?></p>
            <?php endif; ?>

            <div class="mb-2">
                <label for="password" class="form-label">Password</label>
                <div id="strengthWrapper">
                  <div id="strengthBar" style="height: 8px; width: 100%;">
                    <div id="strengthFill" style="height: 100%; width: 0%; background-color: red;"></div>
                  </div>
                  <small id="strengthMessage" style="font-weight: bold;"></small>
                </div>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="fas fa-lock"></i>
                    </span>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" autocomplete="new-password">
                    <span class="input-group-text password-toggle" id="togglePassword">
                        <i class="fas fa-eye"></i>
                    </span>
                </div>
            </div>
            <div class="mb-2">
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="fas fa-lock"></i>
                    </span>
                    <input type="password" class="form-control" id="password2" name="password2" placeholder="Re enter your password" autocomplete="new-password">
                    <span class="input-group-text password-toggle" id="togglePassword">
                        <i class="fas fa-eye"></i>
                    </span>
                </div>
            </div>
            <?php if (isset($errors["password"])) : ?>
              <p class="error-message"><?= $errors["password"]?></p>
            <?php endif; ?>

            <button type="submit" class="btn btn-login">
                <i class="fas fa-sign-in-alt me-2"></i>Register
            </button>
        </form>

        <div class="text-center">
            <p class="text-muted mt-3">
                Have an account? <a href="/TeamProjectManage/public/" class="forgot-password">Login</a>
            </p>
        </div>

        <div class="divider">
            <span>Need Help?</span>
        </div>

        <div class="text-center">
            <p class="text-muted mb-0">
                Contact IT Support: <a href="mailto:support@make-it-all.co.uk" class="forgot-password">support@make-it-all.co.uk</a>
            </p>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>
<?php requireModule(['session/login.view']) ?>
</body>
</html>