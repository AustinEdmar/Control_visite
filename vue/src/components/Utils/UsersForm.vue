
<template>
    <div class="audience-form card">
      <form @submit.prevent="handleSubmit">
        <div class="mb-4">
          <h2 class="form-title text-white">
            {{ user ? 'Editar Usuário' : 'Novo Usuário' }}
          </h2>
        </div>
  
        <div class="form-container">
          <div class="form-row">
            <div class="form-group form-group-inline">
              <label>Nome</label>
              <input v-model="form.first_name" type="text" required />
            </div>
            <div class="form-group form-group-inline">
              <label>Sobrenome</label>
              <input v-model="form.last_name" type="text" required />
            </div>
          </div>
  
          <div class="form-row">
            <div class="form-group form-group-inline">
              <label>Email</label>
              <input v-model="form.email" type="email" />
            </div>
  
            <div class="form-group form-group-inline">
              <label>Telefone</label>
              <input v-model="form.phone_number" type="text" />
            </div>
          </div>
  
          <div class="form-row">
            <div class="form-group form-group-inline">
              <label>Status</label>
              <select v-model="form.status_id">
                <option value="">Selecione</option>
                <option value="1">Ativo</option>
                <option value="2">Inativo</option>
              </select>
            </div>
  
            <div class="form-group form-group-inline">
              <label>Gênero</label>
              <select v-model="form.gender_id">
                <option value="">Selecione</option>
                <option value="1">Masculino</option>
                <option value="2">Feminino</option>
              </select>
            </div>
          </div>
  
          <div class="form-row">
            <div class="form-group form-group-inline">
              <label>Direção</label>
              <select v-model="form.direction_id">
                <option value="">Selecione</option>
                <!-- exemplo: <option :value="d.id" v-for="d in directions" :key="d.id">{{ d.name }}</option> -->
              </select>
            </div>
  
            <div class="form-group form-group-inline">
              <label>Departamento</label>
              <select v-model="form.department_id">
                <option value="">Selecione</option>
              </select>
            </div>
          </div>
  
          <div class="form-row">
            <div class="form-group form-group-inline">
              <label>Secção</label>
              <select v-model="form.section_id">
                <option value="">Selecione</option>
              </select>
            </div>
  
            <div class="form-group form-group-inline">
              <label>Patente</label>
              <select v-model="form.police_rank_id">
                <option value="">Selecione</option>
              </select>
            </div>
          </div>
        </div>
  
        <div class="form-actions">
          <button type="button" @click="$emit('cancel')" class="btn-cancel">
            Cancelar
          </button>
          <button type="submit" class="btn-submit">
            {{ user ? 'Salvar' : 'Cadastrar' }}
          </button>
        </div>
      </form>
    </div>
  </template>
  
  <script>
  export default {
    name: 'UsersForm',
  
    props: {
      user: {
        type: Object,
        default: null
      }
    },
  
    data() {
      return {
        form: {
          first_name: '',
          last_name: '',
          email: '',
          phone_number: '',
          status_id: '',
          gender_id: '',
          direction_id: '',
          department_id: '',
          section_id: '',
          police_rank_id: ''
        }
      };
    },
  
    methods: {
      handleSubmit() {
        this.$emit('submit', this.form);
      }
    },
  
    computed: {
       
        
       
      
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