<?php

include("./classes/database.php");
include("./classes/books.php");
include("./classes/authors.php");
include("./classes/catergory.php");

$catty = Catergory::getAll();
$authors = Authors::getAll();



?>


<!DOCTYPE html>
<html>
<head>
<title>Bookslop</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body onload="doe(), doe2()">

<div class="container mt-4">
    <div class="row">

        
        <div class="col-md-3">
            <h4>Filters</h4>

            <h5>Categorieën</h5>
<form id="formulier">
    <?php foreach ($catty as $cat): ?>

<label><input type="checkbox" onchange="doe(),doe2()" name="cat[]" value="<?=$cat->id ?>" ><?= $cat->name ?></label>
<?php endforeach; ?>

<h5>Auteurs</h5>

<div id="author_result">
    
</div>

         
        </div>

        
       
        <div class="col-md-9">
            <input  onkeyup="doe()" type="text" id="query" name="query" placeholder="Voer titel in">
    </form>
            <h2>Boekenoverzicht</h2>


            <div id="resultaat">

            </div>


        </div>

    </div>
</div>

<script src="./scripts/index.js"></script>





</body>
</html>