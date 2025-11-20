// Funcionalidades para la página de comunidad
document.addEventListener('DOMContentLoaded', function() {
    initializeCommunityTabs();
    initializeNewsModal();
});

// Navegación por pestañas
function initializeCommunityTabs() {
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
}

// Modal para noticias
function initializeNewsModal() {
    const modal = document.getElementById('newsModal');
    const readMoreBtns = document.querySelectorAll('.read-more');
    const closeBtn = document.querySelector('.modal-close');
    const modalTitle = document.getElementById('modalTitle');
    const modalContent = document.getElementById('modalContent');

    readMoreBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const title = this.dataset.title;
            const content = this.dataset.content;
            
            modalTitle.textContent = title;
            modalContent.textContent = content;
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
}

// Búsqueda en recursos (funcionalidad futura)
function initializeSearch() {
    const searchInput = document.createElement('input');
    searchInput.type = 'text';
    searchInput.placeholder = 'Buscar en recursos...';
    searchInput.className = 'search-input';
    
    // Aquí se puede implementar la búsqueda en tiempo real
}