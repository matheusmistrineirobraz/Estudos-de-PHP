<?php

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $usuario = $_POST['usuario'];
    $senha = $_POST['senha'];
    
    
    if($usuario == "admin" && $senhas == "admin123"){
        require_once('script-js.php');
    }else{
        require_once('script-js.php');
    }

}







?>