// AudienceList.vue
<template>
  <div class="manage-panel">
    <header>
      <TheHeader />
    </header>

    <div class="row">
      <div class="col-md-2 mt-5">
        <TheSidebar />
      </div>

      <div class="col-md-10">
        <div class=" container-table-user ">
          <div class="area-card ">
            <div class="header">
              <!-- <button @click="openBottomSheet()" class="btn btn-primary">
                Novo Usuário
              </button> -->
            </div>

            <div class="filters">
              <div class="search d-flex justify-content-end mr-5">
                <div class="input-container">
                  <input 
                    type="text" 
                    v-model="search" 
                    placeholder="Buscar por..." 
                    class="search-input search-input-audience rounded" 
                  />
                  <span class="icon-search">🔍</span>
                </div>
              </div>
              <select v-model="statusFilter" class="status-filter">
                <option value="">Todos os status</option>
                <option value="activo">Ativo</option>
                <option value="inactivo">Inativo</option>
               
              </select>
            </div>

            <table class="developer-table table">
              <thead>
                <tr>
                  <th>Nome</th>
                  <th>Sobrenome</th>
                  <th>Foto</th>
                  
                  <th>Telefone</th>
                  <th>Email</th>
                  <th>Area Administrativa</th>
                  <th>Patente</th>
                  <th>Nivel</th>
                  <th>Sexo</th>
                  <th>Status</th>
                  <th>Ações</th>
                </tr>
              </thead>
              <tbody>

              
                <tr v-for="user in paginatedUsers" :key="user.id">
                  <td>{{ user.first_name }}</td>
                  <td>{{ user.last_name }}</td>
                  <td><img :src="user.image" alt="Avatar" class="img-fluid rounded-circle" style="width: 50px; height: 50px;"></td>
                 
                  <td>{{ user.phone_number }}</td>
                  <td>{{ user.email }}</td>
                   <td>{{ user.area.name }}</td>
                 <!--  <td v-if="user.direction_id">{{ user.direction.name }}</td>
                  <td v-if="user.department_id">{{ user.department.name }}</td>
                  <td v-if="user.section_id">{{ user.section.name }}</td> -->
                  <td v-if="user.police_rank_id">{{ user.police_rank.name }}</td>
                  <td v-if="user.level_id">
                    <span v-if="user.level_id === 1">Super Admin</span>
                    <span v-if="user.level_id === 2">Admin Chefe</span>
                    <span v-if="user.level_id === 3">Area Administrativa</span>
                    <span v-if="user.level_id === 4">Operador</span>
                  </td>
                  <td v-if="user.gender_id">{{ user.gender.name }}</td>
                  <td v-if="user.status_id">{{ user.status.name }}</td>
                  <td class="td-actions">
  <i class="fas fa-edit icon-edit" @click="editUser(user)"></i>
  <i class="fas fa-trash-alt icon-delete" @click.stop.prevent="deleteUser(user)"></i>
