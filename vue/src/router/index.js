import Vue from 'vue'
import VueRouter from 'vue-router';
import LayoutAuth from '@/layouts/Auth';
import Register from '@/views/Register';
import VerifyEmail from '@/views/VerifyEmail';
import ForgotPassword from '@/views/ForgotPassword';
import ResetPassword from '@/views/ResetPassword'
import Home from '@/views/Home';
import Profile from '@/views/Profile';

import Visitor from '@/views/Visitor';
import VisitorEdit from '../components/Visitors/VisitorEdit.vue';

import Manage from '@/views/Manage';

import AudienceScheduler from '@/views/AudienceScheduler';
import Users from '@/views/Users';

import ManageEdit from '../components/Manages/ManageEdit.vue';
import ManageShow from '../components/Manages/ManageShow.vue';


import AdminArea from '../components/AdminArea/AreaAdmin.vue';
import DirectionsPage from '../components/AdminArea/DirectionsPage.vue';
import RegisterAreaAdmin from '../components/AdminArea/RegisterAreaAdmin.vue';

import store from '@/store';
import LayoutDefault from '@/layouts/Default';

import Login from '@/views/Login';

import Guard from '@/service/middleware';

import { initEcho } from '@/service/echo'
import Cookie from '@/service/cookie'

Vue.use(VueRouter)


const routes = [
  {
    path: '/', component: LayoutDefault,
    
    beforeEnter: Guard.redirectIfNotAuthenticated, 
    children: [
        { path: '', 
        name: 'index', 
        component: Home,
        beforeEnter: Guard.requireLevel(['superadmin', 'admin']), 
        
      
      },
        { path: 'profile', name: 'profile', component: Profile },
        { path: 'manage', name: 'manage', component: Manage,
          beforeEnter: Guard.requireLevel(['superadmin', 'admin', 'user']), 
          
         },
        
        { path: 'manage/edit/:id', name: 'ManageEdit', component: ManageEdit },
        { path: 'manage/show/:id', name: 'ManageShow', component: ManageShow },
        
        { path: 'visitor', name: 'visitor', component: Visitor, 
        
         },

        { path: 'visitor/edit/:id', name: 'edit', component: VisitorEdit, 
         
        },
         

        { path: 'AdminArea', name: 'AdminArea', component: AdminArea,
          beforeEnter: Guard.requireLevel(['superadmin', 'admin', 'useradmin']), // Todos têm acesso
         },
        { path: 'Directions', name: 'Directions', component: DirectionsPage,
          beforeEnter: Guard.requireLevel(['superadmin', 'admin', 'useradmin']), // Todos têm acesso
         },
        { path: 'Audiences', name: 'AudienceScheduler', component: AudienceScheduler,
          beforeEnter: Guard.requireLevel(['superadmin', 'admin']), // Todos têm acesso
         },
        { path: 'users', name: 'users', component: Users,
          beforeEnter: Guard.requireLevel(['superadmin', 'admin']), // Todos têm acesso

         },
        { path: 'RegisterAreaAdmin', name: 'RegisterAreaAdmin', component: RegisterAreaAdmin,
          beforeEnter: Guard.requireLevel(['superadmin', 'admin']), // Todos têm acesso
         },
    ],
} ,

  {
    path: '/login', component: LayoutAuth,
    beforeEnter: Guard.redirectIfAuthenticated,
    children: [
        { path: '', name: 'login', component: Login}
    ],
  },

  {
    path: '/registrar', component: LayoutAuth,
    beforeEnter: Guard.redirectIfAuthenticated,
    children: [
        { path: '', name: 'register', component: Register },
    ],
},

{
  path: '/verificar-email', component: LayoutAuth,
  beforeEnter: Guard.redirectIfAuthenticated,
  children: [
      { path: '', name: 'verifyEmail', component: VerifyEmail },
  ],
  
},



/* recuperar a senha */
 {
        path: '/esqueci-senha', component: LayoutAuth,
        beforeEnter: Guard.redirectIfAuthenticated,
        children: [
            { path: '', name: 'forgotPassword', component: ForgotPassword },
        ],
    }, 

    {
      path: '/resetar-password', component: LayoutAuth,
      beforeEnter: Guard.redirectIfAuthenticated,
      children: [
          { path: '', name: 'ResetPassword', component: ResetPassword },
      ],
  }, 

]

const router = new VueRouter({
  mode: 'history',
  base: process.env.BASE_URL,
  routes
})

// Middleware global para inicializar Echo após login ou reload
router.beforeEach((to, from, next) => {
  const token = Cookie.getToken();

  if (token && !window.Echo) {
    console.log('[Router Middleware] Token encontrado. Inicializando Echo...');
    initEcho();
  }

  next();
});


export default router
