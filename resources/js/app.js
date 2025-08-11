import './bootstrap';

import Alpine from 'alpinejs'
import login from './alpine/login';

window.Alpine = Alpine
Alpine.data('login', login);

Alpine.start()