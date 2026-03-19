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
            <h2>Registro de Usuario</h2>
            
            <?php if (isset($_SESSION['mensaje'])): ?>
                <div class="alert alert-<?= $_SESSION['tipo_mensaje'] ?? 'info' ?>">
                    <?= $_SESSION['mensaje'] ?>
                    <?php unset($_SESSION['mensaje'], $_SESSION['tipo_mensaje']); ?>
                </div>
            <?php endif; ?>
            
            <form id="registroForm" action="<?= app\helpers\UrlHelper::baseUrl('auth/procesarRegistro') ?>" method="POST" novalidate>
                <div class="form-group">
                    <label for="nombre">Nombre completo:</label>
                    <input type="text" 
                           id="nombre" 
                           name="nombre" 
                           value="<?= $_SESSION['old_data']['nombre'] ?? '' ?>"
                           class="<?= isset($_SESSION['errores']['nombre']) ? 'error-input' : '' ?>">
                    <?php if (isset($_SESSION['errores']['nombre'])): ?>
                        <span class="error-message"><?= $_SESSION['errores']['nombre'] ?></span>
                    <?php endif; ?>
                </div>
                
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" 
                           id="email" 
                           name="email" 
                           value="<?= $_SESSION['old_data']['email'] ?? '' ?>"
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
                    <small>Mínimo 6 caracteres, una mayúscula y un número</small>
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">Confirmar contraseña:</label>
                    <input type="password" 
                           id="confirm_password" 
                           name="confirm_password"
                           class="<?= isset($_SESSION['errores']['confirm_password']) ? 'error-input' : '' ?>">
                    <?php if (isset($_SESSION['errores']['confirm_password'])): ?>
                        <span class="error-message"><?= $_SESSION['errores']['confirm_password'] ?></span>
                    <?php endif; ?>
                </div>
                
                <button type="submit">Registrarse</button>
            </form>
            
            <p class="auth-link">¿Ya tienes cuenta? <a href="<?= app\helpers\UrlHelper::baseUrl('auth/login')  ?>">Inicia sesión aquí</a></p>
        </div>
    </div>
    
    <?php 
    // Limpiar sesión de errores y old data
    unset($_SESSION['errores'], $_SESSION['old_data']); 
    ?>
    
    <script src="/assets/js/main.js"></script>
</body>
</html>