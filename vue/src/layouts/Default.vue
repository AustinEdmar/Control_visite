<template>
    <div class="container-center bg-fundo ">

      <div v-if="showAccessDeniedMessage" class="access-denied-message">
      Você não tem permissão para acessar esta página.
    </div>
      <RouterView />
      
  
    
     
      <!-- <div 
      :class=" { 'card border-dark'
      : userTheme === 'light-theme' , 'card border-primary '
      : userTheme === 'dark-theme' }  ">
       <p>
        Entwickler Clemens, mit einem Pint.
       </p>

      </div> -->
     
      
    </div>
  </template>

  <script>
  

export default {
    name: 'TheDefault',
    
 

  data() {
    return {
     
    };
  },

  computed: {
    showAccessDeniedMessage() {
      return this.$route.query.error === 'access_denied';
    }
  }
  


};
</script>

<style >

html{
 overflow-x: hidden;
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

/* Define styles for the default root window element */
:root {
  --background-color-primary:  #e8e2f6;
/*   --background-color-primary:  #d8e0e8; */
   /*   background: linear-gradient(rgba(var(--primary-rgb), 0) 0%, rgba(var(--primary-rgb), 1) 100%); 
   
   background: linear-gradient(90deg, rgba(238,174,202,1) 0%, rgba(153,163,181,1) 88%, rgba(148,187,233,1) 100%)*/
  --bg-cover: cover;
  --background: radial-gradient(102.81% 102.81% at 70.40% 31.20%, #3244E8 0%, rgba(0, 2, 16, 0.00) 100%), #030092;
  --background-header: linear-gradient(90deg, hsla(232, 73%, 65%, 1) 0%, hsla(279, 33%, 48%, 1) 100%);
  --background-header2: linear-gradient(90deg, rgb(101, 188, 231) 0%, hsla(279, 33%, 48%, 1) 100%);
  --background-header3: linear-gradient(90deg, rgb(220, 202, 161) 0%, hsla(279, 33%, 48%, 1) 100%);
  --box-shadow: 8px 21px 35px -5px rgba(0, 0, 0, 0.25);
  --box-shadow-1: 8px 21px 35px 5px rgba(219, 10, 194, 0.25);
  --background-color-secondary: #fafafa;
  --background-color-nav: #fafafa;
  --background-color-form: #8a79bb;
  --background-color-table: #7f58f1;
  --accent-color-red: #6b0b74;
  --accent-color: #cacaca;
  --accent-serv-color: #3f3f3f;
  --text-primary-color: #222;
  --text-primary-color-select: #ddd;
  --element-size: 4rem;
  
  --element-size-1: 4rem;
}

/* Define styles for the root window with dark - mode preference */
:root.dark-theme {
  --background-header: linear-gradient(121.78deg, #11CDEF 9.06%, #1171EF 88.15%);
  --background-header2: linear-gradient(121.78deg, #d1aecd 9.06%, #1171EF 88.15%);
  --background-header3: linear-gradient(121.78deg, #d0c398 9.06%, #1171EF 88.15%);
  --background-color-primary:  #05050F;
  --background-color-secondary: #2d2d30;
  --background-color-nav: #1D1D46;
  --background-color-form: #1F1F4B;
  --background-color-table: #1F1F4B;
  --accent-serv-color: #cacaca;
  --accent-color: #3f3f3f;
  --accent-color-red: #740b0b;
  --text-primary-color: #ddd;
  --text-primary-color-select: #252424;
  
  
  --box-shadow: 0px 4px 30px 0px #472eed ;
  --box-shadow: 0px 4px 30px 0px #472eed ;
  --box-shadow-1: 1px 2px 6px 2px #472eed ;
  --box-shadow-1: 1px 2px 6px 2px #472eed ;
  --box-shadow-sidebar: 0px 4px 20px 0px #241a63 ;
  --box-shadow-sidebar: 0px 4px 20px 0px #241a63 ;
  --box-shadow-header: 10px 4px 90px 0px #472eed ;
  --box-shadow-header: 10px 4px 90px 0px #472eed ;
}

p, a, .serv, .navbar-brand {
  color: var(--text-primary-color);
  
}


.btn-logouts{
  width: 20px;
  background-color:   rgb(245, 85, 85)!important;
  
}

.btn-logouts:hover{
  background-color:   red!important;
  
}

.btn-login {
  width: 30%;
  color: white !important;
  background: var(--background-header) !important;
}


.list-group-item{
  border-radius: 5px; 
}

.btn-logout-img{
  width: 20px;
 
  
}

.btn-default {
  width: 30%;
  color: black !important;
  background: yellow !important;
}

.btn-default-component {
 
  color: black !important;
  background: yellow !important;
}

.search-input, select, input[type=text]{
    color: white!important;
  }


.btn-logout-label{
  font-weight: bold;
}

.menu-sidebar{
  padding: 10px;
  width: 80%;
  margin: auto;
}



input::placeholder{
  color: var(--text-primary-color);
}

.card-header{
  padding-top: 15px;
 height: 50px;
}


.card-headers{
    background: var(--background-header);
/* drop-shadow-black */
color: white!important;
 display: flex;
 justify-content: center;
align-items: center;
padding: 15px;
box-shadow: var( --box-shadow);
 
  }

.navbar{
  background: var(--background-header );
  max-height: 110px;
  box-shadow: var( --box-shadow-header);
  box-shadow: var( --box-shadow-header);
}


.nav-link{
  color: var(--text-primary-color);
}


.span-edd{
   color: var(--accent-color-red );
}
.container-center, html{
  font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
  background-size: var(--bg-cover);

  background-color: var(--background-color-primary);
  height: 100vh;
  width: 100vw;
 
}





.border-primary{
  border: 2px solid #a72887;
}


.switch-checkbox {
  display: none;
}

.switch-label {
    /* for width, use the standard element-size */
    width: var(--element-size); 
   
    /* for other dimensions, calculate values based on it */
    border-radius: var(--element-size);
    border: calc(var(--element-size) * 0.024) solid var(--accent-color);
    padding: calc(var(--element-size) * 0.1);
    font-size: calc(var(--element-size) * 0.3);
    height: calc(var(--element-size) * 0.42);
    
    align-items: center;
    background: var(--text-primary-color);
    cursor: pointer;
    display: flex;
    position: relative;
    transition: background 0.5s ease;
    justify-content: space-between;
    

    
      
  } 

  .switch-toggle {
    
    position: absolute;
    background-color: var(--background-color-primary);
    
    border-radius: 50%;
    top: calc(var(--element-size) * 0.00);
    right: calc(var(--element-size) * 0.56);
    height: calc(var(--element-size) * 0.4);
    width: calc(var(--element-size) * 0.4);
    transform: translateX(0);
    transition: transform 0.3s ease, background-color 0.5s ease;
  }

  .switch-toggle-checked {
    transform: translateX(calc(var(--element-size) * 0.6)) !important;
  }

 table{
    
    background-color: var( --background-color-form)!important;
    color: var(--accent-serv-color)!important;
    border-radius: 30px;
    border: none;
    outline: none;

  }

  .color-thead{
    background: var(--background-header);
/* drop-shadow-black */
color: white!important;
text-align: center;
border-radius: 25px;
box-shadow: var( --box-shadow);
 
  }

  

 

  .access-denied-message {
  background-color: #ffdddd;
  color: #ff0000;
  padding: 10px;
  margin-bottom: 15px;
  border-radius: 5px;
}


.menu-link {
  padding: 5px;
  display: flex;
  align-items: center;
}

.animated-border {
  position: relative;
  padding: 12px 24px;
  text-decoration: none;
  color: white !important;
  font-weight: 500;
  z-index: 1;
  overflow: hidden;

  /* Remove a borda padrão */
  border-bottom: none;
}

/* Adiciona a borda apenas no link ativo */
.router-link-active.animated-border {
  border-bottom: 2px solid white;
}


.borda{
  border: 2px solid red;
}





option {
  color: black;  /* cor do texto das opções */
}






</style>