<?php
// Conectar a la base de datos
try {
    $pdo = new PDO("mysql:host=localhost;dbname=sathya_sai_db", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Resetear contraseña del admin
    $new_password = 'admin123';
    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
    
    $stmt = $pdo->prepare("UPDATE admin_users SET password = ? WHERE username = 'admin'");
    $stmt->execute([$hashed_password]);
    
    echo "<h1>✅ Contraseña Resetada</h1>";
    echo "<p>La contraseña del usuario 'admin' ha sido resetada a: <strong>admin123</strong></p>";
    echo "<p>Hash generado: " . $hashed_password . "</p>";
    echo "<p><a href='login.php'>Ir al Login</a></p>";
    
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>