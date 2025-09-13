<?php

interface FiguraGeometrica{
    public function area();
}
class Cuadrado{
   public $arista= null;
   public function area(){
    return $this -> arista *$this->arista;
   }
}
$cuadrado = new Cuadrado();
$cuadrado -> arista =5;
echo "Área del cuadrado:" .$cuadrado->area();

$triangulo = new Triangulo();
?>