import Alpine from 'alpinejs';
import { createIcons, icons } from 'lucide';
import AOS from 'aos';
import 'aos/dist/aos.css';

window.Alpine = Alpine;

Alpine.start();

window.navigation = function () {

    return {

        mobileMenu: false,

        darkMode: false,

        activeSection: 'hero',

        init() {

            const sections = document.querySelectorAll('section');

            window.addEventListener(
                'scroll',
                () => {

                    let current = '';

                    sections.forEach(
                        section => {

                            const top =
                                section.offsetTop - 120;

                            const height =
                                section.offsetHeight;

                            if (
                                scrollY >= top
                                &&
                                scrollY < top + height
                            ) {
                                current =
                                    section.getAttribute('id');
                            }

                        }
                    );

                    if (current) {
                        this.activeSection =
                            current;
                    }

                }
            );

        },

        toggleTheme() {

            this.darkMode =
                !this.darkMode;
        
            localStorage.setItem(
                'theme',
                this.darkMode
                    ? 'dark'
                    : 'light'
            );
        
        }

    }

};

document.addEventListener(
    'DOMContentLoaded',
    () => {

        createIcons({
            icons
        });

        AOS.init({
            duration: 900,
            once: true,
            offset: 80,
            easing: 'ease-out-cubic'
        });

    }
);

