<!DOCTYPE html>
<html lang="en">
  <head>
    <meta name="description" content="Vali is a responsive and free admin theme built with Bootstrap 5, SASS and PUG.js. It's fully customizable and modular.">
    <!-- Twitter meta-->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:site" content="@pratikborsadiya">
    <meta property="twitter:creator" content="@pratikborsadiya">
    <!-- Open Graph Meta-->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Vali Admin">
    <meta property="og:title" content="Vali - Free Bootstrap 5 admin theme">
    <meta property="og:url" content="http://pratikborsadiya.in/blog/vali-admin">
    <meta property="og:image" content="http://pratikborsadiya.in/blog/vali-admin/hero-social.png">
    <meta property="og:description" content="Vali is a responsive and free admin theme built with Bootstrap 5, SASS and PUG.js. It's fully customizable and modular.">
    <title>Data Table - Vali Admin</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Main CSS-->
    <link rel="stylesheet" type="text/css" href="<?= base_url('public/css/main.css') ?>">
    <!-- Font-icon css-->
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  </head>
  <body class="app sidebar-mini">
    <!-- Navbar-->
    <header class="app-header"><a class="app-header__logo" href="index.html">Vali</a>

      <!-- Sidebar toggle button--><a class="app-sidebar__toggle" href="#" data-toggle="sidebar" aria-label="Hide Sidebar"></a>
      <!-- Navbar Right Menu-->
      <ul class="app-nav">

        <!-- User Menu-->
        <li class="dropdown"><a class="app-nav__item" href="#" data-bs-toggle="dropdown" aria-label="Open Profile Menu"><i class="bi bi-person fs-4"></i></a>
          <ul class="dropdown-menu settings-menu dropdown-menu-right">
            <li><a class="dropdown-item" href="page-user.html"><i class="bi bi-gear me-2 fs-5"></i> Settings</a></li>
            <li><a class="dropdown-item" href="page-user.html"><i class="bi bi-person me-2 fs-5"></i> Profile</a></li>
            <li><a class="dropdown-item" href="page-login.html"><i class="bi bi-box-arrow-right me-2 fs-5"></i> Logout</a></li>
          </ul>
        </li>
      </ul>
    </header>
    <!-- Sidebar menu-->
    <div class="app-sidebar__overlay" data-toggle="sidebar"></div>
    <aside class="app-sidebar">
      
      <ul class="app-menu">
        <li><a class="app-menu__item" href="<?= base_url(route_to('admin_index')) ?>"><i class="app-menu__icon bi bi-speedometer"></i><span class="app-menu__label">Home</span></a></li>
        <li><a class="app-menu__item" href="<?= base_url(route_to('user')) ?>"><i class="app-menu__icon bi bi-laptop"></i><span class="app-menu__label">Tabla users</span></a></li>
        <li class="treeview"><a class="app-menu__item" href="#" data-toggle="treeview"><i class="app-menu__icon bi bi-ui-checks"></i><span class="app-menu__label">Tabla persons</span></a></li>
        
        <li><a class="app-menu__item" href="docs.html"><i class="app-menu__icon bi bi-code-square"></i><span class="app-menu__label">Contact</span></a></li>
      </ul>
    </aside>
    <main class="app-content">
      <div class="app-title">
        <div>
          <h1><i class="bi bi-table"></i> Tabla Usuarios</h1>
          <p>Table to display analytical data effectively</p>
        </div>
        <ul class="app-breadcrumb breadcrumb side">
          <li class="breadcrumb-item"><i class="bi bi-house-door fs-6"></i></li>
          <li class="breadcrumb-item">Tables</li>
          <li class="breadcrumb-item active"><a href="#">Data Table</a></li>
        </ul>
      </div>
      <div class="row">
        <div class="col-md-12">
          <div class="tile">
            <div class="tile-body">
              <div class="table-responsive">
                <table class="table table-hover table-bordered" id="sampleTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Teléfono</th>
                            <th>Nivel</th>
                            <th>Estado</th>
                            <th>Creado</th>
                            <th>Actualizado</th>
                        </tr>
                    </thead>
                  <tbody>
                    <?php if(!empty($users)) : ?>
                        <?php foreach($users as $user) : ?>
                            <tr>
                                <td><?= esc($user['pk_user']) ?></td>
                                <td><?= esc($user['fk_phone']) ?></td>
                                <td><?= esc($user['level'] ?? $user['fk_level']) ?></td>
                                <td><?= $user['locked'] == 0 ? 'Activo' : 'Bloqueado' ?></td>
                                <td><?= esc($user['create_at']) ?></td>
                                <td><?= esc($user['update_at']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="row mt-4">
        <div class="col-md-12">
            <div class="tile">
            <h4 class="tile-title"><i class="bi bi-person-plus"></i> Gestión de Usuarios</h4>

            <div class="row">

                <!-- CREAR USUARIO -->
                <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-success text-white">
                    Crear Usuario
                    </div>
                    <div class="card-body">
                    <form id="formCreateUser">
                        <div class="mb-3">
                        <label class="form-label">Teléfono</label>                        
                        <input type="text" name="fk_phone" class="form-control" placeholder="Ej. 7121234567">
                        </div>

                        <div class="mb-3">
                        <label class="form-label">Nivel</label>
                        <select name="fk_level" class="form-select">
                        <option value="1">Administrador</option>
                        <option value="2">Manager</option>
                        <option value="3">User</option>
                        <option value="4">Guest</option>
                        <option value="5">Analista</option>
                        <option value="6">desarrollador</option>
                    </select>
                        </div>

                        <div class="mb-3">
                        <label class="form-label">Password</label>                        
                        <input type="password" name="password" class="form-control" placeholder="********">
                        </div>

                        <button type="submit" class="btn btn-success w-100">
                        <i class="bi bi-check-circle"></i> Crear
                        </button>
                        
                    </form>
                    </div>
                </div>
                </div>

                <!-- ACTUALIZAR USUARIO -->
                <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-warning text-dark">
                    Actualizar Usuario
                    </div>
                    <div class="card-body">
                    <form id="formUpdateUser">
                        <div class="mb-3">
                        <label class="form-label">ID Usuario</label>
                        <input type="text" name="pk_user" class="form-control" placeholder="ID">
                        </div>

                        <div class="mb-3">
                        <label class="form-label">Nuevo Nivel</label>
                        <select name="fk_level" class="form-select">
                            <option value="1">Administrador</option>
                            <option value="2">Manager</option>
                            <option value="3">User</option>
                            <option value="4">Guest</option>
                            <option value="5">Analista</option>
                            <option value="6">desarrollador</option>
                        </select>
                        </div>

                        <button type="submit" class="btn btn-warning w-100">
                        <i class="bi bi-pencil-square"></i> Actualizar
                        </button>
                        
                    </form>
                    </div>
                </div>
                </div>

                <!-- ELIMINAR USUARIO -->
                <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-danger text-white">
                    Eliminar Usuario
                    </div>
                    <div class="card-body">
                    <form id="formDeleteUser">
                        <div class="mb-3">
                        <label class="form-label">ID Usuario</label>
                        <input type="text" name="pk_user" class="form-control" placeholder="ID">
                        </div>

                        <div class="alert alert-warning small">
                        Esta acción no se puede deshacer.
                        </div>

                        <button type="submit" class="btn btn-danger w-100">
                        <i class="bi bi-trash"></i> Eliminar
                        </button>
                        
                    </form>
                    </div>
                </div>
                </div>

            </div>
            </div>
        </div>
        </div>
    </main>
    <!-- Essential javascripts for application to work-->
    <script src="<?= base_url('public/js/jquery-3.7.0.min.js') ?>"></script>
    <script src="<?= base_url('public/js/bootstrap.min.js') ?>"></script>
    <script src="<?= base_url('public/js/main.js') ?>"></script>
    <!-- Page specific javascripts-->
    <link rel="stylesheet" href="https://cdn.datatables.net/v/bs5/dt-1.13.4/datatables.min.css">
    <!-- Data table plugin-->

    
    <script type="text/javascript" src="<?= base_url('public/js/plugins/jquery.dataTables.min.js') ?>"></script>
    <script type="text/javascript" src="<?= base_url('public/js/plugins/dataTables.bootstrap.min.js') ?>"></script>

    <script type="text/javascript">$('#sampleTable').DataTable();</script>
    <!-- Google analytics script-->
    <script type="text/javascript">
      if(document.location.hostname == 'pratikborsadiya.in') {
      	(function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
      	(i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
      	m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
      	})(window,document,'script','//www.google-analytics.com/analytics.js','ga');
      	ga('create', 'UA-72504830-1', 'auto');
      	ga('send', 'pageview');
      }
    </script>

    <script>

$(document).ready(function(){

    // =========================
    // CREAR
    // =========================
    $('#formCreateUser').submit(function(e){
        e.preventDefault();

        $.ajax({
            url: "<?= base_url('api/userCreate') ?>",
            type: "POST",
            data: $(this).serialize(),
            dataType: "json",
            success: function(response){
                alert(response.message);
                if(response.status == 200){
                    location.reload();
                }
            },
            error: function(xhr){
                console.log(xhr.responseText);
            }
        });
    });


    // =========================
    // UPDATE
    // =========================
    $('#formUpdateUser').submit(function(e){
    e.preventDefault();

    $.ajax({
        url: "<?= base_url('api/userUpdate') ?>",
        method: "POST",
        data: {
            pk_user: $('input[name="pk_user"]').val(),
            fk_level: $('select[name="fk_level"]').val()
        },
        success: function(response){
            alert(response.message);
            if(response.status == 200){
                location.reload();
            }
        }
    });
});


    // =========================
    // DELETE
    // =========================
    $('#formDeleteUser').submit(function(e){
        e.preventDefault();

        if(confirm("¿Seguro que deseas eliminar este usuario?")){

            $.ajax({
                url: "<?= base_url('api/userDelete') ?>",
                type: "POST",
                data: $(this).serialize(),
                dataType: "json",
                success: function(response){
                    alert(response.message);
                    if(response.status == 200){
                        location.reload();
                    }
                },
                error: function(xhr){
                    console.log(xhr.responseText);
                }
            });

        }
    });

});

</script>
  </body>
</html>