
document.addEventListener('DOMContentLoaded', function () {

    // Smooth navigation when clicking menu links
    document.querySelectorAll('.navbar-nav .nav-link').forEach(link => {

        link.addEventListener('click', function () {

            const menu = document.querySelector('.navbar-collapse');

            if (menu.classList.contains('show')) {
                bootstrap.Collapse.getOrCreateInstance(menu).hide();
            }

        });

    });

});
