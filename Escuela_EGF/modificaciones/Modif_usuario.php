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
    exit('Solo el administrador puede modificar usuarios.');
}

require_once("../conexion.php");

$idUsuario = (int)($_GET['id'] ?? $_POST['id_user'] ?? 0);
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idUsuario = (int)($_POST['id_user'] ?? 0);
    $nombre = trim($_POST['nombre_user'] ?? '');
    $password = $_POST['pw_user'] ?? '';
    $status = $_POST['status_user'] ?? '';

    if ($idUsuario <= 0 || $nombre === '' || !in_array($status, ['Alta', 'Baja'], true)) {
        $error = 'Verifica los datos ingresados.';
    } elseif ($idUsuario === (int)$_SESSION['id_user'] && $status !== 'Alta') {
        $error = 'No puedes dar de baja tu propia cuenta.';
    } else {
        $check = $conn->prepare(
            "SELECT id_user FROM usuarios
             WHERE nombre_user = ? AND id_user <> ?
             LIMIT 1"
        );
        $check->bind_param("si", $nombre, $idUsuario);
        $check->execute();
        $usuarioDuplicado = $check->get_result()->fetch_assoc();
        $check->close();

        if ($usuarioDuplicado) {
            $error = 'Ese nombre de usuario ya está registrado.';
        } else {
            if ($password !== '') {
                $hash = sha1($password);
                $stmt = $conn->prepare(
                    "UPDATE usuarios
                     SET nombre_user = ?, pw_user = ?, status_user = ?
                     WHERE id_user = ?"
                );
                $stmt->bind_param("sssi", $nombre, $hash, $status, $idUsuario);
            } else {
                $stmt = $conn->prepare(
                    "UPDATE usuarios
                     SET nombre_user = ?, status_user = ?
                     WHERE id_user = ?"
                );
                $stmt->bind_param("ssi", $nombre, $status, $idUsuario);
            }

            if ($stmt && $stmt->execute()) {
                $stmt->close();
                header("Location: ../Crude/crudeusuarios.php?msg=modificado");
                exit();
            }

            $error = 'No se pudo actualizar el usuario.';
            if ($stmt) {
                $error .= ' ' . $stmt->error;
                $stmt->close();
            }
        }
    }
}

$usuario = null;

if ($idUsuario > 0) {
    $stmt = $conn->prepare(
        "SELECT u.id_user, u.nombre_user, u.status_user, p.descripcion_puesto
         FROM usuarios u
         INNER JOIN puesto p ON p.id_puesto = u.id_puesto
         WHERE u.id_user = ?"
    );

    if ($stmt) {
        $stmt->bind_param("i", $idUsuario);
        $stmt->execute();
        $usuario = $stmt->get_result()->fetch_assoc();
        $stmt->close();
    }
}

require_once("../navegacion/header.php");
require_once("../navegacion/navegacion.php");
?>

<div class="container my-5" style="max-width: 650px;">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">Modificar usuario</h3>
        </div>

        <div class="card-body">
            <?php if ($error !== ''): ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <?php if ($usuario): ?>
                <form method="POST">
                    <input type="hidden" name="id_user" value="<?= (int)$usuario['id_user'] ?>">

                    <div class="mb-3">
                        <label class="form-label">ID usuario</label>
                        <input
                            type="text"
                            class="form-control"
                            value="<?= (int)$usuario['id_user'] ?>"
                            disabled
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Puesto / Rol</label>
                        <input
                            type="text"
                            class="form-control"
                            value="<?= htmlspecialchars($usuario['descripcion_puesto'], ENT_QUOTES, 'UTF-8') ?>"
                            disabled
                        >
                        <div class="form-text">
                            El rol se conserva para no romper la vinculación con el perfil de alumno o docente.
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nombre de usuario</label>
                        <input
                            type="text"
                            name="nombre_user"
                            class="form-control"
                            value="<?= htmlspecialchars($usuario['nombre_user'], ENT_QUOTES, 'UTF-8') ?>"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nueva contraseña (opcional)</label>
                        <input
                            type="password"
                            name="pw_user"
                            class="form-control"
                            autocomplete="new-password"
                        >
                        <div class="form-text">
                            Déjala vacía para conservar la contraseña actual.
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Estado de la cuenta</label>
                        <select name="status_user" class="form-select" required>
                            <option value="Alta" <?= $usuario['status_user'] === 'Alta' ? 'selected' : '' ?>>
                                Alta
                            </option>
                            <option value="Baja" <?= $usuario['status_user'] === 'Baja' ? 'selected' : '' ?>>
                                Baja
                            </option>
                        </select>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            Guardar cambios
                        </button>
                        <a href="../Crude/crudeusuarios.php" class="btn btn-secondary">
                            Regresar
                        </a>
                    </div>
                </form>
            <?php else: ?>
                <div class="alert alert-warning">No se encontró el usuario solicitado.</div>
                <a href="../Crude/crudeusuarios.php" class="btn btn-secondary">
                    Regresar al catálogo
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once("../navegacion/footer.php"); ?>