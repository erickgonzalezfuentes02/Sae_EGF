<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit();
}

if (($_SESSION['puesto'] ?? '') !== 'Administrador') {
    http_response_code(403);
    exit('Solo el administrador puede dar de baja usuarios.');
}

require_once("../conexion.php");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../Crude/crudeusuarios.php");
    exit();
}

$idUsuario = (int)($_POST['id_user'] ?? 0);

if ($idUsuario <= 0 || $idUsuario === (int)$_SESSION['id_user']) {
    header("Location: ../Crude/crudeusuarios.php?msg=protegido");
    exit();
}

$stmt = $conn->prepare(
    "SELECT u.status_user, p.descripcion_puesto
     FROM usuarios u
     INNER JOIN puesto p ON p.id_puesto = u.id_puesto
     WHERE u.id_user = ?"
);
$stmt->bind_param("i", $idUsuario);
$stmt->execute();
$usuario = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$usuario) {
    header("Location: ../Crude/crudeusuarios.php?msg=error");
    exit();
}

if (
    $usuario['status_user'] === 'Alta' &&
    $usuario['descripcion_puesto'] === 'Administrador'
) {
    $resultado = $conn->query(
        "SELECT COUNT(*) AS total
         FROM usuarios u
         INNER JOIN puesto p ON p.id_puesto = u.id_puesto
         WHERE p.descripcion_puesto = 'Administrador'
           AND u.status_user = 'Alta'"
    );

    $administradoresActivos = $resultado
        ? (int)$resultado->fetch_assoc()['total']
        : 0;

    if ($administradoresActivos <= 1) {
        header("Location: ../Crude/crudeusuarios.php?msg=protegido");
        exit();
    }
}

$update = $conn->prepare(
    "UPDATE usuarios SET status_user = 'Baja' WHERE id_user = ?"
);
$update->bind_param("i", $idUsuario);

if ($update->execute()) {
    $update->close();
    header("Location: ../Crude/crudeusuarios.php?msg=baja");
    exit();
}

$update->close();
header("Location: ../Crude/crudeusuarios.php?msg=error");
exit();