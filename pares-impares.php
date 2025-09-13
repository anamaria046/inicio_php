<?
$numero =$_POST['numero'];

$mod = $numero %2;
if ($mod== 0){
    echo "El número es par";
} 
else {
    echo "El número es impar";
}
?>