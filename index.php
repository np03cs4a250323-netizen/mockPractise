
<?php
require __DIR__ . '/connect.php';

try {
    $sql = "SELECT * FROM actors";
    $stmt = $pdo->query($sql);
    $actors = $stmt->fetchAll();

    $sql = "SELECT movie_id, movie_name, year, actor_name
            FROM movies
            JOIN actors
            ON movies.actor_id = actors.actor_id";

    $stmt = $pdo->query($sql);
    $movies = $stmt->fetchAll();

} catch(PDOException $e) {
    exit($e->getMessage());
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Movies and Actors</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Movie Entry Form</h1>

<form action="add.php" method="post">

    Movie Name:
    <input type="text" name="movie_name" required>
    <br><br>

    Year:
    <input type="number" name="year" required>
    <br><br>

    Actor:
    <select name="actor_id" required>
        <?php foreach ($actors as $actor) { ?>
            <option value="<?= htmlspecialchars($actor['actor_id']) ?>">
                <?= htmlspecialchars($actor['actor_name']) ?>
            </option>
        <?php } ?>
    </select>

    <br><br>

    <button type="submit">Add</button>

</form>

<h1>Movie Records</h1>

<div class="container">

    <?php foreach ($movies as $movie) { ?>

        <div class="card">

            <h2><?= htmlspecialchars($movie["movie_name"]) ?></h2>

            <p>Year: <?= htmlspecialchars($movie["year"]) ?></p>

            <p>Actor: <?= htmlspecialchars($movie["actor_name"]) ?></p>

            <a href="edit.php?id=<?= $movie['movie_id'] ?>">Edit</a>

            <a href="delete.php?id=<?= $movie['movie_id'] ?>">Delete</a>

        </div>

    <?php } ?>

</div>

</body>
</html>
