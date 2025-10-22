<?php
/*
Codigo 8 Segundo Parcial
Objetivo: Manipular ciclo for 
Fecha: 21 Octubre 2025
Autor: Oyuky Barron
*/
$n=$_POST['numero'];

echo"<h1>Tabla de Multiplicar ".$n."</h1>";
/*1...10...1*/

echo "<table>";
for ($m=1; $m<=10; $m++){
    echo "<tr>";
    
    echo "<td>".$n."</td>";
    echo "<td>X</td>";
    echo "<td>".$m."</td>";
    echo "<td>=</td>";
    echo "<td>".$n*$m."</td>";
   
    echo "</tr>";
}
echo "</table>";
//echo $n."X".$m."=".$n*$m."<br>";
?>