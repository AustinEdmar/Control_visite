<template>
    <div>
      
        <nav class="navbar navbar-expand-sm fixed-top d-flex">
          
            <div class="row w-100">
              <div class="col-md-2  w-100  py-2">
              
                <a class="navbar-brand " >
              <RouterLink
                      :to="{ name: 'index' }"     
                  >
                  
                 <div class="row w-100 d-flex mr-5 ">
                    <div class="col-md-2 logo">
                      <img src="../../assets/sme.png" alt="" height="80px"/>
                    </div>
                 
                 </div>
                  </RouterLink>
            </a>
              </div>
              <div class="col-md-7 ">
                <div class=" d-flex justify-content-center div-search ">
            
               
                <div class="menus">
                      <nav class="menu ">
                        <!-- Gestão de Visitas: todos podem ver -->
<div class="menu-link" v-if="canSeeManage">
  <router-link to="/manage" class="animated-border">
    Gestão de Visitas
  </router-link>
</div>



<!-- Área Administrativa: apenas useradmin, admin e superadmin -->
<div class="menu-link" v-if="canSeeAdminArea">
  <router-link to="/AdminArea" class="animated-border">
    Área Administrativa
  </router-link>
</div>

<!-- Área Administrativa: apenas useradmin, admin e superadmin -->
<div class="menu-link" v-if="canSeeUsers">
  <router-link to="/RegisterAreaAdmin" class="animated-border">
    Registro de Areas
  </router-link>
</div>
<!-- Area directions -->
<div class="menu-link" v-if="canSeeUsers">
  <router-link to="/Directions" class="animated-border">
    Direções
  </router-link>
</div>

<!-- Gestão de Usuários: apenas admin e superadmin -->
<div class="menu-link" v-if="canSeeUsers">
  <router-link to="/Users" class="animated-border">
    Gestão de Usuários
  </router-link>
</div>

                     
                      </nav>
                </div>

             
                
            
           </div>
              </div>

              <div class="col-md-3 mt-3 ">
                
                    <div class="d-flex justify-content-around">
                     
                      <NotificationBell /> 
                    

                     <!-- belfim -->
                      <ul class="navbar-nav py-2">
                      
                        
                         <li class="">
                            <Navbar />
                        </li>
              
                       <li class="px-2 py-3">
                  <div class="">
                    <input
                      @change="toggleTheme"
                      id="checkbox"
                      type="checkbox"
                      class="switch-checkbox"
                    />
                    <label for="checkbox" class="switch-label">
                      <span>🌙</span>
                      <span>☀️</span>
                      <div
                        class="switch-toggle  "
                        :class="{ 'switch-toggle-checked ': userTheme === 'dark-theme' }"
                      ></div>
                    </label>
                    
                  </div>
                       </li>    
                      </ul>
                    </div>
              </div>
            </div>
           
           
          
             
              
          </nav>
        
    </div>
</template>

<script>
    import { mapState } from 'vuex';
   
   import Navbar from '@/components/Utils/Navbar';
   import NotificationBell from '@/components/Utils/NotificationBell.vue';

    export default {
        name: 'TheHeader',

        components: {
          Navbar,
          NotificationBell
        },

        data() {
            return {
              userTheme: "light-theme",
            };
        },

        computed: {
  ...mapState({
    user: state => state.user.user,
  }),

  userLevel() {
    return this.user?.level?.name || '';
  },

  canSeeManage() {
    // Todos os níveis podem ver
    return ['user', 'admin', 'superadmin'].includes(this.userLevel);
  },

  canSeeAdminArea() {
    // Apenas useradmin, admin, superadmin
    return ['useradmin', 'admin', 'superadmin'].includes(this.userLevel);
  },

  canSeeUsers() {
    // Apenas admin, superadmin
    return ['admin', 'superadmin'].includes(this.userLevel);
  }
}, 

        mounted() {
    const initUserTheme = this.getTheme() || this.getMediaPreference();
  this.setTheme(initUserTheme);
    
  },

  methods: {
  setTheme(theme) {
    localStorage.setItem("user-theme", theme);
    this.userTheme = theme;
    document.documentElement.className = theme;
  },

  toggleTheme() {
  const activeTheme = localStorage.getItem("user-theme");
  if (activeTheme === "light-theme") {
    this.setTheme("dark-theme");
  } else {
    this.setTheme("light-theme");
  }
},
getMediaPreference() {
  const hasDarkPreference = window.matchMedia(
    "(prefers-color-scheme: dark)"
  ).matches;
  if (hasDarkPreference) {
    return "dark-theme";
  } else {
    return "light-theme";
  }
},

getTheme() {
  return localStorage.getItem("user-theme");
},


}
    };
