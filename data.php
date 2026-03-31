<?php

include("./classes/database.php");
include("./classes/books.php");
include("./classes/authors.php");
include("./classes/catergory.php");


$query = $_POST["query"];



if (isset($_POST["auth"])) {
    $author = $_POST["auth"];
}
else {
    $author = [];
}

if (isset($_POST["cat"])) {
    $cat = $_POST["cat"];
} else {
    $cat = [];
}

if (!empty($cat) && !empty($query) && !empty($author)) {

$booky = Books::getForCatAndWordsAndAuthor($cat,$query,$author);
}
elseif (!empty($cat) && !empty($author)) {
$booky = Books::getForCatAndAuthor($cat, $author);
}
elseif (!empty($cat) && !empty($query)) {
$booky = Books::getForCatAndWords($cat, $query);
}
elseif(!$cat && !$query && !empty($author)) {

$booky = Books::getForAuth($author);
}

elseif (!$cat) {
$booky = Books::getSpecificIsh($query);

}
elseif (!$query) {

$booky = Books::getForCat($cat);

}









?>

<html>



            <div class="row">

            <?php foreach( $booky as $book ): ?>
                <div class="col-md-6 mb-4">
                    <div class="card">
                        <img src="./images/<?= $book->img ?>" class="card-img-top">
                        <div class="card-body">
                            <h5 class="card-title"><?= $book->title ?></h5>
                            <p class="card-text">
                                
                                <?php $authors = Authors::get_author_name($book->authorId);

                                if ( isset($authors->name)) {
                                    
                                    echo $authors->name;
                                }
                                else {
                                echo "Onbekend";
                                }
                                

                                
                                
                                ?></p>
                            <p><?= "Taal: " . $book->lang ?></p>
                            <p>Jaar: <?= $book->year ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>

<?php
?>

      

    
</html>


