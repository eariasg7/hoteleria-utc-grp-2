<?php
class Router {
    private array $rutas = [];

    public function get(string $ruta, callable $h): void    { $this->add('GET', $ruta, $h); }
    public function post(string $ruta, callable $h): void   { $this->add('POST', $ruta, $h); }
    public function put(string $ruta, callable $h): void    { $this->add('PUT', $ruta, $h); }
    public function delete(string $ruta, callable $h): void { $this->add('DELETE', $ruta, $h); }

    private function add(string $metodo, string $ruta, callable $handler): void {
        // "/usuarios/{id}" → regex con grupo para el id
        $patron = '#^' . preg_replace('#\{(\w+)\}#', '(?P<$1>[^/]+)', $ruta) . '$#';
        $this->rutas[] = [$metodo, $patron, $handler];
    }

    public function dispatch(string $metodo, string $uri): void {
        $path = parse_url($uri, PHP_URL_PATH);

        foreach ($this->rutas as [$m, $patron, $handler]) {
            if ($m === $metodo && preg_match($patron, $path, $params)) {
                $params = array_filter($params, 'is_string', ARRAY_FILTER_USE_KEY); // solo los {nombres}
                $handler(...array_values($params));
                return;
            }
        }
        http_response_code(404);
        echo json_encode(["error" => "Ruta no encontrada"]);
    }
}