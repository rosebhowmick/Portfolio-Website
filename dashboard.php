<?php
require_once __DIR__ . '/includes/auth.php';
require_login();
$conn = get_db_connection();
$user = current_user();

// Handle add project
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_project'])) {
    $title = trim($_POST['title']);
    $desc = trim($_POST['description']);
    $cat = trim($_POST['category']);
    $tags = trim($_POST['tags']);
    $stmt = $conn->prepare('INSERT INTO projects (title, description, category, tags) VALUES (?, ?, ?, ?)');
    $stmt->bind_param('ssss', $title, $desc, $cat, $tags);
    $stmt->execute();
}

// Handle delete project
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $conn->query("DELETE FROM projects WHERE id = $id");
    redirect('dashboard.php');
}

$projects = $conn->query('SELECT * FROM projects ORDER BY sort_order, id DESC');
$messages = $conn->query('SELECT * FROM messages ORDER BY created_at DESC LIMIT 20');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard — Rose Bhowmick</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body data-theme="dark">
<div class="wrap" style="padding-top:60px;padding-bottom:80px;">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:30px;">
    <h1 style="font-family:var(--serif);font-size:28px;">Admin dashboard</h1>
    <div>
      <span style="font-family:var(--mono);font-size:13px;color:var(--fg-muted);margin-right:16px;">Hi, <?php echo htmlspecialchars($user['name']); ?></span>
      <a href="logout.php" class="btn btn-ghost">Log out</a>
    </div>
  </div>

  <div class="two-col" style="align-items:start;">
    <div class="info-card">
      <h3 style="margin-bottom:16px;">Add a project</h3>
      <form method="post" style="display:flex;flex-direction:column;gap:12px;">
        <input type="hidden" name="add_project" value="1">
        <div class="field"><input type="text" name="title" placeholder="Project title" required></div>
        <div class="field"><textarea name="description" placeholder="Description" required></textarea></div>
        <div class="field"><input type="text" name="category" placeholder="Category (web, systems, personal)"></div>
        <div class="field"><input type="text" name="tags" placeholder="Tags, comma separated"></div>
        <button type="submit" class="btn btn-primary">Save project</button>
      </form>
    </div>

    <div class="info-card">
      <h3 style="margin-bottom:16px;">Recent messages</h3>
      <?php while ($m = $messages->fetch_assoc()): ?>
        <div style="border-top:1px dashed var(--card-border);padding:12px 0;">
          <b style="font-size:13px;"><?php echo htmlspecialchars($m['name']); ?></b>
          <span style="font-family:var(--mono);font-size:11px;color:var(--fg-muted);"> · <?php echo htmlspecialchars($m['email']); ?></span>
          <p style="font-size:13px;color:var(--fg-muted);margin-top:6px;"><?php echo nl2br(htmlspecialchars($m['message'])); ?></p>
        </div>
      <?php endwhile; ?>
    </div>
  </div>

  <h3 style="margin:36px 0 16px;font-size:18px;">Projects</h3>
  <div class="project-grid">
    <?php while ($p = $projects->fetch_assoc()): ?>
      <div class="pcard">
        <h3><?php echo htmlspecialchars($p['title']); ?></h3>
        <p><?php echo htmlspecialchars($p['description']); ?></p>
        <a href="?delete=<?php echo $p['id']; ?>" style="color:#E5484D;font-family:var(--mono);font-size:12.5px;" onclick="return confirm('Delete this project?');">Delete</a>
      </div>
    <?php endwhile; ?>
  </div>
</div>
<script src="../js/script.js"></script>
</body>
</html>
