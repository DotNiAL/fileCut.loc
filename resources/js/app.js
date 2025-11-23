import * as bootstrap from 'bootstrap';

// Инициализация dropdowns при загрузке DOM
document.addEventListener('DOMContentLoaded', function() {
    // Инициализируем все dropdowns
    const dropdowns = document.querySelectorAll('.dropdown-toggle');
    dropdowns.forEach(dropdown => {
        new bootstrap.Dropdown(dropdown);
    });
});