<?php

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/controllers/ContactController.php';

$controller = new ContactController($pdo);
$controller->index();

?>