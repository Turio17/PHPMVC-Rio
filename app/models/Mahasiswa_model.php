<?php

class Mahasiswa_model{
    private $dbh; //database hadler
    private $stmt; //statement

    public function __construct(){
        $dsn ='mysql:host=localhost;dbname=phpmvc';

        try {
            $this->dbh = new PDO($dsn, 'root', '');
        } catch (PDOException $e) {
            die("Error: " . $e->getMessage());
        }
    }
    public function getAllMahasiswa(){
        $this->stmt = $this->dbh->prepare('SELECT * FROM mahasiswa');
        $this->stmt->execute();
        return $this->stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}