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
import 'vue-multiselect/dist/vue-multiselect.min.css'




import 'bootstrap/dist/css/bootstrap.css'
import 'bootstrap-vue/dist/bootstrap-vue.css'
import { BootstrapVue, IconsPlugin } from 'bootstrap-vue'
import VueSelect from 'vue-select'

//import Cookie from '@/service/cookie';  
Vue.use(BootstrapVue)
Vue.use(IconsPlugin)
Vue.component('vue-multi-select', VueMultiSelect);
Vue.component('vue-multiselect', VueMultiSelect);
Vue.component('v-select', VueSelect);
Vue.use(Toast);
Vue.use(VModal)
Vue.config.productionTip = false

/* const token = Cookie.getToken();


import Echo from 'laravel-echo'
import Pusher from 'pusher-js'

window.Pusher = Pusher

window.Echo = new Echo({
  broadcaster: 'reverb',
 
  key: process.env.VUE_APP_REVERB_APP_KEY || 'yhvcg8zdnessf2mptled',
  wsHost: process.env.VUE_APP_REVERB_HOST || 'localhost',
  wsPort: parseInt(process.env.VUE_APP_REVERB_PORT || '8081'),
  wssPort: parseInt(process.env.VUE_APP_REVERB_PORT || '8081'),
  forceTLS: false,
  disableStats: true,
  enabledTransports: ['ws'],
  authEndpoint: process.env.VUE_APP_API_URL + '/api/broadcasting/auth',
  
  auth: { 
      headers: {
          Authorization: `Bearer ${token}`  
      },
  },
}) */

new Vue({
  router,
  store,
  render: h => h(App)
}).$mount('#app')









