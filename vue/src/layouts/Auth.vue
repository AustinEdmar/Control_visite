<template>
    <div class=" fundo"> 
      
          <div class="auth-bg text-center ">
            <div class="page-header align-items-start min-vh-50 pt-7 pb-9 m-3 border-radius-lg ">
                <span class="">
                <div class=" ">
                  <div class=" justify-content-center  ">
                    <div class="col-lg-5 text-center mx-auto   w-100">
                      <h1 class="text-white mb-2 mt-5">BemVindo!</h1>
                      <p class="text-lead text-white">Sistema de Gestao de Visitas ao SME.</p>
                    </div>
                  </div>
                </div>
            </span>
          
              </div> 
            
          </div>

          <transition name="slide-fade">
            <RouterView />
          </transition>
      
          
         

          
    </div>
</template>

<script>
 import LoginMenu from '@/components/Auth/LoginMenu';
    export default {
        /* eslint-disable */
        name: 'Auth',
        components: {
       LoginMenu
  },
        data() {
            return {
            };
        },

        methods: {
          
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

    /* css do fundo authetication*/
    .auth-bg{
      font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
      
        
        background-size: cover;
     
        min-height: 50%;
       
       margin: 15px;
        /* Set up proportionate scaling 
        background: linear-gradient(103.01deg, rgba(251, 177, 64, 0.4) 11.47%, rgba(251, 99, 64, 0.4) 87.75%); 
        */
       
       
          border-radius:10px;
        /* Set up positioning */
        position: fixed;
        top: 0;
        left: 0;
        right:0;
    
    }
    .fundo{
      font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
        color: rgb(85, 51, 75);
        background: url('@/assets/img/31.png') no-repeat center center fixed; 
        background-size: cover;
        min-height: 100%;
       
      
        /* Set up proportionate scaling 
        background: linear-gradient(103.01deg, rgba(251, 177, 64, 0.4) 11.47%, rgba(251, 99, 64, 0.4) 87.75%); 
        */
       
       
         
        /* Set up positioning */
        position: fixed;
        top: 0;
        left: 0;
        right:0;
    
    }
    

   

    input[type=email],
 input[type=text],
 input[type=date],
 input[type=number],
 input[type=placeholder],
 select,
  input[type=password] {
    width: 100%;
   
    margin: 8px 0;
    box-sizing: border-box;
    border: none;
    border-bottom: 1px solid white;
    color: white;
    outline: none;
    opacity: 1;
    background: transparent!important;
  }

  
  input[type=email]:focus,
  input[type=text]:focus,
  input[type=date]:focus,
  input[type=number]:focus,
  input[type=placeholder]:focus,
  select:focus,
  input[type=password]:focus {
    background: transparent!important;
   
    opacity: 1;
    color: white;
  }

  input::placeholder {
  color: white; /* ou qualquer outra cor */
  opacity: 0.8;  /* opcional: transparência */
}


.btn-logins {
  width: 30%;

  background: yellow!important;
}


.not-cada{
    color: yellow!important;
}


    .card{
    
    color: var(--bs-white);
    background-color: var(--bs-dark-rgb)!important;
    border-radius: var(--bs-border-radius)!important;
    box-shadow: 50 68px 298px rgba(50, 50, 93, 0.15), 30 70px 30 rgba(0, 0, 0, 0.02)!important;
    
   
  }

  .card-bg {
    background: linear-gradient(
  135deg,
  hsl(210, 100%, 60%) 0%,
  hsl(215, 100%, 55%) 25%,
  hsl(220, 100%, 50%) 50%,
  hsl(225, 100%, 45%) 75%,
  hsl(230, 100%, 40%) 100%
);


input::placeholder {
  color: white; /* ou qualquer cor */
}

  }

    
</style>






