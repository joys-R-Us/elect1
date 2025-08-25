<?php
    try{
        require_once 'db.inc.php';
        $id = $_POST['id'];
        $bookTitle = $_POST['title'];
        $bookAuthor = $_POST['author'];
        $yearPublished = $_POST['yearpublished'];

        $query = "UPDATE book SET title = :title, author = :author, yearpublished = :yearpublished WHERE id = :id";
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':title', $bookTitle);
        $stmt->bindParam(':author', $bookAuthor);
        $stmt->bindParam(':yearpublished', $yearPublished);
        $stmt->execute();
        echo '<div class="alert alert-success" role="alert">
                    Book updated successfully!
                </div>';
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
    <title>Update Book</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
</head>
<body>
    <a class="btn btn-info" href="../booklist.php">Back to Books List</a>
</body>
</html>