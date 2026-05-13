<?php
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

switch ($page) {
    case 'home':
        include 'pages/home.php';
        break;
    case 'about':
        include 'pages/about.php';
        break;
    case 'contact':
        include 'pages/contact.php';
        break;
    case 'view_studies':
        include 'pages/view_studies.php';
        break;
    case 'login':
        include 'pages/login.php';
        break;
    case 'level_crud':
        include 'pages/level_crud.php';
        break;
    case 'studies_crud':
        include 'pages/studies_crud.php';
        break;
    default:
        include 'pages/home.php';
        break;
}
