<?php
require_once __DIR__ . '/includes/auth.php';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    if (strlen($name) < 2) $errors[] = 'Please enter your full name.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email.';
    if (strlen($password) < 6) $errors[] = 'Password must be at least 6 characters.';
    if ($password !== $confirm) $errors[] = "Passwords don't match.";

    if (!$errors) {
        $conn = get_db_connection();
        $stmt = $conn->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            $errors[] = 'An account with that email already exists.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $insert = $conn->prepare('INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)');
            $insert->bind_param('sss', $name, $email, $hash);
            $insert->execute();
            redirect('login.php?created=1');
        }
        $conn->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Sign up — Rose Bhowmick</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body data-theme="dark">
<div id="toast-stack"></div>
<div class="auth-shell">
  <div class="auth-blob"><i></i><i></i></div>
  <div class="auth-card">
    <h1>Create account</h1>

    <?php if ($errors): ?>
      <div class="auth-note" style="border-color:#E5484D;"><?php foreach ($errors as $e) echo htmlspecialchars($e) . '<br>'; ?></div>
    <?php endif; ?>

    <form class="auth-form" method="post" novalidate>
      <div class="field"><input type="text" name="name" placeholder="Full name" value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>"></div>
      <div class="field"><input type="email" name="email" placeholder="Email address" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"></div>
      <div class="field"><input type="password" name="password" placeholder="Create password"></div>
      <div class="field"><input type="password" name="confirm" placeholder="Confirm password"></div>
      <button type="submit" class="btn btn-primary auth-submit"><span class="btn-label">Create account</span></button>
    </form>
    <p class="auth-alt" style="margin-top:20px;">Already have an account? <a href="login.php">Log in</a></p>
  </div>
</div>
<script src="../js/script.js"></script>
</body>
</html>
