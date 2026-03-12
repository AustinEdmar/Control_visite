<template>
    <div>
      <!-- Botão de Gerar Relatório com Prévia -->
      <div class="border-Pdf d-flex justify-content-end mr-3 ml-3"> 
        <a @click="generatePDFPreview" class="mt-2 btn btn-sm">
          <b-icon icon="file-earmark-pdf" scale="1" font-scale="1.5" class="text-danger mr-2"></b-icon>
          <span class="text-white font-bold span-gerar">Prévia do Relatório</span>
        </a>
      </div>

      <!-- Modal de Prévia do PDF -->
      <b-modal 
        v-model="showPreviewModal" 
        size="xl" 
        title="Prévia do Relatório" 
        @hidden="closePreviewModal"
      >
        <div class="text-center">
          <embed 
            v-if="pdfPreview" 
            :src="pdfPreview" 
            type="application/pdf" 
            width="100%" 
            height="500px"
          />
          <p class="mt-3 text-muted">
            Prévia limitada aos primeiros 5 registros
          </p>
        </div>
        <template v-slot:modal-footer>
          <b-button variant="secondary" @click="closePreviewModal">
            Fechar
          </b-button>
          <b-button variant="primary" @click="generatePDF">
            Gerar Relatório Completo
          </b-button>
        </template>
      </b-modal>
    </div>
  </template>
  
  <script>
 export default {
  data() {
    return {
      pdfPreview: null,
      showPreviewModal: false
    }
  },
  methods: {
    
  }
}
  

  </script>
  
  <style scoped>
  
  </style>
  