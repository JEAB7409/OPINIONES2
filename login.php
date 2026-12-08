<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Iniciar sesión</title>
    <link rel="stylesheet" href="includes/materialize/css/materialize.min.css">
    <link rel="stylesheet" href="css/estilos.css">
    <link rel="stylesheet" href="css/componentes.css">
    <link rel="stylesheet" href="css/login.css">
</head>
<body>
    <header class="centro">
        <img class="responsive-img" src="images/Logo.png" alt="La opinión del barrio">
    </header>
    <main class="row cuerpo fondo login center-align">
        <h1>¡HOLA!</h1>
        <h2>Vamos a iniciar sesión</h2>
        <?php if (isset($_GET["error"])) { ?>
            <p class="aviso">Usuario o contraseña incorrectos</p>
        <?php } elseif (isset($_GET["ok"])) { ?>
            <p class="aviso">Cuenta creada, ya puedes iniciar sesión</p>
        <?php } ?>
        <form method="POST" action="php/auth.php">
            <input type="hidden" name="accion" value="login">
            <div class="input-field">
                <input type="text" id="usuario" name="usu" placeholder="fulanito" required>
                <label for="usuario" class="active">USUARIO</label>
            </div>
            <div class="input-field">
                <input type="email" id="correo" name="correo" placeholder="ejemplo@gmail.com" required>
                <label for="correo" class="active">CORREO ELECTRONICO</label>
            </div>
            <div class="input-field">
                <input type="password" id="clave" name="pass" required>
                <label for="clave" class="active">CONTRASEÑA</label>
            </div>
            <button type="submit" class="adelante">ADELANTE <span><img src="images/flecha.svg" alt=""></span></button>
        </form>
        <a class="enlace" href="registro.php">¿No tienes cuenta? Regístrate</a>
    </main>
    <footer><span>Derechos Reservados La Opinion Del Barrio  <sup>&copy;</sup></span></footer>
</body>
</html>
