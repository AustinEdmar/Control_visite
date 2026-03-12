<template>
    <div class="autocomplete">
      <input
        type="text"
        v-model="visitorQuery"
        placeholder="Procurar visitante por nome ou BI"
        @focus="showList = true"
        @input="showList = true"
      />
  
      <!-- Lista de sugestões -->
      <ul v-if="showList && filteredVisitors.length" class="suggestions">
        <li
          v-for="visitor in filteredVisitors"
          :key="visitor.id"
          @click="selectVisitor(visitor)"
        >
          {{ visitor.name }} — {{ visitor.doc_number }}
        </li>
      </ul>
    </div>
  </template>
  
  <script>
  export default {
    name: 'VisitorAutocomplete',
    data() {
      return {
        visitorQuery: '',
        allVisitors: [],
        showList: false,
      }
    },
    computed: {
      filteredVisitors() {
        const query = this.visitorQuery.trim().toLowerCase()
  
        if (!query) return []
  
        return this.allVisitors.filter(v =>
          v.name?.toLowerCase().includes(query) ||
          v.doc_number?.toLowerCase().includes(query)
        )
      }
    },
    created() {
      this.getAllVisitors()
    },
    methods: {
      getAllVisitors() {
        this.$axios.get('v1/visitor')
          .then((res) => {
            this.allVisitors = res.data.data
          })
          .catch((err) => {
            console.error('Erro ao buscar visitantes:', err)
          })
      },
      selectVisitor(visitor) {
        // Põe o nome no input (ou o BI, se quiser)
        this.visitorQuery = visitor.name + ' — ' + visitor.doc_number
        this.showList = false
  
        this.$emit('selected', visitor) // 🔥 Emite o visitante selecionado para o componente pai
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
  