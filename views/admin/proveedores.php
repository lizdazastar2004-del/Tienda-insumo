<?php
session_start();

if (!isset($_SESSION['usuario']) || ($_SESSION['usuario']['id_rol'] != 1 && $_SESSION['usuario']['id_rol'] != '1')) {
    header('Location: ../../views/auth/login.php');
    exit;
}

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/proveedor.php';


$proveedorModel = new Proveedor();
$proveedores = $proveedorModel->obtenerTodos();
$estados = $proveedorModel->obtenerEstados();



$titulo = 'Proveedores';
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/sidebaradmin.php';
?>

<div class="container-fluid py-2">
    <div class="row g-4">
        <!-- Main Card: Lista de Proveedores -->
        <div class="col-12">
            <div class="card border-0 rounded-4 shadow-sm p-4 bg-white">
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 mb-4">
                    <div>
                        <h2 class="h3 fw-bold text-dark mb-1" style="font-family: var(--font-heading);">
                            <span class="text-success">Gestión</span> de Proveedores
                        </h2>
                        <p class="text-muted small mb-0">Administra las cuentas de Proveedores y sus privilegios de acceso al sistema.</p>
                    </div>
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCrear">
                        Agregar Proveedor
                    </button>
                </div>

                <?php if (isset($_SESSION['alert'])): ?>
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            Swal.fire({
                                icon: '<?= htmlspecialchars($_SESSION['alert']['icon']) ?>',
                                title: '<?= htmlspecialchars($_SESSION['alert']['title']) ?>',
                                text: '<?= htmlspecialchars($_SESSION['alert']['text']) ?>',
                                confirmButtonColor: '#10b981',
                                background: '#1e293b',
                                color: '#fff'
                            });
                        });
                    </script>
                    <?php unset($_SESSION['alert']); ?>
                <?php endif; ?>

                <!-- Table -->
                <div class="table-responsive mt-2">
                    <table id="proveedoresTable" class="table table-hover align-middle border-0">
                        <thead class="table-light">
                            <tr>
                                <th class="border-0 px-4 py-3 text-muted small fw-bold text-uppercase">Nit</th>
                                <th class="border-0 px-4 py-3 text-muted small fw-bold text-uppercase">Razon Social</th>
                                <th class="border-0 px-4 py-3 text-muted small fw-bold text-uppercase">Direccion</th>
                                <th class="border-0 px-4 py-3 text-muted small fw-bold text-uppercase">Telefono</th>
                                <th class="border-0 px-4 py-3 text-muted small fw-bold text-uppercase text-center">Email</th>
                                <th class="border-0 px-4 py-3 text-muted small fw-bold text-uppercase text-center">Estado</th>
                                <th class="border-0 px-4 py-3 text-muted small fw-bold text-uppercase text-center">Editar</th>
                                <th class="border-0 px-4 py-3 text-muted small fw-bold text-uppercase text-center">Eliminar</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($proveedores as $proveedor): ?>
                            <tr>
                                <td class="px-4 py-3 fw-bold text-secondary">#<?= htmlspecialchars($proveedor['nit']) ?></td>
                                <td class="px-4 py-3">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="rounded-circle bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center fw-bold" style="width: 38px; height: 38px;">
                                            <?= strtoupper(substr($proveedor['razon_social'], 0, 1)) ?>
                                        </div>
                                        <span class="fw-semibold text-dark"><?= htmlspecialchars($proveedor['razon_social']) ?></span>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-muted"><?= htmlspecialchars($proveedor['direccion']) ?></td>
                                <td class="px-4 py-3 text-muted"><?= htmlspecialchars($proveedor['telefono']) ?></td>
                                <td class="px-4 py-3 text-muted text-center"><?= htmlspecialchars($proveedor['email']) ?></td>
                                <td class="px-4 py-3 text-center">
                                    <?php
                                    $rol_badge = 'bg-secondary text-white';
                                    $rol_name = htmlspecialchars($proveedor['estado']);
                                    
                                    if ($proveedor['estado'] == 'Activo') {
                                    $rol_badge = 'bg-success bg-opacity-10 text-success border border-success border-opacity-10';
                                    } else {
                                    $rol_badge = 'bg-danger bg-opacity-10 text-danger border border-danger border-opacity-10';
                                    }
                                    ?>
                                    <span class="badge px-2.5 py-1.5 fw-bold <?= $rol_badge ?>" style="font-size: 0.75rem;"><?= $rol_name ?></span>
                                </td>
                                <td class="px-4 py-3">
                                    <?php if (strtolower($proveedor['estado']) === 'activo' || $proveedor['estado'] == 1 || $proveedor['estado'] == '1'): ?>
                                         <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-10 px-2.5 py-1.5 fw-bold" style="font-size: 0.75rem;">ACTIVO</span>
                                     <?php else: ?>
                                         <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-10 px-2.5 py-1.5 fw-bold" style="font-size: 0.75rem;">INACTIVO</span>
                                     <?php endif; ?>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <button type="button" onclick='openEditModal(<?= htmlspecialchars(json_encode($proveedor), ENT_QUOTES, "UTF-8") ?>)' class="btn btn-outline-success btn-sm rounded-circle d-flex align-items-center justify-content-center border-0 mx-auto" style="width: 35px; height: 35px;" title="Editar">
                                        <i class="fa-solid fa-pen"></i>
                                    </button>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <button type="button" class="btn btn-outline-danger btn-sm rounded-circle d-flex align-items-center justify-content-center border-0 mx-auto deletebtn" data-id="<?= $proveedor['id_proveedor'] ?>" style="width: 35px; height: 35px;" title="Eliminar">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Secondary Card: Reports -->
        <div class="col-12">
            <div class="card border-0 rounded-4 shadow-sm p-4 bg-white">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="h5 fw-bold text-dark mb-0" style="font-family: var(--font-heading);">Últimos Reportes</h3>
                    <button class="btn btn-sm btn-outline-secondary rounded-3">
                        <i class="fa-solid fa-file-invoice me-2"></i>Consultar Reporte
                    </button>
                </div>

                <div class="d-flex flex-column gap-3">
                    <div class="d-flex align-items-center justify-content-between p-3 border rounded-3 bg-light bg-opacity-50">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-3 bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                                <i class="fa-solid fa-file-lines fs-5"></i>
                            </div>
                            <div>
                                <h6 class="text-dark fw-bold mb-0 small">Análisis General de Usuarios</h6>
                                <span class="text-muted" style="font-size: 0.75rem;">Reporte administrativo del sistema</span>
                            </div>
                        </div>
                        <button class="btn btn-sm btn-outline-primary border-0 p-2 rounded-circle hover-zoom" title="Ver">
                            <i class="fa-solid fa-chevron-right"></i>
                        </button>
                    </div>

                    <div class="d-flex align-items-center justify-content-between p-3 border rounded-3 bg-light bg-opacity-50">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-3 bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                                <i class="fa-solid fa-chart-bar fs-5"></i>
                            </div>
                            <div>
                                <h6 class="text-dark fw-bold mb-0 small">Reporte de Rendimiento</h6>
                                <span class="text-muted" style="font-size: 0.75rem;">Resumen académico institucional</span>
                            </div>
                        </div>
                        <button class="btn btn-sm btn-outline-success border-0 p-2 rounded-circle hover-zoom" title="Abrir">
                            <i class="fa-solid fa-chevron-right"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Crear Proveedor -->
