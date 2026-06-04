import './bootstrap';

import Alpine from 'alpinejs';
import { initAjaxForms } from './ajax-forms';

window.Alpine = Alpine;

Alpine.start();

document.addEventListener('DOMContentLoaded', initAjaxForms);
