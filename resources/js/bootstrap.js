import axios from "axios";
import { createApp } from "vue";
import App from './App.vue';
import router from './router';
import store from './store/user';

window.axios = axios;
window.axios.defaults.header.common['X-Request-With'] = 'XMLHttpRequest';

const app = createApp(App);

app.use(router);
app.use(store);
app.mount('#app')