<div class="modal fade" id="modalCrear" tabindex="-1" aria-labelledby="modalCrearLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow-lg">
            <div class="modal-header border-bottom border-light p-4">
                <h5 class="modal-title fw-bold text-dark mb-0" id="modalCrearLabel" style="font-family: var(--font-heading);">
                    <i class="fa-solid fa-user-plus text-success me-2"></i>Agregar Proveedor
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="../../controllers/registercontrollerproveedor.php" method="POST" class="needs-validation" novalidate>
                <div class="modal-body p-4 d-flex flex-column gap-3">
                    <div class="row g-3">
                        <div class="col-12 ">
                            <label class="form-label text-secondary small fw-bold">Nit *</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted"><i class="fa-solid fa-user"></i></span>
                                <input type="text" name="nit" required class="form-control" placeholder="Ej: 123456789">
                            </div>
                        </div>
                        <div class="col-12 ">
                            <label class="form-label text-secondary small fw-bold">Razón Social *</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted"><i class="fa-solid fa-user"></i></span>
                                <input type="text" name="razon_social" required class="form-control" placeholder="Ej: Empresa S.A.">
                            </div>
                        </div>
                    </div>
                    <div>
                        <label class="form-label text-secondary small fw-bold">Dirección *</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted"><i class="fa-solid fa-home"></i></span>
                            <input type="text" name="direccion" required class="form-control" placeholder="Ej: Calle 123">
                        </div>
                    </div>
                    <div>
                        <label class="form-label text-secondary small fw-bold">Teléfono *</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted"><i class="fa-solid fa-phone"></i></span>
                            <input type="text" name="telefono" required class="form-control" placeholder="Ej: 123456789">
                        </div>
                    </div>
                    <div>
                        <label class="form-label text-secondary small fw-bold">Email *</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted"><i class="fa-solid fa-envelope"></i></span>
                            <input type="email" name="email" required class="form-control" placeholder="Ej: correo@ejemplo.com">
                        </div>
                    </div>
                    <div>
                        <label class="form-label text-secondary small fw-bold">Estado *</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted"><i class="fa-solid fa-toggle-on"></i></span>
                            <select name="estado" id="estadoSelect" required class="form-select bg-white">
                                <option value="">Seleccione un estado...</option>
                                <?php foreach ($estados as $val => $texto): ?>
                                    <option value="<?= htmlspecialchars($val) ?>"><?= htmlspecialchars($texto) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top border-light p-4">
                    <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-premium btn-premium-primary">Guardar Proveedor</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Editar Proveedor -->
