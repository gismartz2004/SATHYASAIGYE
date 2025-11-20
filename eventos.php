<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eventos - Escuela Sathya Sai</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/gallery.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <main>
        <!-- Hero de Eventos -->
        <section class="page-hero">
            <div class="container">
                <div class="page-hero-content">
                    <h1>Eventos y Actividades</h1>
                    <p>Descubre todos los eventos especiales de nuestra institución</p>
                </div>
            </div>
        </section>

        <!-- Filtros de Eventos -->
        <section class="section">
            <div class="container">
                <div class="events-filters">
                    <button class="filter-btn active" data-filter="all">Todos</button>
                    <button class="filter-btn" data-filter="academico">Académicos</button>
                    <button class="filter-btn" data-filter="cultural">Culturales</button>
                    <button class="filter-btn" data-filter="deportivo">Deportivos</button>
                    <button class="filter-btn" data-filter="social">Sociales</button>
                </div>

                <!-- Lista de Eventos -->
                <div class="events-grid" id="events-container">
                    <!-- Evento 1 -->
                    <div class="event-card-large" data-category="academico">
                        <div class="event-image">
                            <img src="assets/images/evento-ciencia.jpg" alt="Feria Científica">
                            <div class="event-date-large">
                                <span class="day">22</span>
                                <span class="month">Oct</span>
                            </div>
                        </div>
                        <div class="event-content-large">
                            <span class="event-category">Académico</span>
                            <h3>Feria Científica Anual 2024</h3>
                            <p>Exhibición de proyectos científicos y tecnológicos innovadores desarrollados por nuestros estudiantes. Participa y descubre el talento joven.</p>
                            <div class="event-meta-large">
                                <div class="meta-item">
                                    <i class="fas fa-clock"></i>
                                    <span>8:00 AM - 3:00 PM</span>
                                </div>
                                <div class="meta-item">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <span>Patio Central</span>
                                </div>
                                <div class="meta-item">
                                    <i class="fas fa-users"></i>
                                    <span>Abierto al público</span>
                                </div>
                            </div>
                            <div class="event-actions">
                                <button class="btn btn-primary">Inscribirse</button>
                                <button class="btn btn-outline">Más información</button>
                            </div>
                        </div>
                    </div>

                    <!-- Evento 2 -->
                    <div class="event-card-large" data-category="cultural">
                        <div class="event-image">
                            <img src="assets/images/evento-musica.jpg" alt="Concierto de Música">
                            <div class="event-date-large">
                                <span class="day">05</span>
                                <span class="month">Nov</span>
                            </div>
                        </div>
                        <div class="event-content-large">
                            <span class="event-category">Cultural</span>
                            <h3>Concierto de Música Clásica</h3>
                            <p>El coro y orquesta de la escuela presentan un repertorio de obras clásicas y contemporáneas. Una noche llena de armonía y talento.</p>
                            <div class="event-meta-large">
                                <div class="meta-item">
                                    <i class="fas fa-clock"></i>
                                    <span>4:00 PM - 6:00 PM</span>
                                </div>
                                <div class="meta-item">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <span>Auditorio Principal</span>
                                </div>
                                <div class="meta-item">
                                    <i class="fas fa-users"></i>
                                    <span>Entrada gratuita</span>
                                </div>
                            </div>
                            <div class="event-actions">
                                <button class="btn btn-primary">Reservar Asiento</button>
                                <button class="btn btn-outline">Más información</button>
                            </div>
                        </div>
                    </div>

                    <!-- Evento 3 -->
                    <div class="event-card-large" data-category="social">
                        <div class="event-image">
                            <img src="assets/images/evento-valores.jpg" alt="Día de Valores">
                            <div class="event-date-large">
                                <span class="day">15</span>
                                <span class="month">Oct</span>
                            </div>
                        </div>
                        <div class="event-content-large">
                            <span class="event-category">Social</span>
                            <h3>Día de Valores Humanos</h3>
                            <p>Celebración especial enfocada en la práctica de los cinco valores humanos fundamentales: Verdad, Rectitud, Paz, Amor y No Violencia.</p>
                            <div class="event-meta-large">
                                <div class="meta-item">
                                    <i class="fas fa-clock"></i>
                                    <span>9:00 AM - 1:00 PM</span>
                                </div>
                                <div class="meta-item">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <span>Canchas Deportivas</span>
                                </div>
                                <div class="meta-item">
                                    <i class="fas fa-users"></i>
                                    <span>Toda la comunidad</span>
                                </div>
                            </div>
                            <div class="event-actions">
                                <button class="btn btn-primary">Participar</button>
                                <button class="btn btn-outline">Más información</button>
                            </div>
                        </div>
                    </div>

                    <!-- Evento 4 -->
                    <div class="event-card-large" data-category="deportivo">
                        <div class="event-image">
                            <img src="assets/images/evento-deporte.jpg" alt="Torneo Deportivo">
                            <div class="event-date-large">
                                <span class="day">12</span>
                                <span class="month">Nov</span>
                            </div>
                        </div>
                        <div class="event-content-large">
                            <span class="event-category">Deportivo</span>
                            <h3>Torneo Interescolar de Fútbol</h3>
                            <p>Competencia deportiva que promueve el trabajo en equipo, la disciplina y la sana competencia entre instituciones educativas.</p>
                            <div class="event-meta-large">
                                <div class="meta-item">
                                    <i class="fas fa-clock"></i>
                                    <span>8:00 AM - 5:00 PM</span>
                                </div>
                                <div class="meta-item">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <span>Estadio de la Escuela</span>
                                </div>
                                <div class="meta-item">
                                    <i class="fas fa-users"></i>
                                    <span>Equipos participantes</span>
                                </div>
                            </div>
                            <div class="event-actions">
                                <button class="btn btn-primary">Inscribir Equipo</button>
                                <button class="btn btn-outline">Más información</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Calendario de Eventos -->
        <section class="section bg-light">
            <div class="container">
                <div class="section-header">
                    <h2>Calendario de Eventos</h2>
                    <p>Planifica tu participación en nuestras actividades</p>
                </div>
                <div class="calendar-container">
                    <div class="calendar-header">
                        <button class="calendar-nav">
                            <i class="fas fa-chevron-left"></i>
                        </button>
                        <h3>Octubre 2024</h3>
                        <button class="calendar-nav">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>
                    <div class="calendar-grid">
                        <div class="calendar-weekdays">
                            <div>Lun</div>
                            <div>Mar</div>
                            <div>Mié</div>
                            <div>Jue</div>
                            <div>Vie</div>
                            <div>Sáb</div>
                            <div>Dom</div>
                        </div>
                        <div class="calendar-days">
                            <!-- Los días se generarán con JavaScript -->
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <?php include 'includes/footer.php'; ?>
    
    <script src="js/script.js"></script>
    <script src="js/gallery.js"></script>
</body>
</html>