<?php
require_once 'config.php';
try {
    $db = new PDO('mysql:host=' . HOST . ';dbname=' . DATABASE, USER, PASSWORD);
    // echo 'connexion reussie !!!';
} catch (PDOException $e) {
    echo $e->getMessage();
    die('Echec de connexion !!!');
}
