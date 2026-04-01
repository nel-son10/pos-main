<?php
require_once 'config.php';

// Already logged in → go to products
if (!empty($_SESSION['user'])) {
    header('Location: products.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $error = 'Please fill in both fields.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // Allow login for ANY user whose password matches (hashed or plain-text for testing)
        if ($user && (password_verify($password, $user['password']) || $password === $user['password'])) {
            $_SESSION['user'] = $user;
            header('Location: products.php');
            exit;
        } else {
            $error = 'Wrong username or password. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>POS System – Login</title>
<link rel="stylesheet" href="style.css">
</head>
<body class="login-page">

<div class="login-card">
  <div class="login-logo"></div>
  <h1 class="login-title">POS System</h1>
  <p class="login-subtitle">Sign in to continue</p>

  <?php if ($error): ?>
    <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form method="POST">
    <div class="form-group">
      <label for="username">Username</label>
      <input type="text" id="username" name="username"
             value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
             placeholder="Enter your username" autofocus>
    </div>
    <div class="form-group">
      <label for="password">Password</label>
      <input type="password" id="password" name="password"
             placeholder="Enter your password">
    </div>
    <button type="submit" class="btn btn-primary btn-full">Login</button>
  </form>

  <p class="login-hint">:<br>
    <strong></strong>  &nbsp;|&nbsp; <strong></strong> 
  </p>

  <p class="login-hint" style="margin-top:6px">
    <a href="register.php">+ Register a new account</a>
  </p>
</div>

</body>
</html>
