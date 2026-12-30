
<?php
require __DIR__ . '/connect.php';

$movie_name = $_POST["movie_name"];
$year = $_POST["year"];
$actor_id = $_POST["actor_id"];

try {
    $sql = "INSERT INTO movies (movie_name, year, actor_id)
            VALUES (?, ?, ?)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$movie_name, $year, $actor_id]);

    header("Location: index.php");
    exit;

} catch(PDOException $e) {
    exit($e->getMessage());
}
?>