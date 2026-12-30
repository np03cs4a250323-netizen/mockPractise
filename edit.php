
<?php
require __DIR__ . '/connect.php';

$id = $_GET["id"];

try {
    $sql = "SELECT * FROM movies
            WHERE movie_id = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    $movie = $stmt->fetch();

} catch(PDOException $e) {
    exit($e->getMessage());
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Movie</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Edit Movie</h1>

<form action="update.php?id=<?= $id ?>" method="post">

    Movie Name:
    <input type="text" name="movie_name"
    value="<?= htmlspecialchars($movie['movie_name']) ?>" required>

    <br><br>

    Year:
    <input type="number" name="year"
    value="<?= htmlspecialchars($movie['year']) ?>" required>

    <br><br>

    <button type="submit">Update</button>

</form>

</body>
</html>
