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

$idGrupo = (int)($_GET['idgrupo'] ?? $_GET['id'] ?? $_POST['id_grupo'] ?? 0);
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idGrupo = (int)($_POST['id_grupo'] ?? 0);
    $descripcion = trim($_POST['descripcion_grupo'] ?? '');

    if ($idGrupo <= 0 || $descripcion === '') {
        $error = 'Verifica el identificador y la descripción del grupo.';
    } else {
        $stmt = $conn->prepare(
            "UPDATE grupo SET descripcion_grupo = ? WHERE id_grupo = ?"
        );

        if (!$stmt) {
            $error = 'No se pudo preparar la modificación: ' . $conn->error;
        } else {
            $stmt->bind_param("si", $descripcion, $idGrupo);

            if ($stmt->execute()) {
                $stmt->close();
                header("Location: ../Crude/crudegrupos.php?msg=modificado");
                exit();
            } else {
                $error = 'No se pudo modificar el grupo: ' . $stmt->error;
                $stmt->close();
            }
        }
    }
}

$grupo = null;

if ($idGrupo > 0) {
    $stmt = $conn->prepare(
        "SELECT id_grupo, descripcion_grupo
         FROM grupo
         WHERE id_grupo = ?"
    );

    if ($stmt) {
        $stmt->bind_param("i", $idGrupo);
        $stmt->execute();
        $grupo = $stmt->get_result()->fetch_assoc();
        $stmt->close();
    }
}

require_once("../navegacion/header.php");
require_once("../navegacion/navegacion.php");
?>

<div class="container my-5" style="max-width: 650px;">
    <h3 class="text-center mb-4 text-secondary">Modificar grupo</h3>

    <?php if ($error !== ''): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <?php if ($grupo): ?>
        <form method="POST" class="card card-body shadow-sm">
            <input type="hidden" name="id_grupo"
                   value="<?= (int)$grupo['id_grupo'] ?>">

            <div class="mb-3">
                <label class="form-label">ID grupo</label>
                <input type="text" class="form-control"
                       value="<?= (int)$grupo['id_grupo'] ?>" disabled>
            </div>

            <div class="mb-3">
                <label class="form-label">Descripción / nombre del grupo</label>
                <input type="text" class="form-control" name="descripcion_grupo"
                       maxlength="15"
                       value="<?= htmlspecialchars($grupo['descripcion_grupo'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                       required>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100">
                    Guardar cambios
                </button>
                <a href="../Crude/crudegrupos.php" class="btn btn-secondary">
                    Regresar
                </a>
            </div>
        </form>
    <?php else: ?>
        <div class="alert alert-warning text-center">
            No se encontró el grupo solicitado.
        </div>
        <div class="text-center">
            <a href="../Crude/crudegrupos.php" class="btn btn-secondary">
                Regresar al catálogo
            </a>
        </div>
    <?php endif; ?>
</div>

<?php require_once("../navegacion/footer.php"); ?>