</td>


                </tr>
              </tbody>
            </table>

            <!-- Pagination Controls -->
            <div class="pagination-controls">
              <button 
                @click="changePage(currentPage - 1)"
                :disabled="currentPage === 1"
                class="pagination-btn"
              >
                Anterior
              </button>
              
              <div class="page-numbers">
                <button 
                  v-for="page in displayedPages" 
                  :key="page"
                  @click="changePage(page)"
                  :class="['page-number', { active: currentPage === page }]"
                >
                  {{ page }}
                </button>
              </div>

              <button 
                @click="changePage(currentPage + 1)"
                :disabled="currentPage === totalPages"
                class="pagination-btn"
              >
                Próxima
              </button>
            </div>
          </div>
          
          <vue-bottom-sheet-vue2 ref="bottomSheet" max-width="600px">
            <div class="drawer-sheet-bg">
                <div class="audience-form card">
    <form @submit.prevent="handleSubmit">
      <div class="mb-4">
        <h2 class="form-title text-white py-4">
          Editar Usuário 
        </h2>
      </div>

      <div class=" container">
        
          <div class="row">
            <div class="col-sm-6">
            <label>Nome</label>
            <input v-model="form.first_name" type="text" required />
          </div>
          <div class="col-sm-6">
            <label>Sobrenome</label>
            <input v-model="form.last_name" type="text" required />
          </div>
          
        </div>

        <div class="row">
          <div class="col-sm-6">
            <label>Email</label>
            <input v-model="form.email" type="email" />
          </div>

          <div class="col-sm-6">
            <label>Telefone</label>
            <input v-model="form.phone_number" type="text" />
          </div>
        </div>

        <div class="row">
          <div class="col-sm-6">
            <label>Status</label>
            <select v-model="form.status_id">
              <option value="">Selecione</option>
              <option value="1">Ativo</option>
              <option value="2">Inativo</option>
            </select>
          </div>

          <div class="col-sm-6">
            <label>Nivel</label>
            <select v-model="form.level_id">
              <option value="">Selecione</option>
              <option value="1">Super Admin</option>
              <option value="2"> Admin Chefe</option>
              <option value="3">Areas Administrativas</option>
              <option value="4">Operador</option>
            </select>
          </div>

          <div class="col-sm-6">
            <label>Gênero</label>
            <select v-model="form.gender_id">
              <option value="">Selecione</option>
              <option value="1">Masculino</option>
              <option value="2">Feminino</option>
            </select>
          </div>
        </div>

        <!-- <div class="row">
          <div class="col-sm-6">
            <label>Direção</label>
            <select v-model="form.direction_id">
              <option value="">Selecione</option>
             
            </select>
          </div>

          <div class="col-sm-6">
            <label>Departamento</label>
            <select v-model="form.department_id">
              <option value="">Selecione</option>
            </select>
          </div>
        </div> -->

        <div class="row">
         <!--  <div class="col-sm-6">
            <label>Secção</label>
            <select v-model="form.section_id">
              <option value="">Selecione</option>
            </select>
          </div> -->

         <!--  <div class="col-sm-6">
            <label>Patente</label>
            <select v-model="police_rank_select">
              <option value="">Selecione</option>
              <option v-for="patent in police_ranks" :key="patent.id" :value="patent.id">
                {{ patent.name }}
              </option>
            </select>
          </div> -->
        </div>
      </div>

      <div class="form-actions m-5">
        <button type="button" @click="closeBottomSheet" class="btn btn-secondary px-5 mr-2">
          Cancelar
        </button>
        <button type="submit" class="btn btn-primary px-5">
          {{ user ? 'Salvar' : 'Aprovar' }}
        </button>
      </div>
    </form>
  </div>
            </div>
          </vue-bottom-sheet-vue2>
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
import UsersForm from '@/components/Utils/UsersForm.vue';

