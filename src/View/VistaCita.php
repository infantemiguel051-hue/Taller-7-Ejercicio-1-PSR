<?php

namespace View; 

use Model\Cita; 

class VistaCita {
    /**
     * @param Cita $cita
     */

    public function mostrarCita(Cita $cita){
        echo $cita -> mostrarInfo() .  "<br>";
    }

    public function mostrarSeparador(){
        echo str_repeat("-", 60) .  "<br>";
    }

    /**
     * @param string $titulo
     */

    public function mostrarTitulo($titulo){
        echo "<br>" . "==={$titulo}===" . "<br>"; 
    }
}