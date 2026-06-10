import './bootstrap';
import '../css/app.css';

import AOS from 'aos';
import 'aos/dist/aos.css';

AOS.init({

    duration: 1000,
    once: true,
    offset: 100,

});

const mobileMenu = document.getElementById('mobile-menu');
const mobileMenuButton = document.getElementById('mobile-menu-button');
const closeMobileMenu = document.getElementById('close-mobile-menu');

if (mobileMenuButton) {

    mobileMenuButton.addEventListener('click', () => {

        mobileMenu.style.right = '0';

    });

}

if (closeMobileMenu) {

    closeMobileMenu.addEventListener('click', () => {

        mobileMenu.style.right = '-100%';

    });

}