<template>
    <div class="manage-panel ">
      
        <header>
        <TheHeader />
    
        </header>


       
       <div class="row">
        <div class="col-md-2  max-top">
          <TheSidebar />
        
  
        </div>

        

        <div class="col-md-10 mb-5  ">
          
             <div class="area-card">
              <!-- tabela -->
             <div class=" card m-5 card-color-body mb-5 ">
              <div class="card-headers">
                  Filtro de Visitas Diarias
                    </div>
              <div id="card-body">
               
          <div class="row  w-100">
     
            <div class="d-flex justify-content-between">
              <div class="col-md-6 m-2">
        <label class="search-input" for="search-input" >Procurar:</label>
          <input type="text" id="search-input" class="label-color" v-model="searchQuery">
    </div >


    
            </div>
    
        
      </div>
          <table class="developer-table table-hover">
              <thead>
                  <tr>
                      <th>Id</th>
                      <th>Visitante </th>
                      <th>Funcionario a Visitar</th>
                      <th>Motivos da Visita</th>
                      <th>Data de Entrada</th>
                      <th>Aprovar</th>
                  </tr>
              </thead>
  
       
              <tbody
               v-for="(item, index) in paginatedItems" :key="item.id"
              >
                  <tr>
            
  
           
                      <td>{{ index+1}}</td>
                  
                      
  
                  
                                <td v-b-tooltip.hover.top="'Clique para mais detalhes!'">
            
            <router-link
            
                  class="tdcolor text-white"
                   :to="{name: 'ManageShow', params: {id: item.id}}"
                     >
                       {{ item.visitor?.name }}
                 </router-link >
          
          </td>
                                <td v-b-tooltip.hover.top="'Clique para mais detalhes!'">
           
            <router-link
            
                  class="tdcolor text-white"
                   :to="{name: 'ManageShow', params: {id: item.id}}"
                     >
                  {{ item.user_name }}


                 </router-link >
          
          </td>
          
        <td v-b-tooltip.hover.top="'Clique para mais detalhes!'">
              
              <router-link
            
                  class="tdcolor text-white"
                   :to="{name: 'ManageShow', params: {id: item.id}}"
                     >
                     {{ item.motive }}
                 </router-link >
            </td>
            <td v-b-tooltip.hover.top="'Clique para mais detalhes!'">
          
         
          <router-link
          
              class="tdcolor text-white"
               :to="{name: 'ManageShow', params: {id: item.id}}"
                 >
                 {{item.created_at}}
             </router-link >
        
        </td>

           
            <td style="width: 10px; margin-right:10px; "
           
            >
  
            
              
              <template >

                <div>
    <div  @click.stop.prevent="ManageAprove(item)">
        <b-icon 
        v-if="item.progress?.name === 'Aprovado' && idxs !== 'Pendente'"  
            icon="check-square" 
            scale="2" 
            variant="success"
            disabled 
        >
        Aprovado
        </b-icon>
        
        <b-icon 
            v-else-if="item.progress?.name === 'Pendente' && idxs !== 'Aprovado'" 
            icon="exclamation-triangle-fill" scale="2" variant="warning"
            animation="throb"
            
        >
            Pendente
        </b-icon>
    </div>
</div>

               
           

                 
              </template>
            
          
            </td>
         
                  </tr> 
           
  
         
              </tbody>
     
 
          </table>
          <div class="pagination">
              <button :disabled="currentPage === 1" @click="prevPage">Anterior</button>
              <span>{{ currentPage }} / {{ totalPages }}</span>
              <button :disabled="currentPage === totalPages" @click="nextPage">Proximo</button>
         </div>
     </div>



   


