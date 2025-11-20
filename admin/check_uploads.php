<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "<h1>🔍 Verificar Archivos Subidos</h1>";

try {
    $pdo = new PDO("mysql:host=localhost;dbname=sathya_sai_db", "root", "");
    
    // Verificar noticias
    echo "<h3>📰 Noticias:</h3>";
    $noticias = $pdo->query("SELECT id, titulo, imagen_url FROM noticias WHERE activo = 1")->fetchAll();
    
    foreach ($noticias as $noticia) {
        $existe = $noticia['imagen_url'] && file_exists('../' . $noticia['imagen_url']);
        $status = $existe ? '✅' : '❌';
        echo "$status {$noticia['titulo']} - {$noticia['imagen_url']}<br>";
    }
    
    // Verificar libros
    echo "<h3>📚 Libros:</h3>";
    $libros = $pdo->query("SELECT id, titulo, archivo_url FROM libros WHERE activo = 1")->fetchAll();
    
    foreach ($libros as $libro) {
        $existe = $libro['archivo_url'] && file_exists('../' . $libro['archivo_url']);
        $status = $existe ? '✅' : '❌';
        echo "$status {$libro['titulo']} - {$libro['archivo_url']}<br>";
    }
    
    echo "<h3>🎯 Solución:</h3>";
    echo "1. Asegúrate de que las carpetas de uploads existen y tienen permisos de escritura<br>";
    echo "2. Al subir archivos, verifica que se guarden en la carpeta correcta<br>";
    echo "3. Las rutas deben ser relativas (ej: 'assets/uploads/noticias/imagen.jpg')<br>";
    
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>