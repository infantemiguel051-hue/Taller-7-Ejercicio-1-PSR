<?php

namespace Model;

class Cita
{
    private int $numero;
    private int $tipo;
    private float $tarifa;
    private float $valorFinal = 0.0;

    public function __construct(int $numero, int $tipo, float $tarifa)
    {
        $this->numero = $numero;
        $this->tipo = $tipo;
        $this->tarifa = $tarifa;
    }

    public function getNumero()
    {
        return $this->numero;
    }

    public function getTipo()
    {
        if ($this->tipo >= 1 && $this->tipo <= 3) {
            return "General";
        } else if ($this->tipo >= 4 && $this->tipo <= 5) {
            return "Especialista";
        }
    }

    public function getTarifa()
    {
        return $this->tarifa;
    }

    public function setNumero(int $numero): void
    {
        $this->numero = $numero;
    }

    public function setTipo(int $tipo): void
    {
        $this->tipo = $tipo;
    }

    public function setTarifa(float $tarifa): void
    {
        $this->tarifa = $tarifa;
    }

    public function CalcularValorFinal()
    {
        if ($this->getTipo() == "General") {
            $this->valorFinal = $this->getTarifa() * 0.5; 
        } else if ($this->getTipo() == "Especialista") {
            $this->valorFinal = $this->getTarifa() * 1.5;
        }
    }

    public function mostrarInfo(){
        return "El número de la cita es: {$this-> numero}, Esta cita es de tipo: {$this-> tipo}, Su tarifa normal es: {$this-> tarifa}, Pero por ser de tipo {$this-> tipo} queda con un valor final de {$this-> valorFinal}.";
    }
}
