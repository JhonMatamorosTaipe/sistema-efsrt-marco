import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

// Responsive Sidebar
document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.querySelector('nav');
    if (sidebar) {
        sidebar.classList.add('lg:translate-x-0', '-translate-x-full', 'transition-transform');
    }
});