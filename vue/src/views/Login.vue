<template>
    <div >
     
        <main class="main-content w-100">
          <!-- 1 onpen-Observer -->
          <ValidationObserver
          ref="loginForm"
          tag="form"
          @submit.stop.prevent="login"
      >
            <div class="container form-auth">
              <div 
                  v-if="response.message"
                 
                     >
                   <h3 :class="`text-sm  font-medium text-${response.color}`">
                     {{response.message}}
                   </h3>

              </div>
              <div class="row mt-lg-n10 mt-md-n11 mt-n10 justify-content-center form-margin ">
                <div class="col-xl-4 col-lg-5 col-md-7 mx-auto  ">
                  <div class="card  card-bg">
                    <div class="card-header mb-4 text-start ">
                      <h3 class="font-weight-bolder">Login </h3>
                      <span class="mt-2 ">Insira as suas credencias para acesso</span>
                    </div>
                    <div class="card-body ">
                      <form role="form" class="text-start">
      <!-- 2- open-provider email -->
                        <ValidationProvider 
                   v-slot="{errors }"
                   rules="required|email"
                  name="email"
                      > 

                        <label>Email</label>
                        <div class="">
                          <input
                          v-model="email"
                           type="email" class=" inp" 
                           placeholder="Escreva o seu Email" 
                           >
                        </div>
                        <div 
                    v-if="!!errors[0]"
                    class="text-red-500 text-sm mb-2">
                    {{errors[0]}}

                </div>
            </ValidationProvider>
      <!-- 2 - openprovider password -->
                  <ValidationProvider 
                   v-slot="{errors }"
                   rules="required"
                  name="password"
                      > 

                        <label>Password</label>
                        <div class="">
                          <input
                          v-model="password"
                           type="password" class=" inp" 
                           placeholder="Escreva a sua Password" 
                           >
                        </div>
                        <div 
                    v-if="!!errors[0]"
                    class="text-red-500 text-sm mb-2">
                    {{errors[0]}}

                </div>
            </ValidationProvider>

                       

                        <div class="text-center font-weight-bolder">
                          <button 
                          @click.stop.prevent="login()"
                          type="submit"

                          class="btn btn-logins font-weight-bolder botao w-100 mt-4 mb-0 ">
                          <img 
                    
                   :disabled="spinner.login"
                  v-if="spinner.login"
                    src="@/assets/img/spinner.svg" 
                   
                    alt=""
                    class=" svg-login"
                    >
                          Entrar
                        </button>
                        </div>
                      </form>
                      
                    </div>
                    <span class=" mt-1 mb-2 ">
                      <RouterLink
                      :to="{ name: 'forgotPassword' }"
                      class=" not-cada"
                  >
                  Esqueci a minha senha
                  </RouterLink>
                    </span>
                    
                    <div class="card-footer text-center pt-0 px-lg-2 px-1">
                      
                      <span class="mb-4 text-sm mx-auto ">
                        Não esta cadastrado ?
                        <RouterLink
                        :to="{ name: 'register' }"
                        class="font-weight-bold not-cada"
                    >
                    Criar Conta
                    </RouterLink>
                      
                      </span>
                      
                    </div>
                  
                  </div>
                </div>
              </div>
            </div>
          </ValidationObserver>
          </main>
      
      </div>
</template>

<script>

import message from '@/utils/messages';
import { ValidationObserver , ValidationProvider } from 'vee-validate';
import Cookie from '@/service/cookie';
//import { initEcho } from '@/service/echo' //
    

    export default {
        /* eslint-disable */
        name: 'Login',

        components: {
         
            ValidationObserver, //observa o formulario como um todo
            ValidationProvider //vai validar cada input
        },

        data() {
            return {
                email: '',
                password: '',
                response: {
                    color: '',
                    message: '',
                },
                spinner: {
                    login: false,
                },
            };
        },

        /* const userResponse = await axios.get('v1/me');
      const userLevel = userResponse.data.data.level;
      
      // Redireciona baseado no nível de acesso
      switch(userLevel) {
        case 'superadmin':
          this.$router.push({ name: 'AdminArea' });
          break;
        case 'admin':
          this.$router.push({ name: 'manage' });
          break;
        case 'useradmin':
          this.$router.push({ name: 'visitor' });
          break;
        case 'user':
          this.$router.push({ name: 'profile' });
          break;
        default:
          this.$router.push({ name: 'index' });
      }
    } catch (error) {
      // Trate os erros de login
      console.error('Erro no login:', error);
      // Exiba mensagem de erro para o usuário
    } */
    methods: {
    async login() {
        const validator = await this.$refs.loginForm.validate();
        if (!validator) { return }
        
        const payload = {
            email: this.email,
            password: this.password
        };

        this.resetResponse();
        this.spinner.login = true;

        try {
            // Faz o login
            const response = await this.$axios.post('v1/login', payload);

            // Define o token no cookie
            const token = `${response.data.token_type} ${response.data.access_token}`;
            Cookie.setToken(token);

             // 👉 Inicializa o Echo com o token correto
            //initEcho();

            // Busca os dados do usuário para obter o nível de acesso
            const userResponse = await this.$axios.get('v1/me');
            const userLevel = userResponse.data.data.level;
       console.log(userLevel.name);
            // Redireciona baseado no nível de acesso
            switch (userLevel.name) {
                case 'superadmin':
                    this.$router.push({ name: 'index' });
                    break;
                case 'admin':
                    this.$router.push({ name: 'index' });
                    break;
                case 'useradmin':
                    this.$router.push({ name: 'AdminArea' }); 
                    break;
                case 'user':
                    this.$router.push({ name: 'manage' });
                    break;
                default:
                    // Se não tiver um nível específico, vai para a página inicial
                    this.$router.push({ name: 'index' });
            }
        } catch (e) {
            this.response.color = 'warning';
            
            const errorCode = e?.response?.data?.error || 'ServerError';
            this.response.message = message[errorCode];

            this.$toast.error(e.response.data.message);
            this.spinner.login = false;
        }
    },
    resetResponse() {
        this.response.color = '';
        this.response.message = '';
        this.spinner.login = false;
    }
},
    };
