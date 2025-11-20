<?php
echo "<h1>Diagnóstico del Sistema</h1>";

// Verificar PHP
echo "<h2>Información de PHP</h2>";
echo "PHP Version: " . phpversion() . "<br>";
echo "Extensions: " . implode(", ", get_loaded_extensions()) . "<br>";

// Verificar sesiones
echo "<h2>Sesión</h2>";
echo "Session Status: " . session_status() . "<br>";
echo "Session ID: " . session_id() . "<br>";

// Verificar MySQL
echo "<h2>MySQL</h2>";
try {
    $pdo = new PDO("mysql:host=localhost", "root", "");
    echo "✅ Conexión a MySQL exitosa<br>";
    
    // Verificar si la base de datos existe
    $stmt = $pdo->query("SHOW DATABASES LIKE 'sathya_sai_db'");
    if ($stmt->rowCount() > 0) {
        echo "✅ Base de datos 'sathya_sai_db' existe<br>";
    } else {
        echo "❌ Base de datos 'sathya_sai_db' NO existe<br>";
    }
    
} catch(PDOException $e) {
    echo "❌ Error conectando a MySQL: " . $e->getMessage() . "<br>";
}

// Verificar archivos
echo "<h2>Archivos</h2>";
$files = [
    '../includes/config.php',
    '../includes/database.php', 
    '../includes/auth.php'
];

foreach ($files as $file) {
    if (file_exists($file)) {
        echo "✅ $file existe<br>";
    } else {
        echo "❌ $file NO existe<br>";
    }
}

// Probar conexión específica
echo "<h2>Prueba de Conexión Detallada</h2>";
try {
    $test_pdo = new PDO("mysql:host=localhost;dbname=sathya_sai_db", "root", "");
    $test_pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Verificar tablas
    $tables = $test_pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    echo "Tablas en la base de datos: " . implode(", ", $tables) . "<br>";
    
    // Verificar usuario admin
    $admin_check = $test_pdo->query("SELECT * FROM admin_users")->fetchAll();
    echo "Usuarios admin: " . count($admin_check) . "<br>";
    
} catch(PDOException $e) {
    echo "❌ Error específico: " . $e->getMessage() . "<br>";
}
?>