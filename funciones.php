<?php
function saludar ($nombre){
    return "holaa $nombre";
}
function saludo ($nombre){
    echo "hola $nombre";
}
echo saludar ("pepe");
echo '<br>';
saludo("Ana");
echo '<br>';
saludo("");


function sumar (...$valores){
    $rstl =0;
    for ($i =0;$i<count($valores);$i++){
        $rstl += $valores[$i];
    }
    return $rstl;
}
echo '<br>';
echo sumar (1,2,3,4,);
?>