import 'bootstrap/dist/css/bootstrap.min.css';
import './style.css';
import { createApp } from 'vue';
import App from './App.vue';
import router from './router';
import pinia from './store';
import 'vuetify/styles';
import { createVuetify } from 'vuetify';

const vuetify = createVuetify();

const app = createApp(App);
app.use(router);
app.use(pinia);
app.use(vuetify);
app.mount('#app');