export default {
  name: 'UsersPage',
  components: {
    UsersForm,
    VueBottomSheetVue2,
    TheHeader,
    TheSidebar,
  },

  data() {
    return {
      users: [],
      search: '',
      statusFilter: '',
      levelFilter: '',
      selectedUser: null,
      currentPage: 1,
      itemsPerPage: 10,
      totalItems: 0,
      loading: false,
      police_ranks: null,
      form: {
          first_name: '',
          last_name: '',
          email: '',
          phone_number: '',
          status_id: '',
          level_id: '',
          gender_id: '',
          direction_id: '',
          department_id: '',
          section_id: '',
          police_rank_id: ''
        }
    };
  },

  created() {
    this.fetchUsers();
    this.getPatents();
    this.getPolice();
    
  },

  computed: {
    filteredUsers() {
      return this.users.filter(user => {
        const matchesSearch = user.first_name.toLowerCase() 
          .includes(this.search.toLowerCase());
        const matchesStatus = !this.statusFilter || 

          user.status.name.toLowerCase() === this.statusFilter.toLowerCase();
        //console.log(matchesStatus);
        return matchesSearch && matchesStatus;
      });
    },

    totalPages() {
      return Math.ceil(this.filteredUsers.length / this.itemsPerPage);
    },

    displayedPages() {
      const maxPages = 5; // Number of page buttons to show
      let start = Math.max(1, this.currentPage - Math.floor(maxPages / 2));
      let end = Math.min(this.totalPages, start + maxPages - 1);
      
      if (end - start + 1 < maxPages) {
        start = Math.max(1, end - maxPages + 1);
      }
      
      return Array.from({ length: end - start + 1 }, (_, i) => start + i);
    },

    paginatedUsers() {
      const start = (this.currentPage - 1) * this.itemsPerPage;
      const end = start + this.itemsPerPage;
      return this.filteredUsers.slice(start, end);
    }
  },

  methods: {
    async fetchUsers() {
      this.loading = true;
      try {
        const response = await this.$axios.get('v1/users');
        console.log(response.data.data, 'users');
        this.users = response.data.data;
        this.totalItems = this.users.length;
      } catch (error) {
        console.error('Error fetching users:', error);
      } finally {
        this.loading = false;
      }
    },

    getPolice(){
              this.$axios.get('v1/police').then((response) => {
                  
                  this.police_ranks = response.data.data;
                  console.log(this.police_ranks, 'police_ranks');
              }
          )},

    changePage(page) {
      if (page >= 1 && page <= this.totalPages) {
        this.currentPage = page;
      }
    },

    async handleSubmit() {
  try {
    if (this.selectedUser) {
      await this.$axios.put(`v1/users/${this.selectedUser.id}`, this.form);
      console.log(this.form);
      
      this.$toast.success('Usuário editado com sucesso!');
    } else {
      await this.$axios.post('v1/users', this.form);
      this.$toast.success('Usuário criado com sucesso!');
    }

    await this.fetchUsers();
    this.closeBottomSheet();
  } catch (error) {
    console.error('Erro ao salvar usuário:', error);

    if (error.response) {
      const errorMessage = error.response.data.message || 'Erro ao salvar usuário.';
      this.$toast.error(errorMessage);
    } else {
      this.$toast.error('Erro de conexão. Tente novamente.');
    }
  }
},


    deleteUser(user) {
        if (confirm('Tem certeza que deseja excluir esta usuário?')) {
  this.$axios.delete(`v1/users/${user.id}`)
    .then(async () => {
      const idx = this.users.findIndex(o => o.id === user.id);
      await this.fetchUsers(); 
      this.users.splice(idx, 1);
      this.$toast.warning(`Usuário deletado com sucesso!`);
    })
    .catch(error => {
      console.error("Erro ao deletar usuário:", error);
      this.$toast.error("Erro ao deletar usuário!");
    });
  }
}
,

   

editUser(user) {
  this.selectedUser = user;

  // Preenche o formulário com os dados do usuário selecionado
  this.form = {
    first_name: user.first_name || '',
    last_name: user.last_name || '',
    email: user.email || '',
    phone_number: user.phone_number || '',
    status_id: user.status_id || '',
    level_id: user.level_id || '',
    gender_id: user.gender_id || '',
    direction_id: user.direction_id || '',
    department_id: user.department_id || '',
    section_id: user.section_id || '',
    police_rank_id: user.police_rank_id || '',
  };

  this.openBottomSheet(); // Abre o modal de edição
},


    openBottomSheet() {
      this.$refs.bottomSheet.open();
    },

    closeBottomSheet() {
      this.$refs.bottomSheet.close();
      this.selectedUser = null;
      this.form = {
    first_name: '',
    last_name: '',
    email: '',
    phone_number: '',
    status_id: '',
    level_id: '',
    gender_id: '',
    direction_id: '',
    department_id: '',
    section_id: '',
    police_rank_id: ''
  };
    },

    formatDate(date) {
      return new Date(date).toLocaleString();
    },
    
    
  },

 

  mounted() {
    this.fetchUsers();
  }
};
</script>

