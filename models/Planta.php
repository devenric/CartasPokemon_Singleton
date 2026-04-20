<?php
class Planta extends Pokemon{

function __construct($nombre,$ps,$def,$atk){
        parent::__construct($nombre,$ps,$def,$atk){
        }
    }
    if ($poke instanceof Planta) {
        $poke->setPs(getPs() - $this->atk /2);
    }
}