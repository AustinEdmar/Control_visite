<template>
    <div class="autocomplete">
      <input
        type="text"
        v-model="userQuery"
        placeholder="Procurar funcionario por nome ou Telefone"
        @focus="showList = true"
        @input="showList = true"
      />
  
      <!-- Lista de sugestões -->
      <ul v-if="showList && filteredUsers.length" class="suggestions">
        <li
          v-for="user in filteredUsers"
          :key="user.id"
          @click="selectUser(user)"
        >
          {{ user.first_name }} — {{ user.phone_number }}
        </li>
      </ul>
    </div>
  </template>
  
  <script>
  export default {
    name: 'UserAutocomplete',
    data() {
      return {
        userQuery: '',
        allUsers: [],
        showList: false,
      }
    },
    computed: {
        filteredUsers() {
  const query = this.userQuery.trim().toLowerCase()

  if (!query) return []

  return this.allUsers.filter(v =>
    v.first_name?.toLowerCase().includes(query) ||
    String(v.phone_number || '').includes(query)
  )
}

    },
    created() {
      this.getAllUsers()
    },
    methods: {
      getAllUsers() {
        this.$axios.get('v1/users')
          .then((res) => {
            this.allUsers = res.data.data
          })
          .catch((err) => {
            console.error('Erro ao buscar users:', err)
          })
      },
      selectUser(user) {
  const ext =
    user.direction?.extention ||
    user.department?.extention ||
    user.section?.extention ||
    'Sem extensão'

  this.userQuery = `${user.first_name} — Extensão: ${ext} — Tel: ${user.phone_number}`
  this.showList = false

  this.$emit('selected', user)
}

    }
  }
  </script>
  
  <style scoped>
  .autocomplete {
    position: relative;
    width: 300px;
  }
  
  input {
    width: 100%;
    padding: 8px;
    font-size: 16px;
  }
  
  .suggestions {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: rgb(42, 63, 200);
    border: 1px solid lightgray;
    max-height: 200px;
    overflow-y: auto;
    z-index: 10;
    list-style: none;
    padding: 0;
    margin: 0;
  }
  
  .suggestions li {
    padding: 10px;
    cursor: pointer;
  }
  
 
  </style>
  