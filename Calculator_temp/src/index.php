<?php
require_once 'classes/Calculator.php';

require '../vendor/autoload.php';
use Project_calculator\classes\Calculator;
$calc = new Calculator();
echo $calc->add(5, 7); // 12
?>