<?php

require_once __DIR__ ."/vendor/autoload.php";

use Controller\ControllerCita;
use View\VistaCita; 

$vista = new VistaCita();
$controller = new ControllerCita($vista);

$controller -> demostrar();  