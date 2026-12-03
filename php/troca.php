<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

include("cons.php");
include("DLL.php");

extract($_POST);

if(isset($alterar)) {

    if(isset($_SESSION['email'])) {

        $login = $_SESSION['email'];

        $consulta = "SELECT * FROM CLIENTE WHERE LOGIN = '$login'";
        $resultado = banco($server, $user, $password, $db, $consulta);
        $usuario = $resultado->fetch_assoc();

        if($usuario) {

            if($senha == $confirmar) {

                $pass = md5($senha);

                $consulta = "UPDATE CLIENTE
                             SET SENHA = '$pass'
                             WHERE LOGIN = '$login'";

                banco($server, $user, $password, $db, $consulta);

                echo "Senha alterada com sucesso!";
                echo '<br><a href="../Login.html">Voltar ao login</a>';

                session_destroy();

            } else {

                echo "As senhas não coincidem.";
                echo '<br><a href="../troca.html">Voltar</a>';

            }

        } else {

            echo "E-mail não está registrado no banco.";
            echo '<br><a href="../index.html">Voltar</a>';

        }

    } else {

        echo "Sessão não encontrada. Solicite uma nova recuperação.";
        

    }

} else {

    header("Location: ../troca.html");
    exit();

}

?>