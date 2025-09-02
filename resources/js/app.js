import './bootstrap';

// Import de la configuration Sneat
import { PharmacyConfig, PharmacyUtils } from './sneat';

// Alpine.js pour compatibilité avec l'existant
import Alpine from 'alpinejs';

window.Alpine = Alpine;
window.PharmacyConfig = PharmacyConfig;
window.PharmacyUtils = PharmacyUtils;

Alpine.start();

console.log('🚀 Laravel + Sneat Template loaded successfully');
