<?php
namespace app\core;

class App {
    protected $controller = 'AuthController';
    protected $method = 'login';
    protected $params = [];
    
    public function __construct($url) {
        $url = $this->parseUrl($url);
        
        // Si no hay URL o está vacía, vamos a auth/login
        if (empty($url) || $url[0] == '') {
            $url = ['auth', 'login'];
        }
        
        // Verificar controlador
        $controllerName = ucfirst($url[0]) . 'Controller';
        $controllerFile = '../app/controllers/' . $controllerName . '.php';
        
        if (file_exists($controllerFile)) {
            $this->controller = $controllerName;
            unset($url[0]);
        } else {
            // Si no existe el controlador, mostrar error 404
            die("Controlador no encontrado: " . $controllerName);
        }
        
        // Crear instancia del controlador
        $controllerClass = "app\\controllers\\{$this->controller}";
        $this->controller = new $controllerClass;
        
        // Verificar método
        if (isset($url[1])) {
            if (method_exists($this->controller, $url[1])) {
                $this->method = $url[1];
                unset($url[1]);
            } else {
                // Si el método no existe, usar el método por defecto del controlador
                // Pero verificar que exista
                if (!method_exists($this->controller, $this->method)) {
                    die("Método '{$this->method}' no encontrado en " . get_class($this->controller));
                }
            }
        } else {
            // Si no hay método en la URL, verificar que el método por defecto exista
            if (!method_exists($this->controller, $this->method)) {
                // Intentar con 'index' como alternativa
                if (method_exists($this->controller, 'index')) {
                    $this->method = 'index';
                } else {
                    die("No hay método disponible en " . get_class($this->controller));
                }
            }
        }
        
        // Parámetros
        $this->params = $url ? array_values($url) : [];
        
        // Llamar al método con los parámetros
        call_user_func_array([$this->controller, $this->method], $this->params);
    }
    
    private function parseUrl($url) {
        if ($url) {
            return explode('/', filter_var(rtrim($url, '/'), FILTER_SANITIZE_URL));
        }
        return [];
    }
}