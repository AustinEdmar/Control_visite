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
          
             <div class="area-card container p-5">
             
  <div class="drawer-sheet-bg">
    <div class="audience-form card p-4">
      <h5 class="text-center mb-3">
        {{ form.id ? "Editar Área Administrativa" : "Nova Area Administrativa" }}
      </h5>

      <form @submit.prevent="handleSubmit">

        <div class="form-group mb-3">
          <div class="row">
          
            <div class="col-md-12">
              <label for="name">Nome</label>
              <input
                v-model="form.name"
                type="text"
                class="form-control"
                id="name"
                required
              > 
            </div>
          </div>
          

        </div>
        <!-- Direção -->
        <div class="form-group mb-3">
          <label for="direction_id">Direção</label>
          <select
            v-model="form.direction_id"
            class="form-control"
            id="direction_id"
            required
          >
            <option disabled value="">Selecione uma direção</option>
            <option v-for="dir in directions" :key="dir.id" :value="dir.id">
              {{ dir.name }}
            </option>
          </select>
        </div>

        <!-- Andar -->
        <div class="form-group mb-3">
          <label for="floor_id">Andar</label>
          <select
            v-model="form.floor_id"
            class="form-control"
            id="floor_id"
            required
          >
            <option disabled value="">Selecione o andar</option>
            <option v-for="floor in floors" :key="floor.id" :value="floor.id">
              {{ floor.name }}
            </option>
          </select>
        </div>

        <!-- Extensão -->
        <div class="form-group mb-3">
          <label for="extention">Extensão</label>
          <input
            v-model="form.extention"
            type="text"
            class="form-control"
            id="extention"
            required
          >
        </div>

    
        <!-- Botões -->
        <div class="d-flex justify-content-between mt-4">
          
          <button type="submit" class="btn btn-primary">
            {{ form.id ? "Atualizar" : "Salvar" }}
          </button>
        </div>
      </form>
    

     



<div class=" card m-5 card-color-body mb-5 ">
              <div class="card-headers">
                  Area Administrativas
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
                      <th>Nome</th>
                      <th>Ações</th>
                  </tr>
              </thead>
  
              <tbody>
    <tr v-for="admin in paginatedItems" :key="admin.id">
      <td>{{ admin.id }}</td>
      <td >{{ admin.name }}</td>

      <td class="text-center">
   <button @click="editAdmin(admin)" class="btn btn-sm btn-outline-primary me-1 action-btn">
    <b-icon icon="pencil"></b-icon>
  </button>
  <button @click="deleteAdmin(admin)" class="btn btn-sm btn-outline-danger action-btn">
    <b-icon icon="trash"></b-icon>
  </button>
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

       
        <div>
         

