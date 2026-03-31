<?php


class Database
{

    public static function start()
    {
        $dbServername = "localhost:3306";
        $dbUsername = "root";
        $dbPassword = "root";
        $dbDatabase = "bookshop";

        //conectie

        $conn = new mysqli($dbServername, $dbUsername, $dbPassword, $dbDatabase);

        if ($conn->connect_error) {
            die("connectie mislukt: " . $conn->connect_error);
        }


        return $conn;
    }





    public function ditdoetniks()
    {
        
        $conn = Database::start();

        // voorbeeld
        $query = "SELECT * FROM";

        $resultaat = $conn->query($query);




    }



}

   









?>