<?php
    require_once 'includes/db.inc.php';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $bookTitle = trim($_POST['title'] ?? '');
        $bookAuthor = trim($_POST['author'] ?? '');
        $yearPublished = trim($_POST['yearpublished'] ?? '');

        if ($bookTitle && $bookAuthor && $yearPublished) {
            if (addBook($pdo, $bookTitle, $bookAuthor, $yearPublished)) {
                header("Location: book.php?status=success");
                exit();
            } else {
                header("Location: book.php?status=error");
                exit();
            }
        } else {
            header("Location: book.php?status=empty");
            exit();
        }
    }
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Books</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-light" style="background-color: #aba2faff;">
        <div class="container">
            <ul class="navbar-nav mr-auto">
                <li class="nav-item active">
                    <a class="nav-link active" style="font-size: 19px" aria-current="page" href="book.php">Add Books</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" style="font-size: 17px" href="booklist.php">List of Books</a>
                </li>
            </ul>
        </div>
    </nav>

    <div class="container mt-3">
        <?php if (isset($_GET['status'])): ?>
            <?php if ($_GET['status'] === 'success'): ?>
                <div class="alert alert-success">Book added successfully!</div>
            <?php elseif ($_GET['status'] === 'error'): ?>
                <div class="alert alert-danger">Failed to add book.</div>
            <?php elseif ($_GET['status'] === 'empty'): ?>
                <div class="alert alert-warning">Please fill all fields.</div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
    
    <br>

    <form class="container" method="POST" action="">
        <div class="form-group">
            <label for="title">Title</label>
            <input type="text" class="form-control" id="title" name="title" placeholder="Enter title">
        </div>
        <div class="form-group mt-3">
            <label for="author">Author</label>
            <input type="text" class="form-control" id="author" name="author" placeholder="Enter author">
        </div>
        <div class="form-group mt-3">
            <label for="yearpublished">Year Published</label>
            <input type="text" class="form-control" id="yearpublished" name="yearpublished" placeholder="Enter year published">
        </div>
        <button type="submit" class="btn btn-primary mt-3">Submit</button>
    </form>
</body>

</html>