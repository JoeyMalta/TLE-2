import Alpine from 'alpinejs';
import './help-fish';

// zorgt dat de plaatjes in resources/images ook meegaan in npm run build (nodig voor Vite::asset)
import.meta.glob('../images/**', { eager: true });

window.Alpine = Alpine;

Alpine.start();
