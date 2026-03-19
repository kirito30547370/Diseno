<?php
use app\helpers\UrlHelper;
require_once '../app/helpers/UrlHelper.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $titulo ?></title>
    <link rel="stylesheet" href="<?= UrlHelper::asset('css/style.css') ?>">
</head>
<body>
    <div class="container">
        <nav class="navbar">
            <h1>Sistema de Usuarios</h1>
            <div class="nav-links">
                <span>Bienvenido, <?= htmlspecialchars($usuario) ?></span>
                <a href="<?= UrlHelper::baseUrl('logout') ?>" class="btn-logout">Cerrar Sesión</a>
            </div>
        </nav>
        
        <main>
            <div class="welcome-card">
                <h2><?= $titulo ?></h2>
                
                <?php if (isset($_SESSION['mensaje'])): ?>
                    <div class="alert alert-<?= $_SESSION['tipo_mensaje'] ?? 'info' ?>">
                        <?= $_SESSION['mensaje'] ?>
                        <?php unset($_SESSION['mensaje'], $_SESSION['tipo_mensaje']); ?>
                    </div>
                <?php endif; ?>
                
                <p>¡Has iniciado sesión correctamente!</p>
                <p>Esta es tu página de inicio.</p>
                
                <!-- Información de depuración (puedes eliminarla después) -->
                <div style="margin-top: 20px; padding: 10px; background: #f0f0f0; border-radius: 5px; text-align: left;">
                    <small>
                        ID de sesión: <?= session_id() ?><br>
                        Usuario ID: <?= $_SESSION['usuario_id'] ?? 'No disponible' ?>
                    </small>
                </div>
            </div>
        </main>
    </div>
    
    <script src="<?= UrlHelper::asset('js/main.js') ?>"></script>
</body>
</html>