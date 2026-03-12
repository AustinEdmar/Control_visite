<template>
    <div>
      <!-- Spinner -->
      <div v-if="spinner.verify_email" class="d-flex justify-content-center mb-3">
        <div class="spinner-border text-primary" role="status">
          <span class="visually-hidden">Carregando...</span>
        </div>
      </div>
  
      <!-- Alerta de sucesso ou erro -->
      <div
        v-if="response.message"
        :class="['alert', alertClass, 'p-3', 'rounded']"
        role="alert"
      >
        <h5 class="mb-0">{{ response.message }}</h5>
      </div>
    </div>
  </template>
  
  <script>
  import messages from '../utils/messages';
  
  export default {
    name: 'VerifyEmail',
  
    data() {
      return {
        token: '',
        response: {
          color: '', // 'success', 'danger', etc.
          message: '',
        },
        spinner: {
          verify_email: false,
        },
      };
    },
  
    computed: {
      alertClass() {
        // Define a classe do Bootstrap com base na cor
        return this.response.color === 'red'
          ? 'alert-danger'
          : this.response.color === 'green'
          ? 'alert-success'
          : 'alert-info';
      },
    },
  
    beforeRouteEnter(to, from, next) {
      if (!to?.query?.token) {
        next({ name: 'login' });
      } else {
        next();
      }
    },
  
    created() {
      this.token = this.$route?.query?.token || '';
      this.verifyEmail();
    },
  
    methods: {
      verifyEmail() {
        this.spinner.verify_email = true;
  
        this.$axios
          .post('v1/verify-email', { token: this.token })
          .then(() => {
            this.response.color = 'green';
            this.response.message = 'Email verificado com sucesso!';
          })
          .catch((e) => {
            const errorCode = e?.response?.data?.error || 'ServerError';
            this.response.color = 'red';
            this.response.message = messages[errorCode];
          })
          .finally(() => {
            this.spinner.verify_email = false;
          });
      },
    },
  };
  </script>
  