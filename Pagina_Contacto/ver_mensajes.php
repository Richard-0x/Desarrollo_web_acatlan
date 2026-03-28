<?php
// Conexión a la base de datos
include '../Pagina_Usuarios/conexion.php';

// Consulta para obtener los mensajes
$sql = "SELECT id, nombre, email, telefono, mensaje, fecha FROM contactos ORDER BY fecha DESC";
$resultado = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mensajes recibidos</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px;
        }

        th {
            background-color: #2d87f0;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        h2 {
            text-align: center;
        }

    </style>
</head>
<body>

    <h2>Mensajes Recibidos</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Email</th>
            <th>Teléfono</th>
            <th>Mensaje</th>
            <th>Fecha</th>
        </tr>

        <?php if ($resultado->num_rows > 0): ?>
            <?php while($row = $resultado->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['nombre']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td><?php echo htmlspecialchars($row['telefono']); ?></td>
                    <td><?php echo htmlspecialchars($row['mensaje']); ?></td>
                    <td><?php echo $row['fecha']; ?></td>
                    <td>
        <!-- Botón para guardar -->
        <form action="guardar_mensaje.php" method="post" style="display:inline;">
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
            <button type="submit">Guardar</button>
        </form>

        <!-- Botón para eliminar -->
        <form action="eliminar_mensaje.php" method="post" style="display:inline;">
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
            <button type="submit" onclick="return confirm('¿Estás seguro de eliminar este mensaje?');">Eliminar</button>
        </form>
    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="6">No se han recibido mensajes aún.</td></tr>
        <?php endif; ?>

    </table>

    <?php $conn->close(); ?>

    

</body>
</html>
