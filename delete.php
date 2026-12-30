<?php
require __DIR__ . '/connect.php';

$id = $_GET["id"];

try {
    $sql = "DELETE FROM movies WHERE movie_id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);

    header("Location: index.php");
    exit;

} catch(PDOException $e) {
    exit($e->getMessage());
}
?>