<div class="modal fade" id="modalEditar" tabindex="-1" aria-labelledby="modalEditarLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow-lg">
            <div class="modal-header border-bottom border-light p-4">
                <h5 class="modal-title fw-bold text-dark mb-0" id="modalEditarLabel" style="font-family: var(--font-heading);">
                    <i class="fa-solid fa-user-pen text-success me-2"></i>Editar Proveedor
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="../../controllers/AdminProveedorController.php?accion=editar" method="POST" class="needs-validation" novalidate>
                <div class="modal-body p-4 d-flex flex-column gap-3">
                    <input type="hidden" name="id_proveedor" id="edit_id_proveedor">
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label class="form-label text-secondary small fw-bold">Nit *</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted"><i class="fa-solid fa-user"></i></span>
                                <input type="text" name="nit" id="edit_nit" required class="form-control">
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label text-secondary small fw-bold">Razón Social *</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted"><i class="fa-solid fa-user"></i></span>
                                <input type="text" name="razon_social" id="edit_razon_social" required class="form-control">
                            </div>
                        </div>
                    </div>
                    <div>
                        <label class="form-label text-secondary small fw-bold">Dirección *</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted"><i class="fa-solid fa-home"></i></span>
                            <input type="text" name="direccion" id="edit_direccion" required class="form-control">
                        </div>
                    </div>
                    <div>
                        <label class="form-label text-secondary small fw-bold">Teléfono *</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted"><i class="fa-solid fa-phone"></i></span>
                            <input type="text" name="telefono" id="edit_telefono" required class="form-control">
                        </div>
                    </div>
                    <div>
                        <label class="form-label text-secondary small fw-bold">Email *</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted"><i class="fa-solid fa-envelope"></i></span>
                            <input type="email" name="email" id="edit_email" required class="form-control">
                        </div>
                    </div>
                    <div>
                        <label class="form-label text-secondary small fw-bold">Estado *</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted"><i class="fa-solid fa-toggle-on"></i></span>
                            <select name="estado" id="edit_estado" required class="form-select bg-white">
                                <option value="">Seleccione un estado...</option>
                                <?php foreach ($estados as $val => $texto): ?>
                                    <option value="<?= htmlspecialchars($val) ?>"><?= htmlspecialchars($texto) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top border-light p-4">
                    <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-premium btn-premium-primary">Actualizar Proveedor</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Eliminar Proveedor (Bootstrap modal) -->
