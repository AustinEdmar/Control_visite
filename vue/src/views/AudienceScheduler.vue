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

      <div class="col-md-10 mb-5 mt-5">
        <div class="audience-list container">
          <div class="area-card">
            <div class="header">
              <button @click="openBottomSheet()" class="btn btn-primary">
                Nova Audiência
              </button>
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
                <option value="scheduled">Agendada</option>
                <option value="completed">Realizada</option>
                <option value="cancelled">Cancelada</option>
              </select>
            </div>

            <table class="developer-table table-hover">
              <thead>
                <tr>
                  <th>Proveniencia</th>
                  <th>Data</th>
                  <th>Email</th>
                  <th>Status</th>
                  <th>Visitante</th>
                  <th>AO Director</th>
                  <th>Ações</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="audience in paginatedAudiences" :key="audience.id">
                  <td>{{ audience.from_at }}</td>
                  <td>{{ formatDate(audience.consulting_date) }}</td>
                  <td>{{ audience.email }}</td>
                  <td>
                    <span :class="['status-badge', audience.consulting_status]">
                      {{ translateStatus(audience.consulting_status) }}
                    </span>
                  </td>
                  <td>{{ audience.visitor.name }}</td>
                  <td>{{ audience.user.first_name }}</td>
                  <td>
                    <div class="row">
                      <div class="col-sm-4">
                        <i @click="editAudience(audience)" class="fas fa-edit icon-edit"></i>
                      </div>
                      <div class="col-sm-4">
                        <i @click="deleteAudience(audience.id)" class="fas fa-trash-alt icon-delete"></i>
                      </div>
                    </div>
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
              <audience-form
                :audience="selectedAudience"
                @submit="handleSubmit"
                @cancel="closeBottomSheet"
              />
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
import AudienceForm from '@/components/Utils/AudienceForm.vue';

export default {
  name: 'AudienceList',
  components: {
    AudienceForm,
    VueBottomSheetVue2,
    TheHeader,
    TheSidebar,
  },

  data() {
    return {
      audiences: [],
      search: '',
      statusFilter: '',
      selectedAudience: null,
      currentPage: 1,
      itemsPerPage: 10,
      totalItems: 0,
      loading: false
    };
  },

  computed: {
    filteredAudiences() {
      return this.audiences.filter(audience => {
        const matchesSearch = audience.email.toLowerCase()
          .includes(this.search.toLowerCase());
        const matchesStatus = !this.statusFilter || 
          audience.consulting_status === this.statusFilter;
        return matchesSearch && matchesStatus;
      });
    },

    totalPages() {
      return Math.ceil(this.filteredAudiences.length / this.itemsPerPage);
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

    paginatedAudiences() {
      const start = (this.currentPage - 1) * this.itemsPerPage;
      const end = start + this.itemsPerPage;
      return this.filteredAudiences.slice(start, end);
    }
  },

  methods: {
    async fetchAudiences() {
      this.loading = true;
      try {
        const response = await this.$axios.get('v1/audiences');
        this.audiences = response.data;
        this.totalItems = this.audiences.length;
      } catch (error) {
        console.error('Error fetching audiences:', error);
      } finally {
        this.loading = false;
      }
    },

    changePage(page) {
      if (page >= 1 && page <= this.totalPages) {
        this.currentPage = page;
      }
    },

    async handleSubmit(audienceData) {
      try {
        if (this.selectedAudience) {
          await this.$axios.put(
            `/api/audiences/${this.selectedAudience.id}`,
            audienceData
          );
        } else {
          await this.$axios.post('v1/audiences', audienceData);
        }
        await this.fetchAudiences();
        this.closeBottomSheet();
      } catch (error) {
        console.error('Error saving audience:', error);
      }
    },

    async deleteAudience(id) {
      if (confirm('Tem certeza que deseja excluir esta audiência?')) {
        try {
          await this.$axios.delete(`/api/audiences/${id}`);
          await this.fetchAudiences();
        } catch (error) {
          console.error('Error deleting audience:', error);
        }
      }
    },

    editAudience(audience) {
      this.selectedAudience = { ...audience };
      this.openBottomSheet();
    },

    openBottomSheet() {
      this.$refs.bottomSheet.open();
    },

    closeBottomSheet() {
      this.$refs.bottomSheet.close();
      this.selectedAudience = null;
    },

    formatDate(date) {
      return new Date(date).toLocaleString();
    },
    
    translateStatus(status) {
      const statusMap = {
        scheduled: 'Agendada',
        completed: 'Realizada',
        cancelled: 'Cancelada'
      };
      return statusMap[status] || status;
    }
  },

  watch: {
    search() {
      this.currentPage = 1;
    },
    statusFilter() {
      this.currentPage = 1;
    }
  },

  mounted() {
    this.fetchAudiences();
  }
};
</script>

<style scoped>
.manage-panel {
  top: 8%;
  overflow-x: hidden;
  position: relative;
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