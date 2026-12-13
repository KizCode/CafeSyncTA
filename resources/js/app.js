

import Alpine from 'alpinejs';
import DataTable from 'datatables.net-dt';
import productForm from './product-form.js';

window.Alpine = Alpine;
window.DataTable = DataTable;

Alpine.data('productForm', productForm);
Alpine.start();
