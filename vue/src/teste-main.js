import Vue from 'vue'
import App from './App.vue'
import router from './router'
import store from './store'

import '@/plugins/vee-validate'
import '@/plugins/axios'
import Toast from "vue-toastification";
// Import the CSS or use your own!
import "vue-toastification/dist/index.css";

import VModal from 'vue-js-modal/dist/ssr.nocss'

import 'vue-js-modal/dist/styles.css'
import VueMultiSelect from "vue-simple-multi-select";

import 'bootstrap/dist/css/bootstrap.css'
import 'bootstrap-vue/dist/bootstrap-vue.css'
import { BootstrapVue, IconsPlugin } from 'bootstrap-vue'
import Cookie from '@/service/cookie';
Vue.use(BootstrapVue)
Vue.use(IconsPlugin)
Vue.component('vue-multi-select', VueMultiSelect);
Vue.use(Toast);
Vue.use(VModal)
Vue.config.productionTip = false

const token = Cookie.getToken();
import Echo from 'laravel-echo';

import Pusher from 'pusher-js';
window.Pusher = Pusher;

window.Echo = new Echo({
    broadcaster: 'pusher',
    key: 'local',
    wsHost: '127.0.0.1',
    encrypted: true,
    wsHost: window.location.hostname,
    wsPort: 6001,
    cluster: 'mt1',
    forceTLS: false,
    scheme: 'http',
   /*  disableStats: true,*/
    enabledTransports: ['ws', 'wss'],  
    authEndpoint: 'http://127.0.0.1:8000/api/broadcasting/auth',
    
    auth: { 
        headers: {
            Authorization: `Bearer ${token}`  // Substitua pelo método de obtenção do token JWT
        },
    },
});

new Vue({
  router,
  store,
  render: h => h(App)
}).$mount('#app')









