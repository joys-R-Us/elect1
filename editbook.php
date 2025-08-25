<?php
try {
    require_once 'includes/db.inc.php';
    $id = $_GET['id'];
    $query = "SELECT * FROM book WHERE id = :id";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $books = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Database error: " . $e->getMessage();
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Book</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
</head>

<body>
    <div class="container">
        <h2 class="mt-4">Edit Book <?=$books['id']?></h2>
        <form method="POST" action="includes/editbook.inc.php">
            <input type="hidden" name="id" value="<?= htmlspecialchars($books['id']); ?>">
            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input type="text" class="form-control" id="title" name="title" value="<?= htmlspecialchars($books['title']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="author" class="form-label">Author</label>
                <input type="text" class="form-control" id="author" name="author" value="<?= htmlspecialchars($books['author']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="yearpublished" class="form-label">Year Published</label>
                <input type="text" class="form-control" id="yearpublished" name="yearpublished" value="<?= htmlspecialchars($books['yearpublished']); ?>" required>
            </div>
            <button type="submit" class="btn btn-primary mt-2">Update Book</button>
            <a href="booklist.php" class="btn btn-secondary mt-2">Cancel</a>
        </form>
    </div>
</body>

</html>