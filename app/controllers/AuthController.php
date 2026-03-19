<?php
namespace app\controllers;

use app\core\Controller;
use app\models\Usuario;
use app\helpers\UrlHelper;
require_once '../app/helpers/UrlHelper.php';

class AuthController extends Controller {
    
    public function index() {
        // Redirigir al login por defecto
        $this->login();
    }
    
    public function login() {
        // Si ya está logueado, ir a home
        if (isset($_SESSION['usuario_id'])) {
            UrlHelper::redirect('home');
            return;
        }
        
        $this->view('auth/login');
    }
    
    public function registro() {
        // Si ya está logueado, no mostrar registro
        if (isset($_SESSION['usuario_id'])) {
            UrlHelper::redirect('home');
            return;
        }
        
        $this->view('auth/registro');
    }
    
    public function procesarRegistro() {
        // Verificar que sea POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            UrlHelper::redirect('auth/registro');
            return;
        }
        
        $nombre = trim($_POST['nombre'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        
        // Validaciones
        $errores = [];
        
        if (empty($nombre)) {
            $errores['nombre'] = 'El nombre es obligatorio';
        } elseif (strlen($nombre) < 3) {
            $errores['nombre'] = 'El nombre debe tener al menos 3 caracteres';
        }
        
        if (empty($email)) {
            $errores['email'] = 'El email es obligatorio';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errores['email'] = 'El email no es válido';
        }
        
        if (empty($password)) {
            $errores['password'] = 'La contraseña es obligatoria';
        } elseif (strlen($password) < 6) {
            $errores['password'] = 'La contraseña debe tener al menos 6 caracteres';
        }
        
        if ($password !== $confirmPassword) {
            $errores['confirm_password'] = 'Las contraseñas no coinciden';
        }
        
        // Verificar si el email ya existe
        if (empty($errores)) {
            $usuarioModel = new Usuario();
            if ($usuarioModel->emailExiste($email)) {
                $errores['email'] = 'Este email ya está registrado';
            }
        }
        
        if (!empty($errores)) {
            $_SESSION['errores'] = $errores;
            $_SESSION['old_data'] = ['nombre' => $nombre, 'email' => $email];
            UrlHelper::redirect('auth/registro');
            return;
        }
        
        // Crear usuario
        $usuarioModel = new Usuario();
        $data = [
            'nombre' => $nombre,
            'email' => $email,
            'password' => $password
        ];
        
        if ($usuarioModel->crear($data)) {
            $_SESSION['mensaje'] = 'Registro exitoso. Por favor inicia sesión.';
            $_SESSION['tipo_mensaje'] = 'success';
            UrlHelper::redirect('auth/login');
        } else {
            $_SESSION['mensaje'] = 'Error al registrar usuario. Intenta nuevamente.';
            $_SESSION['tipo_mensaje'] = 'error';
            UrlHelper::redirect('auth/registro');
        }
    }
    
    public function procesarLogin() {
        // Verificar que sea POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            UrlHelper::redirect('auth/login');
            return;
        }
        
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $recordar = isset($_POST['recordar']);
        
        // Validaciones básicas
        $errores = [];
        
        if (empty($email)) {
            $errores['email'] = 'El email es obligatorio';
        }
        
        if (empty($password)) {
            $errores['password'] = 'La contraseña es obligatoria';
        }
        
        if (!empty($errores)) {
            $_SESSION['errores'] = $errores;
            $_SESSION['old_data'] = ['email' => $email];
            UrlHelper::redirect('auth/login');
            return;
        }
        
        // Verificar credenciales
        $usuarioModel = new Usuario();
        $usuario = $usuarioModel->verificarCredenciales($email, $password);
        
        if ($usuario) {
            // Establecer sesión
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nombre'] = $usuario['nombre'];
            $_SESSION['usuario_email'] = $usuario['email'];
            $_SESSION['last_activity'] = time();
            
            // Cookie de "recordar"
            if ($recordar) {
                setcookie('usuario_email', $email, time() + (86400 * 30), "/");
            }
            
            $_SESSION['mensaje'] = '¡Bienvenido ' . $usuario['nombre'] . '!';
            $_SESSION['tipo_mensaje'] = 'success';
            
            UrlHelper::redirect('home');
        } else {
            $_SESSION['mensaje'] = 'Credenciales incorrectas';
            $_SESSION['tipo_mensaje'] = 'error';
            UrlHelper::redirect('auth/login');
        }
    }
}