<!--  -->


      
          
        
           </div>
             </div>
            
            
        </div>


        </div>
  
  
   
             
    </div>
  </template>
  
  <script>
  
  import { mapState } from 'vuex';
  import TheHeader from '@/components/Partials/TheHeader';
  import TheSidebar from '@/components/Partials/TheSidebar';
  import messages from '@/utils/messages';
  import VueBottomSheetVue2 from "@webzlodimir/vue-bottom-sheet-vue2";

 import VueMultiDepartmentSelect from '@/components/Utils/VueMultiDepartmentSelect.vue';
  
  export default {
    name: 'TheManage',
    components: {
      
     
      TheHeader,
    
      TheSidebar,    
    VueBottomSheetVue2,
    
    VueMultiDepartmentSelect,
  },
    data() {
            return {
              administratives: [],
      form: {
        id: null,
        name: '',
        direction_id: '',
        department_id: '',
        section_id: '',
        department_ids: [],
        section_ids: []
      },

      directions: [],
      departments: [],
      sections: [],
    
             
                items: [],
                idxs: 0,
  
  
                spinner: {
                  manage: false,
                },
                /* paginate */
                categories: ["Todos", "Angola"],
                         selectedCategory: "Todos",
                         searchQuery: "",
                         itemManage: [],
                         currentPage: 1,
                         itemsPerPage: 5,
                  /* fm paginate */
            };
        },
         mounted() {
          
        
          this.getManage(),
          this.echoPrivat(),
         
         
       

setInterval(() => {
        this.processedEvents = [];
    }, 5 * 60 * 1000);
     
    },
  
    computed: {
      
      ...mapState({
                user: state => state.user.user,
            }),


                  filteredItems() {
                      let filteredItems = this.items;
           
                     
  
            if (this.searchQuery !== "") {
                          filteredItems = filteredItems.filter(item => 
              (item.user_name || '').toLowerCase().includes(this.searchQuery.toLowerCase()) ||
              (item.visitor?.name || '').toLowerCase().includes(this.searchQuery.toLowerCase()) ||
              (item.object_left || '').toLowerCase().includes(this.searchQuery.toLowerCase())


              );
                      }
                      return filteredItems; 
                  },

                 


             
                  totalPages() {
                      return Math.ceil(this.filteredItems.length / this.itemsPerPage);
                  },
                  
                  paginatedItems() {
                      const startIndex = (this.currentPage - 1) * this.itemsPerPage;
            
                      return this.filteredItems.slice(startIndex, startIndex + this.itemsPerPage);
                  },


                  getfullname(){
      return this.filteredItems;
   },
   
  
              },

              
    
  
        methods: {


          playNotificationSound() {

        const audio = new Audio('/assets/sound/livechat.mp3');
      audio.play().catch(error => {
        console.error('Erro ao reproduzir o som de notificação:', error);
      });


},


         
  
echoPrivat() {
    const userId = this.user.administrative_id;
    
    if (window.Echo) {
      window.Echo.private(`manage.${userId}`).stopListening('PrivateNotification');
    }

    window.Echo.private(`manage.${userId}`)
      .listen('PrivateNotification', async (e) => {
        try {
          const response = await this.$axios.get('v1/areaadmin/manage');
          
          if (Array.isArray(response.data.data)) { // Verifica se é array
            this.items = response.data.data;
            console.log(this.items, "items echo");

          } else {
            console.error('Dados recebidos não são um array:', response.data.data);
          }
          
          this.playNotificationSound();
          this.$toast.success(`o operador ${e.manage_user_firt_name + ' ' + e.manage_user_last_name} cadastrou uma nova visita`);
        } catch (error) {
          console.error('Erro ao atualizar dados:', error);
        }
      });
  },
              getManage(){
                  this.$axios.get('v1/areaadmin/manage').then((response) => {
                    // this.itemManage.push(response.data.data);
                   console.log(response.data, "tem algo ");
                        this.items = response.data.data;
                        console.log(this.items, "items gemanage");                 
                  }
              )}, 
  
              /* paginate */
              nextPage() {
                      if (this.currentPage < this.totalPages) {
                          this.currentPage++;
                      } 
                  }, 
                  prevPage() {
                      if (this.currentPage > 1) {
                          this.currentPage--;
                      }  
                  },

               
          
    
  
 ManageAprove(item) { 
  // Evita a chamada se já estiver aprovado
  if (item.progress?.name === 'Aprovado') {
    return;
  }

  this.$axios.put(`v1/manage/${item.id}`)
    .then(() => {
      const idx = this.items.findIndex(o => o.id === item.id);
      
      if (idx !== -1) {
        // ✅ Clona o objeto para forçar reatividade
        const updatedItem = { 
          ...this.items[idx], 
          progress: { ...this.items[idx].progress, name: 'Aprovado' }
        };

        // ✅ Substitui o item no array com Vue.set (ou reatribuição reativa)
        this.$set(this.items, idx, updatedItem);
        // ou, se estiver usando Vue 3:
        // this.items[idx] = updatedItem;
      }

      this.$toast.success('Visita aprovada com sucesso!');
    })
    .catch(() => {
      this.$toast.error('Erro ao aprovar a visita');
    });
},
  
      resetResponse() {
                
                this.response.color = '';
                this.response.message = '';
            },
  
            resetForm() {
               
                this.$refs.ManageStoreForm.reset();
                this.tags = [];
                /* this.customers = [];
                this.userSelect = []; */
                this.object_left = '';
                this.pvcSelect = '';
                this.editorData = '';
           
                
              
            }, 
  
      /* fim methods */
  
    }

    
  
  }
  
  
  
  
  </script>
  
  <style scoped>
  @import url('https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,300;0,400;0,500;0,700;1,300;1,400&display=swap');
  
  
  .manage-panel{
    top: 8%;
   overflow-x: hidden;
   position: relative;
  }

  input{
  
  }
  
   .bg-modal{
   background-color: var( --background-color-form)!important;
    width: 100%;
    height: 100%;
    padding: 40px;

    border-radius: 10px;
    box-shadow: var( --box-shadow-sidebar);
    border: #f2f2f2 1px solid;
}


