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
  <title>Edit book</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
  <h1>Edit book</h1>
  <form method="post">
    <div class="field">
      <label for="title">Title</label>
      <input id="title" name="title" type="text" required maxlength="150" value="<?= htmlspecialchars($_POST['title'] ?? $row['title'] ?? '') ?>">
    </div>
    <div class="field">
      <label for="author">Author</label>
      <input id="author" name="author" type="text" required maxlength="100" value="<?= htmlspecialchars($_POST['author'] ?? $row['author'] ?? '') ?>">
    </div>
    <div class="field">
      <label for="price">Price</label>
      <input id="price" name="price" type="number" required step="0.01" min="0.01" max="999999.99" value="<?= htmlspecialchars($_POST['price'] ?? $row['price'] ?? '') ?>">
    </div>
    <div class="field">
      <label for="published_date">Published date (optional)</label>
      <input id="published_date" name="published_date" type="date"  value="<?= htmlspecialchars($_POST['published_date'] ?? $row['published_date'] ?? '') ?>">
    </div>
    <div class="actions">
      <button type="submit">Update</button>
      <a href="index.php">Cancel</a>
    </div>
  </form>
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = [];
    $title  = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $price  = trim($_POST['price'] ?? '');
    $date   = trim($_POST['published_date'] ?? '');

    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Title is required (max 150 characters).';
    }
    if ($author === '' || mb_strlen($author) > 100) {
        $errors[] = 'Author is required (max 100 characters).';
    }
    if (!is_numeric($price) || $price <= 0 || $price > 999999.99) {
        $errors[] = 'Price must be a number greater than 0.';
    }
    if ($date !== '') {
        $d = DateTime::createFromFormat('Y-m-d', $date);
        if (!$d || $d->format('Y-m-d') !== $date) {
            $errors[] = 'Enter a valid date.';
        }
    }

    if ($errors) {
        echo '<div class="error">';
        foreach ($errors as $e) {
            echo '<p>' . htmlspecialchars($e) . '</p>';
        }
        echo '</div>';
    } else {
        $stmt = $pdo->prepare('UPDATE books SET title = ?, author = ?, price = ?, published_date = ? WHERE id = ?');
        $stmt->execute([$title, $author, $price, $date === '' ? null : $date, $id]);
        header('Location: index.php');
        exit;
    }
}
?>
</div>
</body>
</html>
