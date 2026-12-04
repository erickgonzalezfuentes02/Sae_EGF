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

$sql = "SELECT u.id_user, u.nombre_user, u.status_user, p.descripcion_puesto
        FROM usuarios u
        INNER JOIN puesto p ON u.id_puesto = p.id_puesto
        ORDER BY u.id_user";

$resultado = $conn->query($sql);

require_once("../navegacion/header.php");
require_once("../navegacion/navegacion.php");
?>

<div class="container mt-4 mb-5">
    <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center py-3">
            <h4 class="mb-0 fw-bold">Gestión de usuarios del sistema</h4>
            <a href="../Registro/Usuario.php" class="btn btn-sm btn-primary">
                Nuevo usuario
            </a>
        </div>

        <div class="card-body p-4">
            <?php if (($_GET['msg'] ?? '') === 'modificado'): ?>
                <div class="alert alert-success">Usuario modificado correctamente.</div>
            <?php elseif (($_GET['msg'] ?? '') === 'baja'): ?>
                <div class="alert alert-success">La cuenta fue dada de baja.</div>
            <?php elseif (($_GET['msg'] ?? '') === 'protegido'): ?>
                <div class="alert alert-warning">No puedes dar de baja tu propia cuenta ni al último administrador activo.</div>
            <?php elseif (($_GET['msg'] ?? '') === 'error'): ?>
                <div class="alert alert-danger">No se pudo completar la acción.</div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>ID usuario</th>
                            <th>Nombre de usuario</th>
                            <th>Puesto / Rol</th>
                            <th>Estado</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($resultado && $resultado->num_rows > 0): ?>
                            <?php while ($fila = $resultado->fetch_assoc()): ?>
                                <?php
                                $id = (int)$fila['id_user'];
                                $esMiCuenta = $id === (int)$_SESSION['id_user'];
                                $estaActivo = $fila['status_user'] === 'Alta';
                                ?>
                                <tr>
                                    <td><?= $id ?></td>
                                    <td><?= htmlspecialchars($fila['nombre_user'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td>
                                        <span class="badge bg-secondary">
                                            <?= htmlspecialchars($fila['descripcion_puesto'], ENT_QUOTES, 'UTF-8') ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge <?= $estaActivo ? 'bg-success' : 'bg-danger' ?>">
                                            <?= htmlspecialchars($fila['status_user'], ENT_QUOTES, 'UTF-8') ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <a
                                            href="../modificaciones/Modif_usuario.php?id=<?= $id ?>"
                                            class="btn btn-sm btn-warning text-white"
                                            title="Modificar usuario"
                                        >
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <?php if ($estaActivo && !$esMiCuenta): ?>
                                            <form
                                                action="../Baja/Baja_usuario.php"
                                                method="POST"
                                                class="d-inline"
                                                onsubmit="return confirm('¿Dar de baja esta cuenta? El registro se conservará, pero ya no podrá iniciar sesión.');"
                                            >
                                                <input type="hidden" name="id_user" value="<?= $id ?>">
                                                <button
                                                    type="submit"
                                                    class="btn btn-sm btn-danger"
                                                    title="Dar de baja usuario"
                                                >
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        <?php elseif ($esMiCuenta): ?>
                                            <button
                                                type="button"
                                                class="btn btn-sm btn-danger"
                                                disabled
                                                title="No puedes dar de baja tu propia cuenta"
                                            >
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        <?php else: ?>
                                            <button
                                                type="button"
                                                class="btn btn-sm btn-danger"
                                                disabled
                                                title="La cuenta ya está dada de baja"
                                            >
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted">
                                    No hay usuarios registrados.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once("../navegacion/footer.php"); ?>