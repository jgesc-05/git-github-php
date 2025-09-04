<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    echo "*****VARIABLES Y TIPOS DE VARIABLES******<br><br>";

    $name = 'Juan Escobar';
    echo $name;

    $age = rand(18,40);
    $height = 1.94;

    $isLogged = true;

    echo '<br>';
    echo "Mi nombre es $name, tengo $age años y mido $height.";

    echo "*****ESTRUCTURAS DE CONTROL******<br><br>";

    if ($age >= 18){
        echo 'eres mayor de edad';
    } else {
        echo 'eres menor de edad';
    }

});
