<?php

require_once __DIR__ . '/../models/Contact.php';

class ContactController

{

    private $contactModel;

    public function __construct($pdo)

    {

        $this->contactModel = new Contact($pdo);

    }

    public function index()

    {

        $contacts = $this->contactModel->getAll();

        require __DIR__ . '/../views/contacts/index.php';

    }

}