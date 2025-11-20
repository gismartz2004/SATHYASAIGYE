<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "<h1>🧪 Test de la función loginAdmin</h1>";

// Incluir archivos manualmente
include '../includes/database.php';
include '../includes/auth.php';

echo "<h3>Probando función loginAdmin paso a paso:</h3>";

// Test 1: Verificar que la función existe
if (!function_exists('loginAdmin')) {
    die("❌ La función loginAdmin NO existe");
}
echo "✅ La función loginAdmin existe<br>";

// Test 2: Verificar conexión a BD
if (!isset($db)) {
    die("❌ La variable \$db NO está definida");
}
echo "✅ La variable \$db está definida<br>";

// Test 3: Probar consulta directa
try {
    $stmt = $db->prepare("SELECT id, username, password, nombre_completo, rol FROM admin_users WHERE username = ? AND activo = 1");
    $stmt->execute(['admin']);
    
    if ($stmt->rowCount() === 1) {
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);
        echo "✅ Consulta BD exitosa - Usuario encontrado<br>";
        echo "📋 Datos del usuario: ID={$admin['id']}, Usuario={$admin['username']}, Rol={$admin['rol']}<br>";
        
        // Test 4: Verificar contraseña
        $password_verify = password_verify('admin123', $admin['password']);
        echo "🔐 Verificación de contraseña: " . ($password_verify ? '✅ CORRECTA' : '❌ INCORRECTA') . "<br>";
        
        if ($password_verify) {
            // Test 5: Llamar a la función loginAdmin
            echo "<h3>🧪 Ejecutando loginAdmin('admin', 'admin123'):</h3>";
            $result = loginAdmin('admin', 'admin123');
            
            echo "📊 Resultado: ";
            var_dump($result);
            
            if ($result['success']) {
                echo "🎉 ¡Login exitoso!<br>";
                echo "🔍 Variables de sesión establecidas:<br>";
                echo "- admin_logged_in: " . (isset($_SESSION['admin_logged_in']) ? '✅' : '❌') . "<br>";
                echo "- admin_username: " . ($_SESSION['admin_username'] ?? 'NO') . "<br>";
            } else {
                echo "❌ Login fallido: " . $result['message'] . "<br>";
            }
        }
    } else {
        echo "❌ Usuario no encontrado en BD<br>";
    }
    
} catch (Exception $e) {
    echo "💥 Error durante el test: " . $e->getMessage() . "<br>";
    echo "📂 Archivo: " . $e->getFile() . "<br>";
    echo "📄 Línea: " . $e->getLine() . "<br>";
}
?>