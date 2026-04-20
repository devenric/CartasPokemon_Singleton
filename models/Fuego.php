<?php
class Fuego extends Pokemon{

    function __construct($nombre,$ps,$def,$atk){
        parent::__construct($nombre,$ps,$def,$atk);
    }
    function atacar(Pokemon $poke){
    if ($poke instanceof Fuego) {
        $poke->setPs(getPs() - $this->atk - $poke->getDef());
    }else{
    parent::atacar();
    }
    }
}