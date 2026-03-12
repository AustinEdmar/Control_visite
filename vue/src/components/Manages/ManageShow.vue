<template>
    <div class="manage-panel  ">
        <header>
        <TheHeader />
    
        </header>
       <div class="row margin-top w-100 ">
        <div class="col-md-2   ml-auto mr-auto side">
          <TheSidebar />
        
  
        </div>
  
        <div class="col-md-10 mt-5">
         
         
          <main class="container">
            <!-- message erro -->
           
            <!--fim message erro -->

          
            <div class=" h-100 area-card">
              <div class="card area-card">
                  <div class="card-headers color-thead">
                Dados da Visita
                  </div>
                  <div class="card-body ">
                    <div v-if="!managers">Carregando...</div>
                    <div v-else-if="managers" >
                    <form >
                      <!-- row 1 -->
                        <div class="row ">
                       
                        <div class="d-flex justify-content-center align-items-center w-100">
                               <!-- inicio div -->
                         <div 
                         class="input-div"
                         >
                         
                          <label for="">Motivo da visita</label>
                          <input
                                  v-model="managers.motive"
                                   type="text" class="" 
                                   placeholder="Escreva o seu nome" 
                                   readonly
                                   >
                                  
                         </div>
                         <!-- fim div -->

                         
                          
                        
                          <div
                          class="input-div"
                          >
                         
                           <label for="">Pessoa Visitada</label>
                           <input type="text" 
                           v-model="managers.user_name"
                           readonly
                             >
                             
                          </div>
                          <!-- fim div -->
                           <!-- inicio div -->
                         <div
                         class="input-div"
                         >
                        
                          <label for="">Visitante</label>
                          <input type="text" 
                          v-model="managers.visitor.name"
                          readonly
                            >
                            
                         </div>
                         <!-- fim div -->
                         <!-- inicio div -->
                         
                         <!-- fim div -->
                            </div>
 
                        </div>
                        <div class="row ">
                       
                        <div class="d-flex justify-content-center align-items-center w-100">
                              <!-- inicio div -->
                          <div
                          class="input-div"
                          >
                          <!-- validation provider -->
                       
                           <label for="">Objectos deixados</label>
                           <input
                           v-model="managers.object_left"
                            type="text" 
                            readonly
                            >
                           
                         </div>
                         <!-- fim -->
                         <div 
                         class="input-div"
                         >

                         
                         
                          <label for="">Numero do PVC</label>
                          <input
                                  v-model="managers.pvc.number_pvc"
                                   type="text" class="" 
                                   placeholder="Escreva o seu nome" 
                                   readonly
                                   >
                                  
                         </div>
                         <!-- fim div -->

                          <!-- inicio div -->
                          <div
                          class="input-div"
                          >
                          <!-- validation provider -->
                       
                           <label for="">Estado</label>
                           <input
                           v-model="managers.progress.name"
                            type="text" 
                            readonly
                            >
                           
                         </div>
                         
                          
                        
                          
                        
                            </div>

                        </div>
                        <div class="row ">
                       
                        <div v-if="managers.progress.name == 'Aprovado' && managers.thing.id == '1'" 
                        class="d-flex flex-column justify-content-center align-items-center w-100">
                          <label for="">Entregar os pertences</label>
                          <div class="mt-2">
                          
                            
                            <select id="things.id" name="things.id" v-model="thingSelect" class="">
    <!-- Primeiro item sempre desabilitado -->
                              <option disabled value="">Selecione</option>
    <!-- Iterar sobre os elementos -->
                                <option 
                                    v-for="(thing, index) in things" 
                                    :value="thing.id" 
                                    :key="index" 
                                    :disabled="index === 0" 
                                    class="text-dark">
                                    {{ thing.name }}
                                </option>
                                </select>

                                
    
    
                         
                   
                          </div>

                            <div class="text-center font-weight-bolder">
                          <button 
                          @click.stop.prevent="managePertence()"
                          type="submit"

                          class="btn btn-login font-weight-bolder botao w-100 mt-4 mb-0 ">
                          <img 
                    
                   
                    src="@/assets/img/spinner.svg" 
                   
                    alt=""
                    class=" svg-login  "
                    >
                          Entregar os Pertences
                        </button>
                        </div>
                        </div>

                        <div v-else-if="managers.thing.id != '1'" class="col-12 text-center bg-danger rounded">
                              <p class="">Pertences ja entregue</p>
                        </div>

                        <div v-else class="col-12 text-center bg-danger rounded">
                              <p class="">Esperando a Area Administrativa Aprovar a visita</p>
                        </div>

                        </div>

                        

                  </form>
 
                
               </div>
               </div>
                </div>
          
          </div>
    


        

          </main>
         

       
        </div>

        <div>
          
        </div>
        
        </div>
  

        

       
        
    </div>
  </template>
  
  <script>
  
  import TheHeader from '@/components/Partials/TheHeader';
  import TheSidebar from '@/components/Partials/TheSidebar';
  import messages from '@/utils/messages';
  
  export default {
    name: 'TheManage',
    components: {
        TheHeader,
        
          TheSidebar,
         
    },
    data() {
            return{
              things: null,
              thingSelect: '',
            
              managers: {
        motive: '',
        user: {
          first_name: ''
        },
        visitor: {
          name: ''
        },
        object_left: '',
        pvc: {
          number_pvc: ''
        },
        progress: {
          name: ''
        },
        thing: {
          id: ''
        }
      }

           
            }
        },


        /* computed de pesquisa, ele vai ter o que eu mudar no router */


        mounted(){
         
          this.getManager(),
          this.getThings()
        }, 


      methods:{

        getThings(){
                this.$axios.get('v1/things').then((response) => {
                    
                    this.things = response.data.data;

                    const manageId = this.$route.params.manageId;
                    
                    console.log(manageId)
                    
                }
            )},

            async managePertence() {
      if (!this.thingSelect) {
        this.$notify({
          type: 'error',
          message: 'Por favor, selecione um item'
        });
        return;
      }

      this.loading = true;
      try {
        const id = this.$route.params.id;
        const response = await this.$axios.put(`v1/manage/update/${id}`, {
    thing_id: this.thingSelect,
});

        this.$toast.success(`Pertences entregues com sucesso!`);
        this.$router.push({ name: 'manage' });

       

      } catch (error) {
        this.$toast.error('Deu erro!');
      } finally {
        this.loading = false;
      }
    },
  

       
        getManager(){
                this.$axios.get('v1/manage/' + this.$route.params.id).then((response) => {
                  
                  
                    this.managers = response.data.data;
                    console.log(response.data.data, 'mana')
                }).catch((error) => {
                 // console.log(error)
               });
        }, 

       }
  
  }
  
  
  </script>
  
  <style scoped>
  @import url('https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,300;0,400;0,500;0,700;1,300;1,400&display=swap');
  
  .manage-panel{
    top: 8%;
   
   position: relative;
  }

  .borda{
    border: 1px solid red;
  }
  
  input[type=text]  {
  width: 100%;
  padding: 12px 20px;
  margin: 8px 0;
  box-sizing: border-box;
  border-radius: 5px;
  border-bottom: 2px solid white;
  border-top: 2px solid white;
  border-left: 2px solid white;
  border-right: 2px solid white;
}

.area-card {
    background: var( --background-color-form)!important;
    width: 100%;
    border-radius: 15px;
   
    padding: 40px;
  }

.margin-top{
  margin-top: 75px;
}

.side{
  
}
  
  .botao-modal{
    background-color: #aabb55!important;
    border: none!important;
  }
  .input-div{
    padding: 10px;
  }
  
  


   

 .search-input, select, input[type=text]{
  color: var( --accent-serv-color)!important;
}

 



    
   

/* eee */



		
  
  </style>