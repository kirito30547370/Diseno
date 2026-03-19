<?php 
use app\helpers\UrlHelper;
require_once '../app/helpers/UrlHelper.php';

// Forzar la URL base correcta para assets
$baseAssets = 'http://localhost/diseño/public/assets';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión</title>
    <link rel="stylesheet" href="<?= $baseAssets ?>/css/style.css">
</head>
<body>
    <div class="container">
        <div class="form-container">
            <h2>Iniciar Sesión</h2>
            
            <?php if (isset($_SESSION['mensaje'])): ?>
                <div class="alert alert-<?= $_SESSION['tipo_mensaje'] ?? 'info' ?>">
                    <?= $_SESSION['mensaje'] ?>
                    <?php unset($_SESSION['mensaje'], $_SESSION['tipo_mensaje']); ?>
                </div>
            <?php endif; ?>

            <form id="loginForm" action="<?= app\helpers\UrlHelper::baseUrl('auth/procesarLogin') ?>" method="POST" novalidate>
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" 
                           id="email" 
                           name="email" 
                           value="<?= $_COOKIE['usuario_email'] ?? ($_SESSION['old_data']['email'] ?? '') ?>"
                           class="<?= isset($_SESSION['errores']['email']) ? 'error-input' : '' ?>">
                    <?php if (isset($_SESSION['errores']['email'])): ?>
                        <span class="error-message"><?= $_SESSION['errores']['email'] ?></span>
                    <?php endif; ?>
                </div>
                
                <div class="form-group">
                    <label for="password">Contraseña:</label>
                    <input type="password" 
                           id="password" 
                           name="password"
                           class="<?= isset($_SESSION['errores']['password']) ? 'error-input' : '' ?>">
                    <?php if (isset($_SESSION['errores']['password'])): ?>
                        <span class="error-message"><?= $_SESSION['errores']['password'] ?></span>
                    <?php endif; ?>
                </div>
                
                <div class="form-group checkbox">
                    <label>
                        <input type="checkbox" name="recordar" value="1"> Recordarme
                    </label>
                </div>
                
                <button type="submit">Iniciar Sesión</button>
            </form>
            
            <p class="auth-link">¿No tienes cuenta? <a href="<?= app\helpers\UrlHelper::baseUrl('auth/registro') ?>">Regístrate aquí</a></p>
        </div>
    </div>
    
    <?php 
    // Limpiar sesión de errores y old data
    unset($_SESSION['errores'], $_SESSION['old_data']); 
    ?>
    
    <script src="./public/assets/js/main.js"></script>
</body>
</html>