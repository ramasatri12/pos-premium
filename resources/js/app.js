import '../css/app.css';
import './bootstrap';

import Alpine from 'alpinejs';
import datatable from './components/datatable';
import categoryForm from './modules/category-form';
import productForm from './modules/product-form';
import adjustmentForm from './modules/adjustment-form';
import posSystem from './modules/pos-system';
import transactionHistory from './modules/transaction-history';
import userForm from './modules/user-form';
import dashboardChart from './modules/dashboard-chart';
import notif from './modules/notification';


window.Alpine = Alpine;

Alpine.data('datatable', datatable);
Alpine.data('categoryForm', categoryForm);
Alpine.data('productForm', productForm);
Alpine.data('adjustmentForm', adjustmentForm);
Alpine.data('posSystem', posSystem);
Alpine.data('transactionHistory', transactionHistory);
Alpine.data('userForm', userForm);
Alpine.data('dashboardChart', dashboardChart);
Alpine.store('notif', notif);


Alpine.start();