</div>

      
    </div>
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


 import VueMultiDepartmentSelect from '@/components/Utils/VueMultiDepartmentSelect.vue';
  
  export default {
    name: 'TheManage',
    components: {
      
     
      TheHeader,
    
      TheSidebar,    
  
    
    VueMultiDepartmentSelect,
  },
    data() {
            return {
              administratives: [],
      form: {
        id: null,
        name: '',
        direction_id: '',
        floor_id: '',
        extention: '',
        section_id: '',
        floor_ids: [],
        section_ids: []
      },

      directions: [],
      floors: [],
      sections: [],
    
             
                items: [],
                itemsArea: [],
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
          this.getDirection(),
          this.getFloor(),
        
         this.getAdministrative(),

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
           
                      if (this.selectedCategory !== "Todos") {
                          filteredItems = filteredItems.filter(item => item.nacionality_id === this.selectedCategory);
                      }
  
            if (this.searchQuery !== "") {
                          filteredItems = filteredItems.filter(item => 
              item.name.toLowerCase().includes(this.searchQuery.toLowerCase()));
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
     

  


  deleteAdmin(admin) {
  if (!confirm(`Tens certeza que desejas excluir "${admin.name}"?`)) {
    return; // Cancela a ação se o usuário desistir
  }

  this.$axios.delete(`v1/areaadmin/${admin.id}`)
    .then(() => {
      // Remove imediatamente da lista sem recarregar
      this.administratives = this.administratives.filter(a => a.id !== admin.id);
      
      this.$toast.success('Área administrativa excluída com sucesso ✅');
    })
    .catch(error => {
      console.error(error);
      this.$toast.error('Erro ao excluir área administrativa ❌');
    });
},


  editAdmin(admin) {
    this.form.id = admin.id;
    this.form.name = admin.name;
    this.form.direction_id = admin.direction_id;
    this.form.floor_id = admin.floor_id;
    this.form.extention = admin.extention;
  },

  resetFormModal() {
    this.form = {
      id: null,
      name: '',
      direction_id: '',
    
    


    };
  },

  


          getDirection(){
            this.$axios.get('v1/direction').then((response) => {
              this.directions = response.data.data;
            })
          },

         
          getFloor() {
  this.$axios.get('v1/floor').then((response) => {
    console.log(response.data.data, 'andares');
    this.floors = response.data.data;

  
  }).catch(error => {
    console.error('Erro ao carregar andares:', error);
  });
},

          getSection(){
            this.$axios.get('v1/section').then((response) => {
              this.sections = response.data.data;
            })
          },


          getAdministrative() {
  this.$axios.get('v1/areaadmin').then((response) => {
    
    
    this.administratives = response.data.data; // ✅ API retorna o array diretamente
    console.log(response.data.data, 'administrativo');

  }).catch((error) => {
    console.error('Erro ao carregar administrativos:', error);
  });
},
 


/* handleSubmit() {
  console.log("ID atual:", this.form.id); 

  const payload = {
    name: this.form.name,
    direction_id: this.form.direction_id,
    floor_id: this.form.floor_id,
    extention: this.form.extention
  };

  const url = this.form.id
    ? `v1/areaadmin/update/${this.form.id}`
    : 'v1/areaadmin/store';

  const method = this.form.id ? 'put' : 'post';

  console.log("Método:", method, "URL:", url, "Payload:", payload);

  this.$axios[method](url, payload)
    .then(response => {

      this.items.push(response.data.data);
      this.$toast.success('Área administrativa salva com sucesso');
      this.getAdministrative();
      this.resetFormModal();
    })
    .catch(error => {
      console.error('Erro ao salvar área administrativa:', error.response?.data || error);
      this.$toast.error('Erro ao salvar área administrativa');
    });
}, */


/* handleSubmit() {
  console.log("Enviando dados para criar nova área administrativa");

  const payload = {
    name: this.form.name,
    direction_id: this.form.direction_id,
    floor_id: this.form.floor_id,
    extention: this.form.extention
  };

  this.$axios.post('v1/areaadmin/store', payload)
    .then(response => {
      this.items.push(response.data.data);
      this.$toast.success('Área administrativa salva com sucesso');
      this.getAdministrative();
      this.resetFormModal();
    })
    .catch(error => {
      console.error('Erro ao salvar área administrativa:', error.response?.data || error);
      this.$toast.error('Erro ao salvar área administrativa');
    });
}, */


handleSubmit() {
  const payload = {
    name: this.form.name,
    direction_id: this.form.direction_id,
    floor_id: this.form.floor_id,
    extention: this.form.extention
  };

  // Se houver ID, é update; senão, é criação
  const isUpdate = !!this.form.id;
  const url = isUpdate
    ? `v1/areaadmin/update/${this.form.id}`
    : 'v1/areaadmin/store';
  const method = isUpdate ? 'put' : 'post';

  console.log(`${isUpdate ? 'Atualizando' : 'Criando'} área administrativa...`, payload);

  this.$axios[method](url, payload)
    .then(response => {
      if (isUpdate) {
        // Atualiza item na lista existente
        const index = this.items.findIndex(item => item.id === this.form.id);
        if (index !== -1) {
          //this.items[index] = response.data.data;
          this.$set(this.items, index, response.data.data);

        }
        
        this.$toast.success('Área administrativa atualizada com sucesso');
      } else {
        // Adiciona novo item
        this.items.push(response.data.data);
        this.$toast.success('Área administrativa criada com sucesso');
      }

      this.getAdministrative(); // Atualiza lista completa
      this.resetFormModal();    // Limpa o formulário/modal
    })
    .catch(error => {
      console.error('Erro ao salvar área administrativa:', error.response?.data || error);
      this.$toast.error('Erro ao salvar área administrativa');
    });
},


          playNotificationSound() {

const audio = new Audio('/assets/sound/livechat.mp3');
audio.play().catch(error => {
    console.error('Erro ao reproduzir o som de notificação:', error);
});


},


         
  
echoPrivat() {
    const userId = this.user.id;
    
    if (window.Echo) {
      window.Echo.private(`manage.${userId}`).stopListening('PrivateNotification');
    }

    window.Echo.private(`manage.${userId}`)
      .listen('PrivateNotification', async (e) => {
        try {
          const response = await this.$axios.get('v1/areaadmin');
          
          if (Array.isArray(response.data.data)) { // Verifica se é array
            this.items = response.data.data;
          } else {
            console.error('Dados recebidos não são um array:', response.data.data);
          }
          
          this.playNotificationSound();
        //  this.$toast.success(`${e.first_name} ${e.last_name} cadastrou uma nova visita`);
        } catch (error) {
          console.error('Erro ao atualizar dados:', error);
        }
      });
  },
              getManage(){
                  this.$axios.get('v1/areaadmin').then((response) => {
                    // this.itemManage.push(response.data.data);
                   console.log(response.data, "tem algo ");
                        this.items = response.data.data;
                 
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
                this.getfullname;

    this.paginatedItems;
    // Evita a chamada se já estiver aprovado
    if (item.progress?.name === 'Aprovado') {
        return;
    }
    this.$axios.put(`v1/manage/${item.id}`).then(() => {
        const idx = this.items.findIndex(o => o.id === item.id);
        
      /*   if (idx !== -1) {
            
            this.items[idx].progress.name = 'Aprovado';
        
          } */

        this.$toast.success(`Visita aprovada com sucesso!`);
    });
}
,
  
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
      
      max-height: 90vh; /* altura máxima da div (90% da altura da tela) */
  overflow-y: auto;  /* ativa scroll vertical */
  
    }




.max-top{
  margin-top: 55px;
}
  </style>