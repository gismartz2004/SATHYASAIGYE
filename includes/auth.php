<?php
// Verificar si las funciones ya están definidas
if (!function_exists('isAdminLoggedIn')) {

function isAdminLoggedIn() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

function requireAdminAuth($redirect_url = 'login.php') {
    if (!isAdminLoggedIn()) {
        $_SESSION['redirect_url'] = $_SERVER['REQUEST_URI'];
        header("Location: " . $redirect_url);
        exit();
    }
}

function loginAdmin($username, $password) {
    global $db;
    
    // Limpiar inputs
    $username = trim($username);
    $password = trim($password);
    
    if (empty($username) || empty($password)) {
        return ['success' => false, 'message' => 'Usuario y contraseña son requeridos'];
    }
    
    try {
        // Primero verificar si las columnas adicionales existen
        $check_columns = true;
        try {
            $test_stmt = $db->query("SELECT nombre_completo, rol FROM admin_users LIMIT 1");
        } catch (PDOException $e) {
            $check_columns = false;
        }
        
        // Construir query según las columnas disponibles
        if ($check_columns) {
            $sql = "SELECT id, username, password, nombre_completo, rol FROM admin_users WHERE username = ? AND activo = 1";
        } else {
            $sql = "SELECT id, username, password FROM admin_users WHERE username = ? AND activo = 1";
        }
        
        $stmt = $db->prepare($sql);
        $stmt->execute([$username]);
        
        if ($stmt->rowCount() === 1) {
            $admin = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (password_verify($password, $admin['password'])) {
                // Establecer sesión con datos disponibles
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_username'] = $admin['username'];
                
                // Si existen las columnas adicionales, usarlas
                if (isset($admin['nombre_completo'])) {
                    $_SESSION['admin_nombre'] = $admin['nombre_completo'];
                } else {
                    $_SESSION['admin_nombre'] = 'Administrador'; // Valor por defecto
                }
                
                if (isset($admin['rol'])) {
                    $_SESSION['admin_rol'] = $admin['rol'];
                } else {
                    $_SESSION['admin_rol'] = 'admin'; // Valor por defecto
                }
                
                return ['success' => true, 'message' => 'Login exitoso'];
            } else {
                return ['success' => false, 'message' => 'Usuario o contraseña incorrectos'];
            }
        } else {
            return ['success' => false, 'message' => 'Usuario o contraseña incorrectos'];
        }
        
    } catch (PDOException $e) {
        error_log("Error en login: " . $e->getMessage());
        return ['success' => false, 'message' => 'Error del sistema. Intente más tarde.'];
    }
}

function logoutAdmin() {
    // Limpiar todas las variables de sesión
    $_SESSION = array();
    
    // Destruir la sesión
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    
    session_destroy();
}

function getCurrentAdmin() {
    if (!isAdminLoggedIn()) {
        return null;
    }
    
    return [
        'id' => $_SESSION['admin_id'],
        'username' => $_SESSION['admin_username'],
        'nombre_completo' => $_SESSION['admin_nombre'] ?? 'Administrador',
        'rol' => $_SESSION['admin_rol'] ?? 'admin'
    ];
}

} // Fin del if !function_exists
?>