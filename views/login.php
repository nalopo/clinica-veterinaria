<!DOCTYPE html>
<html>
<head>
    <title>Acceso Veterinaria</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <h1>Iniciar Sesión</h1>

    <form method="POST">
        <?php if (isset($error)): ?>
            <p style="color: var(--danger); text-align: center;"><b><?= $error ?></b></p>
        <?php endif; ?>

        <label>Tema visual:</label>
         <select name="tema">
           <option value="claro">Claro ☀️</option>
            <option value="oscuro">Oscuro 🌙</option>
         </select>
         
        <label>Nombre de Usuario:</label>
        <input type="text" name="username" required>

        <label>Contraseña:</label>
        <input type="password" name="password" required>

        <div style="margin: 15px 0;">
            <input type="checkbox" name="recordarme" id="rec"> <label for="rec">Recordarme en este equipo</label>
        </div>

        <button type="submit">Entrar al Sistema</button>
        
        <p style="text-align: center; margin-top: 20px;">
            ¿No tienes cuenta? <a href="index.php?accion=alta">Regístrate aquí</a>
        </p>
    </form>
</body>
</html>