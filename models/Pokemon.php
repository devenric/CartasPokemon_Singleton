<?php
abstract class Pokemon{
    protected $id;
    protected $nombre;
    protected $ps;
    protected $def;
    protected $atk;

    function __construct($nombre,$ps,$def,$atk, $id= 0){
        $this->id = $id;
        $this->nombre = $nombre;
        $this->ps = $ps;
        $this->def = $def;
        $this->atk = $atk;
    }
function setPs($ps){
    return $this->ps = $ps;
}
function getId(){return $this->id;}
function getNombre(){return $this->nombre;}
function getPS(){return $this->ps;}
function getATK(){return $this->atk;}
function getDEF(){return $this->def;}
    function atacar(Pokemon $poke){
        $poke->setPs($poke->getPs()-$this->atk);
    }
}