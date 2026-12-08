<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Hotel Sabana | Ubicaci&oacute;n</title>
        
        <!-- Google Font: Source Sans Pro -->
        <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
        <!-- Font Awesome -->
        <link rel="stylesheet" href="../assets/adminlte/plugins/fontawesome-free/css/all.min.css">
        <!-- icheck bootstrap -->
        <link rel="stylesheet" href="../assets/adminlte/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
        <!-- Theme style -->
        <link rel="stylesheet" href="../assets/adminlte/dist/css/adminlte.min.css">
        <!-- main style -->
        <link rel="stylesheet" href="../assets/css/main.css">
        <!-- libreria bootstrap -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
        <link rel="stylesheet" href="../assets/css/ubicacion.css">

    </head>
    <body>
     <header class="hold-transition layout-top-nav">
       <div class="wrapper">
            <!-- componente para el navbar -->
            <?php include __DIR__ . '/../components/home_navbar.php'; ?>
        </div>

     </header>
        <div class="card">
            <div class="card-header"> Ubicacion </div>
            <div class="card-body">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3929.978719826374!2d-84.10672352430312!3d9.935728374135843!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8fa0fcaba6edf033%3A0xf77fea35eae244c8!2sParque%20Metropolitano%20La%20Sabana!5e0!3m2!1ses-419!2sus!4v1796764585074!5m2!1ses-419!2sus" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
                <a href="https://maps.app.goo.gl/xpt8thAUMSUncJfF9" class="btn btn-primary btn-direccion ">Como Llegar</a>
            </div>
        </div>
        <footer>
         <div class="wrapper">
            <?php include __DIR__ . '/../components/footer.php'; ?>
         </div>
            <?php include __DIR__ . '/../views/includes/js-includes.php'; ?>
             <script src="/hoteleria-utc-grp-2/src/assets/js/components/home_navbar.js"></script>
        </footer>
        <!-- jQuery -->
        <script src="../assets/adminlte/plugins/jquery/jquery.min.js"></script>
        <!-- Bootstrap 4 -->
        <script src="../assets/adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
        <!-- AdminLTE App -->
        <script src="../assets/adminlte/dist/js/adminlte.min.js"></script>
    </body>
</html>