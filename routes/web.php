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
});
