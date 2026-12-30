<?php
require 'connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $pdo->prepare("INSERT INTO exam_books (title, pages) VALUES (:title, :pages)");
    $stmt->execute([':title' => $_POST['title'], ':pages' => $_POST['pages']]);
    header('Location: index.php');
    exit;
}

$stmt = $pdo->query("SELECT * FROM exam_books");
$books = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Books</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>My Books</h1>

    <form method="post" action="index.php">
        <input type="text" name="title" placeholder="Title">
        <input type="number" name="pages" placeholder="Pages">
        <button type="submit">Add</button>
    </form>

    <div class="cards">
        <?php foreach ($books as $book): ?>
            <div class="card">
                <p>ID: <?php echo htmlspecialchars($book['bookID']); ?></p>
                <p>Title: <?php echo htmlspecialchars($book['title']); ?></p>
                <p>Pages: <?php echo htmlspecialchars($book['pages']); ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>