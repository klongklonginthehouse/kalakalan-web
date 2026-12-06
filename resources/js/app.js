import './bootstrap';
import './pwa';
import * as passwordToggle from './password-toggle';
import Alpine from 'alpinejs';

window.wirePasswordToggle = passwordToggle.wirePasswordToggle;

window.Alpine = Alpine;
Alpine.start();