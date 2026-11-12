// public/assets/js/main.js

document.addEventListener('DOMContentLoaded', function() {
    const dropdownBtn = document.getElementById('dropdown-btn');
    const dropdownMenu = document.getElementById('dropdown-menu');

    if (dropdownBtn && dropdownMenu) {
        // 1. Toggle menu when button is clicked
        dropdownBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation(); // Prevents the click from bubbling up to the document
            dropdownMenu.classList.toggle('show');
        });

        // 2. Close menu when clicking anywhere outside of it
        document.addEventListener('click', function(e) {
            if (!dropdownMenu.contains(e.target) && !dropdownBtn.contains(e.target)) {
                dropdownMenu.classList.remove('show');
            }
        });
    }
});