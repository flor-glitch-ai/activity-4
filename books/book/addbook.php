<?php
require_once "../classes/books.php";
$booksObj = new books();

$books = ["title"=>"", "author"=>"", "genre"=>"", "publication_year"=>""];
$errors = ["title"=>"", "author"=>"", "genre"=>"", "publication_year"=>""];

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $books["title"] = trim(htmlspecialchars($_POST["title"]));
    $books["author"] = trim(htmlspecialchars($_POST["author"]));
    $books["genre"] = trim(htmlspecialchars($_POST["genre"]));
    $books["publication_year"] = trim(htmlspecialchars($_POST["publication_year"]));

    if(empty($books["title"])){
        $errors["title"] = "Title is Required";
    }

    if(empty($books["author"])){
        $errors["author"] = "Author is Required";
    }

    if(empty($books["genre"])){
        $errors["genre"] = "Please select a genre";
    }

    if(empty($books["publication_year"])){
        $errors["publication_year"] = "Publication year is required";
    }

    if(empty(array_filter($errors))){
        $booksObj->title = $books["title"];
        $booksObj->author = $books["author"];
        $booksObj->genre = $books["genre"];
        $booksObj->publication_year = $books["publication_year"];

        if($booksObj->addbook()){
            header("Location: viewbook.php");
            exit;
        }else{
            echo "failed";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Book</title>
    <style>
        label {display: block;}
        .error, span{color: red; margin: 0;}
    </style>
</head>
<body>
    <h1>Add Book</h1>
    <label>Field with <span>*</span> is required</label>
    <form action="" method="post">
        <label for="title">Book Title <span>*</span></label>
        <input type="text" name="title" id="title" value="<?= $books["title"] ?>">
        <p class="error"><?= $errors["title"] ?></p>

        <label for="author">Author Name <span>*</span></label>
        <input type="text" name="author" id="author" value="<?= $books["author"] ?>">
        <p class="error"><?= $errors["author"] ?></p>

        <label for="genre">Type of Genre <span>*</span></label>
        <select name="genre" id="genre">
            <option value="">---SELECT---</option>
            <option value="History" <?= ($books["genre"]=="History")? "selected":"" ?>>History</option>
            <option value="Science" <?= ($books["genre"]=="Science")? "selected":"" ?>>Science</option>
            <option value="Fiction" <?= ($books["genre"]=="Fiction")? "selected":"" ?>>Fiction</option>
        </select>
        <p class="error"><?= $errors["genre"] ?></p>

        <label for="publication_year">Publication Year <span>*</span></label>
        <input type="text" name="publication_year" id="publication_year" value="<?= $books["publication_year"] ?>">
        <p class="error"><?= $errors["publication_year"] ?></p>

        <br><br>
        <input type="submit" value="Save Book">
    </form>  
</body>
</html>
