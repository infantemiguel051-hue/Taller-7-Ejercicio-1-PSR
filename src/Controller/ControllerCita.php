<?php

namespace Controller; 

use Model\Cita;
use View\VistaCita;

class ControllerCita
{
    private VistaCita $vista;

    /**
     * @param VistaCita $vista
     */

    public function __construct($vista)
    {
        $this->vista = $vista;
    }

    public function demostrar()
    {
        $this->vista->mostrarTitulo("Primer ejercicio sobre Citas Médicas");
        $citasMedicas = array(
            new cita(1, 4, 100000),
            new cita(2, 2, 25000),
            new cita(3, 3, 35000)
        );
        $this->vista->mostrarSeparador();

        foreach ($citasMedicas as $citaMedica) {
            $citaMedica->CalcularValorFinal();

            $this->vista->mostrarCita($citaMedica);
        }

        $this->vista->mostrarSeparador();
    }
}
