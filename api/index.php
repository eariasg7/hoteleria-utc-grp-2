<?php
// api/index.php
header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . '/config/DatabaseConfig.php';
require_once __DIR__ . '/Router.php';
require_once __DIR__ . '/repository/UsuarioRepository.php';
require_once __DIR__ . '/service/UserService.php';
require_once __DIR__ . '/controller/AuthController.php';
require_once __DIR__ . '/model/Usuario.php';

use App\Config\Database;
use App\Repositories\UsuarioRepository;
use App\Services\UserService;
use App\Controllers\AuthController;

try {
    $pdo = Database::getConnection();

    $auth = new AuthController(new UserService(new UsuarioRepository()));

    $router = new Router();
    $router->post('/auth/login', fn() => $auth->login());
    $router->post('/auth/registrarse', fn() => $auth->registrarse());
    
    //transforma la url del request para las rutas de router
    //ejemplo transforma /hoteleria-utc-grp-2/api/auth/registrarse en /auth/registrarse para que el router busque el metodo correcto
    $base = dirname($_SERVER['SCRIPT_NAME']);
    $path = substr(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), strlen($base));
    $router->dispatch($_SERVER['REQUEST_METHOD'], $path);

} catch (RuntimeException $e) {
    http_response_code(500);
    echo json_encode(["error" => $e->getMessage()]);
}