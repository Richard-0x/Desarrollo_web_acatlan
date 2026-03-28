<?php
include '../Pagina_Usuarios/conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id']);

    
    $sql = "UPDATE contactos SET guardado = 1 WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "Mensaje guardado correctamente.";
    } else {
        echo "Error al guardar el mensaje: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();

    header("Location: ver_mensajes.php");
    exit;
}
?>