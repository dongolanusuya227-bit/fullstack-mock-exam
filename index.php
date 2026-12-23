<?php
require 'connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $stmt = $pdo->prepare('INSERT INTO exam_movies (title, rating) VALUES (?, ?, ?)');
    
    $stmt->execute([$_POST['title'], $_POST['rating']]);
    
    header('Location: index.php');
    exit;
}

$students = $pdo->query('SELECT * FROM exam_movies ORDER BY movieID DESC')->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>MOVIE RATINGS</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    
<div id="movieinfobox">
    <h3>MOVIE RATINGS:</h3>
    <form method="post">
        <label>Title:</label>
        <input type="text" name="name" required> 
        <br><br>
    
        <label>Rating:</label>
         <select name="rating" required>
            <option value="">-- Rate movie --</option>
            <option value="1">1</option>
            <option value="2">2</option>
            <option value="3">3</option>
            <option value="4">4</option>
            <option value="5">5</option>
        </select>
        
        <button type="submit" id="button">Submit</button>
    </form>
</div>

<br><br>
    <div id="boxfordata">
    <h3>Movie Review:</h3>
    <br>

    
    <div class="card-container">
     <?php foreach ($movie as $row): ?> 

            <div class="card">
                <h3>Title:</h3> <p><?= htmlspecialchars($row['title']) ?></p>
                <p>Rating <?= htmlspecialchars($row['rating']) ?></p>
           
                <a href="edit.php?id=<?= $row['movieID'] ?>">Edit</a> |
               <a href="delete.php?id=<?= $row['movieID'] ?>">Delete</a>
            </div>

    <?php endforeach; ?>

    </div> 

</div>
</body>
</html>