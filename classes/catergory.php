<?php
 



 // category_id, category_name


class Catergory{

 public int $id;
 public string $name;



public static function getAll() {
        $conn = Database::start();

        $query = "SELECT * FROM categories";

        $result = $conn->query($query);

        $categorys = [];


///author_id, author_name


        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $cat = new Catergory ();
                $cat->id = $row['category_id'];
                $cat->name = $row['category_name'];
                $categorys[] = $cat;
            }
        }
        $conn->close();
        return $categorys;
    }



}


 ?>