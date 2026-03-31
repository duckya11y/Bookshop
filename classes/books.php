<?php



class Books {


    public int $id;
    public string $title;
    public int $bookPrice;
    public int $bookPages;
    public string $img;
    public int $categoryId;
    public int $authorId;
    public int $year;
    public string $lang;






    public static function getAll() {
        $conn = Database::start();

        $query = "SELECT * FROM books";

        $result = $conn->query($query);

        $books = [];


// book_id, book_title, book_price, book_pages, book_image, book_category_id, book_author_id, book_publication_year, book_language


        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $book = new Books ();
                $book->id = $row['book_id'];
                $book->title = $row['book_title'];
                $book->bookPrice = $row['book_price'];
                $book->bookPages = $row['book_pages'];
                $book->img = $row['book_image'];
                $book->categoryId = $row['book_category_id'];
                $book->authorId = $row['book_author_id'];
                $book->year = $row['book_publication_year'];
                $book->lang = $row['book_language'];

                $books[] = $book;
            }
        }
        $conn->close();
        return $books;
    }

    public static function getSpecificIsh($string,) {
        $conn = Database::start();

        $query = "SELECT * FROM books WHERE book_title LIKE '%$string%'   ";



        $result = $conn->query($query);

        $books = [];


// book_id, book_title, book_price, book_pages, book_image, book_category_id, book_author_id, book_publication_year, book_language


        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $book = new Books ();
                $book->id = $row['book_id'];
                $book->title = $row['book_title'];
                $book->bookPrice = $row['book_price'];
                $book->bookPages = $row['book_pages'];
                $book->img = $row['book_image'];
                $book->categoryId = $row['book_category_id'];
                $book->authorId = $row['book_author_id'];
                $book->year = $row['book_publication_year'];
                $book->lang = $row['book_language'];

                $books[] = $book;
            }
        }
        $conn->close();
        return $books;
    }

    public static function getForCat(array $string) {
        $conn = Database::start();

        $query = "SELECT * FROM books WHERE book_category_id = '$string[0]'   ";
        
        for ($i = 1; $i < count($string); $i++ ) {
        $query = $query  . "OR book_category_id = '$string[$i]' ";
        }
        


        $result = $conn->query($query);

        $books = [];


// book_id, book_title, book_price, book_pages, book_image, book_category_id, book_author_id, book_publication_year, book_language


        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $book = new Books ();
                $book->id = $row['book_id'];
                $book->title = $row['book_title'];
                $book->bookPrice = $row['book_price'];
                $book->bookPages = $row['book_pages'];
                $book->img = $row['book_image'];
                $book->categoryId = $row['book_category_id'];
                $book->authorId = $row['book_author_id'];
                $book->year = $row['book_publication_year'];
                $book->lang = $row['book_language'];

                $books[] = $book;
            }
        }
        $conn->close();
        return $books;
    }


    public static function getForAuth(array $string) {
        $conn = Database::start();

        $query = "SELECT * FROM books WHERE book_author_id = '$string[0]'   ";
        
        for ($i = 1; $i < count($string); $i++ ) {
        $query = $query  . "OR book_category_id = '$string[$i]' ";
        }
        


        $result = $conn->query($query);

        $books = [];


// book_id, book_title, book_price, book_pages, book_image, book_category_id, book_author_id, book_publication_year, book_language


        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $book = new Books ();
                $book->id = $row['book_id'];
                $book->title = $row['book_title'];
                $book->bookPrice = $row['book_price'];
                $book->bookPages = $row['book_pages'];
                $book->img = $row['book_image'];
                $book->categoryId = $row['book_category_id'];
                $book->authorId = $row['book_author_id'];
                $book->year = $row['book_publication_year'];
                $book->lang = $row['book_language'];

                $books[] = $book;
            }
        }
        $conn->close();
        return $books;
    }

    public static function getForCatAndWordsOld(array $string, $words) {
        $conn = Database::start();

        

        $query = "SELECT * FROM books WHERE ( book_category_id = '$string[0]'   ";
        
        for ($i = 1; $i < count($string); $i++ ) {
        $query = $query  . "OR book_category_id = '$string[$i]' ";
        }

        $query = $query . ") AND book_title LIKE '%$words%'  ";
        


        $result = $conn->query($query);

        $books = [];


// book_id, book_title, book_price, book_pages, book_image, book_category_id, book_author_id, book_publication_year, book_language


        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $book = new Books ();
                $book->id = $row['book_id'];
                $book->title = $row['book_title'];
                $book->bookPrice = $row['book_price'];
                $book->bookPages = $row['book_pages'];
                $book->img = $row['book_image'];
                $book->categoryId = $row['book_category_id'];
                $book->authorId = $row['book_author_id'];
                $book->year = $row['book_publication_year'];
                $book->lang = $row['book_language'];

                $books[] = $book;
            }
        }
        $conn->close();
        return $books;
    }

    public static function getForCatAndWords(array $string, $words) {
        $conn = Database::start();

        $catimplode = implode(",", $string);

        $query = "SELECT * FROM books WHERE ( book_category_id IN ($catimplode) AND book_title LIKE '%$words%'  ";

        $result = $conn->query($query);

        $books = [];


// book_id, book_title, book_price, book_pages, book_image, book_category_id, book_author_id, book_publication_year, book_language


        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $book = new Books ();
                $book->id = $row['book_id'];
                $book->title = $row['book_title'];
                $book->bookPrice = $row['book_price'];
                $book->bookPages = $row['book_pages'];
                $book->img = $row['book_image'];
                $book->categoryId = $row['book_category_id'];
                $book->authorId = $row['book_author_id'];
                $book->year = $row['book_publication_year'];
                $book->lang = $row['book_language'];

                $books[] = $book;
            }
        }
        $conn->close();
        return $books;
    }




     public static function getForCatAndAuthor(array $string, array $auth) {
        $conn = Database::start();

        $catimplode = implode(",", $string);
        $authimplode = implode(",", $auth);

        $query = "SELECT * FROM books WHERE book_category_id IN ($catimplode) AND book_author_id IN ($authimplode)  ";

        $result = $conn->query($query);

        $books = [];


// book_id, book_title, book_price, book_pages, book_image, book_category_id, book_author_id, book_publication_year, book_language


        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $book = new Books ();
                $book->id = $row['book_id'];
                $book->title = $row['book_title'];
                $book->bookPrice = $row['book_price'];
                $book->bookPages = $row['book_pages'];
                $book->img = $row['book_image'];
                $book->categoryId = $row['book_category_id'];
                $book->authorId = $row['book_author_id'];
                $book->year = $row['book_publication_year'];
                $book->lang = $row['book_language'];

                $books[] = $book;
            }
        }
        $conn->close();
        return $books;
    }


    public static function getForCatAndWordsAndAuthor(array $string, $words, array $auth) {
        $conn = Database::start();

        $catimplode = implode(",", $string);
        $authimplode = implode(",", $auth);



        $query = "SELECT * FROM books WHERE book_category_id IN ($catimplode) AND book_title LIKE '%$words%' AND book_author_id IN ($authimplode)";
        
        $result = $conn->query($query);

        $books = [];


// book_id, book_title, book_price, book_pages, book_image, book_category_id, book_author_id, book_publication_year, book_language


        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $book = new Books ();
                $book->id = $row['book_id'];
                $book->title = $row['book_title'];
                $book->bookPrice = $row['book_price'];
                $book->bookPages = $row['book_pages'];
                $book->img = $row['book_image'];
                $book->categoryId = $row['book_category_id'];
                $book->authorId = $row['book_author_id'];
                $book->year = $row['book_publication_year'];
                $book->lang = $row['book_language'];

                $books[] = $book;
            }
        }
        $conn->close();
        return $books;
    }

 public function insert() 
    {


        $conn = Database::start(); // start de database

// book_id, book_title, book_price, book_pages, book_image, book_category_id, book_author_id, book_publication_year, book_language

        $title = mysqli_real_escape_string($conn, $this->title); // veiligheid
        $prijs = mysqli_real_escape_string($conn, $this->bookPrice); // veiligheid
        $page = mysqli_real_escape_string($conn, $this->bookPages); // veiligheid
        $image = mysqli_real_escape_string($conn, $this->img); // veiligheid
        $category = mysqli_real_escape_string($conn, $this->categoryId); // veiligheid
        $author = mysqli_real_escape_string($conn, $this->authorId); // veiligheid
        $year = mysqli_real_escape_string($conn, $this->year); // veiligheid
        $lang = mysqli_real_escape_string($conn, $this->lang); // veiligheid



        $sql = "INSERT INTO books
            (
                 book_title, book_price, book_pages, book_image, book_category_id, book_author_id, book_publication_year, book_language

            ) VALUES 
            (
                '" . $title . "',
                '" . $prijs . "',
                '" . $page . "',
                '" . $image . "',
                '" . $category . "',
                '" . $author . "',
                '" . $year . "',
                '" . $lang . "'

            )";


        $conn->query($sql);// sluit de verbinding

        $conn->close();
    }



    public static function getSpecific(int $id) {
        $conn = Database::start();
        $query = "SELECT * FROM books WHERE book_id = '$id'";
        $result = $conn->query($query);
        $book = null;

        while ($row = $result->fetch_assoc() ) {
                
                $book = new Books ();
                $book->id = $row['book_id'];
                $book->title = $row['book_title'];
                $book->bookPrice = $row['book_price'];
                $book->bookPages = $row['book_pages'];
                $book->img = $row['book_image'];
                $book->categoryId = $row['book_category_id'];
                $book->authorId = $row['book_author_id'];
                $book->year = $row['book_publication_year'];
                $book->lang = $row['book_language'];

                $conn->close();
                return $book;
        }
    }


    public function aanpas($id) // update de blog of niet licht er aan of de gebruiker dat heeft gedaan
        {
            $conn = Database::start(); // start de database
    
            $id = mysqli_real_escape_string($conn, $id); // veiligheid
        $title = mysqli_real_escape_string($conn, $this->title); // veiligheid
        $prijs = mysqli_real_escape_string($conn, $this->bookPrice); // veiligheid
        $page = mysqli_real_escape_string($conn, $this->bookPages); // veiligheid
        $image = mysqli_real_escape_string($conn, $this->img); // veiligheid
        $category = mysqli_real_escape_string($conn, $this->categoryId); // veiligheid
        $author = mysqli_real_escape_string($conn, $this->authorId); // veiligheid
        $year = mysqli_real_escape_string($conn, $this->year); // veiligheid
        $lang = mysqli_real_escape_string($conn, $this->lang); // veiligheid
    // book_id, book_title, book_price, book_pages, book_image, book_category_id, book_author_id, book_publication_year, book_language
    
            $sql = "
            UPDATE 
                books 
            SET 
                book_title = '" . $title . "', 
                book_price = '" . $prijs . "',
                book_pages = '". $page ."',
                book_image = '".$image . "',
                book_category_id = '" . $category . "',
                book_author_id = '".$author."',
                book_publication_year = '". $year."',
                book_language = '".$lang."'
            
            WHERE 
                book_id = " . $id . "
            ";
    
    
            $conn->query($sql);// sluit de verbinding
    
            $conn->close();
        }


        public static function delete($id) {
            $conn = Database::start();
            $id = mysqli_real_escape_string($conn, $id); // veiligheid

            $query = "DELETE FROM books WHERE book_id = '$id'";
            $conn->query($query);
            $conn->close();
        }
}


?>