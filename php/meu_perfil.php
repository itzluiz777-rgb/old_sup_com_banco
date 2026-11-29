<?php

session_start();

include("cons.php");
include("DLL.php");

if(!isset($_SESSION['logado'])) {
    header("Location: ../Login.html");
    exit;
}

$login = $_SESSION['logado'];

$consulta = "SELECT * FROM CLIENTE WHERE LOGIN = '$login'";
$resultado = banco($server, $user, $password, $db, $consulta);
$usuario = $resultado->fetch_assoc();

if(isset($_POST['enviar'])) {

    if(isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {

        $entiqueta = "../img/".$usuario["CPF"].".jpg";

        if(move_uploaded_file($_FILES['foto']['tmp_name'], $entiqueta)) {

            $foto = $usuario["CPF"].".jpg";

            $consulta = "UPDATE CLIENTE SET FOTO_PERFIL = '$foto' WHERE CPF = '".$usuario["CPF"]."'";

            banco($server, $user, $password, $db, $consulta);

            echo "Foto atualizada!";

        }

    }

    $consulta = "SELECT * FROM CLIENTE WHERE LOGIN = '$login'";
    $resultado = banco($server, $user, $password, $db, $consulta);
    $usuario = $resultado->fetch_assoc();

}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Meu Perfil - Old Sup</title>
    <link rel="stylesheet" href="../css/whey.css">
</head>

<body>

    <div class="perfil-pagina">

        <div class="perfil-card">

            <h1>Meu Perfil</h1>

            <div class="perfil-foto">

                <?php
                if($usuario['FOTO_PERFIL'] != NULL) {
                    echo "<img src='../img/".$usuario['FOTO_PERFIL']."'>";
                } else {
                    echo "<div class='sem-foto'>Sem foto</div>";
                }
                ?>

            </div>


            <div class= "selecionar-foto">


                <form enctype="multipart/form-data" method="POST">
                  <label for="foto" class="incluir">Escolher foto</label>
                  <input type="file" name="foto" id="foto" accept=".jpg,.jpeg">
                 
            </div>
                <input type="submit" name="enviar" value="Salvar foto">

                </form>

            <div class="perfil-info">

                <h2>Informações pessoais</h2>

                <p>Nome: <?php echo ($usuario['NOME']); ?></p>

                <p>CPF: <?php echo ($usuario['CPF']); ?></p>

                <p>Login: <?php echo ($usuario['LOGIN']); ?></p>

            </div>

            <a href="../index.html">Voltar para a loja</a>

        </div>

    </div>

</body>
</html>