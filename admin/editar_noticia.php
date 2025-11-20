<?php 
include '../includes/database.php';
include '../includes/auth.php';
requireAdminAuth();

$admin = getCurrentAdmin();

// Obtener ID de la noticia a editar
if (!isset($_GET['id'])) {
    header("Location: gestionar_noticias.php");
    exit();
}

$noticia_id = $_GET['id'];

// Obtener datos de la noticia
try {
    $query = "SELECT * FROM noticias WHERE id = ? AND activo = 1";
    $stmt = $db->prepare($query);
    $stmt->execute([$noticia_id]);
    $noticia = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$noticia) {
        $_SESSION['error'] = "Noticia no encontrada";
        header("Location: gestionar_noticias.php");
        exit();
    }
} catch(PDOException $e) {
    $_SESSION['error'] = "Error al cargar la noticia: " . $e->getMessage();
    header("Location: gestionar_noticias.php");
    exit();
}

// Procesar actualización
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['actualizar_noticia'])) {
    $titulo = $_POST['titulo'];
    $contenido = $_POST['contenido'];
    $autor = $_POST['autor'];
    $etiquetas = $_POST['etiquetas'] ?? '';
    
    // Manejar nueva imagen si se sube
    $imagen_url = $noticia['imagen_url'];
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] == 0) {
        $uploadDir = '../assets/uploads/noticias/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        $fileName = time() . '_' . basename($_FILES['imagen']['name']);
        $targetPath = $uploadDir . $fileName;
        
        if (move_uploaded_file($_FILES['imagen']['tmp_name'], $targetPath)) {
            // Eliminar imagen anterior si existe
            if ($imagen_url && file_exists($imagen_url)) {
                unlink($imagen_url);
            }
            $imagen_url = $targetPath;
        }
    }
    
    try {
        $query = "UPDATE noticias SET titulo = ?, contenido = ?, imagen_url = ?, autor = ?, etiquetas = ? WHERE id = ?";
        $stmt = $db->prepare($query);
        $stmt->execute([$titulo, $contenido, $imagen_url, $autor, $etiquetas, $noticia_id]);
        
        $_SESSION['success'] = "Noticia actualizada exitosamente";
        header("Location: gestionar_noticias.php");
        exit();
        
    } catch(PDOException $e) {
        $error = "Error al actualizar la noticia: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Noticia - Escuela Sathya Sai</title>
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
                <a href="dashboard.php" class="nav-item">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
                <a href="gestionar_libros.php" class="nav-item">
                    <i class="fas fa-book"></i> Libros
                </a>
                <a href="gestionar_noticias.php" class="nav-item active">
                    <i class="fas fa-newspaper"></i> Noticias
                </a>
                <a href="gestionar_recursos.php" class="nav-item">
                    <i class="fas fa-file"></i> Recursos
                </a>
                <a href="../comunidad.php" class="nav-item">
                    <i class="fas fa-eye"></i> Ver Comunidad
                </a>
                <a href="logout.php" class="nav-item logout">
                    <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                </a>
            </nav>
        </div>
        
        <div class="admin-content">
            <div class="content-header">
                <h1>Editar Noticia</h1>
                <p>Modifica los detalles de la noticia</p>
                <a href="gestionar_noticias.php" class="btn btn-outline">
                    <i class="fas fa-arrow-left"></i> Volver a Noticias
                </a>
            </div>
            
            <?php if(isset($_SESSION['success'])): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> 
                    <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                </div>
            <?php endif; ?>
            
            <?php if(isset($error)): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i> 
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <div class="admin-card">
                <form method="POST" enctype="multipart/form-data" class="admin-form">
                    <div class="form-group">
                        <label for="titulo">Título de la Noticia *</label>
                        <input type="text" id="titulo" name="titulo" required 
                               value="<?php echo htmlspecialchars($noticia['titulo']); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="contenido">Contenido *</label>
                        <textarea id="contenido" name="contenido" rows="8" required><?php echo htmlspecialchars($noticia['contenido']); ?></textarea>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="autor">Autor *</label>
                            <input type="text" id="autor" name="autor" required 
                                   value="<?php echo htmlspecialchars($noticia['autor']); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="etiquetas">Etiquetas</label>
                            <input type="text" id="etiquetas" name="etiquetas" 
                                   value="<?php echo htmlspecialchars($noticia['etiquetas']); ?>"
                                   placeholder="Separadas por comas">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="imagen">Imagen de la Noticia</label>
                        <?php if($noticia['imagen_url']): ?>
                        <div class="current-image">
                            <img src="<?php echo $noticia['imagen_url']; ?>" 
                                 style="max-width: 200px; display: block; margin-bottom: 10px; border-radius: 5px;">
                            <small>Imagen actual</small>
                        </div>
                        <?php endif; ?>
                        <input type="file" id="imagen" name="imagen" accept="image/*">
                        <small>Deja vacío para mantener la imagen actual</small>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" name="actualizar_noticia" class="btn btn-primary">
                            <i class="fas fa-save"></i> Actualizar Noticia
                        </button>
                        <a href="gestionar_noticias.php" class="btn btn-outline">
                            <i class="fas fa-times"></i> Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script>
        // Contador de caracteres
        const contenidoTextarea = document.getElementById('contenido');
        const charCount = document.createElement('div');
        charCount.style.fontSize = '12px';
        charCount.style.color = '#666';
        charCount.style.marginTop = '5px';
        charCount.textContent = contenidoTextarea.value.length + ' caracteres';
        
        contenidoTextarea.parentNode.appendChild(charCount);
        
        contenidoTextarea.addEventListener('input', function() {
            charCount.textContent = this.value.length + ' caracteres';
        });
    </script>
</body>
</html>