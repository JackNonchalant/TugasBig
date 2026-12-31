import './bootstrap';
import L from 'leaflet';

window.L = L;
window.dispatchEvent(new Event('leaflet:ready'));
