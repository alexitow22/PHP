<?php

require_once "BiciElectrica.php";

function cargabicis(){

    $array = file("Bicis.csv");

    $bicicletas = [];

    foreach($array as $bicis){

        $linea = explode(",",$bicis);

        $bici = new Bicicleta();

        $bici->id = $linea[0];
        $bici->coordx = $linea[1];
        $bici->coordy = $linea[2];
        $bici->bateria = $linea[3];
        $bici->operativa = trim($linea[4]);

        $bicicletas[] = $bici;
    }
    return $bicicletas;

}

function mostrartablabicis($bicis){

        $html = "";
    

        $html .= "<table>";
        $html .= "<tr>";
        $html .= "<th>ID</th>".
                 "<th>X</th>".
                 "<th>Y</th>".
                 "<th>Batería</th>";
        $html .= "</tr>";
      
        
    foreach($bicis as $datos){
        if($datos->operativa == 1){
            $html .= "<tr>";
            $html .= "<td>".$datos->id."</td>";
            $html .= "<td>".$datos->coordx."</td>";
            $html .= "<td>".$datos->coordy."</td>";
            $html .= "<td>".$datos->bateria."</td>";
            $html .= "</tr>";
            
        }

    }
    $html .= "</table>";

    return $html;
    
}


function bicimascercana($x, $y, $tabla){

    $distanciaMin = null;
    $biciCercana = null;

    foreach($tabla as $bici){
        if ($bici->operativa == 1){
            $d = $bici->distancia($x, $y);
            if($distanciaMin === null || $d < $distanciaMin){
                $distanciaMin = $d;
                $biciCercana = $bici;
            }
        }
        
    }

    

    return $biciCercana;

}



?>