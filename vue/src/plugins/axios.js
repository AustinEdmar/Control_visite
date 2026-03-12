import axios from 'axios';
import Vue from 'vue';
import Cookie from '@/service/cookie';

//axios.defaults.baseURL = 'https://api:8890/api';

axios.defaults.baseURL =  process.env.VUE_APP_API_URL + '/api';
axios.defaults.headers.common['Content-Type'] = 'application/json';
axios.defaults.headers.common['Accept'] = 'application/json';
axios.defaults.headers.common['Access-Control-Allow-Origin'] = '*';
axios.defaults.headers.common['Access-Control-Expose-Headers'] = '*';



axios.interceptors.request.use(function(config) {
    const token = Cookie.getToken();

 //   console.log(`${token} ola`);
    //config.headers.Authorization =  token;
    
     if (token) {
        config.headers.Authorization =  token;
    // config.headers.common['Authorization'] = token
     //config.headers.Authorization =  token ? `Bearer ${token}` : '';
    } 

    return config;
});


Vue.prototype.$axios = axios;
