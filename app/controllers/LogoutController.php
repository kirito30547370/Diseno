<?php
namespace app\controllers;

use app\core\Controller;
use app\helpers\UrlHelper;
require_once '../app/helpers/UrlHelper.php';

class LogoutController extends Controller {
    public function index() {
        // Limpiar todas las variables de sesión
        $_SESSION = array();
        
        // Destruir la sesión
        session_destroy();
        
        // Eliminar cookie de sesión
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        
        // Eliminar cookie de recordar
        setcookie('usuario_email', '', time() - 3600, '/');
        
        // Redirigir al login
        UrlHelper::redirect('auth/login');
    }
}