<?php
require __DIR__ . '/connect.php';
ob_start();
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
$stmt = $pdo->prepare('SELECT * FROM books WHERE id = ?');
$stmt->execute([$id ?: 0]);
$row = $stmt->fetch();
if (!$row) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Delete book</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
  <h1>Delete book</h1>
  <p><?= htmlspecialchars($row['title']) ?> by <?= htmlspecialchars($row['author']) ?></p>
  <p>Are you sure you want to delete this book?</p>
  <form method="post">
    <div class="actions">
      <button type="submit">Yes, delete</button>
      <a href="index.php">Cancel</a>
    </div>
  </form>
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('DELETE FROM books WHERE id = ?');
    $stmt->execute([$id]);
    header('Location: index.php');
    exit;
}
?>
</div>
</body>
</html>
