<?php
$hostname="localhost";
$username="root";
$password="";
$database="epp_2024";

$connexion=mysqli_connect($hostname,$username,$password,$database);
if($connexion){
    echo"Connexion reussite";
}
?>