<style scoped>
.manage-panel {
  top: 8%;
  overflow-x: hidden;
  position: relative;
}

.td-actions {
  width: 70px;
  padding: 6px !important;
  text-align: center;
  vertical-align: middle;
  white-space: nowrap;
}

.icon-edit,
.icon-delete {
  font-size: 14px;
  margin: 0 14px;
  cursor: pointer;
}

.container-table-user {
  padding: 30px 30px 10px 10px;
  width: 100%;
}

.drawer-sheet-bg {
  background: var(--background-color-form);
}

:deep(.vue-bottom-sheet-vue2-content) {
  padding: 20px;
  border-top-left-radius: 16px;
  border-top-right-radius: 16px;
  background-color: white;
}

:deep(.vue-bottom-sheet-vue2-overlay) {
  background-color: rgba(0, 0, 0, 0.5);
}

.icon-edit {
  color: yellow;
  font-size: 20px;
  cursor: pointer;
}

.icon-delete {
  color: red;
  font-size: 20px;
  cursor: pointer;
}

.search-input-audience {
  background: transparent;
  border: 1px solid white;
  padding: 8px;
  color: white;
}

.input-container {
  position: relative;
  display: inline-block;
}

.search-input {
  padding-left: 30px;
  width: 100%;
  height: 40px;
}

.icon-search {
  position: absolute;
  top: 50%;
  right: 10px;
  transform: translateY(-50%);
  pointer-events: none;
  font-size: 16px;
  color: #999;
}

.area-card {
  background: var(--background-color-form);
  border-radius: 15px;
  margin: 35px 0px;
  padding: 60px;
}

.status-filter {
  margin-left: 10px;
  padding: 8px;
  border-radius: 4px;
  background: transparent;
  border: 1px solid white;
  color: white;
}

/* Pagination Styles */
.pagination-controls {
  display: flex;
  justify-content: center;
  align-items: center;
  margin-top: 20px;
  gap: 10px;
}

.page-numbers {
  display: flex;
  gap: 5px;
}

.page-number {
  padding: 5px 10px;
  border: 1px solid #ddd;
  background-color: white;
  color: #333;
  cursor: pointer;
  border-radius: 4px;
  min-width: 35px;
  text-align: center;
}

.page-number.active {
  background-color: #1976d2;
  color: white;
  border-color: #1976d2;
}

.pagination-btn {
  padding: 5px 15px;
  background-color: #1976d2;
  color: white;
  border: none;
  border-radius: 4px;
  cursor: pointer;
}

.pagination-btn:disabled {
  background-color: #cccccc;
  cursor: not-allowed;
}

/* Table Styles */
.developer-table {
  border-collapse: collapse;
  width: 100%;
  margin-top: 20px;
  text-align: center;
  font-family: Arial, sans-serif;
  font-size: 14px;
  color: white;
}

.developer-table th,
.developer-table td {
  border: 1px solid #dddddd;
  padding: 8px;
}

.developer-table th {
  background-color: white;
  font-weight: bold;
  text-transform: uppercase;
  color: black;
}

.status-badge {
  padding: 4px 8px;
  border-radius: 4px;
  font-size: 12px;
  font-weight: 500;
}

.scheduled {
  background-color: #4CAF50;
  color: white;
}

.completed {
  background-color: #2196F3;
  color: white;
}

.cancelled {
  background-color: #f44336;
  color: white;
}

/* Responsive Styles */
@media (max-width: 768px) {
  .area-card {
    padding: 20px;
    margin: 15px 0;
  }

  .pagination-controls {
    flex-wrap: wrap;
  }

  .search-input {
    width: 100%;
  }

  .developer-table {
    font-size: 12px;
  }

  .icon-edit,
  .icon-delete {
    font-size: 16px;
  }
}
</style>