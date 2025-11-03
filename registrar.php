<?php 


require "./clases/enrutador.php";

session_start();

if(isset($_SESSION['usuario']))
{
    Enrutador::redireccionamiento();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estudios Carmer</title>
    <link rel="stylesheet" href="./bootstrap/css/bootstrap.css">
    <link rel="stylesheet" href="./css/registrar.css">
  
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

</head>
<body class="principal-login">
    
    <div class="contenedor-form">

        

        <div class="fondo">

          <img src="./imagenes/isotipo.png" class="logo">

          <div class="capa-de-fondo"></div>

        </div>

        <div class="formulario">

            <form id = "form" class="formulario--form">

                <h2 class="titulo">Regístrate</h2>

                <div class="mb-3">
                    <label for="nombre" class="form-label cabecera-input">Nombre</label>
                    <input type="text" class="form-control" id="nombre" name = "nombre">
                    <div class = "invalid-feedback"></div>
                </div>

                <div class="mb-3">
                    <label for="apellido" class="form-label cabecera-input">Apellido</label>
                    <input type="text" class="form-control" id="apellido" name = "apellido">
                    <div class = "invalid-feedback"></div>
                </div>

                <div class="mb-3">
                    <label for="correo" class="form-label cabecera-input">Correo</label>
                    <input type="email" class="form-control" id="correo" name = "correo">
                    <div class = "invalid-feedback"></div>
                </div>
                
                <div class="mb-3">
                    <label for="clave" class="form-label cabecera-input">Clave</label>
                    <input type="password" class="form-control" name = "clave" id="clave">
                    <div class = "invalid-feedback"></div>
                </div>

                <button type="submit" class="btn btn-primary botones">Registrarse</button>
                <a class = "d-block ms-2 mt-3" href="./login.php">Inicia Sesión Aquí</a>
            </form>

         

        </div>

    </div>

</body>
<script src="./bootstrap/js/bootstrap.js"></script>
<script src="./js/registrar.js"></script>
</html>