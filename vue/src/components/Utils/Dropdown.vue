<template>
  <div class="menu-item" @click="isOpen = !isOpen">
    <a href="#" 
    
    >

    <img 
   :src="displayImage" 
   alt="User avatar" 
   class="rounded-circle"
   style="width: 50px; height: 50px;"
 >
    </a>
    <svg viewBox="0 0 1030 638" width="13" style="margin-left: 5px; cursor-pointer: pointer;">
      <path d="M1017 68L541 626q-11 12-26 12t-26-12L13 68Q-3 49 6 24.5T39 0h952q24 0 33 24.5t-7 43.5z" fill="#FFF"></path>
    </svg>
    <transition name="fade" appear>
      <div class="sub-menu" v-if="isOpen">
        <div class="menu-item">
            <RouterLink
            :to="{ name: 'profile' }"
            
        >
        Minha Conta
        </RouterLink>
        </div>
     
        <div class="menu-item">
            <RouterLink
            :to="{ name: 'manage' }"
            
        >
        Cadastrar Visitas
        </RouterLink>
        </div>
        <div class="menu-item">
            <RouterLink
            :to="{ name: 'AdminArea' }"
            
        >
        Area Administrativa
        </RouterLink>
        </div>
        <div class="menu-item">
          <button 
                          @click.stop.prevent="Logout()"
                          type="submit"

                          class="btn btn-logouts w-100  ">
                          
                          <img 
                    
                   
                     src="@/assets/img/logout.svg" 
                    
                     alt=""
                     class="btn-logout-img img-fluid"
                     >
                     <span class="btn-logout-label  pl-2 font-bolder ">Sair</span>
                        </button>
        </div>
        
      </div>
    </transition>
  </div>
</template>

<script>
import { mapState, mapMutations } from 'vuex';
import Cookie from '@/service/cookie';
 export default {
  name: 'TheDropdown',

  data () {
    return {
      isOpen: false,
      
    }
  },

  computed: {
  ...mapState({
    user: state => state.user.user
  }),

  
  displayImage() {
   // console.log(`${process.env.VUE_APP_API_URL}storage/${this.user.image}`)
    return this.user.image 
     // ? `${process.env.VUE_APP_API_URL}storage/${this.user.image}`
      ? `${this.user.image}`
      : require('../../assets/img/avatar.png')
  }
},

  methods:{
    ...mapMutations('user', ['STORE_USER']),

      async Logout(){
         await Cookie.deleteToken()

        this.$router.push({ name: 'login'}); 
      }


  }
  

}
</script>

<style>


.btn-logout{
  
  font-size: large;
  padding: 20px;
background-color: rgb(242, 68, 68)!important;
  color: aliceblue!important;
  
  
}

.btn-logout-label {
  font-weight:900;
  text-justify: 10px;
  color: var(--text-primary-color)
}





.menu-item .sub-menu {
  position: absolute;
  background-color: var(--background-color-secondary);
  
  top: calc(100% + 4px);
  left: 50%;
  transform: translateX(-50%);
  width: max-content;
  border-radius: 0px 0px 16px 16px;
  cursor: pointer;
}

.fade-enter-active,
.fade-leave-active {
  transition: all .5s ease-out;
}

.fade-enter,
.fade-leave-to {
  opacity: 0;
}
</style>

<!--  :class="{ 'p': userTheme === 'dark-theme' }"  -->