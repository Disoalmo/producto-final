<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= base_url('registerStyles.css')?>">
    <title>Inico de sesión</title>
</head>

<body>
    <div class="box">
        <h1 id="title">Iniciar sesión</h1>

        <form action="<?= base_url("loginVerification")?>" method="post" id="registerForm">

            <label for="email" class="form-label">Correo</label><br>
            <input type="email" id="email" name="email" class="form-input"><br>

            <label for="password" class="form-label">Contraseña</label><br>
            <input type="password" id="password" name="password" class="form-input"><br>

            <input type="submit" value="Enviar" name="submit" id="submit-button">

            <br><a href="<?= base_url("/")?>" id="registerLink" class="link">Registrarme</a>
        </form>
    </div>



</body>

</html>