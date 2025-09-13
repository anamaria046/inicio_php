<?php
$numeros = [1,,2,3,4,5,6,7,8];

echo "FORRRR<BR>";
for ($index =0;$index < count($numeros);$index++){
echo $numeros [$index]. "<br>";
}

echo "WHILEEEE<br>";
$index =0;
while($index <count ($numeros)){
    echo $numeros [$index]. "<br>";
    $index++;
}

echo "DO-WHILEEE<br>";
$index=0;
do{
    echo $numeros [$index]. "<br>";
    $index++;
} while ($index <count ($numeros));

echo "FOREACH<br>";
foreach($numeros as $valor){
    echo $valor . "<br>";
}
foreach ($numeros as $index => $valor){
    echo "$index:$valor <br>";
    //break;
    // if ( $index ==2){
    // continue;
    //}
    
}
?>