</script>


<style >


.perfil:active:focus{
  border: 0;
  outline: none !important;
  box-shadow: none;
}

a{
  text-decoration: none !important;
}

.div-sme{
  margin-left: 26px;
}

.sme-label{
   margin-left: 110px;
 
}
.sme-label h4{
  
   font-size: 2rem;
   font-weight:900;
   letter-spacing: 5px;
}



/* css signal */


.box::-webkit-scrollbar-track
{
	-webkit-box-shadow: inset 0 0 6px rgba(0,0,0,0.3);
	background-color: #F5F5F5;
  border-radius: 5px
}

.box::-webkit-scrollbar
{
	width: 10px;
	background-color: #F5F5F5;
  border-radius: 5px
}

.box::-webkit-scrollbar-thumb
{
	background-color: black;
	border: 2px solid black;
  border-radius: 5px
}



.borda{
  display: inline;
  float: right
}

.notification{
  padding-top: 10px;
  position: relative;
  display: inline-block;
}

.number{
  height: 32px;
  width:  32px;
  background-color: #9a2a08;
  border-radius: 20px;
  color: white;
  text-align: center;
  position: absolute;
  top: 0px;
  left: 60px;
  padding: 3px;
  border-style: solid;
  border-width: 2px;
}

.number:empty {
   display: none;
}

.notBtn{
  transition: 0.5s;
  cursor: pointer
}

.fas{
  font-size: 25pt;
  padding-bottom: 10px;
  color: black;
  margin-right: 40px;
  margin-left: 40px;
}

.box{
  width: 400px;
  height: 0px;
  border-radius: 10px;
  transition: 0.5s;
  position: absolute;
  overflow-y: scroll;
  padding: 0px;
  left: -300px;
  margin-top: 5px;
  background-color: #F4F4F4;
  -webkit-box-shadow: 10px 10px 23px 0px rgba(0,0,0,0.2);
  -moz-box-shadow: 10px 10px 23px 0px rgba(0,0,0,0.1);
  box-shadow: 10px 10px 23px 0px rgba(0,0,0,0.1);
  cursor: context-menu;
}

.fas:hover {
  color: #d63031;
}

.notBtn:hover > .box{
  height: 60vh
}

.content{
  padding: 20px;
  color: black;
  vertical-align: middle;
  text-align: left;
}

.gry{
  background-color: #F4F4F4;
}

.top{
  color: black;
  padding: 10px
}

.display{
  position: relative;
}

.cont{
  position: absolute;
  top: 0;
  width: 100%;
  height: 100%;
  background-color: #F4F4F4;
}

.cont:empty{
  display: none;
}

.stick{
  text-align: center;  
  display: block;
  font-size: 50pt;
  padding-top: 70px;
  padding-left: 80px
}

.stick:hover{
  color: black;
}

.cent{
  text-align: center;
  display: block;
}

.sec{
  padding: 25px 10px;
  background-color: #F4F4F4;
  transition: 0.5s;
}

.profCont{
  padding-left: 15px;
}

.profile{
  -webkit-clip-path: circle(50% at 50% 50%);
  clip-path: circle(50% at 50% 50%);
  width: 75px;
  float: left;
}

.txt{
  vertical-align: top;
  font-size: 1.25rem;
  padding: 5px 10px 0px 115px;
}

.sub{
  font-size: 1rem;
  color: grey;
}

.new{
  border-style: none none solid none;
  border-color: red;
}

.sec:hover{
  background-color: #BFBFBF;
}



/* css fim signal */

.menu{
  display: flex;
}



</style>