</script>

<style>

:root {
    --bs-blue: #63B3ED;
    --bs-indigo: #596CFF;
    --bs-purple: #6f42c1;
    --bs-pink: #d63384;
    --bs-red: #F56565;
    --bs-orange: #fd7e14;
    --bs-yellow: #FBD38D;
    --bs-green: #81E6D9;
    --bs-teal: #20c997;
    --bs-cyan: #0dcaf0;
    --bs-white: #fff;
    --bs-gray: #6c757d;
    --bs-gray-dark: #343a40;
    --bs-gray-100: #f8f9fa;
    --bs-gray-200: #e9ecef;
    --bs-gray-300: #dee2e6;
    --bs-gray-400: #ced4da;
    --bs-gray-500: #adb5bd;
    --bs-gray-600: #6c757d;
    --bs-gray-700: #495057;
    --bs-gray-800: #343a40;
    --bs-gray-900: #212529;
    --bs-primary: #5e72e4;
    --bs-secondary: #8392ab;
    --bs-success: #2dce89;
    --bs-info: #11cdef;
    --bs-warning: #fb6340;
    --bs-danger: #f5365c;
    --bs-light: #e9ecef;
    --bs-dark: #344767;
    --bs-white: #fff;
    --bs-primary-rgb: 94, 114, 228;
    --bs-secondary-rgb: 131, 146, 171;
    --bs-success-rgb: 45, 206, 137;
    --bs-info-rgb: 17, 205, 239;
    --bs-warning-rgb: 251, 99, 64;
    --bs-danger-rgb: 245, 54, 92;
    --bs-light-rgb: 233, 236, 239;
    --bs-dark-rgb: 52, 71, 103;
    --bs-white-rgb: 255, 255, 255;
    --bs-white-rgb: 255, 255, 255;
    --bs-black-rgb: 0, 0, 0;
    --bs-body-color-rgb: 103, 116, 142;
    --bs-body-bg-rgb: 255, 255, 255;
    --bs-font-sans-serif: "Open Sans", sans-serif;
    --bs-font-monospace: SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
    --bs-gradient: linear-gradient(180deg, rgba(255, 255, 255, 0.15), rgba(255, 255, 255, 0));
    
    --bs-body-font-family: var(--bs-font-sans-serif);
    --bs-body-font-size: 1rem;
    --bs-body-font-weight: 400;
    --bs-body-line-height: 1.5;
    --bs-body-color: #67748e;
    --bs-body-bg: #fff;
    --bs-border-width: 1px;
    --bs-border-style: solid;
    --bs-border-color: #dee2e6;
    --bs-border-color-translucent: rgba(0, 0, 0, 0.175);
    --bs-border-radius: 0.375rem;
    --bs-border-radius-sm: 0.25rem;
    --bs-border-radius-lg: 0.75rem;
    --bs-border-radius-xl: 1rem;
    --bs-border-radius-2xl: 1.5rem;
    --bs-border-radius-pill: 50rem;
    --bs-heading-color: #344767;
    --bs-link-color: #5e72e4;
    --bs-link-hover-color: #233dd2;
    --bs-code-color: #d63384;
    --bs-highlight-bg: #fcf8e3;
  }
  
  *,
  *::before,
  *::after {
    box-sizing: border-box;
  }

 /*   css dos cards authetication */

   .card-body label {
    display: flex;
    align-items:start!important;
   
  }




label{
  font-weight:bold;
  letter-spacing: 2px;
}
.svg-login{
  width: 25px;
  height: 25px;
}



  
 

 


 
  .card-header {
    padding: var(--bs-card-cap-padding-y) var(--bs-card-cap-padding-x);
    margin-bottom: 0;
    color: var(--bs-card-cap-color);
    background-color: var(--bs-card-cap-bg);
    border-bottom: var(--bs-card-border-width) solid var(--bs-card-border-color);
  }

  .form-auth{
    position: fixed;
    min-height: 50%;
    top: 0px;
    left: 0;
    right:0;

    margin-top: 170px;
}
</style>