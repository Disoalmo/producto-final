<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= base_url('registerStyles.css')?>">
    <title>Registro</title>
</head>

<body>
    <div class="box">
        <h1 id="title">Registrate</h1>
        <p>Inicia tu registro!</p>

        <form action="<?= base_url("newUser") ?>" method="post" id="registerForm">
            <label for="name" class="form-label">Nombre</label><br>
            <input type="text" id="name" name="name" class="form-input"><br>

            <label for="email" class="form-label">Correo</label><br>
            <input type="email" id="email" name="email" class="form-input"><br>

            <label for="password" class="form-label">Contraseña</label><br>
            <input type="password" id="password" name="password" class="form-input"><br>

            <input type="submit" value="Enviar" name="submit" id="submit-button">

            <br><a href="<?= base_url("login") ?>" id="loginLink" class="link">Inicio de sesión</a>
        </form>
    </div>
    

</body>

</html>