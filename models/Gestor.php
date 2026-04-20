<?php
class Gestor extends Connection{
    function __construct(){
        parent::__construct();
    }
    function listar(){
        $array = [];
        $query = 'SELECT * from criatura';
        $resultado = $this->conexion->query($query);
        while($value = $resultado->fetch(PDO::FETCH_ASSOC)){
            if ($value['tipo'] === 'Agua') {
                $pokemon = new Agua($value['nombre'], $value['ps'], $value['def'], $value['atk']);
            }elseif ($value['tipo'] === 'Fuego') {
                $pokemon = new Fuego($value['nombre'], $value['ps'], $value['def'], $value['atk']);
            }else{
                $pokemon = new Planta($value['nombre'], $value['ps'], $value['def'], $value['atk']);
            }
            $array[] = $pokemon;
        }
        return $array;
    }
    function buscar($id){
        try{
        $SQL = "SELECT * FROM criatura where id = :id";
        $resultado = $this->conexion->prepare($SQL);
        $resultado->bindValue(":id", $id);
        $resultado->execute();
        while ($value = $resultado->fetch(PDO::FETCH_ASSOC)){
            if ($value['tipo'] === 'Agua') {
                $poke = new Agua($value['nombre'], $value['ps'], $value['def'], $value['atk'], $value['id'] = 0);
            }
            elseif ($value['tipo'] === 'Planta') {
                $poke = new Planta($value['nombre'], $value['ps'], $value['def'], $value['atk'], $value['id'] = 0);
            }
                elseif($value['tipo'] === 'Fuego'){
                $poke = new Fuego($value['nombre'], $value['ps'], $value['def'], $value['atk'], $value['id'] = 0);
            }        
            return $vehiculo;
        }
    }catch(PDOException $e){
        echo "ID no encontrado " . $e->getMessage();
    }
    }
    function editar($id) { // Recibimos el objeto completo
    try {
        // 1. Preparamos el SQL con todos los campos posibles
        $SQL = "UPDATE criatura SET 
                nombre = :nombre, 
                tipo = :tipo, 
                ps = :ps, 
                def = :def, 
                atk = :atk,
                WHERE id = :id"; // Usamos matricula o ID para el WHERE

        $resultado = $this->conexion->prepare($SQL);

        // 2. Bindeamos los datos comunes
        $resultado->bindValue(':nombre', $poke->getNombre());
        $resultado->bindValue(':ps', $poke->getPS());
        $resultado->bindValue(':def', $poke->getDEF());
        $resultado->bindValue(':atk', $poke->getATK());
        $resultado->bindValue(':id', $poke->getId());

        return $resultado->execute();

    } catch (PDOException $e) {
        die("Error al editar: " . $e->getMessage());
    }

}
function eliminar($id){
$query = "DELETE from criatura where $id = :id";
$resultado = $this->conexion->prepare($query);
$resultado->bindValue(":id", $id);
return $resultado->execute();
}
}