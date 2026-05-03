<!DOCTYPE html>
<html>
<head>
    <title>Editar Mascota</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <h1>Editar Ficha de Paciente</h1>

    <form method="POST">
        <input type="hidden" name="tipo" value="<?= ($mascota instanceof Perro) ? 'perro' : 'gato' ?>">

        <label>Nombre:</label>
        <input type="text" name="nombre" value="<?= $mascota->getNombre() ?>" required>

        <label>Género:</label>
        <select name="genero" required>
            <option value="Macho" <?= ($mascota->getGenero() == 'Macho') ? 'selected' : '' ?>>Macho</option>
            <option value="Hembra" <?= ($mascota->getGenero() == 'Hembra') ? 'selected' : '' ?>>Hembra</option>
        </select>

        <label>Edad:</label>
        <input type="number" name="edad" value="<?= $mascota->getEdad() ?>" required>

        <label>Dueño:</label>
        <input type="text" name="dueno" value="<?= $mascota->getDueno() ?>" required>

        <label><?= ($mascota instanceof Perro) ? 'Raza:' : 'Tipo de Pelaje:' ?></label>
        <input type="text" name="detalle" value="<?= $mascota->getDetalle() ?>" required>

        <button type="submit">Actualizar Ficha</button>
        <div style="text-align: center; margin-top: 15px;">
            <a href="index.php">Cancelar y Volver</a>
        </div>
    </form>
</body>
</html>