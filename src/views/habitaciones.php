<!DOCTYPE html>
<html lang="en">
    <head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Habitaciones</title>
    <!-- libreria bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <link rel="stylesheet" href="../assets/css/habitaciones.css">
    <link rel="stylesheet" href="../assets/css/main.css">
    </head>
<body>
<header class="hold-transition layout-top-nav">
    <div class="wrapper">
            <!-- componente para el navbar -->
            <?php include __DIR__ . '/../components/home_navbar.php'; ?>
</div>

    </header>

    <section class="habitaciones">

        <article class="habitacion">

    <h2 class="nombre">Habitación Estándar</h2>

    <div id="carouselSencilla" class="carousel slide" data-ride="carousel">

        <ol class="carousel-indicators">
            <li data-target="#carouselSencilla" data-slide-to="0" class="active"></li>
            <li data-target="#carouselSencilla" data-slide-to="1"></li>
            <li data-target="#carouselSencilla" data-slide-to="2"></li>
            <li data-target="#carouselSencilla" data-slide-to="3"></li>
            <li data-target="#carouselSencilla" data-slide-to="4"></li>
        </ol> 

        <div class="carousel-inner">

            <div class="carousel-item active">
                <img class="d-block w-100"
                     src="../assets/img/habitaciones/sencilla-ada-interior-2.jpg"
                     alt="Habitación sencilla">
            </div>

            <div class="carousel-item">
                <img class="d-block w-100"
                     src="../assets/img/habitaciones/sencilla-bathroom-2.jpg"
                     alt="Baño">
            </div>

            <div class="carousel-item">
                <img class="d-block w-100"
                     src="../assets/img/habitaciones/sencilla-vista-estadio.jpg"
                     alt="Vista">
            </div>

            <div class="carousel-item">
                <img class="d-block w-100"
                     src="../assets/img/habitaciones/sencilla-king-view.avif"
                     alt="Cama">
            </div>

            <div class="carousel-item">
                <img class="d-block w-100"
                     src="../assets/img/habitaciones/sencilla-bathroom.avif"
                     alt="Baño">
            </div>

        </div>

        <a class="carousel-control-prev"
           href="#carouselSencilla"
           role="button"
           data-slide="prev">

            <span class="carousel-control-prev-icon"></span>

        </a>

        <a class="carousel-control-next"
           href="#carouselSencilla"
           role="button"
           data-slide="next">

            <span class="carousel-control-next-icon"></span>

        </a>
    </div>

    <p class="descripcion">
        Ideal para una persona o una pareja. Incluye cama king size,
        baño privado, escritorio y WiFi de alta velocidad.
    </p>

    <p class="precio">
        Precio: $45 por noche
    </p>
    <a href="" class="btn btn-lg btn-primary btn-consultar">
        Revisar Disponibilidad
    </a>

   </article>

    <article class="habitacion">

    <h2 class="nombre">Habitación Superior</h2>

    <div id="carouselDoble" class="carousel slide" data-ride="carousel">

        <ol class="carousel-indicators">
            <li data-target="#carouselDoble" data-slide-to="0" class="active"></li>
            <li data-target="#carouselDoble" data-slide-to="1"></li>
            <li data-target="#carouselDoble" data-slide-to="2"></li>
            <li data-target="#carouselDoble" data-slide-to="3"></li>
            <li data-target="#carouselDoble" data-slide-to="4"></li>
        </ol>

        <div class="carousel-inner">

            <div class="carousel-item active">
                <img class="d-block w-100"
                     src="../assets/img/habitaciones/doble-interior-1.jpg"
                     alt="Habitación doble interior">
            </div>

            <div class="carousel-item">
                <img class="d-block w-100"
                     src="../assets/img/habitaciones/doble-bathroom-hi-hisa-6.jpg"
                     alt="Baño habitación doble">
            </div>

            <div class="carousel-item">
                <img class="d-block w-100"
                     src="../assets/img/habitaciones/doble-hi-hisa-5.avif"
                     alt="Habitación doble camas">
            </div>

            <div class="carousel-item">
                <img class="d-block w-100"
                     src="../assets/img/habitaciones/doble-hi-hisa-7.avif"
                     alt="Habitación doble">
            </div>

            <div class="carousel-item">
                <img class="d-block w-100"
                     src="../assets/img/habitaciones/doble-interior-2.avif"
                     alt="Habitación doble escritorio">
            </div>

        </div>

        <a class="carousel-control-prev"
           href="#carouselDoble"
           role="button"
           data-slide="prev">

            <span class="carousel-control-prev-icon"></span>

        </a>

        <a class="carousel-control-next"
           href="#carouselDoble"
           role="button"
           data-slide="next">

            <span class="carousel-control-next-icon"></span>

        </a>

    </div>

    <p class="descripcion">
        Habitación familiar perfecta para parejas que viajen con hijos,
        grupos de amigos o personas que busquen espacio extra.
        Cuenta con dos camas queen, baño privado, TV, aire acondicionado
        y escritorio para trabajo.
    </p>

    <p class="precio">
        Precio: $75 por noche
    </p>
    <a href="" class="btn btn-lg btn-primary btn-consultar">
        Revisar Disponibilidad
    </a>

    </article>
    <article class="habitacion">

    <h2 class="nombre">Suite Deluxe</h2>

    <div id="carouselDeluxe" class="carousel slide" data-ride="carousel">

        <ol class="carousel-indicators">
            <li data-target="#carouselDeluxe" data-slide-to="0" class="active"></li>
            <li data-target="#carouselDeluxe" data-slide-to="1"></li>
            <li data-target="#carouselDeluxe" data-slide-to="2"></li>
            <li data-target="#carouselDeluxe" data-slide-to="3"></li>
            <li data-target="#carouselDeluxe" data-slide-to="4"></li>
        </ol>

        <div class="carousel-inner">

            <div class="carousel-item active">
                <img class="d-block w-100"
                     src="../assets/img/habitaciones/deluxe-presidencial-bed.jpg"
                     alt="Habitación Deluxe cama">
            </div>

            <div class="carousel-item">
                <img class="d-block w-100"
                     src="../assets/img/habitaciones/deluxe-bathroom-hi-hisa-4.jpg"
                     alt="Baño Deluxe">
            </div>

            <div class="carousel-item">
                <img class="d-block w-100"
                     src="../assets/img/habitaciones/deluxe-presidencial-view.jpg"
                     alt="Vista Deluxe">
            </div>

            <div class="carousel-item">
                <img class="d-block w-100"
                     src="../assets/img/habitaciones/deluxe-bathroom-balcony.avif"
                     alt="Baño con balcón">
            </div>

            <div class="carousel-item">
                <img class="d-block w-100"
                     src="../assets/img/habitaciones/deluxe-roombalconynorth.avif"
                     alt="Balcón Deluxe">
            </div>

        </div>

        <a class="carousel-control-prev"
           href="#carouselDeluxe"
           role="button"
           data-slide="prev">

            <span class="carousel-control-prev-icon"></span>

        </a>

        <a class="carousel-control-next"
           href="#carouselDeluxe"
           role="button"
           data-slide="next">

            <span class="carousel-control-next-icon"></span>

        </a>

    </div>

    <p class="descripcion">
        Espacio amplio con cama king, jacuzzi, sala de estar,
        vista panorámica, zona de trabajo y servicios premium.
    </p>

    <p class="precio">
        Precio: $120 por noche
    </p>
    <a href="" class="btn btn-lg btn-primary btn-consultar">
        Revisar Disponibilidad
    </a>

</article>

    </section>  
    <footer>
        <div class="wrapper">
      <?php include __DIR__ . '/../components/footer.php'; ?>
        </div>
        <?php include __DIR__ . '/../views/includes/js-includes.php'; ?>
        <script src="/hoteleria-utc-grp-2/src/assets/js/components/home_navbar.js"></script>
    </footer>
<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
</body>
</html>