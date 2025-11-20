<?php 
// Incluir archivos
include '../includes/config.php'; 
include '../includes/database.php';
include '../includes/auth.php';

// Si ya está logueado, redirigir
if (isAdminLoggedIn()) {
    header("Location: dashboard.php");
    exit();
}

$error = '';
$success = '';

// Procesar formulario de login
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // DEBUG
    error_log("=== INTENTO DE LOGIN ===");
    error_log("Usuario: " . $username);
    error_log("Contraseña: " . $password);
    
    $result = loginAdmin($username, $password);
    
    if ($result['success']) {
        // Login exitoso
        $redirect_url = $_SESSION['redirect_url'] ?? 'dashboard.php';
        unset($_SESSION['redirect_url']);
        header("Location: " . $redirect_url);
        exit();
    } else {
        $error = $result['message'];
        error_log("Login fallido: " . $result['message']);
    }
}

// Mostrar mensaje de logout
if (isset($_GET['logout']) && $_GET['logout'] == '1') {
    $success = 'Sesión cerrada exitosamente';
}

// Verificar contraseña del admin (DEBUG)
try {
    $stmt = $db->prepare("SELECT username, password FROM admin_users WHERE username = 'admin'");
    $stmt->execute();
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($admin) {
        error_log("Admin en BD - Usuario: " . $admin['username']);
        error_log("Admin en BD - Hash: " . $admin['password']);
        error_log("Verificación con 'admin123': " . (password_verify('admin123', $admin['password']) ? 'TRUE' : 'FALSE'));
    }
} catch(Exception $e) {
    error_log("Error verificando admin: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Escuela Sathya Sai</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .debug-panel {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            padding: 15px;
            margin-bottom: 20px;
            font-family: monospace;
            font-size: 12px;
        }
    </style>
</head>
<body class="admin-login">
    <div class="login-container">
        
        <!-- Panel de Debug -->
        <?php if(isset($_GET['debug'])): ?>
        <div class="debug-panel">
            <strong>DEBUG INFO:</strong><br>
            Session ID: <?php echo session_id(); ?><br>
            DB Connection: <?php echo isset($db) ? '✅ Connected' : '❌ Not connected'; ?><br>
            Admin in DB: <?php 
                try {
                    $check = $db->query("SELECT username FROM admin_users WHERE username = 'admin'")->fetch();
                    echo $check ? '✅ Exists' : '❌ Not exists';
                } catch(Exception $e) {
                    echo 'Error: ' . $e->getMessage();
                }
            ?>
        </div>
        <?php endif; ?>

        <div class="login-card">
            <div class="login-header">
                <div class="login-logo">
                    <i class="fas fa-user-shield"></i>
                </div>
                <h1>Panel Administrativo</h1>
                <p>Escuela Sathya Sai - Guayaquil</p>
            </div>
            
            <?php if($error): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo htmlspecialchars($error); ?>
                    
                    <!-- Información adicional para debug -->
                    <?php if(isset($_GET['debug'])): ?>
                        <br><small>Revisa los logs del servidor para más detalles</small>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            
            <?php if($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" class="login-form">
                <div class="form-group">
                    <label for="username">
                        <i class="fas fa-user"></i> Usuario
                    </label>
                    <input 
                        type="text" 
                        id="username" 
                        name="username" 
                        required 
                        value="admin"
                        autocomplete="username"
                    >
                </div>
                
                <div class="form-group">
                    <label for="password">
                        <i class="fas fa-key"></i> Contraseña
                    </label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        required 
                        value="admin123"
                        autocomplete="current-password"
                    >
                </div>
                
                <button type="submit" class="btn btn-primary btn-block">
                    <i class="fas fa-sign-in-alt"></i> Iniciar Sesión
                </button>
            </form>
            
            <div class="login-footer">
                <div class="demo-credentials">
                    <h4>Credenciales por defecto:</h4>
                    <div class="credential-item">
                        <strong>Usuario:</strong> admin
                    </div>
                    <div class="credential-item">
                        <strong>Contraseña:</strong> admin123
                    </div>
                </div>
                
                <div class="help-links">
                    <a href="login.php?debug=1" style="color: #666; font-size: 12px;">
                        <i class="fas fa-bug"></i> Modo Debug
                    </a>
                </div>
            </div>
        </div>
        
        <div class="login-back-link">
            <a href="../index.php">
                <i class="fas fa-arrow-left"></i>
                Volver al sitio principal
            </a>
        </div>
    </div>

    <script>
        // Prevenir reenvío del formulario
        if (window.history.replaceState) {
            window.history.replaceState(null, null, window.location.href);
        }
    </script>
</body>
</html>