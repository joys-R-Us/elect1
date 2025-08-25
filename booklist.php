<?php
    try{
        require_once 'includes/db.inc.php';

        $query = "SELECT * FROM book";
        $stmt = $pdo->prepare($query);
        $stmt->execute();
        $book = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    catch (PDOException $e) {
        //echo "Error: " . $e->getMessage();
    }
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Books</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
</head>

<body method="POST" action="book.php">
    <nav class="navbar navbar-expand-lg navbar-light" style="background-color: #aba2faff;">
        <div class="container">
            <ul class="navbar-nav mr-auto">
                <li class="nav-item active">
                    <a class="nav-link"  style="font-size: 17px" href="book.php">Add Books</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active"  style="font-size: 19px" aria-current="page" href="booklist.php">List of Books</a>
                </li>
            </ul>
        </div>
    </nav>

    <br>
    <br>

    <form class="container">
        <h2>List of Books</h2>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Title</th>
                    <th scope="col">Author</th>
                    <th scope="col">Year Published</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($book)): ?>
                    <tr><td colspan="4" class="text-center">No books found</td></tr>
                <?php endif; ?>
                    <?php foreach($book as $books): ?>
                        <tr>
                            <td><?= htmlspecialchars($books['id']); ?></td>
                            <td><?= htmlspecialchars($books['title']); ?></td>
                            <td><?= htmlspecialchars($books['author']); ?></td>
                            <td><?= htmlspecialchars($books['yearpublished']); ?></td>
                            <td>
                                <form action="deletebook.inc.php" method="POST" onsubmit="return confirm('Are you sure you want to delete this book?');">
                                    <input type="hidden" name="id" value="<?= htmlspecialchars($books['id']); ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>
                                <a href="editbook.php?id=<?= htmlspecialchars($books['id']); ?>" class="btn btn-primary btn-sm">Edit</a>
                            </td>
                        </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </form>
</body>

</html>