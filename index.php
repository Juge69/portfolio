<?php

$page = $_GET['page'] ?? 'home';

switch ($page) {
    case 'home':
        include 'public/views/home.php';
        break;
    case 'about':
        include 'public/views/about.php';
        break;
    case 'contact':
        include 'public/views/contact.php';
        break;
    default:
        include 'public/views/404.php';
        break;
}

?>