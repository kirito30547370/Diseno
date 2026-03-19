<?php
/*
  Esta clase proporciona métodos para manejar las URLs de la aplicación,
 */

namespace app\helpers;

class UrlHelper {
    
    /*
      Genera una URL base para la aplicación
      
      Este método construye una URL completa para acceder a diferentes
      partes de la aplicación, incluyendo el parámetro 'url' para el
      enrutamiento MVC.
    
   
      UrlHelper::baseUrl('auth/login') 
      Retorna: http://localhost/diseño/public/index.php?url=auth/login
     */

    public static function baseUrl($path = '') {
        // URL base del proyecto (sin /public)
        $baseUrl = 'http://localhost/diseño';
        
        // Si se proporciona una ruta, la añadimos como parámetro url
        if (!empty($path)) {
            return $baseUrl . '/public/index.php?url=' . ltrim($path, '/');
        }
        
        // Si no hay ruta, retornamos solo la carpeta public
        return $baseUrl . '/public/';
    }
    
    /*
      Genera la URL para archivos estáticos (CSS, JS, imágenes)
      
      Este método construye la ruta completa para acceder a los assets
      de la aplicación que se encuentran en la carpeta public/assets/
      
      UrlHelper::asset('css/style.css')
       Retorna: http://localhost/diseño/public/assets/css/style.css
      
      UrlHelper::asset('js/main.js')
       Retorna: http://localhost/diseño/public/assets/js/main.js
     */
    public static function asset($path) {
        // Construir URL completa para archivos estáticos
        return 'http://localhost/diseño/public/assets/' . ltrim($path, '/');
    }
    
    /*
      Redirige a una URL específica de la aplicación
      
      Este método realiza una redirección HTTP hacia la ruta especificada
      utilizando la función header() de PHP. Después de la redirección,
      detiene la ejecución del script con exit().
      
      UrlHelper::redirect('auth/login');  // Redirige al login
      UrlHelper::redirect('home');        // Redirige a la página principal
     */
    public static function redirect($path) {
        // Generar la URL completa usando baseUrl() y redirigir
        header('Location: ' . self::baseUrl($path));
        exit(); // Asegurar que el script se detenga después de la redirección
    }
    
    /*
      Verifica si la URL actual contiene la carpeta /public/
      
      Este método es útil para determinar si estamos accediendo directamente
      a la carpeta public o si estamos usando la raíz del proyecto.
      Puede ser usado para ajustar rutas o comportamientos según el contexto.
     
      Si la URL es: http://localhost/diseño/public/index.php
      UrlHelper::isPublicPath() // Retorna: true
      
      Si la URL es: http://localhost/diseño/
      UrlHelper::isPublicPath() // Retorna: false
     */
    public static function isPublicPath() {
        // Verificar si la cadena '/public/' está presente en la URI solicitada
        return strpos($_SERVER['REQUEST_URI'], '/public/') !== false;
    }
}