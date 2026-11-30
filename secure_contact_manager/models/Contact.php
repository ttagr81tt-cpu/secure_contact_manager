<?php

class Contact

{

    private $pdo;

    public function __construct($pdo)

    {

        $this->pdo = $pdo;

    }

    public function getAll()

    {

        $stmt = $this->pdo->query(

            "SELECT * FROM contacts ORDER BY id DESC"

        );

        return $stmt->fetchAll(PDO::FETCH_ASSOC);

    }

}