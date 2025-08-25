<?php
    require_once 'db.inc.php';

    function addBook($pdo, $title, $author, $year)
    {
        $query = "INSERT INTO book (title, author, yearpublished) VALUES (:title, :author, :year)";
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':author', $author);
        $stmt->bindParam(':year', $year);
        return $stmt->execute();
    }
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $bookTitle = $_POST['title'] ?? '';
        $bookAuthor = $_POST['author'] ?? '';
        $yearPublished = $_POST['yearpublished'] ?? '';

        if (!empty($bookTitle) && !empty($bookAuthor) && !empty($yearPublished)) {
            if (addBook($pdo, $bookTitle, $bookAuthor, $yearPublished)) {
                $message = '<div class="alert alert-success" role="alert">Book added successfully!</div>';
            } else {
                $message = '<div class="alert alert-danger" role="alert">Error adding book.</div>';
            }
        } else {
            $message = '<div class="alert alert-warning" role="alert">Please fill in all fields!</div>';
        }
    }
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Book</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
</head>

<body class="p-4">
    <a class="btn btn-info mb-3" href="../book.php">Back</a>
    <?= $message ?>
</body>

</html>