<template>
  <div class="audience-form card">
   

   
    
    <form @submit.prevent="handleSubmit">
        <div class="mb-4">
    <h2 class="form-title text-white">{{ isEditing ? 'Editar' : 'Nova' }} Audiência</h2>
   </div>
      <div class="form-container">
        <!-- Row 1 -->
        <div class="form-row">
          <div class="form-group form-group-inline">
            <label>Usuário</label>
            <select v-model="form.user_id" required>
              <option value="">Selecione</option>
              <option v-for="user in users" :key="user.id" :value="user.id">
                {{ user.first_name }}
              </option>
            </select>
          </div>

          <div class="form-group form-group-inline">
            <label>Visitante</label>
            <select v-model="form.visitor_id" required>
              <option value="">Selecione</option>
              <option v-for="visitor in visitors" :key="visitor.id" :value="visitor.id">
                {{ visitor.name }}
              </option>
            </select>
          </div>

          <div class="form-group form-group-inline">
            <label>Entidade / Empresa </label>
            <input v-model="form.from_at" type="text" />
          </div>
        </div>

        <!-- Row 2 -->
        <div class="form-row">
          <div class="form-group form-group-inline">
            <label>Data e Hora</label>
            <input v-model="form.consulting_date" type="datetime-local" />
          </div>

          <div class="form-group form-group-inline">
            <label>Email</label>
            <input v-model="form.email" type="text" />
          </div>

          <div class="form-group form-group-inline">
            <label>Status</label>
            <select v-model="form.consulting_status">
              <option value="scheduled">Agendar</option>
              <option value="completed">Realizada</option>
              <option value="cancelled">Cancelada</option>
            </select>
          </div>
        </div>

        <!-- Row 3 -->
        <div class="form-row">
          <div class="form-group form-group-inline">
            <label>Descrição</label>
            <textarea v-model="form.consulting_description" class="w-40">

            </textarea>
          </div>

        
        </div>

        <!-- Row 4 -->
        <div class="form-row">
          <div class="form-group form-group-inline checkbox-container">
            <label class="checkbox-label">
              <input v-model="form.is_online" type="checkbox" />
              Audiência Online
            </label>
          </div>

          <div class="form-group form-group-inline" v-if="form.is_online">
            <label>Link da Reunião</label>
            <input v-model="form.meeting_link" type="url" />
          </div>

          <div class="form-group form-group-inline" v-else>
            <label>Sala/Local</label>
            <input v-model="form.meeting_room" type="text" />
          </div>
        </div>
      </div>

      <div class="form-actions">
        <button type="button" @click="$emit('cancel')" class="btn-cancel">
          Cancelar
        </button>
        <button type="submit" class="btn-submit">
          {{ isEditing ? 'Salvar' : 'Cadastrar Audiencia' }}
        </button>
      </div>
    </form>
  </div>
  </template>
  
  <script>
  export default {
    name: 'AudienceForm',
  
    props: {
      audience: {
        type: Object,
        default: null
      }
    },
    /* 'consulting_date',
        'from_at',
        'consulting_status',
        'consulting_description',
        
        'is_online',
        'meeting_link',
        'meeting_room',
        'user_id',
        'visitor_id' */
  
    data() {
    return {
      users: [],
      visitors: [],
      form: {
        from_at: '',
        consulting_date: '',
       
        consulting_status: 'scheduled',
        consulting_description: '',
     
        is_online: false,
        meeting_link: '',
        meeting_room: '',
        user_id: '',
        visitor_id: ''
      }
    };
  },

  computed: {
    isEditing() {
      return !!this.audience;
    }
  },

  methods: {
    async fetchUsers() {
      try {
        const response = await this.$axios.get('v1/users');
        this.users = response.data.data;
      } catch (error) {
        console.error('Error fetching users:', error);
      }
    },

    async fetchVisitors() {
      try {
        const response = await this.$axios.get('v1/visitor');
        this.visitors = response.data.data;
        console.log(this.visitors)
      } catch (error) {
        console.error('Error fetching visitors:', error);
      }
    },

    handleSubmit() {
      if (!this.form.user_id || !this.form.visitor_id) {
        alert('Por favor, selecione um usuário e um visitante.');
        return;
      }
      this.$emit('submit', this.form);
    }
  },

  async created() {
    await Promise.all([
      this.fetchUsers(),
      this.fetchVisitors()
    ]);

    if (this.audience) {
      this.form = { ...this.audience };
    }
  }

  };
  </script>
  
  <style scoped>
.audience-form {
   
    display: flex;
    justify-content: center;
  padding: 20px;
  margin: 10px 50px;
}

.form-title {
  margin-bottom: 40px;
  font-size: 1.5rem;
  color: #333;
}

.form-container {
  display: flex;
  flex-direction: column;
  gap: 15px;
}

.form-row {
  display: flex;
  flex-wrap: wrap;
  gap: 15px;
  align-items: flex-start;
}

.form-group-inline {
  flex: 1;
  min-width: 200px;
  margin-bottom: 0;
}

.form-group label {
  display: block;
  margin-bottom: 5px;
  font-weight: 500;
  color: whitesmoke;
}

.form-group input[type="text"],
.form-group input[type="datetime-local"],
.form-group input[type="url"],
.form-group select,
.form-group textarea {
  width: 100%;
  padding: 8px;
  border: 1px solid #ddd;
  border-radius: 4px;
  font-size: 14px;
}

.form-group textarea {
  height: 80px;
  resize: vertical;
}

.checkbox-container {
  display: flex;
  align-items: center;
  min-height: 41px; /* Match height of other inputs */
}

.checkbox-label {
  display: flex;
  align-items: center;
  gap: 8px;
  cursor: pointer;
  margin-top: 20px;
}

.checkbox-label input[type="checkbox"] {
  margin: 0;
}

.form-actions {
  display: flex;
  justify-content: flex-end;
  gap: 10px;
  margin-top: 20px;
  padding-top: 20px;
  border-top: 1px solid #eee;
}

.btn-submit,
.btn-cancel {
  padding: 8px 16px;
  border-radius: 4px;
  border: none;
  cursor: pointer;
  font-weight: 500;
  transition: background-color 0.2s;
}

label{
    color: white;
}

.btn-submit {
  background-color: #1976d2;
  color: white;
}

.btn-cancel {
  background-color: #9e9e9e;
  color: white;
}

@media (max-width: 768px) {
  .form-group-inline {
    flex: 100%;
  }
  
  .form-row {
    flex-direction: column;
  }
  
  .checkbox-container {
    min-height: auto;
  }
  
  .checkbox-label {
    margin-top: 0;
  }
}
  </style>