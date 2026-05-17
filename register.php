<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>CivicWater | Create Account</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body style="display: flex; align-items: center; justify-content: center; min-height: 100vh; background: #f1f5f9; margin: 0; font-family: 'Inter', sans-serif;">

<div class="card" style="width: 100%; max-width: 400px; padding: 40px; background: white; border-radius: 12px; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);">
    
    <div style="text-align: center; margin-bottom: 30px;">
        <h2 style="color: #1e3a8a; margin: 0 0 8px 0; font-size: 1.75rem;">Join CivicWater</h2>
        <p style="color: #64748b; font-size: 0.95rem; margin: 0;">Sign up to view your water bills online.</p>
    </div>

    <?php if (isset($_GET['error'])): ?>
        <div style="background: #fee2e2; color: #b91c1c; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 0.85rem; text-align: center; border: 1px solid #fecaca; font-weight: 500;">
            <?php echo htmlspecialchars($_GET['error']); ?>
        </div>
    <?php endif; ?>

    <form action="register_process.php" method="POST">
        <div class="form-group" style="margin-bottom: 18px;">
            <label style="display:block; margin-bottom:6px; font-weight:600; color: #334155; font-size: 0.9rem;">Full Name</label>
            <input type="text" name="fullname" placeholder="Firstname Lastname" required 
                   style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; box-sizing: border-box; font-size: 1rem;">
        </div>

        <div class="form-group" style="margin-bottom: 18px;">
            <label style="display:block; margin-bottom:6px; font-weight:600; color: #334155; font-size: 0.9rem;">Contact Number</label>
            <input type="text" name="contact" placeholder="09123456789" required 
                   style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; box-sizing: border-box; font-size: 1rem;">
        </div>
        
        <div class="form-group" style="margin-bottom: 18px;">
            <label style="display:block; margin-bottom:6px; font-weight:600; color: #334155; font-size: 0.9rem;">Address</label>
            <input type="text" name="address" placeholder="e.g. Brgy. Poblacion, Asingan" required
                   style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; box-sizing: border-box; font-size: 1rem;">
        </div>

        <div class="form-group" style="margin-bottom: 25px;">
            <label style="display:block; margin-bottom:6px; font-weight:600; color: #334155; font-size: 0.9rem;">Password</label>
            <input type="password" name="password" placeholder="Create a password" required
                   style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; box-sizing: border-box; font-size: 1rem;">
        </div>
        
        <button type="submit" style="width: 100%; padding: 14px; background: #1e3a8a; color: white; border: none; border-radius: 8px; font-weight: 700; font-size: 1rem; cursor: pointer; transition: background 0.2s;">
            Create Account
        </button>

        <p style="text-align: center; color: #94a3b8; font-size: 0.75rem; margin-top: 15px;">
            * An Account Number will be generated for you automatically.
        </p>
    </form>
    
    <p style="text-align: center; margin-top: 30px; font-size: 0.9rem; color: #64748b;">
        Already have an account? <a href="index.php" style="color: #1e3a8a; text-decoration: none; font-weight: 600;">Log in here</a>
    </p>
</div>

<?php if (isset($_SESSION['new_acc'])): ?>
    <script>
        alert("Registration Successful!\n\nIMPORTANT: Your Account Number is <?php echo $_SESSION['new_acc']; ?>.\n\nPlease use this number to log in.");
        window.location.href = "index.php"; // Redirect to login page after they click 'OK'
    </script>
    <?php unset($_SESSION['new_acc']); // Clear the session so it doesn't show again ?>
<?php endif; ?>

</body>
</html>