<?php

class Database {

    private $host = "localhost";
    private $dbname = "bibliotheque";
    private $user = "root";
    private $pass = "";

    public function connect() {

        try {
            $pdo = new PDO(
                "mysql:host=$this->host;dbname=$this->dbname",
                $this->user,
                $this->pass
            );

            return $pdo;

        } catch(PDOException $e) {
            die("Erreur : " . $e->getMessage());
        }

    }

}

?>