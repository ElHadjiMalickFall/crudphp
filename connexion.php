<?php
$host="localhost";
$dbname="crudphp";
$username="root";
$password="";
try {
    $db=new PDO("mysql:host=$host;dbname=$dbname",$username,$password);
    $db->exec("set names utf8");
    //echo"connexion reussie";
} catch (\PDOEXCEPTION $e) {
    echo"connexion echouee".$e->getMessage();
}
