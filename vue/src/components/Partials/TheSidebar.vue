<template>
    <div class="container  side-content mt-4  ">
      <div class="sidebar  ">
        <div class="menu-sidebar color-thead">
          Menu
        </div>
       <div class="card-body">
        <div class="list-group cursor-pointer" id="list-tab text-dark linksa " role="tablist">
      <a class="list-group-item list-group-item-action  " > <RouterLink
                      :to="{ name: 'index' }"     
                  >Home
                
        </RouterLink></a>
        <hr>
      <a class="list-group-item list-group-item-action text-dark" > <RouterLink
                      :to="{ name: 'manage' }"     
                  >Cadastrar Visitas
                
        </RouterLink></a>

        <hr>
     
      <a class="list-group-item  list-group-item-action" >
        <RouterLink
                      :to="{ name: 'profile' }"     
                  >Minha Conta
                
        </RouterLink>
      </a>
     
       
<button 
                          @click.stop.prevent="Logout()"
                          type="submit"

                          class="btn btn-logouts mt-4 w-100  ">
                          
                          <img 
                    
                   
                     src="@/assets/img/logout.svg" 
                    
                     alt=""
                     class="btn-logout-img img-fluid"
                     >
                     <span class="btn-logout-label  pl-2 font-bolder ">Sair</span>
                        </button>
    </div>
       </div>
     
    </div>
    </div>
  </template>


<script>
import Cookie from '@/service/cookie';
export default {
  data() {
      return {
        visible: true
      }
    },
    methods: {
      async Logout(){
         await Cookie.deleteToken()

        this.$router.push({ name: 'login'}); 
      }

    }
    
}
</script>

<style scoped>

.sidebar .card-body, .sidebar .card-header{
  border-radius: 0px 0px 5px 5px;
  background-color: var( --background-color-form);
  box-shadow: var( --box-shadow-sidebar);

}




.sidebar{
  height: 100%;
  width: 100%;
  
}

.list-group .list-group-item {
  border: none;
}

.borda{
  border: 10px solid red; 
}

.side-content{
  background: var( --background-color-form);
      border-radius: 15px;
      padding: 10px;
}

  a{
  color: rgb(43, 40, 40)!important;
  font-weight:bold;
}




</style>