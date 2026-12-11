<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Hotel Sabana | Reservaciones</title>
        
        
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
            
    </head>
    <body>
            
            <div class="wrapper">
                <nav class="navbar navbar-expand-lg navbar-light navbar-sabana sticky-top">
                    <!-- Logo y direccionamiento a Index -->
                    <a class="navbar-brand navbar-brand-logo" href="../../index.php">
                        <!-- SVG Line-Art Logo Emblem (Orchid + City Skyline) -->
                        <div class="logo-svg-wrapper">
                            <svg viewBox="0 0 120 120" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="w-100 h-100">
                                <!-- City Buildings -->
                                <path d="M62 60 V28 H76 V60" />
                                <path d="M76 60 V38 H88 V60" />
                                <path d="M68 34 H70" />
                                <path d="M68 40 H70" />
                                <path d="M80 44 H82" />
                                <path d="M80 50 H82" />
                                <!-- Sun Rays -->
                                <path d="M92 48 L97 45" />
                                <path d="M95 56 L101 56" />
                                <path d="M91 63 L96 66" />
                                <!-- Orchid Flower Continuous Line -->
                                <path d="M52 38 C42 22, 28 32, 40 46 C24 42, 18 56, 36 62 C26 72, 40 82, 50 68 C58 80, 72 70, 60 58 C74 54, 68 38, 52 38 Z" stroke-width="2.2" />
                                <path d="M48 48 C44 52, 44 56, 48 58 C52 56, 52 52, 48 48 Z" fill="currentColor" fill-opacity="0.12" />
                                <!-- Elegant Waves -->
                                <path d="M15 76 C 45 60, 75 92, 105 76" stroke-width="2.2" />
                                <path d="M25 84 C 55 68, 85 96, 100 82" stroke-width="1.8" opacity="0.7" />
                            </svg>
                        </div>
                            <!-- Brand Text -->
                            <div class="d-flex flex-column">
                                <h1 class="brand-title">SABANA</h1>
                                <span class="brand-subtitle">SAN JOSÉ | COSTA RICA</span>
                            </div>
                    </a>
                    <!-- Logo y direccionamiento a Index -->
                </nav>
                <main>
                    <div class="contenedor">
                        <h2 class="text-center mb-2">Reservación de habitaciones</h2>                    
                            <p class="text-center text-muted mb-4">
                                Complete los datos para realizar su reservación
                            </p>
                        <form class="formulario_registro" id="formulario_registro">
                            <label for="nombre">Nombre completo</label>
                            <input type="text"
                            name="nombre"
                            id="nombre"
                            placeholder=" Nombre y Apellidos"
                            required>

                            <label for="documento">Numero de Identidad</label>
                            <input type="text"
                            name="documento"
                            id="documento"
                            placeholder="Ejemplo: 1-2345-6789"
                            required>

                            <label for="telefono">Numero de telefono</label>
                            <input type="tel"
                            name="telefono"
                            id="telefono"
                            placeholder=" Numero de telefono"
                            required>
                            
                            <label for="email">Correo Electronico</label>
                            <input type="email"
                            name="email"
                            id="email"
                            placeholder=" Correo electronico"
                            required> 

                            <div class="contenedor_habitaciones">
                                <div class="campo_habitacion">
                                    <label for="habitacion">Tipo de habitación</label>
                                    <select name="habitacion" id="habitacion" required>
                                        <option value="" disabled selected>
                                            Tipo de habitación
                                        </option>
                                        <option value="estandar">Estandar</option>
                                        <option value="superior">Superior</option>
                                        <option value="suite">Suite</option>
                                    </select>
                                </div>

                                <div class="campo_habitacion">
                                    <label for="personas">Huespedes</label>
                                    <select name="personas" id="personas" required>
                                        <option value="" disabled selected>
                                            Huespedes
                                        </option>
                                        <option value="1">1 huesped</option>
                                        <option value="2">2 huespedes</option>
                                        <option value="3">3 huespedes</option>
                                        <option value="4">4 huespedes</option>
                                    </select>
                                </div>

                            </div>                            

                            <div class="contenedor_horas">
                                <div class="campo_fecha">
                                    <label for="entrada">Fecha de entrada</label>
                                    <input type="date"
                                    name="entrada"
                                    id="entrada"
                                    required>
                                </div>
                                <div class="campo_fecha">
                                    <label for="salida">Fecha de salida</label>
                                    <input type="date"
                                    name="salida"
                                    id="salida"
                                    required>  
                                </div>                              
                            </div>                        
                            
                            <button type="submit" class="btn btn-sabana-primary btn-block mt-3">Reservar ahora</button>
                           
                        </form>
                    </div>  
                </main>
                

                <footer>
                    <?php include __DIR__ . '/../components/footer.php'; ?> 
                </footer>
                
            </div>    
            
            <script src="../assets/js/flashy.js"></script>
            <script src="../assets/js/reservaciones.js"></script>
            

            
    </body>
</html> 