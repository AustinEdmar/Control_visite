import Echo from 'laravel-echo'
import Pusher from 'pusher-js'
import Cookie from './cookie'

window.Pusher = Pusher

export function initEcho() {
  const token = Cookie.getToken();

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
        Authorization: `Bearer ${token}`,
      },
    },
  });

 // console.log('[Echo] Inicializado com token:', token);
}
