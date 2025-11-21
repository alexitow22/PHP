<?php

class Bicicleta{

    private $id; // Identificador de la bicicleta (entero)
    private $coordx; // Coordenada X (entero)
    private $coordy; // Coordenada Y (entero)
    private $bateria; // Carga de la batería en tanto por ciento (entero)
    private $operativa; // Estado de la bicleta ( true operativa- false no disponible)


    function __construct($id = null, $coordx = null, $coordy = null, $bateria = null, $operativa = null){

        $this->id = $id;
        $this->coordx = $coordx;
        $this->coordy = $coordy;
        $this->bateria = $bateria;
        $this->operativa = $operativa;

    }

    function __get($prop){

        if(property_exists($this,$prop)){
            return $this->$prop;
        }
        
        return null;
        
    }


    function __set($prop,$valor){

        if(property_exists($this,$prop)){
            $this->$prop = $valor;
        }
    }

    function __toString(){

        return "ID_Bicicleta: ". $this->id.", Estado: ". $this->operativa;


    }


    public function distancia($x, $y) {
        $dx = $this->coordx - $x;
        $dy = $this->coordy - $y;
        return sqrt($dx * $dx + $dy * $dy);
    }

}





















?>