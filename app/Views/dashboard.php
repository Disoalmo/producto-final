<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Producto</title>
    <link rel="stylesheet" href="<?= base_url("dashboardStyles.css") ?>">

</head>

<body>
    <h1>Bienvenido a tu administrador de imagenes! </h1>

    <div id="contenido">
        <main id="main">
            <div id="instructions">
                <h3>Añadir</h3>
                <p>Aqui puedes añadir una nueva imagen</p>
            </div>
            <form action="<?= "addImage" ?>" method="post" enctype="multipart/form-data"><br>
            <label for="file-input" class="input-botton">Selcciona una imagen</label>    
            <input type="file" name="image" id="file-input"><br><br>
                <input type="submit" value="Enviar" name="submit" id="submit">
            </form>
    </main>

    <div id="images-div">
        <h3>Aqui puedes ver tu imagenes</h3>
        <section id="images-section">
        <?php if (!empty($images)): ?>
            <?php foreach ($images as $image): ?>

                
                    <div class="img-div">
                        <img src="<?= base_url('uploads/' . $image["image_name"]) ?>" alt="image-issue" class="img">
                        <a href=" <?= base_url('eliminate/' . $image['id']) ?> " id="eliminate">Eliminar</a>                   
                    </div>
                

            <?php endforeach; ?>
        <?php else: ?>

            <p>No hay imágenes.</p>

        <?php endif; ?>
        </section>
    </div>
    </div>
    

    <button id="logout_button"><a href="<?= base_url('destroy') ?>" id="destroy">Cerrar sesión</a></button>

</body>

</html>