import 'bootstrap';
import { createApp } from 'vue/dist/vue.esm-bundler';
import CarsComponent from './components/CarsComponent.vue';
import PartsComponent from './components/PartsComponent.vue';
import 'bootstrap-icons/font/bootstrap-icons.css';


const app = createApp({});
app.component('cars-component', CarsComponent);
app.component('parts-component', PartsComponent);
app.mount('#app');

