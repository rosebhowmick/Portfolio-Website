<?php
require_once __DIR__ . '/includes/auth.php';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $conn = get_db_connection();
    $stmt = $conn->prepare('SELECT id, name, email, password_hash, role FROM users WHERE email = ?');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $conn->close();

    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['user'] = ['id' => $user['id'], 'name' => $user['name'], 'email' => $user['email'], 'role' => $user['role']];
        redirect('../index.html');
    } else {
        $errors[] = 'Incorrect email or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Log in — Rose Bhowmick</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body data-theme="dark">
<div id="toast-stack"></div>
<div class="auth-shell">
  <div class="auth-blob"><i></i><i></i></div>
  <div class="auth-card">
    <h1>Log in</h1>

    <?php if (isset($_GET['created'])): ?>
      <div class="auth-note">Account created — you can log in now.</div>
    <?php endif; ?>
    <?php if ($errors): ?>
      <div class="auth-note" style="border-color:#E5484D;"><?php foreach ($errors as $e) echo htmlspecialchars($e); ?></div>
    <?php endif; ?>

    <form class="auth-form" method="post" novalidate>
      <div class="field"><input type="email" name="email" placeholder="Email address"></div>
      <div class="field"><input type="password" name="password" placeholder="Password"></div>
      <button type="submit" class="btn btn-primary auth-submit"><span class="btn-label">Log in</span></button>
    </form>
    <p class="auth-alt" style="margin-top:20px;">Don't have an account? <a href="signup.php">Sign up</a></p>
  </div>
</div>
<script src="../js/script.js"></script>
</body>
</html>
