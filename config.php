<?php 

try{
    $pdo = new PDO('mysql:host=localhost;dbname=notes_app;charset:utf8mb4', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}catch(PDOException  $e){
    die('La connexion a échouée' .$e->getMessage());
}

?>