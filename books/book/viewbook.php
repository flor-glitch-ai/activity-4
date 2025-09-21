 <?php
require_once "../classes/books.php";
$booksObj = new books();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Books</title>
</head>
<body>
    <h1>Book Lists</h1>
    <button><a href="addbook.php">Add Book</a></button>
    <table border="1">
        <tr>
            <th>No.</th>
            <th>Title</th>
            <th>Author</th>
            <th>Genre</th>
            <th>Publication year</th>
        </tr>
        <?php
        $books = $booksObj->viewbook();
        if($books){
            foreach($books as $book){
        ?>
        <tr>
            <td><?= $book["id"] ?></td>
            <td><?= $book["title"] ?></td>
            <td><?= $book["author"] ?></td>
            <td><?= $book["genre"] ?></td>
            <td><?= $book["publication_year"] ?></td>
        </tr>
        <?php
            }
        } else {
            echo "<tr><td colspan='5'>No books found</td></tr>";
        }
        ?>
    </table>
</body>
</html>
