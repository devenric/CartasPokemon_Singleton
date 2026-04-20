<?php
require_once "autoload.php";
session_start();
$gestor = new Gestor();
$pokeController = new PokeController($gestor);
// $usuarioController = new UsuarioController($gestor);

$accion = $_GET['accion'] ?? 'index';

switch ($accion) {
    // case 'login':
    //     $usuarioController->login();
    //     break;
    // case 'registro':
    //     $usuarioController->registro();
    //     break;
    // case 'logout':
    //     $usuarioController->logout();
    //     break;
    // case 'crear':
    // case 'editar':
    // case 'eliminar':
    // case 'borrarTodo':
    //  if (!isset($_SESSION['usuarioId'])) {
    //         header('Location: index.php?accion=login');
    //         exit;
    //     }
        case ($accion === 'crear'): $pokeController->crear();
        case ($accion === 'editar'): $pokeController->editar();
        case ($accion === 'eliminar'): $pokeController->eliminar();
        case ($accion === 'borrarTodo'): $pokeController->borrarTodo();
        break;
    default:
    $pokeController->index();
}
