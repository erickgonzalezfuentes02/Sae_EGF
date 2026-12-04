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

$idAlumno = (int)($_GET['idalumn'] ?? $_GET['id'] ?? $_POST['id_alumno'] ?? 0);
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idAlumno = (int)($_POST['id_alumno'] ?? 0);

    $matricula = trim($_POST['matricula'] ?? '');
    $nombre = trim($_POST['nombre_alum'] ?? '');
    $paterno = trim($_POST['A_paterno_alum'] ?? '');
    $materno = trim($_POST['A_materno_alum'] ?? '');
    $domicilio = trim($_POST['domicilio'] ?? '');
    $correo = trim($_POST['mail_alum'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');

    if ($idAlumno <= 0) {
        $error = 'El identificador del alumno no es válido.';
    } else {
        $stmt = $conn->prepare(
            "UPDATE alumnos
             SET matricula = ?, nombre_alum = ?, A_paterno_alum = ?,
                 A_materno_alum = ?, domicilio = ?, mail_alum = ?, telefono = ?
             WHERE id_alumno = ?"
        );

        if (!$stmt) {
            $error = 'No se pudo preparar la modificación: ' . $conn->error;
        } else {
            $stmt->bind_param(
                "sssssssi",
                $matricula,
                $nombre,
                $paterno,
                $materno,
                $domicilio,
                $correo,
                $telefono,
                $idAlumno
            );

            if ($stmt->execute()) {
                $stmt->close();
                header("Location: ../Crude/crudealumnos.php?msg=modificado");
                exit();
            } else {
                $error = 'No se pudo modificar el alumno: ' . $stmt->error;
                $stmt->close();
            }
        }
    }
}

$alumno = null;

if ($idAlumno > 0) {
    $stmt = $conn->prepare(
        "SELECT id_alumno, matricula, nombre_alum, A_paterno_alum,
                A_materno_alum, domicilio, mail_alum, telefono
         FROM alumnos
         WHERE id_alumno = ?"
    );

    if ($stmt) {
        $stmt->bind_param("i", $idAlumno);
        $stmt->execute();
        $alumno = $stmt->get_result()->fetch_assoc();
        $stmt->close();
    }
}

require_once("../navegacion/header.php");
require_once("../navegacion/navegacion.php");
?>

<div class="container my-5" style="max-width: 650px;">
    <h3 class="text-center mb-4 text-secondary">Modificar alumno</h3>

    <?php if ($error !== ''): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <?php if ($alumno): ?>
        <form method="POST" class="card card-body shadow-sm">
            <input type="hidden" name="id_alumno"
                   value="<?= (int)$alumno['id_alumno'] ?>">

            <div class="mb-3">
                <label class="form-label">ID</label>
                <input type="text" class="form-control"
                       value="<?= (int)$alumno['id_alumno'] ?>" disabled>
            </div>

            <div class="mb-3">
                <label class="form-label">Matrícula</label>
                <input type="text" class="form-control" name="matricula"
                       value="<?= htmlspecialchars($alumno['matricula'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Nombre</label>
                <input type="text" class="form-control" name="nombre_alum"
                       value="<?= htmlspecialchars($alumno['nombre_alum'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Apellido paterno</label>
                <input type="text" class="form-control" name="A_paterno_alum"
                       value="<?= htmlspecialchars($alumno['A_paterno_alum'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Apellido materno</label>
                <input type="text" class="form-control" name="A_materno_alum"
                       value="<?= htmlspecialchars($alumno['A_materno_alum'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Domicilio</label>
                <input type="text" class="form-control" name="domicilio"
                       value="<?= htmlspecialchars($alumno['domicilio'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Correo electrónico</label>
                <input type="email" class="form-control" name="mail_alum"
                       value="<?= htmlspecialchars($alumno['mail_alum'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Teléfono</label>
                <input type="text" class="form-control" name="telefono"
                       value="<?= htmlspecialchars($alumno['telefono'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                       required>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100">
                    Guardar cambios
                </button>
                <a href="../Crude/crudealumnos.php" class="btn btn-secondary">
                    Regresar
                </a>
            </div>
        </form>
    <?php else: ?>
        <div class="alert alert-warning text-center">
            No se encontró el alumno solicitado.
        </div>
        <div class="text-center">
            <a href="../Crude/crudealumnos.php" class="btn btn-secondary">
                Regresar al catálogo
            </a>
        </div>
    <?php endif; ?>
</div>

<?php require_once("../navegacion/footer.php"); ?>