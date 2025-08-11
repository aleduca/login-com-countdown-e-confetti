import './bootstrap';

import Alpine from 'alpinejs'
import login from './alpine/login';
import countdown from './alpine/countdown';
import confetti from 'canvas-confetti';

window.Alpine = Alpine
window.confetti = confetti;
Alpine.data('login', login);
Alpine.data('countdown', countdown);

Alpine.start()