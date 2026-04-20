<?php
class PokeController{
    private $gestor;

    function __construct($gestor){
        $this->gestor = $gestor;
    }
    function index(){
        $pokemons = $this->gestor->listar();
        include "views/listar.php";
    }
    function editar(){
        $id = $_GET['id'] ?? null;
        $poke = $this->gestor->buscar($id);
        include "views/editar.php";
        if ($_SERVER['REQUEST_METHOD'] === "POST") {
            if ($value['tipo'] === 'Agua') {
                $poke = $this->gestor->editar($_POST['nombre'], $_POST['ps'],$_POST['def'], $_POST['atk']);
            }
            elseif($value['tipo'] === 'Fuego'){
                $poke = $this->gestor->editar($_POST['nombre'], $_POST['ps'],$_POST['def'], $_POST['atk']);
            }
            elseif($value['tipo'] === 'Planta'){
                $poke = $this->gestor->editar($_POST['nombre'], $_POST['ps'],$_POST['def'], $_POST['atk']);
            }
        }
        $this->gestor->editar($poke);
        return $poke;

        include "views/editar.php";
        exit;
    }
    function eliminar(){
        $id = $_GET['id'] ?? null;
        $this->gestor->eliminar($id);
        header("Location: index.php");
        exit;
    }
}