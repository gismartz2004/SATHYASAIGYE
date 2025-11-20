<?php include 'includes/database.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comunidad - Escuela Sathya Sai</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css>
    <style>
        .debug-info {
            background: #f8f9fa;
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <main>
        <!-- Hero de Comunidad -->
        <section class="page-hero">
            <div class="container">
                <div class="page-hero-content">
                    <h1>Comunidad Sathya Sai</h1>
                    <p>Compartiendo conocimiento, experiencias y recursos</p>
                </div>
            </div>
        </section>

        <!-- Navegación de Secciones -->
        <section class="section">
            <div class="container">
                <div class="community-nav">
                    <button class="community-tab active" data-tab="libros">Libros y Enseñanzas</button>
                    <button class="community-tab" data-tab="noticias">Noticias</button>
                    <button class="community-tab" data-tab="recursos">Recursos Compartidos</button>
                </div>

                <!-- Sección Libros -->
                <div id="libros" class="community-section active">
                    <div class="section-header">
                        <h2>Libros y Enseñanzas</h2>
                        <p>Material educativo y enseñanzas de la institución</p>
                    </div>
                    
                    <?php
                    // DEBUG: Verificar libros
                    $query = "SELECT * FROM libros WHERE activo = 1 ORDER BY fecha_publicacion DESC";
                    $stmt = $db->prepare($query);
                    $stmt->execute();
                    $libros_count = $stmt->rowCount();
                    ?>
                    
                    <?php if(isset($_GET['debug'])): ?>
                    <div class="debug-info">
                        <strong>DEBUG Libros:</strong> <?php echo $libros_count; ?> libros encontrados
                    </div>
                    <?php endif; ?>
                    
                    <div class="resources-grid">
                        <?php
                        if ($libros_count > 0) {
                            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                $archivo_url = $row['archivo_url'];
                                $archivo_existe = $archivo_url && file_exists('../' . $archivo_url);
                                
                                echo '
                                <div class="resource-card">
                                    <div class="resource-image">
                                        <i class="fas fa-book"></i>
                                    </div>
                                    <div class="resource-content">
                                        <h3>' . htmlspecialchars($row['titulo']) . '</h3>
                                        <p>' . htmlspecialchars($row['descripcion']) . '</p>
                                        <div class="resource-meta">
                                            <span><i class="fas fa-user"></i> ' . htmlspecialchars($row['autor']) . '</span>
                                            <span><i class="fas fa-calendar"></i> ' . date('d M Y', strtotime($row['fecha_publicacion'])) . '</span>';
                                
                                if ($archivo_url && $archivo_existe) {
                                    echo '<span style="color: green;"><i class="fas fa-check"></i> Archivo disponible</span>';
                                } elseif ($archivo_url) {
                                    echo '<span style="color: red;"><i class="fas fa-times"></i> Archivo no encontrado</span>';
                                }
                                
                                echo '</div>';
                                
                                if ($archivo_url && $archivo_existe) {
                                    echo '<a href="' . $archivo_url . '" class="btn btn-primary" download target="_blank">
                                            <i class="fas fa-download"></i> Descargar
                                          </a>';
                                } else if ($archivo_url) {
                                    echo '<button class="btn btn-disabled" disabled>
                                            <i class="fas fa-exclamation-triangle"></i> Archivo no disponible
                                          </button>';
                                }
                                
                                echo '</div></div>';
                            }
                        } else {
                            echo '<div class="empty-state">
                                    <i class="fas fa-book-open"></i>
                                    <h3>No hay libros disponibles</h3>
                                    <p>Próximamente se publicarán nuevos materiales</p>
                                  </div>';
                        }
                        ?>
                    </div>
                </div>

                <!-- Sección Noticias -->
                <div id="noticias" class="community-section">
                    <div class="section-header">
                        <h2>Noticias de la Comunidad</h2>
                        <p>Últimas actualizaciones y anuncios</p>
                    </div>
                    
                    <?php
                    // DEBUG: Verificar noticias
                    $query = "SELECT * FROM noticias WHERE activo = 1 ORDER BY fecha_publicacion DESC";
                    $stmt = $db->prepare($query);
                    $stmt->execute();
                    $noticias_count = $stmt->rowCount();
                    ?>
                    
                    <?php if(isset($_GET['debug'])): ?>
                    <div class="debug-info">
                        <strong>DEBUG Noticias:</strong> <?php echo $noticias_count; ?> noticias encontradas
                    </div>
                    <?php endif; ?>
                    
                    <div class="news-grid">
                        <?php
                        if ($noticias_count > 0) {
                            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                $imagen_url = $row['imagen_url'];
                                $imagen_existe = $imagen_url && file_exists('../' . $imagen_url);
                                
                                echo '
                                <div class="news-card">
                                    <div class="news-image">';
                                
                                if ($imagen_url && $imagen_existe) {
                                    echo '<img src="' . $imagen_url . '" alt="' . htmlspecialchars($row['titulo']) . '" 
                                         onerror="this.style.display=\'none\'; this.nextElementSibling.style.display=\'flex\';">';
                                    echo '<i class="fas fa-newspaper" style="display: none;"></i>';
                                } else {
                                    echo '<i class="fas fa-newspaper"></i>';
                                    if ($imagen_url) {
                                        echo '<div style="font-size: 10px; color: red;">Imagen no encontrada</div>';
                                    }
                                }
                                
                                echo '</div>
                                    <div class="news-content">
                                        <h3>' . htmlspecialchars($row['titulo']) . '</h3>
                                        <p>' . htmlspecialchars(substr($row['contenido'], 0, 150)) . '...</p>
                                        <div class="news-meta">
                                            <span><i class="fas fa-user"></i> ' . htmlspecialchars($row['autor']) . '</span>
                                            <span><i class="fas fa-calendar"></i> ' . date('d M Y', strtotime($row['fecha_publicacion'])) . '</span>
                                        </div>
                                        <button class="btn btn-outline read-more" 
                                                data-content="' . htmlspecialchars($row['contenido']) . '" 
                                                data-title="' . htmlspecialchars($row['titulo']) . '"
                                                data-image="' . ($imagen_existe ? $imagen_url : '') . '">
                                            Leer más
                                        </button>
                                    </div>
                                </div>';
                            }
                        } else {
                            echo '<div class="empty-state">
                                    <i class="fas fa-newspaper"></i>
                                    <h3>No hay noticias disponibles</h3>
                                    <p>Próximamente se publicarán nuevas noticias</p>
                                  </div>';
                        }
                        ?>
                    </div>
                </div>

                <!-- Sección Recursos -->
                <div id="recursos" class="community-section">
                    <div class="section-header">
                        <h2>Recursos Compartidos</h2>
                        <p>Material compartido por la comunidad</p>
                    </div>
                    
                    <?php
                    // DEBUG: Verificar recursos
                    $query = "SELECT * FROM recursos WHERE activo = 1 ORDER BY fecha_subido DESC";
                    $stmt = $db->prepare($query);
                    $stmt->execute();
                    $recursos_count = $stmt->rowCount();
                    ?>
                    
                    <?php if(isset($_GET['debug'])): ?>
                    <div class="debug-info">
                        <strong>DEBUG Recursos:</strong> <?php echo $recursos_count; ?> recursos encontrados
                    </div>
                    <?php endif; ?>
                    
                    <div class="resources-grid">
                        <?php
                        if ($recursos_count > 0) {
                            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                $archivo_url = $row['archivo_url'];
                                $archivo_existe = $archivo_url && file_exists('../' . $archivo_url);
                                $icon = getFileIcon($row['tipo']);
                                
                                echo '
                                <div class="resource-card">
                                    <div class="resource-image">
                                        ' . $icon . '
                                    </div>
                                    <div class="resource-content">
                                        <h3>' . htmlspecialchars($row['titulo']) . '</h3>
                                        <p>' . htmlspecialchars($row['descripcion']) . '</p>
                                        <div class="resource-meta">
                                            <span><i class="fas fa-user"></i> ' . htmlspecialchars($row['subido_por']) . '</span>
                                            <span><i class="fas fa-calendar"></i> ' . date('d M Y', strtotime($row['fecha_subido'])) . '</span>';
                                
                                if ($archivo_url && $archivo_existe) {
                                    echo '<span style="color: green;"><i class="fas fa-check"></i> Disponible</span>';
                                } elseif ($archivo_url) {
                                    echo '<span style="color: red;"><i class="fas fa-times"></i> No encontrado</span>';
                                }
                                
                                echo '</div>';
                                
                                if ($archivo_url && $archivo_existe) {
                                    echo '<a href="' . $archivo_url . '" class="btn btn-primary" download target="_blank">
                                            <i class="fas fa-download"></i> Descargar
                                          </a>';
                                } else if ($archivo_url) {
                                    echo '<button class="btn btn-disabled" disabled>
                                            <i class="fas fa-exclamation-triangle"></i> Archivo no disponible
                                          </button>';
                                }
                                
                                echo '</div></div>';
                            }
                        } else {
                            echo '<div class="empty-state">
                                    <i class="fas fa-share-alt"></i>
                                    <h3>No hay recursos compartidos</h3>
                                    <p>La comunidad aún no ha compartido recursos</p>
                                  </div>';
                        }

                        function getFileIcon($tipo) {
                            switch($tipo) {
                                case 'pdf': return '<i class="fas fa-file-pdf"></i>';
                                case 'doc': case 'docx': return '<i class="fas fa-file-word"></i>';
                                case 'xls': case 'xlsx': return '<i class="fas fa-file-excel"></i>';
                                case 'ppt': case 'pptx': return '<i class="fas fa-file-powerpoint"></i>';
                                case 'zip': case 'rar': return '<i class="fas fa-file-archive"></i>';
                                case 'image': return '<i class="fas fa-file-image"></i>';
                                default: return '<i class="fas fa-file"></i>';
                            }
                        }
                        ?>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Modal mejorado para leer noticias completas -->
    <div id="newsModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="modalTitle"></h3>
                <button class="modal-close">&times;</button>
            </div>
            <div class="modal-body">
                <div id="modalImage" style="text-align: center; margin-bottom: 20px;"></div>
                <p id="modalContent"></p>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>
    
    <script src="js/script.js"></script>
    <script>
        // Comunidad mejorado
        document.addEventListener('DOMContentLoaded', function() {
            // Navegación por pestañas
            const tabs = document.querySelectorAll('.community-tab');
            const sections = document.querySelectorAll('.community-section');

            tabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    const targetTab = this.dataset.tab;
                    
                    // Remover active de todos
                    tabs.forEach(t => t.classList.remove('active'));
                    sections.forEach(s => s.classList.remove('active'));
                    
                    // Agregar active al seleccionado
                    this.classList.add('active');
                    document.getElementById(targetTab).classList.add('active');
                });
            });

            // Modal para noticias
            const modal = document.getElementById('newsModal');
            const readMoreBtns = document.querySelectorAll('.read-more');
            const closeBtn = document.querySelector('.modal-close');
            const modalTitle = document.getElementById('modalTitle');
            const modalContent = document.getElementById('modalContent');
            const modalImage = document.getElementById('modalImage');

            readMoreBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    const title = this.dataset.title;
                    const content = this.dataset.content;
                    const image = this.dataset.image;
                    
                    modalTitle.textContent = title;
                    modalContent.textContent = content;
                    
                    // Mostrar imagen si existe
                    if (image) {
                        modalImage.innerHTML = `<img src="${image}" alt="${title}" style="max-width: 100%; max-height: 300px; border-radius: 5px;">`;
                    } else {
                        modalImage.innerHTML = '';
                    }
                    
                    modal.classList.add('active');
                    document.body.style.overflow = 'hidden';
                });
            });

            // Cerrar modal
            function closeModal() {
                modal.classList.remove('active');
                document.body.style.overflow = 'auto';
            }

            if (closeBtn) {
                closeBtn.addEventListener('click', closeModal);
            }

            // Cerrar al hacer clic fuera del modal
            modal.addEventListener('click', function(e) {
                if (e.target === modal) {
                    closeModal();
                }
            });

            // Cerrar con ESC
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && modal.classList.contains('active')) {
                    closeModal();
                }
            });
        });
    </script>
</body>
</html>