import Cookie from '@/service/cookie';
import axios from 'axios';
import store from '@/store';


export default {
  async redirectIfNotAuthenticated(to, from, next) {
    const token = Cookie.getToken();

    if (!token) {
        return next({ name: 'login' });
    }

    try {
        const response = await axios.get('v1/me');
       
       
         
        if (!store?.state?.user?.id) {
            store.commit('user/STORE_USER', response.data.data);
        } 
        
        
        next(); // Continua para a próxima rota após validação bem-sucedida
    } catch (error) {
        Cookie.deleteToken();
        next({ name: 'login' });
    }
},

 

redirectIfAuthenticated(to, from, next) {
    const token = Cookie.getToken();
  
    if (token) {
      return next({ name: 'index' }); // ou AdminArea
    }
  
    return next();
  },

/* requireLevel(requiredLevel) {
    return async (to, from, next) => {
        const token = Cookie.getToken();

        if (!token) {
            return next({ name: 'login' });
        }

        try {
            const response = await axios.get('v1/me');
            const userLevel = response.data.data.level;

           
            if (!store?.state?.user?.id) {
                store.commit('user/STORE_USER', response.data.data);
            }

            if (userLevel === requiredLevel) {
                return next();
            } else {
                return next({ name: 'manage' });  
            }
        } catch (error) {
            return next({ name: 'manage' });
        }
    };
}, */


requireLevel(allowedLevels = []) {
    return async (to, from, next) => {
        const token = Cookie.getToken();

        if (!token) {
            return next({ name: 'login' });
        }

        try {
            const response = await axios.get('v1/me');
            const user = response.data.data;
            const userLevel = user.level.name;

             //console.log(user);
            // Armazena o usuário no store se necessário
            if (!store?.state?.user?.id) {
                store.commit('user/STORE_USER', user);
            }
            
            // Se for superadmin, sempre pode acessar
            if (userLevel === 'superadmin' || allowedLevels.includes(userLevel)) {
                return next();
            }

            // Se não tem permissão
            return next(false); // ou rota de acesso negado

        } catch (error) {
            Cookie.deleteToken();
            return next({ name: 'login' });
        }
    };
},




};
