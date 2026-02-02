<?php
session_start();
include "../config/db.php";

// If already logged in, redirect
if (isset($_SESSION['user_id'], $_SESSION['role'])) {
    header("Location: ../{$_SESSION['role']}/dashboard.php");
    exit();
}

$role = $_GET['role'] ?? '';
$error = '';

// Login handling
if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $role_post = trim($_POST['role']);

    if (!$username || !$password || !$role_post) {
        $error = "All fields are required.";
    } else {
        $stmt = $conn->prepare("SELECT * FROM users WHERE username=? AND role=? AND status=1 LIMIT 1");
        $stmt->bind_param("ss", $username, $role_post);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['name'] = $user['name'];

            header("Location: ../{$user['role']}/dashboard.php");
            exit();
        } else {
            $error = "Invalid username or password for {$role_post}.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $role ? ucfirst($role) : 'Login' ?> | EduSystem</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
/* Reset & Base */
* { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
body { height: 100vh; display: flex; justify-content: center; align-items: center; background: linear-gradient(135deg, #667eea, #764ba2); }

/* Container Card */
.login-card {
    background: rgba(255,255,255,0.98);
    border-radius: 20px;
    padding: 50px 40px;
    width: 100%;
    max-width: 420px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.2);
    animation: fadeIn 0.8s ease forwards;
    opacity: 0;
    transform: translateY(20px);
}

/* Logo */
.login-logo { display: flex; justify-content: center; align-items: center; margin-bottom: 25px; }
.logo-circle { width: 70px; height: 70px; border-radius: 50%; background: linear-gradient(135deg, #667eea, #764ba2); display: flex; justify-content: center; align-items: center; color: #fff; font-size: 30px; }
.login-header { text-align: center; margin-bottom: 30px; }
.login-header h2 { font-size: 28px; color: #333; margin-bottom: 8px; }
.login-header p { color: #666; font-size: 15px; }
.role-badge { display: inline-block; background: #667eea; color: #fff; padding: 5px 15px; border-radius: 15px; font-size: 13px; margin-top: 5px; text-transform: uppercase; letter-spacing: 0.5px; }

/* Form */
.login-form { width: 100%; }
.form-group { position: relative; margin-bottom: 25px; }
.input-icon { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #667eea; font-size: 18px; }
.form-control {
    width: 100%;
    padding: 14px 15px 14px 50px;
    border-radius: 12px;
    border: 2px solid #e1e5e9;
    font-size: 15px;
    background: #f9f9f9;
    color: #333;
    transition: all 0.3s ease;
}
.form-control:focus { border-color: #667eea; background: #fff; outline: none; box-shadow: 0 0 0 3px rgba(102,126,234,0.1); }

.password-toggle {
    position: absolute; right: 15px; top: 50%; transform: translateY(-50%);
    border: none; background: none; cursor: pointer; color: #999; font-size: 17px;
}

.login-button {
    width: 100%; padding: 16px; background: linear-gradient(135deg, #667eea, #764ba2);
    color: #fff; border: none; border-radius: 12px; font-size: 16px; font-weight: 600;
    cursor: pointer; transition: all 0.3s ease; display: flex; justify-content: center; align-items: center; gap: 10px;
}
.login-button:hover { transform: translateY(-2px); box-shadow: 0 10px 20px rgba(102,126,234,0.3); }

/* Error message */
.error-message { background: #fee; color: #e74c3c; padding: 12px; border-radius: 12px; margin-top: 15px; display: flex; align-items: center; gap: 8px; border: 1px solid #fcc; }

/* Role Selector */
.role-selector { display: flex; justify-content: center; gap: 10px; margin-top: 20px; }
.role-link { padding: 6px 12px; background: #f0f2f5; border-radius: 8px; color: #666; text-decoration: none; font-size: 13px; transition: all 0.3s ease; }
.role-link:hover { background: #667eea; color: #fff; }

/* Animations */
@keyframes fadeIn { to { opacity: 1; transform: translateY(0); } }

@media(max-width:480px){
    .login-card { padding: 40px 25px; }
    .login-header h2 { font-size: 24px; }
}
</style>
</head>
<body>

<div class="login-card">
    <div class="login-logo">
        <div class="logo-circle"><i class="fas fa-graduation-cap"></i></div>
    </div>
    <div class="login-header">
        <h2><?= $role ? ucfirst($role) : 'Login' ?></h2>
        <p>Sign in to access your dashboard</p>
        <?php if($role): ?><div class="role-badge"><?= ucfirst($role) ?> Access</div><?php endif; ?>
    </div>

    <form method="POST" class="login-form">
        <input type="hidden" name="role" value="<?= htmlspecialchars($role) ?>">

        <div class="form-group">
            <div class="input-icon"><i class="fas fa-user"></i></div>
            <input type="text" name="username" class="form-control" placeholder="Username" required
                   value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>">
        </div>

        <div class="form-group">
            <div class="input-icon"><i class="fas fa-lock"></i></div>
            <input type="password" name="password" id="password" class="form-control" placeholder="Password" required>
            <button type="button" class="password-toggle" id="togglePassword"><i class="fas fa-eye"></i></button>
        </div>

        <button type="submit" name="login" class="login-button">
            <i class="fas fa-sign-in-alt"></i> Login
        </button>

        <?php if ($error): ?>
        <div class="error-message">
            <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?>
        </div>
        <?php endif; ?>

        <div class="role-selector">
            <a href="?role=admin" class="role-link">Admin</a>
            <a href="?role=faculty" class="role-link">Faculty</a>
            <a href="?role=student" class="role-link">Student</a>
        </div>
    </form>
</div>

<script>
const togglePassword = document.getElementById('togglePassword');
const passwordInput = document.getElementById('password');

togglePassword.addEventListener('click', function() {
    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
    passwordInput.setAttribute('type', type);
    this.querySelector('i').className = type === 'password' ? 'fas fa-eye' : 'fas fa-eye-slash';
});
</script>

</body>
</html>
