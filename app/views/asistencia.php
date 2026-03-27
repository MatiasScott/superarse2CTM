<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="img/logo.jpeg" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Asistencia y Pagos</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/dashboard-style.css">
</head>

<body>

    <nav class="main-nav">
        <div class="nav-container">
            <a href="index.php" class="logo">
                <img src="img/logo.jpeg" alt="Logo Congreso">
            </a>
            <ul class="nav-list">
                <li>
                    <a href="index.php?action=asistencia&tab=pagos" class="nav-link" id="nav-pagos">
                        <i class="fas fa-dollar-sign"></i> Gestión de Pagos
                    </a>
                </li>
                <li>
                    <a href="index.php?action=asistencia&tab=asistencia" class="nav-link" id="nav-asistencia">
                        <i class="fas fa-user-check"></i> Asistencia
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <div class="main-container">
        <h1 class="section-title">Panel de Gestión</h1>

        <div class="tab-container">
            <div id="tab-pagos" class="tab-content <?= ($tab == 'pagos' || !isset($tab)) ? 'active' : '' ?>">
                <h2 class="sub-section-title">Gestión de Pagos</h2>
                <div class="card card-form">
                    <form class="form-search" method="POST" action="index.php?action=asistencia&tab=pagos">
                        <div class="form-group">
                            <label for="cedula_pago">Buscar por Cédula:</label>
                            <div class="input-icon-group">
                                <input type="text" id="cedula_pago" name="cedula_busqueda_pago" placeholder="Ingrese la cédula" value="<?= htmlspecialchars($cedulaBusquedaPago ?? '') ?>" required>
                                <i class="fas fa-search icon-search"></i>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block">Buscar</button>
                    </form>
                </div>

                <?php if (isset($searchResultPago) && is_array($searchResultPago)): ?>
                    <div class="card card-results mt-4">
                        <div class="search-results">
                            <h3 class="result-title">Información del Asistente</h3>
                            <div class="info-group">
                                <p><i class="fas fa-id-card"></i> <strong>Cédula:</strong> <?= htmlspecialchars($searchResultPago['cedula']) ?></p>
                                <p><i class="fas fa-user"></i> <strong>Nombres:</strong> <?= htmlspecialchars($searchResultPago['nombres'] . ' ' . $searchResultPago['apellidos']) ?></p>
                                <p><i class="fas fa-envelope"></i> <strong>Correo:</strong> <?= htmlspecialchars($searchResultPago['correo']) ?></p>
                                <p><i class="fas fa-tag"></i> <strong>Categoría:</strong> <?= htmlspecialchars($searchResultPago['categoria']) ?></p>
                                <p><i class="fas fa-info-circle"></i> <strong>Estado Actual:</strong> <span class="badge badge-<?= ($searchResultPago['estado'] == 'aprobado' ? 'success' : 'warning') ?>"><?= htmlspecialchars(ucfirst($searchResultPago['estado'])) ?></span></p>
                            </div>
                            <?php if ($searchResultPago['estado'] == 'pendiente'): ?>
                                <form action="index.php?action=asistencia&tab=pagos" method="POST" class="form-update">
                                    <input type="hidden" name="cedula" value="<?= htmlspecialchars($searchResultPago['cedula']) ?>">
                                    <input type="hidden" name="action_pago" value="aprobar">
                                    <button type="submit" class="btn btn-success btn-block"><i class="fas fa-check-circle"></i> Aprobar Pago</button>
                                </form>
                            <?php else: ?>
                                <div class="message success-message"><i class="fas fa-check"></i> Este pago ya ha sido aprobado.</div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php elseif (isset($messagePago) && !empty($messagePago)): ?>
                    <div class="message error-message mt-4">
                        <p><?= htmlspecialchars($messagePago) ?></p>
                    </div>
                <?php endif; ?>

                <h3 class="mt-4 table-title">Lista de Inscripciones Pendientes</h3>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Nombres</th>
                                <th>Cédula</th>
                                <th>Documento</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($allInscripciones)): ?>
                                <?php foreach ($allInscripciones as $inscripcion): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($inscripcion['nombres'] . ' ' . $inscripcion['apellidos']) ?></td>
                                        <td><?= htmlspecialchars($inscripcion['cedula']) ?></td>
                                        <td>
                                            <?php if (!empty($inscripcion['archivo_ruta'])): ?>
                                                <a href="<?= htmlspecialchars($inscripcion['archivo_ruta']) ?>" target="_blank" class="btn btn-info btn-sm"><i class="fas fa-file-alt"></i> Ver</a>
                                            <?php else: ?>
                                                <form action="index.php?action=asistencia&tab=pagos" method="POST" enctype="multipart/form-data">
                                                    <input type="hidden" name="cedula" value="<?= htmlspecialchars($inscripcion['cedula']) ?>">
                                                    <input type="hidden" name="action_pago" value="subir_documento">
                                                    <input type="file" name="documento_subido" required>
                                                    <button type="submit" class="btn btn-primary btn-sm mt-2"><i class="fas fa-upload"></i> Actualizar</button>
                                                </form>
                                            <?php endif; ?>
                                        </td>
                                        <td><span class="badge badge-<?= ($inscripcion['estado'] == 'aprobado' ? 'success' : 'warning') ?>"><?= htmlspecialchars(ucfirst($inscripcion['estado'])) ?></span></td>
                                        <td>
                                            <?php if ($inscripcion['estado'] == 'pendiente'): ?>
                                                <form action="index.php?action=asistencia&tab=pagos" method="POST" class="form-inline">
                                                    <input type="hidden" name="cedula" value="<?= htmlspecialchars($inscripcion['cedula']) ?>">
                                                    <input type="hidden" name="action_pago" value="aprobar">
                                                    <button type="submit" class="btn btn-success btn-sm"><i class="fas fa-check-circle"></i> Aprobar</button>
                                                </form>
                                            <?php else: ?>
                                                <span class="message success-message">Aprobado</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5">No hay inscripciones registradas.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div id="tab-asistencia" class="tab-content <?= ($tab == 'asistencia') ? 'active' : '' ?>">
                <h2 class="sub-section-title">Toma de Asistencia</h2>
                <div class="card card-form">
                    <form class="form-search" method="POST" action="index.php?action=asistencia&tab=asistencia">
                        <div class="form-group">
                            <label for="cedula_asistencia">Buscar por Cédula:</label>
                            <div class="input-icon-group">
                                <input type="text" id="cedula_asistencia" name="cedula_busqueda_asistencia" placeholder="Ingrese la cédula" value="<?= htmlspecialchars($cedulaBusquedaAsistencia ?? '') ?>" required>
                                <i class="fas fa-search icon-search"></i>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block">Buscar</button>
                    </form>
                    <a href="index.php?action=asistencia&tab=asistencia&export=excel" class="btn btn-export">
                        <i class="fas fa-file-excel"></i> Exportar a Excel
                    </a>
                </div>
                <?php if (isset($searchResultAsistencia) && is_array($searchResultAsistencia)): ?>
                    <div class="card card-results mt-4">
                        <div class="search-results">
                            <h3 class="result-title">Asistencia de:</h3>
                            <div class="info-group">
                                <p><i class="fas fa-user"></i> <strong>Nombres:</strong> <?= htmlspecialchars($searchResultAsistencia['nombres'] . ' ' . $searchResultAsistencia['apellidos']) ?></p>
                                <p><i class="fas fa-id-card"></i> <strong>Cédula:</strong> <?= htmlspecialchars($searchResultAsistencia['cedula']) ?></p>
                                <p><i class="fas fa-dollar-sign"></i> <strong>Estado del Pago:</strong> <span class="badge badge-success"><?= htmlspecialchars(ucfirst($searchResultAsistencia['estado'])) ?></span></p>
                            </div>
                            <form action="index.php?action=asistencia&tab=asistencia" method="POST" class="form-update">
                                <input type="hidden" name="cedula" value="<?= htmlspecialchars($searchResultAsistencia['cedula']) ?>">
                                <div class="form-group">
                                    <label for="tipo_asistencia">Seleccione el registro:</label>
                                    <select id="tipo_asistencia" name="tipo_asistencia" class="form-control" required>
                                        <option value="">Seleccione...</option>
                                        <option value="entrada">Entrada</option>
                                        <option value="salida">Salida</option>
                                    </select>
                                </div>
                                <button type="submit" class="btn btn-success btn-block">Registrar Asistencia</button>
                            </form>
                        </div>
                    </div>
                <?php elseif (isset($messageAsistencia) && !empty($messageAsistencia)): ?>
                    <div class="message <?= strpos($messageAsistencia, 'No se encontró') !== false ? 'error-message' : 'warning-message' ?> mt-4">
                        <p><?= htmlspecialchars($messageAsistencia) ?></p>
                    </div>
                <?php endif; ?>

                <h3 class="mt-4 table-title">Lista de Asistentes con Pago Aprobado</h3>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Nombres</th>
                                <th>Cédula</th>
                                <th>Entrada</th>
                                <th>Salida</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($approvedInscripciones)): ?>
                                <?php foreach ($approvedInscripciones as $inscripcion): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($inscripcion['nombres'] . ' ' . $inscripcion['apellidos']) ?></td>
                                        <td><?= htmlspecialchars($inscripcion['cedula']) ?></td>
                                        <td>
                                            <?php if (empty($inscripcion['hora_entrada'])): ?>
                                                <form action="index.php?action=asistencia&tab=asistencia" method="POST" class="form-inline">
                                                    <input type="hidden" name="cedula" value="<?= htmlspecialchars($inscripcion['cedula']) ?>">
                                                    <input type="hidden" name="tipo_asistencia" value="entrada">
                                                    <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-sign-in-alt"></i> Registrar Entrada</button>
                                                </form>
                                            <?php else: ?>
                                                <span class="text-success"><?= htmlspecialchars($inscripcion['hora_entrada']) ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if (!empty($inscripcion['hora_entrada']) && empty($inscripcion['hora_salida'])): ?>
                                                <form action="index.php?action=asistencia&tab=asistencia" method="POST" class="form-inline">
                                                    <input type="hidden" name="cedula" value="<?= htmlspecialchars($inscripcion['cedula']) ?>">
                                                    <input type="hidden" name="tipo_asistencia" value="salida">
                                                    <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-sign-out-alt"></i> Registrar Salida</button>
                                                </form>
                                            <?php elseif (!empty($inscripcion['hora_salida'])): ?>
                                                <span class="text-danger"><?= htmlspecialchars($inscripcion['hora_salida']) ?></span>
                                            <?php else: ?>
                                                Pendiente
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4">No hay asistentes con pago aprobado.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const navLinks = document.querySelectorAll('.nav-link');
            const contents = document.querySelectorAll('.tab-content');

            function setActiveTab() {
                const urlParams = new URLSearchParams(window.location.search);
                const tabParam = urlParams.get('tab') || 'pagos';

                // Oculta todos los contenidos
                contents.forEach(c => c.classList.remove('active'));

                // Muestra el contenido de la pestaña actual
                const activeContent = document.getElementById(`tab-${tabParam}`);
                if (activeContent) {
                    activeContent.classList.add('active');
                }

                // Activa el enlace de la pestaña actual
                navLinks.forEach(link => {
                    if (link.id === `nav-${tabParam}`) {
                        link.classList.add('active');
                    } else {
                        link.classList.remove('active');
                    }
                });
            }

            // Manejador de clic para los enlaces de navegación
            navLinks.forEach(link => {
                link.addEventListener('click', function(event) {
                    event.preventDefault();
                    history.pushState(null, '', this.href);
                    setActiveTab();
                });
            });

            // Llamar al método al cargar la página para establecer la pestaña inicial
            setActiveTab();
        });
    </script>
</body>

</html>