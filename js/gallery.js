// Galería con Carrusel
document.addEventListener('DOMContentLoaded', function() {
    initializeCarousel();
    initializeEventFilters();
    initializeCalendar();
});

// Carrusel de Galería
function initializeCarousel() {
    const carouselTrack = document.querySelector('.carousel-track');
    const carouselDots = document.querySelector('.carousel-dots');
    const prevBtn = document.querySelector('.prev-btn');
    const nextBtn = document.querySelector('.next-btn');
    
    if (!carouselTrack) return;

    // Datos de ejemplo para las imágenes de la galería
    const galleryData = [
        {
            image: 'img/img1.jpeg',
            title: 'Acto de Graduación 2024',
            description: 'Nuestros estudiantes celebran su graduación'
        },
        {
            image: 'img/img2.jpeg',
            title: 'Feria Científica',
            description: 'Proyectos innovadores de nuestros estudiantes'
        },
        {
            image: 'img/img3.jpeg',
            title: 'Evento Deportivo',
            description: 'Competencias y actividades deportivas'
        },
        {
            image: 'img/img4.jpg',
            title: 'Actividad Cultural',
            description: 'Presentaciones artísticas y musicales'
        },
        {
            image: 'img/img4.jpg',
            title: 'Voluntariado Social',
            description: 'Servicio a la comunidad'
        }
    ];

    let currentSlide = 0;

    // Crear slides
    galleryData.forEach((item, index) => {
        const slide = document.createElement('div');
        slide.className = 'carousel-slide';
        slide.innerHTML = `
            <img src="${item.image}" alt="${item.title}" class="carousel-image">
            <div class="carousel-caption">
                <h3>${item.title}</h3>
                <p>${item.description}</p>
            </div>
        `;
        carouselTrack.appendChild(slide);

        // Crear dots
        const dot = document.createElement('button');
        dot.className = `carousel-dot ${index === 0 ? 'active' : ''}`;
        dot.addEventListener('click', () => goToSlide(index));
        carouselDots.appendChild(dot);
    });

    const slides = document.querySelectorAll('.carousel-slide');
    const dots = document.querySelectorAll('.carousel-dot');

    function goToSlide(slideIndex) {
        currentSlide = slideIndex;
        carouselTrack.style.transform = `translateX(-${currentSlide * 100}%)`;
        
        // Actualizar dots activos
        dots.forEach((dot, index) => {
            dot.classList.toggle('active', index === currentSlide);
        });
    }

    function nextSlide() {
        currentSlide = (currentSlide + 1) % slides.length;
        goToSlide(currentSlide);
    }

    function prevSlide() {
        currentSlide = (currentSlide - 1 + slides.length) % slides.length;
        goToSlide(currentSlide);
    }

    // Event listeners
    if (nextBtn) nextBtn.addEventListener('click', nextSlide);
    if (prevBtn) prevBtn.addEventListener('click', prevSlide);

    // Auto avanzar cada 5 segundos
    setInterval(nextSlide, 5000);

    // Keyboard navigation
    document.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowLeft') prevSlide();
        if (e.key === 'ArrowRight') nextSlide();
    });
}

// Filtros de Eventos
function initializeEventFilters() {
    const filterBtns = document.querySelectorAll('.filter-btn');
    const eventCards = document.querySelectorAll('.event-card-large');

    if (filterBtns.length === 0) return;

    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            // Remover active de todos los botones
            filterBtns.forEach(b => b.classList.remove('active'));
            // Agregar active al botón clickeado
            this.classList.add('active');

            const filter = this.dataset.filter;

            eventCards.forEach(card => {
                if (filter === 'all' || card.dataset.category === filter) {
                    card.style.display = 'grid';
                    setTimeout(() => {
                        card.style.opacity = '1';
                        card.style.transform = 'translateY(0)';
                    }, 100);
                } else {
                    card.style.opacity = '0';
                    card.style.transform = 'translateY(20px)';
                    setTimeout(() => {
                        card.style.display = 'none';
                    }, 300);
                }
            });
        });
    });
}

// Calendario de Eventos
function initializeCalendar() {
    const calendarDays = document.querySelector('.calendar-days');
    if (!calendarDays) return;

    // Datos de ejemplo para eventos en el calendario
    const eventDates = {
        '2024-10-15': 'Día de Valores Humanos',
        '2024-10-22': 'Feria Científica',
        '2024-11-05': 'Concierto de Música',
        '2024-11-12': 'Torneo Deportivo'
    };

    // Generar calendario para octubre 2024
    const year = 2024;
    const month = 9; // Octubre (0-indexed)
    const firstDay = new Date(year, month, 1).getDay();
    const daysInMonth = new Date(year, month + 1, 0).getDate();

    // Ajustar firstDay para que la semana empiece en lunes
    const adjustedFirstDay = firstDay === 0 ? 6 : firstDay - 1;

    // Días vacíos al inicio
    for (let i = 0; i < adjustedFirstDay; i++) {
        const emptyDay = document.createElement('div');
        emptyDay.className = 'calendar-day empty';
        calendarDays.appendChild(emptyDay);
    }

    // Días del mes
    for (let day = 1; day <= daysInMonth; day++) {
        const dayElement = document.createElement('div');
        dayElement.className = 'calendar-day';
        dayElement.textContent = day;

        const dateKey = `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
        
        if (eventDates[dateKey]) {
            dayElement.classList.add('event');
            dayElement.title = eventDates[dateKey];
            
            const indicator = document.createElement('div');
            indicator.className = 'calendar-event-indicator';
            dayElement.appendChild(indicator);
        }

        calendarDays.appendChild(dayElement);
    }

    // Navegación del calendario
    const prevMonthBtn = document.querySelector('.calendar-nav:first-child');
    const nextMonthBtn = document.querySelector('.calendar-nav:last-child');
    const calendarTitle = document.querySelector('.calendar-header h3');

    if (prevMonthBtn && nextMonthBtn && calendarTitle) {
        let currentMonth = month;
        let currentYear = year;

        function updateCalendar() {
            // Aquí iría la lógica para actualizar el calendario
            // cuando se implemente la navegación entre meses
            calendarTitle.textContent = new Date(currentYear, currentMonth).toLocaleString('es', { 
                month: 'long', 
                year: 'numeric' 
            }).toUpperCase();
        }

        prevMonthBtn.addEventListener('click', () => {
            currentMonth--;
            if (currentMonth < 0) {
                currentMonth = 11;
                currentYear--;
            }
            updateCalendar();
        });

        nextMonthBtn.addEventListener('click', () => {
            currentMonth++;
            if (currentMonth > 11) {
                currentMonth = 0;
                currentYear++;
            }
            updateCalendar();
        });
    }
}