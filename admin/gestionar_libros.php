<?php 
include '../includes/database.php';
include '../includes/auth.php';
requireAdminAuth();

// Procesar formulario de agregar libro
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['agregar_libro'])) {
    $titulo = $_POST['titulo'];
    $autor = $_POST['autor'];
    $descripcion = $_POST['descripcion'];
    $categoria = $_POST['categoria'];
    
    // Subir archivo
    $archivo_url = '';
    if (isset($_FILES['archivo']) && $_FILES['archivo']['error'] == 0) {
        $uploadDir = '../assets/uploads/libros/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        $fileName = time() . '_' . basename($_FILES['archivo']['name']);
        $targetPath = $uploadDir . $fileName;
        
        if (move_uploaded_file($_FILES['archivo']['tmp_name'], $targetPath)) {
            $archivo_url = $targetPath;
        }
    }
    
    $query = "INSERT INTO libros (titulo, autor, descripcion, archivo_url, categoria) VALUES (?, ?, ?, ?, ?)";
    $stmt = $db->prepare($query);
    $stmt->execute([$titulo, $autor, $descripcion, $archivo_url, $categoria]);
    
    header("Location: gestionar_libros.php?success=1");
    exit();
}

// Eliminar libro
if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];
    $query = "UPDATE libros SET activo = 0 WHERE id = ?";
    $stmt = $db->prepare($query);
    $stmt->execute([$id]);
    
    header("Location: gestionar_libros.php?deleted=1");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestionar Libros - Admin</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="admin-dashboard">
    <?php include '../includes/header.php'; ?>
    
    <div class="admin-container">
        <div class="admin-sidebar">
            <!-- Mismo sidebar que dashboard.php -->
            <div class="admin-profile">
                <div class="profile-icon">
                    <i class="fas fa-user-shield"></i>
                </div>
                <h3>Administrador</h3>
                <p><?php echo $_SESSION['admin_username']; ?></p>
            </div>
            
            <nav class="admin-nav">
                <a href="dashboard.php" class="nav-item">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
                <a href="gestionar_libros.php" class="nav-item active">
                    <i class="fas fa-book"></i> Gestionar Libros
                </a>
                <a href="gestionar_noticias.php" class="nav-item">
                    <i class="fas fa-newspaper"></i> Gestionar Noticias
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
                <h1>Gestionar Libros</h1>
                <p>Agrega y administra los libros de la comunidad</p>
            </div>
            
            <?php if(isset($_GET['success'])): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> Libro agregado exitosamente
                </div>
            <?php endif; ?>
            
            <?php if(isset($_GET['deleted'])): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> Libro eliminado exitosamente
                </div>
            <?php endif; ?>
            
            <div class="admin-card">
                <h2><i class="fas fa-plus"></i> Agregar Nuevo Libro</h2>
                <form method="POST" enctype="multipart/form-data" class="admin-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="titulo">Título del Libro *</label>
                            <input type="text" id="titulo" name="titulo" required>
                        </div>
                        <div class="form-group">
                            <label for="autor">Autor</label>
                            <input type="text" id="autor" name="autor">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="descripcion">Descripción</label>
                        <textarea id="descripcion" name="descripcion" rows="4"></textarea>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="categoria">Categoría</label>
                            <select id="categoria" name="categoria">
                                <option value="Educación">Educación</option>
                                <option value="Valores Humanos">Valores Humanos</option>
                                <option value="Espiritualidad">Espiritualidad</option>
                                <option value="Desarrollo Personal">Desarrollo Personal</option>
                                <option value="Otros">Otros</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="archivo">Archivo (PDF)</label>
                            <input type="file" id="archivo" name="archivo" accept=".pdf">
                        </div>
                    </div>
                    
                    <button type="submit" name="agregar_libro" class="btn btn-primary">
                        <i class="fas fa-save"></i> Guardar Libro
                    </button>
                </form>
            </div>
            
            <div class="admin-card">
                <h2><i class="fas fa-list"></i> Lista de Libros</h2>
                <div class="table-container">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Título</th>
                                <th>Autor</th>
                                <th>Categoría</th>
                                <th>Fecha</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query = "SELECT * FROM libros WHERE activo = 1 ORDER BY fecha_publicacion DESC";
                            $stmt = $db->query($query);
                            
                            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                echo '
                                <tr>
                                    <td>' . htmlspecialchars($row['titulo']) . '</td>
                                    <td>' . htmlspecialchars($row['autor']) . '</td>
                                    <td>' . htmlspecialchars($row['categoria']) . '</td>
                                    <td>' . date('d M Y', strtotime($row['fecha_publicacion'])) . '</td>
                                    <td>
                                        <a href="../comunidad.php" class="btn btn-sm btn-outline" target="_blank">
                                            <i class="fas fa-eye"></i> Ver
                                        </a>
                                        <a href="?eliminar=' . $row['id'] . '" class="btn btn-sm btn-danger" onclick="return confirm(\¿Estás seguro de eliminar este libro?\')">
                                            <i class="fas fa-trash"></i> Eliminar
                                        </a>
                                    </td>
                                </tr>';
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <script src="../js/admin.js"></script>
</body>
</html>