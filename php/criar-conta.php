<?php
include('config.php');

if($_POST['op' == 1]){
    
    // Aqui vou mostrar os dados que vem do js
    $primeiro_nome = $_POST['primeiro_nome'];
    $ultimo_nome = $_POST['ultimo_nome'];
    $telefone = $_POST['telefone'];
    $criar_email = $_POST['criar_email'];
    $generos = $_POST['generos'];
    $morada = $_POST['morada'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    //Generating Rabdom Codes 

    $code = random_int(100000, 999999);

    // Analisa se o nome de usuário já existe no banco de dados

    if(mysqli_num_rows(mysqli_query($conn, "SELECT * FROM registos WHERE username = '{$username}'"))>0){
        $msg = "O nome de usuário já existe!";
    }else{
        // Para check se a senha e a confirmação de senha são iguais
        if($password === $confirm_password){
            $sql = "INSERT INTO registos (primeiro_nome, ultimo_nome, telefone, criar_email, generos, morada, username, password, code, status) VALUES ('{$primeiro_nome}', '{$ultimo_nome}', '{$telefone}', '{$criar_email}', '{$generos}', '{$morada}', '{$username}', '{$password}', '{$code}', '0', 'Active', 'User' , '0', '0')";
        }
    }

   }






?>