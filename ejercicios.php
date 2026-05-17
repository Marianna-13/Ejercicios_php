<h1>Variables y operaciones básicas</h1>
//1. Calcular el perímetro de un rectángulo. 
<br>
<?php
$base = 5;
$altura = 3;
$perimetro = 2 * ($base + $altura);
echo "El perímetro del rectángulo es: " . $perimetro;
?>
<br>
<br>
//2. Calcular el promedio de 4 números. 
<br>
<?php
$num1 = 10;
$num2 = 20;
$num3 = 30;
$num4 = 40;
$promedio = ($num1 + $num2 + $num3 + $num4) / 4;
echo "El promedio de los números es: " . $promedio;
?>
<br>
<br>
//3. Convertir kilómetros a metros. 
<br>
<?php
$kilometros = 5;
$metros = $kilometros * 1000;
echo $kilometros . " kilómetros son " . $metros . " metros.";
?>
<br>
<br>
//4. Calcular el IVA (19%) de un producto.
<br>
<?php
$precio = 100;
$iva = $precio * 0.19;  
echo "El IVA del producto es: " . $iva;
?>
<br>
<br>
//5. Elevar un número a la cuarta potencia. 
<br>
<?php
$numero = 2;
$resultado = 2**4;
echo "El resultado de elevar " . $numero . " a la cuarta potencia es: " . $resultado;
?>
<hr>
<h1>Condicionales (if, else, elseif)</h1>
//6. Verificar si un número es múltiplo de 2
<br>
<?php
$numero = 11;
if ($numero % 2 == 0) {
    echo $numero . " es múltiplo de 2.";
} else {
    echo $numero . " no es múltiplo de 2.";
}
?>
<br>
<br>
//7. Determinar si un número es mayor a 100. 
<br>
<?php
$numero = 150;
if ($numero > 100) {
    echo $numero . " es mayor a 100.";
} else {
    echo $numero . " no es mayor a 100.";
}
?>
<br>
<br>
//8. Validar si una persona puede votar (>=18). 
<br>
<?php
$edad = 20;
if ($edad >= 18) {
    echo "Puedes votar.";
} else {
    echo "No puedes votar.";
}
?>
<br>
<br>
//9. Comparar tres números y mostrar el menor. 
<br>
<?php
$num1 = 10;
$num2 = 5;
$num3 = 8;
if ($num1 < $num2 && $num1 < $num3) {
    echo "El número menor es: " . $num1;
} elseif ($num2 < $num1 && $num2 < $num3) {
    echo "El número menor es: " . $num2;
} else {
    echo "El número menor es: " . $num3;
}
?>
<br>
<br>
//10. Verificar si un número es divisible entre 4. 
<br>
<?php
$numero = 12;
if ($numero % 4 == 0) {
    echo $numero . " es divisible entre 4.";
} else {
    echo $numero . " no es divisible entre 4.";
}
?>
<hr>
<h1>Bucles FOR</h1>
//16. Mostrar números del 5 al 50 de 5 en 5. 
<br>
<?php
for ($i = 5; $i <= 50; $i += 5) {
    echo $i . " ";
}
?>
<br>
<br>
//17. Generar tabla de multiplicar del 5. 
<br>
<?php
$numero = 5;
for ($i = 1; $i <= 10; $i++) {
    echo $numero . " x " . $i . " = " . ($numero * $i) . "<br>";
}
?>
<br>
//18. Sumar los números pares del 1 al 50.
<br> 
<?php
$suma = 0;
for ($i = 1; $i <= 50; $i++) {
    if ($i % 2 == 0) {
        $suma += $i;
    }
}
echo "La suma de los números pares del 1 al 50 es: " . $suma;
?>
<br>
<br>
//19. Mostrar los cuadrados de los números del 1 al 10. 
<br>
<?php
for ($i = 1; $i <= 10; $i++) {
    echo "El cuadrado de " . $i . " es: " . ($i * $i) . "<br>";
}
?>
<br>
<br>
//20. Contar cuántos números son múltiplos de 3 entre 1 y 100. 
<br>
<?php
$contador = 0;
for ($i = 1; $i <= 100; $i++) {
    if ($i % 3 == 0) {
        $contador++;
    }
}
echo "La cantidad de números múltiplos de 3 entre 1 y 100 es: " . $contador;
?>
<hr>
<h1>Bucles WHILE</h1>   
//21. Mostrar los números del 10 al 1.
<br>
<?php
$i = 10;
while ($i >= 1) {
    echo $i . " ";
    $i--;
}
?>
<br>
<br>
//22. Sumar los números hasta llegar al 50.
<br>
<?php
$suma = 0;
$i = 1;
while ($i <= 50) {
    $suma += $i;
    $i++;
}
echo "La suma de los números del 1 al 50 es: " . $suma;
?>
<br>
<br>
//23. Pedir números hasta ingresar uno negativo. 
<br>
<?php
$numero = 0;
while ($numero >= 0) {
    echo "Ingresa un número (negativo para salir): ";
    $numero = readline();
    if ($numero >= 0) {
        echo "Número ingresado: " . $numero . "\n";
    }
}
?>
<br>
<br>
//24. Contar números ingresados por el usuario. 
<br>
<?php
$contador = 0;
$numero = 0;
while ($numero >= 0) {
    echo "Ingresa un número (negativo para salir): ";
    $numero = readline();
    if ($numero >= 0) {
        $contador++;
    }
}
echo "Cantidad de números ingresados: " . $contador;
?>
<br>
<br>
//25. Mostrar números múltiplos de 4 hasta 100. 
<br>
<?php
$i = 1;
while ($i <= 100) {
    if ($i % 4 == 0) {
        echo $i . " ";
    }
    $i++;
}
?>
<hr>
