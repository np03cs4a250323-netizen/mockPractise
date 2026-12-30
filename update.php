```php
<?php
require __DIR__ . '/connect.php';

$id = $_GET["id"];

$movie_name = $_POST["movie_name"];
$year = $_POST["year"];

try {
    $sql = "UPDATE movies
            SET movie_name = ?, year = ?
            WHERE movie_id = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$movie_name, $year, $id]);

    header("Location: index.php");
    exit;

} catch(PDOException $e) {
    exit($e->getMessage());
}
?>
```