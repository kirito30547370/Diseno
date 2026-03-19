<?php
namespace app\controllers;

use app\core\Controller;
use app\helpers\UrlHelper;
require_once '../app/helpers/UrlHelper.php';

class HomeController extends Controller {
    
    public function index() {
        // VERIFICACIÓN ESTRICTA de sesión
        if (!isset($_SESSION['usuario_id']) || !isset($_SESSION['usuario_nombre'])) {
            // Limpiar cualquier sesión residual
            session_destroy();
            UrlHelper::redirect('auth/login');
            return;
        }
        
        // Actualizar last_activity
        $_SESSION['last_activity'] = time();
        
        $data = [
            'titulo' => 'Página de Inicio',
            'usuario' => $_SESSION['usuario_nombre']
        ];
        
        $this->view('home', $data);
    }
}