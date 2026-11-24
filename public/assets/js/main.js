
// public/assets/js/main.js

document.addEventListener('DOMContentLoaded', function () {

    const dropdownButtons = document.querySelectorAll('.nav-dropdown__btn');

    dropdownButtons.forEach(function (button) {

        button.addEventListener('click', function (e) {

            e.preventDefault();
            e.stopPropagation();

            const dropdown = button.closest('.nav-dropdown');
            const dropdownMenu = dropdown.querySelector('.dropdown-menu');

            if (!dropdownMenu) return;

            // Close other open dropdowns
            document.querySelectorAll('.dropdown-menu.show').forEach(function (menu) {
                if (menu !== dropdownMenu) {
                    menu.classList.remove('show');

                    const otherButton = menu.closest('.nav-dropdown')
                        .querySelector('.nav-dropdown__btn');

                    otherButton.setAttribute('aria-expanded', 'false');
                }
            });

            // Toggle the clicked dropdown
            dropdownMenu.classList.toggle('show');

            button.setAttribute(
                'aria-expanded',
                dropdownMenu.classList.contains('show') ? 'true' : 'false'
            );
        });

    });

    // Close dropdowns when clicking outside
    document.addEventListener('click', function () {

        document.querySelectorAll('.dropdown-menu.show').forEach(function (menu) {

            menu.classList.remove('show');

            const button = menu.closest('.nav-dropdown')
                .querySelector('.nav-dropdown__btn');

            button.setAttribute('aria-expanded', 'false');

        });

    });

});
