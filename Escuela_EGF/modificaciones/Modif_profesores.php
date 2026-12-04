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
    exit('Solo el administrador puede acceder a esta sección.');
}

require_once("../conexion.php");

$idProfesor = (int)($_GET['idprofesor'] ?? $_GET['id'] ?? $_POST['id_profesor'] ?? 0);
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idProfesor = (int)($_POST['id_profesor'] ?? 0);

    $nombre = trim($_POST['nombre_profesor'] ?? '');
    $paterno = trim($_POST['A_paterno_profesor'] ?? '');
    $materno = trim($_POST['A_materno_profesor'] ?? '');

    if ($idProfesor <= 0) {
        $error = 'El identificador del profesor no es válido.';
    } else {
        $stmt = $conn->prepare(
            "UPDATE profesor
             SET nombre_profesor = ?, A_paterno_profesor = ?, A_materno_profesor = ?
             WHERE id_profesor = ?"
        );

        if (!$stmt) {
            $error = 'No se pudo preparar la modificación: ' . $conn->error;
        } else {
            $stmt->bind_param("sssi", $nombre, $paterno, $materno, $idProfesor);

            if ($stmt->execute()) {
                $stmt->close();
                header("Location: ../Crude/crudeprofesores.php?msg=modificado");
                exit();
            } else {
                $error = 'No se pudo modificar el profesor: ' . $stmt->error;
                $stmt->close();
            }
        }
    }
}

$profesor = null;

if ($idProfesor > 0) {
    $stmt = $conn->prepare(
        "SELECT id_profesor, nombre_profesor, A_paterno_profesor, A_materno_profesor
         FROM profesor
         WHERE id_profesor = ?"
    );

    if ($stmt) {
        $stmt->bind_param("i", $idProfesor);
        $stmt->execute();
        $profesor = $stmt->get_result()->fetch_assoc();
        $stmt->close();
    }
}

require_once("../navegacion/header.php");
require_once("../navegacion/navegacion.php");
?>

<div class="container my-5" style="max-width: 650px;">
    <h3 class="text-center mb-4 text-secondary">Modificar profesor</h3>

    <?php if ($error !== ''): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <?php if ($profesor): ?>
        <form method="POST" class="card card-body shadow-sm">
            <input type="hidden" name="id_profesor"
                   value="<?= (int)$profesor['id_profesor'] ?>">

            <div class="mb-3">
                <label class="form-label">ID profesor</label>
                <input type="text" class="form-control"
                       value="<?= (int)$profesor['id_profesor'] ?>" disabled>
            </div>

            <div class="mb-3">
                <label class="form-label">Nombre</label>
                <input type="text" class="form-control" name="nombre_profesor"
                       value="<?= htmlspecialchars($profesor['nombre_profesor'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Apellido paterno</label>
                <input type="text" class="form-control" name="A_paterno_profesor"
                       value="<?= htmlspecialchars($profesor['A_paterno_profesor'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Apellido materno</label>
                <input type="text" class="form-control" name="A_materno_profesor"
                       value="<?= htmlspecialchars($profesor['A_materno_profesor'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                       required>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100">
                    Guardar cambios
                </button>
                <a href="../Crude/crudeprofesores.php" class="btn btn-secondary">
                    Regresar
                </a>
            </div>
        </form>
    <?php else: ?>
        <div class="alert alert-warning text-center">
            No se encontró el profesor solicitado.
        </div>
        <div class="text-center">
            <a href="../Crude/crudeprofesores.php" class="btn btn-secondary">
                Regresar al catálogo
            </a>
        </div>
    <?php endif; ?>
</div>

<?php require_once("../navegacion/footer.php"); ?>