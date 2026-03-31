

<?php 


class Authors {



    public int $id;
    public string $name;


 public static function getAll() {
        $conn = Database::start();

        $query = "SELECT * FROM authors";

        $result = $conn->query($query);

        $authors = [];


///author_id, author_name


        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $author = new Authors ();
                $author->id = $row['author_id'];
                $author->name = $row['author_name'];
                $authors[] = $author;
            }
        }
        $conn->close();
        return $authors;
    }


     public static function get_author(array $numb) {
        $conn = Database::start();

       
        $iets = implode(",", $numb);

        $query = "SELECT * FROM authors WHERE author_id IN ( SELECT book_author_id FROM books WHERE book_category_id IN ($iets) );";
        
        
        $result = $conn->query($query);

        $authors = [];



        if ($result->num_rows > 0) {
             while ($row = $result->fetch_assoc()) {
                $author = new Authors ();
                $author->id = $row['author_id'];
                $author->name = $row['author_name'];
                $authors[] = $author;
            }
        }
        $conn->close();
        return $authors;
    }

     public static function get_author_name(int $numb) {
        $conn = Database::start();

       
        

        $query = "SELECT * FROM authors WHERE author_id = $numb";
        
        
        $result = $conn->query($query);

        $author = null;



        if ($row = $result->fetch_assoc()) {
        $author = new Authors();
        $author->id = $row['author_id'];
        $author->name = $row['author_name'];
    
        }
        $conn->close();
        return $author;
    }

}

?>