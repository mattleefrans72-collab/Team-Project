<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Settings - Make-It-All</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="\..\TeamProjectManage/public/style/nav.css">
<link rel="stylesheet" href="\..\TeamProjectManage/public/style/settings/settings.view.css">
</head>
<body>

<?php view('partials/nav.php') ?>


<div class="main-content" id="mainContent">
    <nav class="navbar bg-light px-4">
        <div class="container-fluid">
            <div class="navbar-brand">
                <button class="sidebar-toggle-inline me-3" id="sidebarToggleInline">
                    <i class="fas fa-bars"></i>
                </button>
                <img src="\..\TeamProjectManage/public/images/logo.png" alt="Make-It-All logo" width="40" class="me-2">
                <span class="fw-semibold">Settings</span>
            </div>
        </div>
    </nav>

    <div class="settings-container">
       
        <?php view('settings/settings_sidebar.php') ?>
        
        <div class="settings-content">
        
            <div class="settings-section active" id="profile">
                <h2 class="mb-4">Reset Password</h2>
                <p class="text-muted">Click reset to generate a new password for that user.</p>

                <?php if (!empty($success)): ?>
                  <div class="alert alert-success">
                      <?= htmlspecialchars($success) ?>
                  </div>
                <?php endif; ?>

                <div class="card shadow-sm">
                  <div class="card-body">
                    <table class="table align-middle">
                      <thead>
                        <tr>
                          <th>Email</th>
                          <th class="text-end">Action</th>
                        </tr>
                      </thead>
                      <tbody>
                      <?php foreach (($users ?? []) as $user): ?>
                        <tr>
                          <td><?= htmlspecialchars($user['email']) ?></td>
                          <td class="text-end">
                            <form method="post" action="/TeamProjectManage/public/index.php/settings/reset" onsubmit="return confirm('Reset password for <?= htmlspecialchars($user['email']) ?>?');" class="d-inline"                            >
                              <input type="hidden" name="email" value="<?= htmlspecialchars($user['email']) ?>">
                              <button type="submit" class="btn btn-sm btn-danger">
                                <i class="fa fa-key me-1"></i> Reset
                              </button>
                            </form>
                          </td>
                        </tr>
                      <?php endforeach; ?>  
                      </tbody>
                    </table>
                  </div>
                </div>
              
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>
<?php requireModule(['nav', 'settings/settings.sidebar']) ?>
</body>
</html> 