<?php 
// Incluir archivos UNA sola vez
include_once '../includes/config.php';
include_once '../includes/database.php';

// Inicializar base de datos
$database = new Database();
$db = $database->conn;

include_once '../includes/auth.php';

// Verificar autenticación
requireAdminAuth();

// Obtener información del admin actual
$admin = getCurrentAdmin();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Escuela Sathya Sai</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="admin-dashboard">
    <?php include '../includes/header.php'; ?>
    
    <div class="admin-container">
        <div class="admin-sidebar">
            <div class="admin-profile">
                <div class="profile-icon">
                    <i class="fas fa-user-shield"></i>
                </div>
                <h3><?php echo htmlspecialchars($admin['nombre_completo']); ?></h3>
                <p><?php echo htmlspecialchars($admin['username']); ?></p>
                <span class="admin-role"><?php echo htmlspecialchars($admin['rol']); ?></span>
            </div>
            
            <nav class="admin-nav">
                <a href="dashboard.php" class="nav-item active">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
                <a href="gestionar_libros.php" class="nav-item">
                    <i class="fas fa-book"></i> Libros
                </a>
                <a href="gestionar_noticias.php" class="nav-item">
                    <i class="fas fa-newspaper"></i> Noticias
                </a>
                <a href="gestionar_recursos.php" class="nav-item">
                    <i class="fas fa-file"></i> Recursos
                </a>
                
                <a href="logout.php" class="nav-item logout">
                    <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                </a>
            </nav>
        </div>
        
        <div class="admin-content">
            <div class="content-header">
                <h1>Dashboard Administrativo</h1>
                <p>Bienvenido, <?php echo htmlspecialchars($admin['nombre_completo']); ?></p>
            </div>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-book"></i>
                    </div>
                    <div class="stat-info">
                        <h3>
                            <?php
                            $stmt = $db->query("SELECT COUNT(*) FROM libros WHERE activo = 1");
                            echo $stmt->fetchColumn();
                            ?>
                        </h3>
                        <p>Libros</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-newspaper"></i>
                    </div>
                    <div class="stat-info">
                        <h3>
                            <?php
                            $stmt = $db->query("SELECT COUNT(*) FROM noticias WHERE activo = 1");
                            echo $stmt->fetchColumn();
                            ?>
                        </h3>
                        <p>Noticias</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-file"></i>
                    </div>
                    <div class="stat-info">
                        <h3>
                            <?php
                            $stmt = $db->query("SELECT COUNT(*) FROM recursos WHERE activo = 1");
                            echo $stmt->fetchColumn();
                            ?>
                        </h3>
                        <p>Recursos</p>
                    </div>
                </div>
            </div>
            
            <div class="quick-actions">
                <h2>Acciones Rápidas</h2>
                <div class="actions-grid">
                    <a href="gestionar_libros.php" class="action-card">
                        <i class="fas fa-plus"></i>
                        <span>Agregar Libro</span>
                    </a>
                    <a href="gestionar_noticias.php" class="action-card">
                        <i class="fas fa-plus"></i>
                        <span>Crear Noticia</span>
                    </a>
                    <a href="gestionar_recursos.php" class="action-card">
                        <i class="fas fa-plus"></i>
                        <span>Subir Recurso</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>