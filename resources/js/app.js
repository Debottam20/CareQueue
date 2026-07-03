import './bootstrap';

import Alpine from 'alpinejs';
import { registerPhoneNumericListeners } from './phone-numeric';

window.Alpine = Alpine;

Alpine.start();

registerPhoneNumericListeners();