.drawer-sheet-bg {
  background: var(--background-color-form);
}

.action-btn {
  padding: 6px 6px;       /* menos espaço interno */
  font-size: 0.8rem;      /* ícone menor */
  border-radius: 4px;     /* cantos suaves */
  line-height: 1;         /* centraliza o ícone */
}

.action-btn b-icon {
  vertical-align: middle;
}


.btn-modal-create{

  margin-top: 40px;
  margin-left: 280px;
}

.btn-modal{
  margin-top: 30px;
  margin-left: 360px;
  
}
  
  
  textarea
  {
  border: none;
  border-radius: 4px;
  padding: 10px; 
  width: 100%;
  resize: both;
  overflow: auto;
  }
  
  /*tag input style*/
  
  .tag-input {
    width: 100%;
   
   
    border-radius: 4px;
    color: black;
    font-size: 0.9em;
    min-height: 45px;
    box-sizing: border-box;
    padding: 0 10px;
    font-family: "Roboto";
   
  }
  
  .tag-input__tag {
    display: inline-block;
    height: 24px;
    color: rgb(243, 234, 234);
    float: left;
    font-size: 14px;
    margin: 0 20px;
    background-color: #667EEA;
    border-radius: 15px;
    margin-top: 10px;
    line-height: 24px;
    padding: 0 8px;
    font-family: "Roboto";
  }
  
  .tag-input__tag > span {
    
    cursor: pointer;
    opacity: 0.75;
    
    margin-left: 8px;
  }
  
  .tag-input__text {
  
    
    font-size: 1em;
  line-height: 40px;
  background: #4a417a;
  }
  
  .card-body{
    border-radius: 5px;
    background-color: var( --background-color-form)!important;
    box-shadow: var( --box-shadow-sidebar);
  
  }
  
  .modal-bottom{
    outline:none;
    text-decoration: none;
    cursor: pointer;
  
  }
  
 
  
  
    
    .editazul{
    color: rgb(176, 136, 43);
    }
    .botao-modal{
      background-color: #aabb55!important;
      border: none!important;
    }
    .input-div{
      padding: 10px;
    }
    
   
  
  td{
    cursor:pointer;
  }
  
    input{
       box-sizing: border-box;
     
      border: 1px solid white;
      
      text-decoration: none;
      cursor: pointer;
    
    }
    
   
    .developer-table {
              border-collapse: collapse;
              width: 100%;
              margin-top: 20px;
              text-align: center;
              font-family: Arial, sans-serif;
              font-size: 14px;
              color: #444444;
          }
  
          .developer-table th,
          .developer-table td {
              border: 1px solid #dddddd;
              padding: 8px;
          }
  
          .developer-table th {
              background-color: #f2f2f2;
              font-weight: bold;
              text-transform: uppercase;
          }
  
          .developer-table tr:nth-child(even) {
              background-color: #f9f9f9;
          }
  
          #category-filter,
          #search-input {
              margin-top: 10px;
          }
  
          #category-filter,
          #search-input {
              font-size: 14px;
              
              padding: 5px;
              border-radius: 3px;
              border: 1px solid #dddddd;
              color: #444444;
          }
  
          label {
              font-size: 16px;
              font-weight: bold;
              color: white;
              margin-right: 10px;
              margin-left: 10px;
          }
  
      .label-color{
        color: white;
      }
  
      
     
  
  /* eee */
  .pagination {
              display: flex;
              justify-content: center;
              align-items: center;
              margin-top: 20px;
          }
  
      thead{
        color:rgb(56, 54, 54);
      }
  
          button {
              padding: 10px 20px;
              font-size: 16px;
              font-weight: bold;
              color: #fff;
              background-color: #0077cc;
              border: none;
              border-radius: 5px;
              cursor: pointer;
              margin: 0 10px;
          }
  
          button:disabled {
              opacity: 0.5;
              cursor: not-allowed;
          }
  
          .area-card{
      background: var( --background-color-form);
      border-radius: 15px;
      margin: 85px;
      padding: 5px;
    }




.max-top{
  margin-top: 55px;
}
  </style>