<div class="modal fade" id="eliminar" tabindex="-1" aria-labelledby="eliminarLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 400px;">
        <div class="modal-content border-0 rounded-4 shadow">
            <div class="modal-header border-bottom border-light p-4">
                <h5 class="modal-title fw-bold text-dark" id="eliminarLabel">
                    <i class="fa-solid fa-triangle-exclamation text-danger me-2"></i>Confirmar Acción
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 text-center">
                <p class="mb-0">¿Estás seguro de que deseas eliminar este registro? Esta acción no se puede deshacer.</p>
            </div>
            <div class="modal-footer border-top border-light p-4">
                <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Cancelar</button>
                <a href="#" id="btnConfirmarEliminar" class="btn btn-danger px-4 py-2">Eliminar</a>
            </div>
        </div>
    </div>
</div>

<script>
    function openEditModal(proveedor) {
        document.getElementById('edit_id_proveedor').value = proveedor.id_proveedor;
        document.getElementById('edit_nit').value = proveedor.nit;
        document.getElementById('edit_razon_social').value = proveedor.razon_social;
        document.getElementById('edit_direccion').value = proveedor.direccion;
        document.getElementById('edit_telefono').value = proveedor.telefono;
        document.getElementById('edit_email').value = proveedor.email;
        document.getElementById('edit_estado').value = proveedor.estado;

        var editModal = new bootstrap.Modal(document.getElementById('modalEditar'));
        editModal.show();
    }

    // Validación Bootstrap
    (function () {
        'use strict'
        var forms = document.querySelectorAll('.needs-validation')
        Array.prototype.slice.call(forms)
            .forEach(function (form) {
                form.addEventListener('submit', function (event) {
                    if (!form.checkValidity()) {
                        event.preventDefault()
                        event.stopPropagation()
                    }
                    form.classList.add('was-validated')
                }, false)
            })
    })()
</script>

<!-- JQuery & DataTables JS -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">

<script>
    $(document).ready(function() {
        $('#proveedorTable').DataTable({
            language: {
                url: 'https://cdn.datatables.net/plug-ins/1.13.7/i18n/es-ES.json'
            },
            responsive: true,
            pageLength: 10,
            columnDefs: [
                { orderable: false, targets: [5, 6] }
            ]
        });

        // Trigger dynamic delete modal
        $(document).on('click', '.deletebtn', function() {
            var id = $(this).data('id');
            $('#btnConfirmarEliminar').attr('href', '../../controllers/AdminProveedorController.php?accion=eliminar&id=' + id);
            var delModal = new bootstrap.Modal(document.getElementById('eliminar'));
            delModal.show();
        });
    });
</script>

<style>
    /* Styling DataTables to look sleek and match premium design */
    .dataTables_wrapper .dataTables_paginate .paginate_button {
        padding: 0 !important;
        margin: 0 2px !important;
        border: none !important;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
        background: none !important;
        border: none !important;
    }
    .dataTables_wrapper .dataTables_length select,
    .dataTables_wrapper .dataTables_filter input {
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        padding: 6px 12px;
        outline: none;
    }
    .dataTables_wrapper .dataTables_length select:focus,
    .dataTables_wrapper .dataTables_filter input:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px var(--primary-glow);
    }
    .page-item.active .page-link {
        background-color: var(--primary) !important;
        border-color: var(--primary) !important;
        color: #fff !important;
    }
    .page-link {
        color: var(--primary) !important;
        border-radius: 6px;
    }
</style>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>