<!DOCTYPE html>
<html>
<head>
    <title>Registro Veterinaria</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <h1>Registro de Usuario</h1>

    <form method="POST">
        <?php if (isset($error)): ?>
            <p style="color: var(--danger); text-align: center;"><b><?= $error ?></b></p>
        <?php endif; ?>

        <label>Nombre de Usuario:</label>
        <input type="text" name="username" required>

        <label>Contraseña:</label>
        <input type="password" name="password" required>

        <label>Confirmar Contraseña:</label>
        <input type="password" name="confirm_password" required>

        <button type="submit">Registrarse</button>
        
        <p style="text-align: center; margin-top: 20px;">
            ¿Ya tienes cuenta? <a href="index.php?accion=login">Inicia sesión aquí</a>
        </p>
    </form>
</body>
</html>