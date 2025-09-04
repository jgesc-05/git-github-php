<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    echo "*****VARIABLES Y TIPOS DE VARIABLES******<br><br>";

    $name = 'Juan Escobar';
    echo $name;

    $age = rand(18, 40);
    $height = 1.94;

    $isLogged = true;

    echo '<br>';
    echo "Mi nombre es $name, tengo $age años y mido $height.";

    echo "<br><br>*****ESTRUCTURAS DE CONTROL******";

    if ($age >= 18) {
        echo '<br>eres mayor de edad';
    } else {
        echo '<br>eres menor de edad';
    }

    echo "<br><br>*****FUNCIONES******<br>";
    function printUser(string $name)
    {
        echo "El nombre del usuario es: $name";
    }

    echo printUser($name);

    printUserWithCallback($name, $age, function () {
        echo "Función callback, saludos!<br>";
    });
});

function printUserWithCallback(string $name, int $age, callable $callable)
{
    echo "<br>Soy $name y tengo $age años<br>";
    $callable();
}
