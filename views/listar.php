<!DOCTYPE html>
<html>
<head>
    <title>Pacientes Veterinaria</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<style>
  
    </style>
<body>
    <h1>Listado de Pacientes</h1>

    <div style="background-color: #f0f0f0; padding: 10px; margin-bottom: 20px;">
        <?php if (isset($_SESSION['usuario_id'])): ?>
            <span>Bienvenido, <b><?= $_SESSION['usuarioUsername'] ?></b></span>
            <a href="index.php?accion=logout">Cerrar Sesión</a>
        <?php else: ?>
            <a href="index.php?accion=login">Iniciar Sesión</a>
            <a href="index.php?accion=alta">Registrarse</a>
        <?php endif; ?>
    </div>
      <?php
// recuperamos el tema de la cookie para aplicar el color
$tema = $_COOKIE['tema_preferido'] ?? 'claro';
?>
<body style="background-color: <?= ($tema === 'oscuro') ? '#333' : '#fff' ?>; 
             color: <?= ($tema === 'oscuro') ? '#fff' : '#000' ?>;">

    <a href="index.php?accion=crear">Registrar Nueva Mascota</a>
    
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Tipo</th>
            <th>Nombre</th>
            <th>Género</th>
            <th>Edad</th>
            <th>Dueño</th>
            <th>Info Específica</th>
            <?php if (isset($_SESSION['usuario_id'])): ?>
                <th>Acciones</th>
            <?php endif; ?>
        </tr>

        <?php foreach ($mascotas as $m): ?>
        <tr>
            <td><?= $m->getId() ?></td>
            <td><?= ($m instanceof Perro) ? "Perro" : "Gato"; ?></td>
            <td><?= $m->getNombre() ?></td>
            <td><?= $m->getGenero() ?></td>
            <td><?= $m->getEdad() ?></td>
            <td><?= $m->getDueno() ?></td>
            <td><?= $m->getDetalle() ?></td>
            
            <?php if (isset($_SESSION['usuario_id'])): ?>
                <td>
                    <a href="index.php?accion=editar&id=<?= $m->getId() ?>">Editar</a>
                    <a href="index.php?accion=eliminar&id=<?= $m->getId() ?>" class="accion-eliminar">Eliminar</a>
                </td>
            <?php endif; ?>    
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>