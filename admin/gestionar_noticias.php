<?php 
include '../includes/database.php';
include '../includes/auth.php';
requireAdminAuth();

$admin = getCurrentAdmin();
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['agregar_noticia'])) {
    $titulo = $_POST['titulo'];
    $contenido = $_POST['contenido'];
    $autor = $_POST['autor'];
    $etiquetas = $_POST['etiquetas'] ?? '';
    
    // Subir imagen si se proporciona
    $imagen_url = '';
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] == 0) {
        $uploadDir = '../assets/uploads/noticias/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        // Validar tipo de archivo
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $fileType = $_FILES['imagen']['type'];
        
        if (in_array($fileType, $allowedTypes)) {
            // Generar nombre único
            $fileExtension = pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION);
            $fileName = uniqid() . '_' . date('Ymd') . '.' . $fileExtension;
            $targetPath = $uploadDir . $fileName;
            
            if (move_uploaded_file($_FILES['imagen']['tmp_name'], $targetPath)) {
                $imagen_url = 'assets/uploads/noticias/' . $fileName; // Ruta relativa
                echo "<script>console.log('Imagen subida: $imagen_url');</script>";
            } else {
                $error = "Error al subir la imagen";
            }
        } else {
            $error = "Tipo de archivo no permitido. Use JPG, PNG o GIF.";
        }
    }
    
    if (!isset($error)) {
        try {
            $query = "INSERT INTO noticias (titulo, contenido, imagen_url, autor, etiquetas) VALUES (?, ?, ?, ?, ?)";
            $stmt = $db->prepare($query);
            $stmt->execute([$titulo, $contenido, $imagen_url, $autor, $etiquetas]);
            
            $_SESSION['success'] = "Noticia publicada exitosamente";
            header("Location: gestionar_noticias.php");
            exit();
            
        } catch(PDOException $e) {
            $error = "Error al publicar la noticia: " . $e->getMessage();
        }
    }
}
// Procesar formulario de agregar noticia
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['agregar_noticia'])) {
    $titulo = $_POST['titulo'];
    $contenido = $_POST['contenido'];
    $autor = $_POST['autor'];
    $etiquetas = $_POST['etiquetas'] ?? '';
    
    // Subir imagen si se proporciona
    $imagen_url = '';
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] == 0) {
        $uploadDir = '../assets/uploads/noticias/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        $fileName = time() . '_' . basename($_FILES['imagen']['name']);
        $targetPath = $uploadDir . $fileName;
        
        if (move_uploaded_file($_FILES['imagen']['tmp_name'], $targetPath)) {
            $imagen_url = $targetPath;
        }
    }
    
    try {
        $query = "INSERT INTO noticias (titulo, contenido, imagen_url, autor, etiquetas) VALUES (?, ?, ?, ?, ?)";
        $stmt = $db->prepare($query);
        $stmt->execute([$titulo, $contenido, $imagen_url, $autor, $etiquetas]);
        
        $_SESSION['success'] = "Noticia publicada exitosamente";
        header("Location: gestionar_noticias.php");
        exit();
        
    } catch(PDOException $e) {
        $error = "Error al publicar la noticia: " . $e->getMessage();
    }
}

// Eliminar noticia
if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];
    
    try {
        $query = "UPDATE noticias SET activo = 0 WHERE id = ?";
        $stmt = $db->prepare($query);
        $stmt->execute([$id]);
        
        $_SESSION['success'] = "Noticia eliminada exitosamente";
        header("Location: gestionar_noticias.php");
        exit();
        
    } catch(PDOException $e) {
        $error = "Error al eliminar la noticia: " . $e->getMessage();
    }
}

