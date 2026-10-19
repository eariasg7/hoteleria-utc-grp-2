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
            <!-- componente para el navbar -->
            <?php include __DIR__ . '/src/components/home_navbar.php'; ?>
            <!-- componente del hero section -->
            <?php include __DIR__ . '/src/components/hero_section.php'; ?>
            <!-- componente de habitaciones section -->
            <?php include __DIR__ . '/src/components/habitaciones_section.php'; ?>
            <!-- componente de experiencias section -->
            <?php include __DIR__ . '/src/components/experiencias_section.php'; ?>
            <!-- componente de habitaciones section -->
            <?php include __DIR__ . '/src/components/footer.php'; ?>
        </div>
        <?php include __DIR__ . '/src/views/includes/js-includes.php'; ?>
        <script src="/hoteleria-utc-grp-2/src/assets/js/components/home_navbar.js"></script>
    </body>
</html>