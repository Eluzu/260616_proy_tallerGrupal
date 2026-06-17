<?php
session_start();

$action = $_GET['action'] ?? 'portada';

if ($action === 'portada') {
    require_once 'controllers/HomeController.php';
    $controller = new HomeController();
    $controller->index();
} else {
    require_once 'controllers/ProductoController.php';
    $controller = new ProductoController();

    switch($action)
    {
        case 'index':
            $controller->index();
            break;

        case 'create':
            $controller->create();
            break;

        case 'store':
            $controller->store();
            break;

        case 'show':
            $controller->show($_GET['id']);
            break;

        case 'edit':
            $controller->edit($_GET['id']);
            break;

        case 'update':
            $controller->update();
            break;

        case 'delete':
            $controller->delete($_GET['id']);
            break;

        default:
            $controller->index();
            break;
    }
}