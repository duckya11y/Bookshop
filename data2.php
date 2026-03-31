<?php

include("./classes/database.php");
include("./classes/books.php");
include("./classes/authors.php");
include("./classes/catergory.php");


$query = $_POST["query"];






if (isset($_POST["auth"])) {
    $authp = $_POST["auth"];
    
} else {
    $authp = [];
}


if (isset($_POST["cat"])) {
    $cat = $_POST["cat"];

    
} else {
    $cat = [];
}



if (!empty($cat) ) {
    $authy = Authors::get_author($cat);
}
else {
    $authy = Authors::getAll();
}




?>


 <?php foreach ($authy as $auth): ?>

<label><input type="checkbox" onchange="doe()" name="auth[]" value="<?=$auth->id ?>" ><?= $auth->name ?></label>
<?php endforeach; ?>

<script src="./scripts/index.js"></script>

