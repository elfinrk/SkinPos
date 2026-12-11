import './bootstrap';

import Alpine from 'alpinejs';
import { registerSkinposPortals } from './skinpos-portals';

window.Alpine = Alpine;

registerSkinposPortals(Alpine);

Alpine.start();
