<template>
    <div >
     
        <main class="main-content w-100">
          <!-- 1 onpenObserver -->
         
            <div class="container form-auth">
              <ValidationObserver
              ref="forgotPasswordForm"
              tag="form"
              @submit.stop.prevent="forgotPassword()"
          >
              <div class="row mt-lg-n10 mt-md-n11 mt-n10 justify-content-center form-margin ">
                <div class="col-xl-4 col-lg-5 col-md-7 mx-auto  ">
                  <div class="card card-bg">
                    <div class="card-header pb-0 text-start ">
                      <h3 class="font-weight-bolder"> Esqueci minha senha </h3>
                      <p class="mb-0 text-white">Insira  o seu email valido</p>
                    </div>
                    <div class="card-body ">
                      <form role="form" class="text-start">
      <!-- 2- openprovider email -->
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
                 
                       

                        <div class="text-center font-weight-bolder">
                          <button 
                          @click.stop.prevent="forgotPassword()"
                          type="submit"
                          :disabled="spinner.forgot_password"

                          class="btn btn-logins font-weight-bolder botao w-100 mt-4 mb-0 ">
                          <img 
                        
                          v-if="spinner.forgot_password"
                    src="@/assets/img/spinner.svg" 
                   
                    alt=""
                    class=" svg-login"
                    >
                    Recuperar a senha
                        </button>
                        </div>
                      </form>
                      
                    </div>
                    <span class=" mt-1 mb-2 ">
                      <RouterLink
                      :to="{ name: 'login' }"
                      class=" not-cada"
                  >
                  Ja tenho conta
                  </RouterLink>
                    </span>
                    
                    <div class="card-footer text-center pt-0 px-lg-2 px-1">
                      
                      <p class="mb-4 text-sm mx-auto text-white ">
                        Não esta cadastrado ?
                        <RouterLink
                        :to="{ name: 'register' }"
                        class="font-weight-bold not-cada"
                    >
                    Criar Conta
                    </RouterLink>
                      
                      </p>
                      
                    </div>
                  
                  </div>
                </div>
              </div>
            </ValidationObserver>
            </div>
       
          </main>
      
      </div>
</template>

<script>
    import { ValidationObserver, ValidationProvider } from 'vee-validate';
    import messages from '@/utils/messages';

    export default {
        name: 'ForgotPassword',

        components: {
            ValidationObserver,
            ValidationProvider,
        },

        data() {
            return {
                email: '',
                response: {
                    color: '',
                    message: '',
                },
                spinner: {
                    forgot_password: false,
                },
            };
        },

        methods: {
            async forgotPassword() {
                const validator = await this.$refs.forgotPasswordForm.validate();
                if (!validator) { return; }

                this.resetResponse();

                const payload = {
                    email: this.email,
                };

                this.spinner.forgot_password = true;

                this.$axios.post('v1/forgot-password', payload).then(() => {
                    this.response.color = 'green';
                    this.response.message = 'Enviamos um e-mail com instruções de recuperação de senha.';

                    this.resetForm();
                }).catch((e) => {
                    const errorCode = e?.response?.data?.error || 'ServerError';
                    this.response.color = 'red';
                    this.response.message = messages[errorCode];
                }).finally(() => {
                    this.spinner.forgot_password = false;
                });
            },

            resetResponse() {
                this.response.color = '';
                this.response.message = '';
            },

            resetForm() {
                this.$refs.forgotPasswordForm.reset();
                this.email = '';
            },
        },
    };
</script>


<style>
.card-fundo{
  background-image: linear-gradient(
  45deg,
  hsl(240deg 100% 20%) 0%,
  hsl(256deg 100% 23%) 11%,
  hsl(263deg 100% 26%) 22%,
  hsl(268deg 100% 29%) 33%,
  hsl(272deg 100% 33%) 44%,
  hsl(275deg 100% 36%) 56%,
  hsl(278deg 100% 39%) 67%,
  hsl(280deg 100% 43%) 78%,
  hsl(282deg 100% 46%) 89%,
  hsl(283deg 100% 50%) 100%
);


}</style>