<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>AdminLTE 3 | Dashboard</title>

        <?php include __DIR__ . '/includes/css-includes.php'; ?>
        <?php include __DIR__ . '/includes/dashboard-css-includes.php'; ?>
    </head>
    <body class="hold-transition sidebar-mini layout-fixed">
        <div class="wrapper">

        <!-- Preloader -->
        <div class="preloader flex-column justify-content-center align-items-center">
            <img class="animation__shake" src="/hoteleria-utc-grp-2/src/assets/adminlte/dist/img/AdminLTELogo.png" alt="AdminLTELogo" height="60" width="60">
        </div>

        <!-- Navbar -->
        <?php include __DIR__ . '/../components/dashboard_navbar.php'; ?>
        <!-- /.navbar -->

        <!-- Main Sidebar Container -->
         <?php include __DIR__ . '/../components/sidebar.php'; ?>

        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Hotel Sabana</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item active">Starter Page</li>
                    </ol>
                </div><!-- /.col -->
                </div><!-- /.row -->
            </div><!-- /.container-fluid -->
            </div>
            <!-- /.content-header -->

            <!-- Main content -->
            <div class="content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="card card-primary card-outline">
                                <div class="card-body">
                                    <h5 class="card-title">Reservaciones</h5>

                                    <p class="card-text">
                                        Reservaciones de la Semana
                                    </p>

                                    <div class="graf-card">
                                        <canvas id="misReservas"></canvas>
                                    </div>
                                </div>
                            </div><!-- /.card -->

                            <div class="card card-primary card-outline">
                                <div class="card-body">
                                    <h5 class="card-title">Usuarios Registrados</h5>

                                    <p class="card-text">
                                    Cantidad de Usuarios registrados en la plataforma
                                    </p>
                                    <div class="graf-card">
                                    <canvas id="contadorUsuarios"></canvas>
                                </div>
                                </div>
                            </div><!-- /.card -->
                        </div>
                        <!-- /.col-md-6 -->
                        <div class="col-lg-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="m-0">Estadisticas de Visitas</h5>
                                </div>
                                <div class="card-body">
                                    <h6 class="card-title">Contador de Visitas </h6>
                                            <div class="graf-card">
                                             <canvas id="contadorVisitas"></canvas>
                                            </div>
                                </div>
                            </div>
                            <!--
                            <div class="card card-primary card-outline">
                                <div class="card-header">
                                    <h5 class="m-0">Special title treatment</h5>
                                </div>
                                <div class="card-body">
                                    <h6 class="card-title">Special title treatment</h6>

                                    <p class="card-text">With supporting text below as a natural lead-in to additional content.</p>
                                    <a href="#" class="btn btn-primary">Go somewhere</a>
                                </div>
                            </div>
                            -->
                            <!-- Grafico de servicios -->
                            <div class="card card-primary card-outline">
                                <div class="card-body">
                                    <h5 class="card-title">Servicios</h5>

                                    <p class="card-text">
                                        Reservas por servicio (datos de ejemplo)
                                    </p>

                                    <div class="graf-card">
                                        <canvas id="misServicios"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- /.col-md-6 -->
                    </div>
                    <!-- /.row -->
                </div><!-- /.container-fluid -->
            </div>
            <!-- /.content -->
        </div>
        <!-- /.content-wrapper -->
        <footer class="main-footer">
            <strong>Copyright &copy; 2014-2021 <a href="https://adminlte.io">AdminLTE.io</a>.</strong>
            All rights reserved.
            <div class="float-right d-none d-sm-inline-block">
            <b>Version</b> 3.2.0
            </div>
        </footer>

        <!-- Control Sidebar -->
        <aside class="control-sidebar control-sidebar-dark">
            <!-- Control sidebar content goes here -->
        </aside>
        <!-- /.control-sidebar -->
        </div>
        <?php include __DIR__ . '/includes/js-includes.php'; ?>
        
        <?php include __DIR__ . '/includes/dashboard-js-includes.php'; ?>
        <script src="../assets/js/components/chart-servicios.js"></script>
        <script src="../assets/js/components/chart-usuarios.js"></script>
    </body>
</html>