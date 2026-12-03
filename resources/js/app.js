

import Alpine from 'alpinejs';
import AOS from 'aos';
import 'aos/dist/aos.css';
import Swal from 'sweetalert2';
import 'sweetalert2/dist/sweetalert2.min.css';

window.Alpine = Alpine;
Alpine.start();

window.Swal = Swal;

AOS.init({
    duration: 1000,
    easing: 'ease-out',
    once: false,
    offset: 80,
});