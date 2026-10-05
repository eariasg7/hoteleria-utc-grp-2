<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Hotel Sabana</title>

        <?php include __DIR__ . '/src/views/includes/css-includes.php'; ?>
    </head>
    <body class="hold-transition layout-top-nav">
        <div class="wrapper">
            <?php include __DIR__ . '/src/components/home_navbar.php'; ?>
            <section #hero>
                <div class="jumbotron jumbotron-fluid bg-light d-flex align-items-center" style="min-height: 70vh; margin-bottom: 0;">
                    <div class="container text-center text-md-left">
                        <div class="row align-items-center">
                            <!-- Left Column: Text Content -->
                            <div class="col-md-6 mb-4 mb-md-0">
                                <h1 class="display-4 font-weight-bold text-dark">Hotel Sabana</h1>
                                <p class="lead text-muted">El Refugio Urbano de San José</p>
                                <hr class="my-4">
                                <p>Arquitectura vanguardista, serenidad de la naturaleza costarricense y la máxima elegancia en el corazón de La Sabana.</p>
                                <a class="btn btn-primary btn-lg mt-2" href="#" role="button">Get Started</a>
                                <a class="btn btn-outline-secondary btn-lg mt-2 ml-md-2" href="#" role="button">Learn More</a>
                            </div>
                        
                            <!-- Right Column: Mockup / Illustration Placeholder -->
                            <div class="col-md-6 text-center">
                                <img src="src/assets/img/hero_image.png" alt="Hero Graphic" class="img-fluid rounded shadow-sm">
                            </div>
                        </div>
                    </div>
                </div>

            </section>
        </div>
        <?php include __DIR__ . '/src/views/includes/js-includes.php'; ?>
        <script src="/hoteleria-utc-grp-2/src/assets/js/components/home_navbar.js"></script>
    </body>
</html>