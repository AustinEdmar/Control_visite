<template>
    <div >
     
        <main class="main-content w-100">
          <!-- 1 onpen-Observer -->
          <ValidationObserver
          ref="resetPasswordForm"
            tag="form"
            @submit.stop.prevent="resetPassword()"
      >
            <div class="container form-auth">

              <div class="row mt-lg-n10 mt-md-n11 mt-n10 justify-content-center form-margin ">
                <div class="col-xl-4 col-lg-5 col-md-7 mx-auto  ">
                  <div class="card card-bg ">
                    <div class="card-header pb-0 text-start ">
                      <h3 class="font-weight-bolder"> Recuperar senha </h3>
                      <span class="mb-0">Insira as suas credencias</span>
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
                          readonly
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
                  v-slot="{ errors }"
                  vid="password"
                    :rules="{ required: true, regex: /^(?=.*[A-Z])(?=.*[a-z])(?=.*\d).+$/ }"
                    name="Senha"
                      > 

                        <label>Password</label>
                        <div class="">
                          <input
                          v-model="password"
                           type="password" class=" inp" 
                           placeholder="Digite a nova Password" 
                           >
                        </div>
                        <div 
                    v-if="!!errors[0]"
                    class="text-red-500 text-sm mb-2">
                    {{errors[0]}}

                </div>
          </ValidationProvider>
  
                  <ValidationProvider 
                  v-slot="{ errors }"
                  rules="required|confirmed:password"
                    name="Repetir senha"
                      > 

                        <label>Repetir a password</label>
                        <div class="">
                          <input
                          v-model="password_confirmation"
                           type="password" class=" inp" 
                           placeholder="Repita a nova Password" 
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
                          :disabled="spinner.reset_password"
                          type="submit"
                          @click.stop.prevent="resetPassword()"
                          class="btn btn-logins font-weight-bolder botao w-100 mt-4 mb-0 ">
                          <img 
                    
                          v-if="spinner.reset_password"
                    src="@/assets/img/spinner.svg" 
                   
                    alt=""
                    class=" svg-login"
                    >
                          ALTERAR A SENHA
                        </button>
                        </div>
                      </form>
                      
                    </div>
                    <span class=" mt-1 mb-2 ">
                      <RouterLink
                      :to="{ name: 'login' }"
                      class=" not-cada"
                  >
                  Voltar para Login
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
    import { ValidationObserver, ValidationProvider } from 'vee-validate';
    import messages from '@/utils/messages';

    export default {
        name: 'ResetPassword',

        components: {
            ValidationObserver,
            ValidationProvider,
        },

        data() {
            return {
                email: '',
                password: '',
                password_confirmation: '', 
                token: '',
                response: {
                    color: '',
                    message: '',
                },
                spinner: {
                    reset_password: false,
                },
            };
        },

        beforeRouteEnter(to, from, next) {
            if (!to?.query?.token) {
                next({ name: 'login' });
            }

            next();
        },

        created() {
            this.token = this.$route?.query?.token || '';
            this.email = this.$route?.query?.email || '';
        },

        methods: {
            async resetPassword() {
                const validator = await this.$refs.resetPasswordForm.validate();
                if (!validator) { return; }

                this.resetResponse();

                const payload = {
                    email: this.email,
                    password: this.password,
                     password_confirmation: this.password_confirmation, 
                    token: this.token,
                };
                
                console.log(payload);

                this.spinner.reset_password = true;

                this.$axios.post('v1/reset-password', payload).then(() => {
                    this.response.color = 'green';
                    this.response.message = 'Senha alterada com sucesso!';
                     this.$router.push({ name: 'login' });
                     this.$toast.success('Senha alterada com sucesso!');
                    this.resetForm();
                }).catch((e) => {
                    const errorCode = e?.response?.data?.error || 'ServerError';
                    this.response.color = 'red';
                    this.response.message = messages[errorCode];
                    this.$toast.error(messages[errorCode]);
                }).finally(() => {
                    this.spinner.reset_password = false;
                });
            },

            resetResponse() {
                this.response.color = '';
                this.response.message = '';
            },

            resetForm() {
                this.$refs.resetPasswordForm.reset();
                this.email = '';
                this.password = '';
                this.token = '';
            },
        },
    };
</script>


<style>

input::placeholder {
  color: white!important; /* ou qualquer outra cor */
  opacity: 0.8!important;  /* opcional: transparência */
}





.card-bg-reset{
 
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
  
}
</style>