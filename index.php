<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CivicWater | Login</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body { display: flex; align-items: center; justify-content: center; height: 100vh; background-color: var(--bg-main); }
        .login-card { width: 100%; max-width: 400px; }
        .form-group { margin-bottom: 1.5rem; }
        input { width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 6px; }
    </style>
</head>
<body>

<div class="card login-card">
    <div style="text-align:center; margin-bottom: 2rem;">
        <h2 style="color: #1e3a8a; margin:0; letter-spacing: 1px;">CIVICWATER</h2>
        <p style="color: var(--text-muted); font-size: 0.9rem;">Official Billing Management System</p>
    </div>

    <?php if (isset($_GET['error'])): ?>
        <div style="background: #fee2e2; color: #b91c1c; padding: 10px; border-radius: 6px; margin-bottom: 1.5rem; font-size: 0.85rem; text-align: center; border: 1px solid #fecaca;">
            <?php echo htmlspecialchars($_GET['error']); ?>
        </div>
    <?php endif; ?>

    <form action="login_process.php" method="POST">
    <div class="form-group">
        <label style="display:block; margin-bottom:5px; font-weight:600;">Account Number or Username</label>
        <input type="text" name="username" placeholder="e.g. ACC-1001" required>
    </div>
    <div class="form-group">
        <label style="display:block; margin-bottom:5px; font-weight:600;">Password</label>
        <input type="password" name="password" placeholder="Enter password" required>
    </div>
    <button type="submit" class="btn btn-primary" style="width: 100%; font-weight: bold; background: #1e3a8a;">Log In</button>
</form>

    <div style="margin-top: 25px; text-align: center; border-top: 1px solid #e2e8f0; padding-top: 20px;">
        <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 10px;">New to CivicWater?</p>
        <a href="register.php" style="color: #1e3a8a; text-decoration: none; font-weight: 600; font-size: 0.9rem;">Create an Account</a>
    </div>
</div>

</body>
</html>