// Obtener noticias para mostrar
$query = "SELECT * FROM noticias WHERE activo = 1 ORDER BY fecha_publicacion DESC";
$stmt = $db->query($query);
$noticias = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestionar Noticias - Escuela Sathya Sai</title>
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
                <h1>Gestionar Noticias</h1>
                <p>Crea y administra las noticias de la comunidad</p>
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
            
            <!-- Formulario para agregar noticia -->
            <div class="admin-card">
                <h2><i class="fas fa-plus"></i> Publicar Nueva Noticia</h2>
                <form method="POST" enctype="multipart/form-data" class="admin-form">
                    <div class="form-group">
                        <label for="titulo">Título de la Noticia *</label>
                        <input type="text" id="titulo" name="titulo" required placeholder="Ingresa el título de la noticia">
                    </div>
                    
                    <div class="form-group">
                        <label for="contenido">Contenido *</label>
                        <textarea id="contenido" name="contenido" rows="8" required placeholder="Escribe el contenido completo de la noticia"></textarea>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="autor">Autor *</label>
                            <input type="text" id="autor" name="autor" required value="<?php echo htmlspecialchars($admin['nombre_completo']); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="etiquetas">Etiquetas</label>
                            <input type="text" id="etiquetas" name="etiquetas" placeholder="Separadas por comas (ej: evento, deportes, cultura)">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="imagen">Imagen de la Noticia</label>
                        <input type="file" id="imagen" name="imagen" accept="image/*">
                        <small>Formatos aceptados: JPG, PNG, GIF. Tamaño máximo: 2MB</small>
                    </div>
                    
                    <button type="submit" name="agregar_noticia" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i> Publicar Noticia
                    </button>
                </form>
            </div>
            
            <!-- Lista de noticias existentes -->
            <div class="admin-card">
                <h2><i class="fas fa-list"></i> Noticias Publicadas (<?php echo count($noticias); ?>)</h2>
                
                <?php if(count($noticias) > 0): ?>
                <div class="table-container">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Título</th>
                                <th>Autor</th>
                                <th>Fecha</th>
                                <th>Etiquetas</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($noticias as $noticia): ?>
                            <tr>
                                <td>
                                    <strong><?php echo htmlspecialchars($noticia['titulo']); ?></strong>
                                    <?php if($noticia['imagen_url']): ?>
                                        <br><small><i class="fas fa-image"></i> Con imagen</small>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($noticia['autor']); ?></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($noticia['fecha_publicacion'])); ?></td>
                                <td>
                                    <?php if($noticia['etiquetas']): ?>
                                        <?php 
                                        $tags = explode(',', $noticia['etiquetas']);
                                        foreach($tags as $tag): 
                                        ?>
                                            <span class="tag"><?php echo trim($tag); ?></span>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <span class="text-muted">Sin etiquetas</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="../comunidad.php" class="btn btn-sm btn-outline" target="_blank">
                                            <i class="fas fa-eye"></i> Ver
                                        </a>
                                        <a href="editar_noticia.php?id=<?php echo $noticia['id']; ?>" class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i> Editar
                                        </a>
                                        <a href="?eliminar=<?php echo $noticia['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro de eliminar esta noticia?')">
                                            <i class="fas fa-trash"></i> Eliminar
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-newspaper"></i>
                    <h3>No hay noticias publicadas</h3>
                    <p>Comienza publicando tu primera noticia usando el formulario superior.</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <script>
        // Contador de caracteres para el contenido
        const contenidoTextarea = document.getElementById('contenido');
        const charCount = document.createElement('div');
        charCount.style.fontSize = '12px';
        charCount.style.color = '#666';
        charCount.style.marginTop = '5px';
        charCount.textContent = '0 caracteres';
        
        contenidoTextarea.parentNode.appendChild(charCount);
        
        contenidoTextarea.addEventListener('input', function() {
            charCount.textContent = this.value.length + ' caracteres';
        });
        
        // Previsualización de imagen
        const imagenInput = document.getElementById('imagen');
        const previewContainer = document.createElement('div');
        previewContainer.style.marginTop = '10px';
        imagenInput.parentNode.appendChild(previewContainer);
        
        imagenInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewContainer.innerHTML = `
                        <img src="${e.target.result}" style="max-width: 200px; max-height: 150px; border-radius: 5px; border: 1px solid #ddd;">
                        <br><small>Vista previa</small>
                    `;
                }
                reader.readAsDataURL(file);
            }
        });
    </script>
</body>
</html>