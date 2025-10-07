<?php


if( is_numeric($_POST["num1"])){
    echo "El numero es: ",   $_POST['num1'];
}else{
    echo "El numero introducido no es numerico";
}
echo "<br>";
echo "El rango elegido es: ",   $_POST['num2'];
echo "<br>";
echo "Estacion elegida: ", $_POST["estaciones"];
echo "<br>";
echo "Color elegido: ", $_POST["color"];
echo "<br>";
echo "Busqueda elegida: ", $_POST["buscar"];
echo "<br>";
echo "El nombre es: ", $_POST["nombre"];
echo "<br>";
echo "El apellido es: ", $_POST["apellido"];
echo "<br>";
echo "El email es: ", $_POST["email"];
echo "<br>";
echo "La fecha de nacimiento es: ", $_POST["fecha"];
echo "<br>";
echo "La edad es: ",   $_POST['edad'];
echo "<br>";
echo "La web personal es: ",   $_POST["url"];
echo "<br>";
echo "La hora de entrada es: ", $_POST["tiempo1"];
echo " y la hora de salida es: ", $_POST["tiempo2"];

?>