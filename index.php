<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Escuela Sathya Sai - Guayaquil</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/gallery.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <main>
        <!-- Sección Hero con imagen de fondo -->
        <section id="inicio" class="hero">
            <div class="hero-background">
                <div class="hero-overlay"></div>
            </div>
            <div class="hero-content">
                <div class="hero-text">
                    <h1 class="hero-title">Escuela Sathya Sai</h1>
                    <h2 class="hero-subtitle">Guayaquil - Ecuador</h2>
                    <p class="hero-description">Formando líderes con valores humanos para un mundo mejor</p>
                    <div class="hero-buttons">
                        <a href="#conocenos" class="btn btn-primary">Conoce más</a>
                        <a href="eventos.php" class="btn btn-secondary">Ver Eventos</a>
                    </div>
                </div>
                <div class="hero-stats">
                    <div class="stat-item">
                        <span class="stat-number">25+</span>
                        <span class="stat-label">Años de Experiencia</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">500+</span>
                        <span class="stat-label">Estudiantes</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">50+</span>
                        <span class="stat-label">Docentes</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Sección Conócenos -->
        <section id="conocenos" class="section">
            <div class="container">
                <div class="section-header">
                    <h2>Conócenos</h2>
                    <p>Una institución comprometida con la excelencia educativa y los valores humanos</p>
                </div>
                <div class="about-grid">
                    <div class="about-card">
                        <div class="card-icon">
                            <i class="fas fa-bullseye"></i>
                        </div>
                        <h3>Nuestra Misión</h3>
                        <p>Formar integralmente a nuestros estudiantes mediante la educación en valores humanos, desarrollando su potencial académico, espiritual y social.</p>
                    </div>
                    <div class="about-card">
                        <div class="card-icon">
                            <i class="fas fa-eye"></i>
                        </div>
                        <h3>Nuestra Visión</h3>
                        <p>Ser reconocidos como una institución educativa líder que forma ciudadanos ejemplares comprometidos con la transformación positiva de la sociedad.</p>
                    </div>
                    <div class="about-card">
                        <div class="card-icon">
                            <i class="fas fa-heart"></i>
                        </div>
                        <h3>Valores Fundamentales</h3>
                        <p>Verdad, Rectitud, Paz, Amor y No Violencia son los pilares fundamentales de nuestra filosofía educativa.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Galería con Carrusel -->
        <section id="galeria" class="section bg-light">
            <div class="container">
                <div class="section-header">
                    <h2>Galería Institucional</h2>
                    <p>Momentos especiales de nuestra comunidad educativa</p>
                </div>
                <div class="gallery-carousel">
                    <div class="carousel-container">
                        <div class="carousel-track">
                            <!-- Las imágenes se agregarán dinámicamente con JavaScript -->
                        </div>
                    </div>
                    <div class="carousel-controls">
                        <button class="carousel-btn prev-btn">
                            <i class="fas fa-chevron-left"></i>
                        </button>
                        <button class="carousel-btn next-btn">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>
                    <div class="carousel-dots"></div>
                </div>
            </div>
        </section>

        <!-- Sección Repositorio de Proyectos -->
        <section id="proyectos" class="section">
            <div class="container">
                <div class="section-header">
                    <h2>Repositorio de Proyectos</h2>
                    <p>Innovación y creatividad en acción</p>
                </div>
                <div class="projects-grid">
                    <div class="project-card">
                        <div class="project-image">
                            <i class="fas fa-flask"></i>
                        </div>
                        <h3>Proyectos Académicos</h3>
                        <p>Investigaciones y trabajos realizados por nuestros estudiantes en diversas áreas del conocimiento.</p>
                        <a href="#" class="btn btn-outline">Ver proyectos</a>
                    </div>
                    <div class="project-card">
                        <div class="project-image">
                            <i class="fas fa-hands-helping"></i>
                        </div>
                        <h3>Proyectos Sociales</h3>
                        <p>Iniciativas de servicio a la comunidad desarrolladas por nuestros estudiantes y docentes.</p>
                        <a href="#" class="btn btn-outline">Ver proyectos</a>
                    </div>
                    <div class="project-card">
                        <div class="project-image">
                            <i class="fas fa-leaf"></i>
                        </div>
                        <h3>Proyectos Ambientales</h3>
                        <p>Programas de conservación y cuidado del medio ambiente implementados en nuestra institución.</p>
                        <a href="#" class="btn btn-outline">Ver proyectos</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Sección Eventos Destacados -->
        <section id="eventos-destacados" class="section bg-light">
            <div class="container">
                <div class="section-header">
                    <h2>Próximos Eventos</h2>
                    <p>Participa en nuestras actividades y eventos especiales</p>
                </div>
                <div class="events-preview">
                    <div class="event-card featured">
                        <div class="event-date">
                            <span class="day">15</span>
                            <span class="month">Oct</span>
                        </div>
                        <div class="event-content">
                            <h3>Día de Valores Humanos</h3>
                            <p>Celebración especial enfocada en la práctica de los cinco valores humanos fundamentales.</p>
                            <div class="event-meta">
                                <span><i class="fas fa-clock"></i> 9:00 AM - 1:00 PM</span>
                                <span><i class="fas fa-map-marker-alt"></i> Auditorio Principal</span>
                            </div>
                        </div>
                    </div>
                    <div class="events-list">
                        <div class="event-card">
                            <div class="event-date">
                                <span class="day">22</span>
                                <span class="month">Oct</span>
                            </div>
                            <div class="event-content">
                                <h3>Feria Científica Anual</h3>
                                <p>Exhibición de proyectos científicos y tecnológicos.</p>
                            </div>
                        </div>
                        <div class="event-card">
                            <div class="event-date">
                                <span class="day">05</span>
                                <span class="month">Nov</span>
                            </div>
                            <div class="event-content">
                                <h3>Concierto de Música Clásica</h3>
                                <p>Presentación del coro y orquesta de la escuela.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="text-center">
                    <a href="eventos.php" class="btn btn-primary">Ver Todos los Eventos</a>
                </div>
            </div>
        </section>
    </main>

    <?php include 'includes/footer.php'; ?>
    
    <script src="js/script.js"></script>
    <script src="js/gallery.js"></script>
</body>
</html>