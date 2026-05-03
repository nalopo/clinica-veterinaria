<!DOCTYPE html>
<html>
<head>
    <title>Registrar Mascota</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <h1>Registrar Nuevo Paciente</h1>

    <form method="POST">
        <label>Tipo:</label>
        <select name="tipo" required>
            <option value="perro">Perro (Raza)</option>
            <option value="gato">Gato (Pelaje)</option>
        </select>

        <label>Nombre:</label>
        <input type="text" name="nombre" required>

        <label>Género:</label>
        <select name="genero" required>
            <option value="Macho">Macho</option>
            <option value="Hembra">Hembra</option>
        </select>

        <label>Edad:</label>
        <input type="number" name="edad" required>

        <label>Dueño:</label>
        <input type="text" name="dueno" required>

        <label>Detalle (Raza o Pelaje):</label>
        <input type="text" name="detalle" required>
       
        <button type="submit">Guardar Paciente</button>
        <div style="text-align: center; margin-top: 15px;">
            <a href="index.php">Volver al inicio</a>
        </div>
    </form>
</body>
</html>