<!DOCTYPE html>
<html lang="es">
<head>
    <meta name="description" content="Vali is a responsive and free admin theme built with Bootstrap 5.">
    <title>CitlaliNet - Admin</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet" href="<?= base_url('public/css/main.css'); ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>

<body class="app sidebar-mini">

    <header class="app-header d-flex justify-content-between align-items-center px-4">
        <a class="app-header__logo" href="#">CitlaliNet</a>

        <a href="<?= url_to('logout') ?>" class="btn btn-danger btn-sm">
            <i class="bi bi-box-arrow-right"></i> Cerrar sesión
        </a>
    </header>

    <aside class="app-sidebar">
        <div class="app-sidebar__user">
            <div>
                <p class="app-sidebar__user-name">
                    <i class="bi bi-person-circle"></i> 
                    <?= session()->get('role') ?>
                </p>
            </div>
        </div>
    </aside>

    <main class="app-content">

        <div class="app-title">
            <div>
                <h1><i class="bi bi-speedometer2"></i> Dashboard</h1>
                <p>Bienvenido, <?= session()->get('nombre_profesor') ?? 'Usuario' ?></p>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-12">
                <div class="tile">

                    <?php if (session()->get('role') === 'profesor'): ?>

                        <h3 class="tile-title">Panel de Control: Profesor</h3>
                        <div class="table-responsive">
                            <table class="table table-hover table-bordered">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Matrícula</th>
                                        <th>Nombre Completo</th>
                                        <th>Teléfono</th>
                                        <th style="width: 300px;">Enviar Mensaje a Telegram</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($alumnos)): ?>
                                        <?php foreach ($alumnos as $a): ?>
                                            <tr>
                                                <td><span class="badge bg-secondary"><?= $a['matricula'] ?></span></td>
                                                <td><?= $a['name'] ?> <?= $a['firstname'] ?> <?= $a['lastname'] ?></td>
                                                <td><?= $a['phone'] ?></td>
                                                <td>
                                                    <form method="post" action="<?= url_to('enviarMensaje') ?>">
                                                        <?= csrf_field() ?>
                                                        
                                                        <input type="hidden" name="matricula" value="<?= $a['matricula'] ?>">
                                                        <input type="hidden" name="materia" value="Programación Web II"> <div class="input-group">
                                                            <input type="text" name="mensaje" class="form-control form-control-sm" placeholder="Escribe el aviso..." required>
                                                            <button type="submit" class="btn btn-success btn-sm">
                                                                <i class="bi bi-telegram"></i> Enviar
                                                            </button>
                                                        </div>
                                                    </form>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="4" class="text-center">No hay alumnos registrados en este grupo.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>

                    <?php elseif (session()->get('role') === 'alumno'): ?>

                        <h3 class="tile-title">Panel de Control: Alumno</h3>
                        <p class="text-muted">Aquí puedes ver tu información personal registrada.</p>

                        <?php if (!empty($usuario)): ?>
                            <div class="col-md-6">
                                <ul class="list-group">
                                    <li class="list-group-item"><b>Matrícula:</b> <?= $usuario['matricula'] ?></li>
                                    <li class="list-group-item"><b>Nombre:</b> <?= $usuario['name'] ?></li>
                                    <li class="list-group-item"><b>Apellidos:</b> <?= $usuario['firstname'] ?> <?= $usuario['lastname'] ?></li>
                                    <li class="list-group-item"><b>Teléfono:</b> <?= $usuario['phone'] ?></li>
                                </ul>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-warning">No se pudo cargar tu perfil.</div>
                        <?php endif; ?>

                    <?php endif; ?>

                </div>
            </div>
        </div>

        <?php if (session()->get('role') === 'admin'): ?>
        <div class="row">
            <div class="col-md-6">
                <div class="tile">
                    <h4 class="tile-title">Gestión de Niveles</h4>
                    <div class="mb-3">
                        <label class="form-label">Nuevo Nivel</label>
                        <input type="text" name="level" class="form-control" placeholder="Ej: Ingeniería">
                    </div>
                    <button class="btn btn-primary btn-sm">Guardar Nivel</button>
                </div>
            </div>
        </div>
        <?php endif; ?>

    </main>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>