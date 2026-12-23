<?php
require 'connect.php';
$id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('UPDATE exam_movies SET title = ?, rating = ? WHERE movieID = ?'); 
    $stmt->execute([$_POST['title'], $_POST['rating'], $id]); 

    header('Location: index.php');
    exit;
}


$stmt = $pdo->prepare('SELECT * FROM exam_movies WHERE movieID = ?'); */
$stmt->execute([$id]);
$student = $stmt->fetch();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Edit movie </title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Edit</h1>
    <form method="post">
        <label>Title:</label>
        <input type="text" name="name" value="<?= htmlspecialchars($exam_movies['Movie_Name']) ?>" required>

        <label>Rating:</label>
        <select name="rating" required>
            <option value="1" <?= $exam_movies['rating'] === '1' ? 'selected' : '' ?>>1</option>
            <option value="2" <?= $exam_movies['rating'] === '2' ? 'selected' : '' ?>>2</option>
            <option value="3" <?= $exam_movies['rating'] === '3' ? 'selected' : '' ?>>3</option>
            <option value="4" <?= $exam_movies['rating'] === '4' ? 'selected' : '' ?>>4</option>
            <option value="5" <?= $exam_movies['rating'] === '5' ? 'selected' : '' ?>>5</option>
        </select>

        <button type="submit">Update</button>
    </form>
    <p><a href="index.php">Cancel</a></p>
</body>
</html>






