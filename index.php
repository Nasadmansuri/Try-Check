<?php
require __DIR__ . '/connect.php';
ob_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Books</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
  <h1>Books</h1>
  <div class="actions"><a href="add.php">Add book</a></div>
  <table>
    <tr><th>ID</th><th>Title</th><th>Author</th><th>Price</th><th>Published</th><th>Actions</th></tr>
<?php
$rows = $pdo->query('SELECT * FROM books ORDER BY id')->fetchAll();
if (!$rows) {
    echo '<tr><td colspan="6">No records found</td></tr>';
}
foreach ($rows as $row) { ?>
    <tr>
      <td><?= (int) $row['id'] ?></td>
      <td><?= htmlspecialchars($row['title']) ?></td>
      <td><?= htmlspecialchars($row['author']) ?></td>
      <td><?= htmlspecialchars($row['price']) ?></td>
      <td><?= htmlspecialchars($row['published_date'] ?? '') ?></td>
      <td>
        <a href="edit.php?id=<?= (int) $row['id'] ?>">Edit</a>
        <a href="delete.php?id=<?= (int) $row['id'] ?>">Delete</a>
      </td>
    </tr>
<?php } ?>
  </table>
</div>
</body>
</html>
