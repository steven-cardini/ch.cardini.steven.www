/*!
 * Start Bootstrap - Agency v1.1.0 (http://startbootstrap.com/template-overviews/agency)
 * Copyright 2013-2016 Start Bootstrap
 * Licensed under MIT (https://github.com/BlackrockDigital/startbootstrap/blob/gh-pages/LICENSE)
 */

(function () {
    "use strict";

    var mainNav = document.getElementById('mainNav');
    var toggler = mainNav.querySelector('.navbar-toggler');

    // Shrink the navbar once the page is scrolled
    function shrinkNav() {
        mainNav.classList.toggle('navbar-shrink', window.scrollY > 100);
    }
    shrinkNav();
    document.addEventListener('scroll', shrinkNav);

    // Close the responsive menu on menu item click
    mainNav.querySelectorAll('.nav-link').forEach(function (link) {
        link.addEventListener('click', function () {
            if (getComputedStyle(toggler).display !== 'none') {
                toggler.click();
            }
        });
    });
})();
