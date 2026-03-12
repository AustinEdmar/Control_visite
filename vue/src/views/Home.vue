<template>
  <div class="home">
      <header>
     
          <TheHeader />
      </header>

      <section class="section">
      <div class="lab-dash d-flex justify-align-start ml-5">
        <h4 class="text-bold text-secondary">Dashboard</h4>
      </div>
      <div class="container ">
              <div class="card-sections row d-flex justify-content-around  w-100"> 
                  <div class="card" style="">
                      <div class="card-headers card-header-1"><h5 class="card-title"> Visitantes Nacionais </h5></div>
                      <div class="card-body " >
                          
                          <h1 class="card-subtitle mb-2 text-muted font-weight-bold font-size-4" > 
                              <b-icon icon="person-fill" class="mx-2"></b-icon>   
                            
                                {{totalVisitantes}}
                              </h1>
                          
                         
                      </div>
                      </div>
                  <div class="card" >
                      <div class="card-headers card-header-2">
                          <h5 class="card-title"> Visitantes Estrangeiros </h5>
                      </div>
                      <div class="card-body">
                          
                          <h1 class="card-subtitle mb-2 text-muted font-weight-bold font-size-4" >
                              <b-icon icon="people-fill" class="mx-2"></b-icon> {{totalEstrangeiros}} </h1>
                         
                      </div>
                      </div>
                  <div class="card" >
                      <div class="card-headers card-header-3">
                          <h5 class="card-title">Total Visitantes Hoje</h5>
                      </div>
                      <div class="card-body">
                          
                          <h1 class="card-subtitle mb-2 text-muted font-weight-bold font-size-4" > 
                              <b-icon icon="bar-chart-fill" class="mx-2"></b-icon> {{visitantesToday.length}} </h1>
                         
                      </div>
                      </div>
                  
              </div>
          </div>
      
     
     </section>
     <!-- cm -->
     <div class="dash-content ">
  
      
     </div> <!-- cm -->

     <div class="tabela  d-flex justify-content-center mt-5">
      
      <div class="area-card  ">
       
        <div class=" card card-tabela w-100">
          <div class="card-headers">
                Relatorios  de Visitas
                  </div>
            <div id="card-body">
              
        
        <div class=" ">
    
    <div class=" w-100 ">
      <div class="row m-3 ">
         
            <div class="col">
              <label class="search-input" for="search-input" >Procurar por:</label>
            <input type="text" id="search-input" class="input-search" v-model="searchQuery" >
         
            </div>

            <div class="col">
              <label class="search-input" for="search-input" > Area Administrativa:</label>
              <select id="category-filter" v-model="selectedAreaAdmin" >
            <option class=" text-dark" value="" >Seleccione a Area Administrativa</option>
            <option  class=" text-dark" v-for="AreaAdmin in AreaAdmins" :key="AreaAdmin.id" :value="AreaAdmin.name">{{ AreaAdmin.name }}</option>
        </select>
         
            </div>

            <!-- <div class="col">
              <label class="search-input" for="search-input" > Departamento:</label>
              <select id="category-filter" v-model="selectedDepartment" >
                <option class=" text-dark" value="" >Seleccione o Departamento</option>
            <option class=" text-dark"  v-for="department in departments" :key="department.id" :value="department.name">{{ department.name }}</option>
             </select>
         
            </div> -->
           <!--  <div class="col">
              <label class="search-input" for="search-input" > Secção:</label>
              <select id="category-filter" v-model="selectedSection" >
                <option class=" text-dark" value="" >Seleccione a Section</option>
            <option class=" text-dark"  v-for="section in sections" :key="section.id">{{ section.name }}</option>
             </select>
         
            </div> -->

           <!--  <div class="col">
              <label class="search-input" for="search-input" > Funcionario:</label>
            <input type="text" id="search-input" class="input-search" v-model="searchUser">
         
            </div> -->

            <div class="col">
              <label class="search-input" for="search-input" >Data Inicio:</label>
            <input type="date" id="search-input" class="input-search" v-model="startDate" locale="pt" lang="pt-BR">
         
            </div>

            <div class="col">
              <label class="search-input" for="search-input" >Data Até:</label>
            <input type="date" id="search-input" class="input-search text-white" v-model="endDate" locale="pt" lang="pt-BR">
         
            </div>
         
            
       
      </div>
  </div >

    </div>
       <div id="data-to-export">
        <table class="developer-table  table-hover">
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Motivo da Visita </th>
                   
                    <th>Nacionalidade</th>
                    <th>Visitante</th>
                    <th>N* Documento</th>
                    <th>Telefone</th>
                    <th>Funcionario</th>
                    
                    <th>Area Visitada</th>
                  
                    <th>Data de Entrada</th>

                    <th>Data de Saida</th>
                    <th>Estado</th>
                </tr>
            </thead>

     
            <tbody
    v-for="(item, index) in paginatedItems" :key="item.id"
    >
      <tr>
        

       
        <td>{{ index+1}}</td>
        

       <td v-b-tooltip.hover.top="'Clique para mais detalhes!'">
        
        
        <router-link
        
              class="tdcolor"
               :to="{name: 'ManageShow', params: {id: item.id}}"
                 >
                 {{ item.motive }} 
             </router-link >
      
      </td>
        <td v-b-tooltip.hover.top="'Clique para mais detalhes!'">
          
         
          <router-link
          
              class="tdcolor"
               :to="{name: 'ManageShow', params: {id: item.id}}"
                 >
                 {{ item.visitor.nacionality.name }}
             </router-link >


        
        </td>
       

        <td v-b-tooltip.hover.top="'Clique para mais detalhes!'">
          
         
          <router-link
          
              class="tdcolor"
               :to="{name: 'ManageShow', params: {id: item.id}}"
                 >
                 {{ item.visitor.name }}
             </router-link >
        
        </td>

        <td v-b-tooltip.hover.top="'Clique para mais detalhes!'"> 
        <router-link
          
              class="tdcolor"
               :to="{name: 'ManageShow', params: {id: item.id}}"
                 >
                 {{ item.visitor.doc_number }}
             </router-link >
        
        </td>
         <td v-b-tooltip.hover.top="'Clique para mais detalhes!'"> 
        <router-link
          
              class="tdcolor"
               :to="{name: 'ManageShow', params: {id: item.id}}"
                 >
                 {{ item.visitor.phone_number }}
             </router-link >
        
        </td>
        <td v-b-tooltip.hover.top="'Clique para mais detalhes!'">
          
         
          <router-link
          
              class="tdcolor"
               :to="{name: 'ManageShow', params: {id: item.id}}"
                 >
                {{ item.user_name }}
             </router-link >
        
        </td>
     
       <td v-b-tooltip.hover.top="'Clique para mais detalhes!'">
          
         
          <router-link
          
              class="tdcolor"
               :to="{name: 'ManageShow', params: {id: item.id}}"
                 >
                {{ item.administrative.name }}
             </router-link >
        
        </td>
        

        <td v-b-tooltip.hover.top="'Clique para mais detalhes!'">
          
         
          <router-link
          
              class="tdcolor"
               :to="{name: 'ManageShow', params: {id: item.id}}"
                 >
                 {{item.created_at}}
             </router-link >
        
        </td>
         <td v-b-tooltip.hover.top="'Clique para mais detalhes!'">
  <router-link
    class="tdcolor"
    :to="{ name: 'ManageShow', params: { id: item.id } }"
  >
 
<div v-if="item.updated_at === item.created_at" class="bordered">
  
  <span class="visually-hidden">{{ '00/00/0000' }}</span>
</div>
<div v-else-if="item.updated_at !== item.created_at &&  item.thing_id === '1'" class="bordered">
 
  <span class="visually-hidden">{{ '00/00/0000' }}</span>
</div>
<div v-else  class="bordered bg-success">
  {{ item.updated_at }}
</div>


  </router-link>
        </td>
         <td v-b-tooltip.hover.top="'Clique para mais detalhes!'">
  <router-link
    class="tdcolor"
    :to="{ name: 'ManageShow', params: { id: item.id } }"
  >
 
<div v-if="item.updated_at === item.created_at" class="bordered bg-danger">
  <span class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>
  <span class="visually-hidden">{{ 'Não Aprovado' }}</span>
</div>
<div v-else-if="item.updated_at !== item.created_at &&  item.thing_id === '1'" class="bordered bg-warning">
  <span class="spinner-grow spinner-grow-sm mr-2 " role="status" aria-hidden="true"></span>
  <span class="visually-hidden">{{ 'Aprovado mas, sem saída' }}</span>
</div>
<div v-else  class="bordered bg-success">
  {{ 'Aprovado' }}
</div>


  </router-link>
        </td>

        
     
      </tr> 
       

     
    </tbody>
   

        </table>
      </div>

         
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
      <!--   <b-button variant="secondary" @click="closePreviewModal">
          Fechar
        </b-button> -->
        <button  @click="closePreviewModal" class="btn botao-fechar btn btn-danger font-weight-bolder w-gin100 mt-4 mb-0 "> Fechar</button>
        <button  @click="generatePDF" class="btn  botao-login font-weight-bolder w-gin100 mt-4 mb-0 "> Gerar Relatório Completo</button>
        <!-- <b-button variant="primary" @click="generatePDF">
          Gerar Relatório Completo
        </b-button> -->
      </template>
    </b-modal>
  </div>
            
      <div class="pagination">
            <button :disabled="currentPage === 1" @click="prevPage">Anterior</button>
            <span>{{ currentPage }} / {{ totalPages }}</span>
            <button :disabled="currentPage === totalPages" @click="nextPage">Proximo</button>
       </div>
   </div>
    
 
      
         </div>
          
           </div>
                  </div>
             
 


                
  </div>
</template>

<script>

import TheHeader from '@/components/Partials/TheHeader';
import { mapState } from 'vuex';


import jsPDF from 'jspdf';
import 'jspdf-autotable';

const logoBase64 = 'data:image/webp;base64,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';

export default {
  name: 'TheHome',
  
  components: {
        TheHeader
    
      },
      
      data() {
  return {
    processedEvents: [],
    pdfPreview: null,
    showPreviewModal: false,
    manage: [],
    totalVisitantes: 0,
    totalEstrangeiros: 0,
    visitantesToday: 0,
    /* paginate */
    AreaAdmins: [],
    departments: [],
    sections: [],
    selectedAreaAdmin: null,
    selectedDepartment: null,
    selectedSection: null,
           searchQuery: "",
           searchUser: "",
           startDate: "",
           endDate: "",
           types: [], // Array para armazenar os tipos únicos
           items: [],
           currentPage: 1,
           itemsPerPage: 4,
    /* fm paginate */
        
    
  }
},

mounted(){
this.dashboard(),
this.AdminArea(),
/* this.department(),
this.section(), */
this.echo(),
this.echoPrivat(),
// this.getVisitor(),

setInterval(() => {
        this.processedEvents = [];
    }, 5 * 60 * 1000);


},

computed: {
  

      filteredItems() {
        let filteredItems = this.manage;
  
         if (this.selectedAreaAdmin) {
      filteredItems = filteredItems.filter(item =>
        item?.administrative?.name === this.selectedAreaAdmin
      );
    }
       
   
            

      if (this.searchQuery !== "") {
          filteredItems = filteredItems.filter(item => 
          item.motive.toLowerCase().includes(this.searchQuery.toLowerCase()) || 
        
          item.visitor.name.toLowerCase().includes(this.searchQuery.toLowerCase()) || 
          item.visitor.nacionality.name.toLowerCase().includes(this.searchQuery.toLowerCase()) || 
          item.visitor.phone_number.includes(this.searchQuery) || 
          item.visitor.doc_number.toLowerCase().includes(this.searchQuery.toLowerCase()) || 
          item.user_name.toLowerCase().includes(this.searchQuery.toLowerCase()) || 
          item.object_left.toLowerCase().includes(this.searchQuery.toLowerCase())
          );
          console.log('mudou-este', this.searchQuery) 
        } 

      if (this.searchUser !== "") {
          filteredItems = filteredItems.filter(item => 

          item.user_name.toLowerCase().includes(this.searchUser.toLowerCase()) ||
          item.user_name.toUpperCase().includes(this.searchUser.toUpperCase()) 
          
          );
          console.log('mudou-este', filteredItems) 
        } 

      if (this.startDate && this.endDate) {
        const start = new Date(this.startDate);
        const end = new Date(this.endDate);

        console.log(this.startDate, this.endDate)

        filteredItems = filteredItems.filter(item => {
      const itemDate = new Date(item.created_at); // Supondo que item.date é uma string de data
      return itemDate >= start && itemDate <= end;
    });
    console.log('Filtered by date range:', filteredItems);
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

      ...mapState({
              user: state => state.user.user,
          }),
    }, 

methods: {
  handleDateClick: function(arg) {
    alert('date click! ' + arg.dateStr)
  },

  
// Method to generate PDF preview
generatePDFPreview() {
    const doc = new jsPDF('landscape');

    // Tamanho da imagem
    const imgWidth = 60;
    const imgHeight = 60; 

    // Largura da página
    const pageWidth = doc.internal.pageSize.getWidth();

    // Centralizar a imagem
    const imgX = (pageWidth - imgWidth) / 2;

    // Adicionar imagem ao cabeçalho
    doc.addImage(logoBase64, 'PNG', imgX, 10, imgWidth, imgHeight);

    doc.setFontSize(18);
    doc.setTextColor(40);
    // Título do PDF
    doc.text("Relatório de Visitas", 14, 50);

    // Cabeçalho da tabela
    const headers = [["#","Área Administrativa", "Motivo", "Visitante", "Telefone do Visitante", "Objectos Deixados", "Visitado", "Entrada", "Saida"]];

    // Dados da tabela (limitar para prévia)
    const previewRows = this.filteredItems.slice(0, 5).map((item, index) => [
      index + 1,
      [
         item.administrative?.name
       
      ].filter(Boolean).join(' / '),
      item.motive,
      item.visitor.name,
      item.visitor.phone_number,
      item.object_left,
      `${item.user_name}`,
      item.created_at,
      item.updated_at == item.created_at ? "00/00/0000" : item.updated_at,
    ]);

    // Adicionar a tabela ao PDF
    doc.autoTable({
      head: headers,
      body: previewRows,
      startY: 75,
      styles: {
        fontSize: 10,
        cellPadding: 3,
        overflow: 'linebreak',
        valign: 'middle',
        fillColor: [245, 245, 245],
        textColor: [40, 40, 40],
        lineWidth: 0.1,
      },
      headStyles: {
        fillColor: [41, 128, 185],
        textColor: 255,
        fontSize: 12,
      },
      alternateRowStyles: {
        fillColor: [255, 255, 255],
      },
      margin: { top: 30 },
      didDrawPage: (data) => {
        const pageCount = doc.internal.getNumberOfPages();
        const pageSize = doc.internal.pageSize;
        const pageHeight = pageSize.height ? pageSize.height : pageSize.getHeight();
        doc.setFontSize(10);
        doc.text(`Prévia - Página ${data.pageNumber} de ${pageCount}`, data.settings.margin.left, pageHeight - 10);

        // Adicionar imagem em todas as páginas
        doc.addImage(logoBase64, 'PNG', imgX, 10, imgWidth, imgHeight);

        // Adicionar marca de prévia
        doc.setFontSize(24);
        doc.setTextColor(200);
        
      },
    });

    // Converter PDF para base64 para visualização
    this.pdfPreview = doc.output('datauristring');
    this.showPreviewModal = true;
  },

  // Método final de geração do PDF completo
  generatePDF() {
    const doc = new jsPDF('landscape');
    
    // Tamanho da imagem
    const imgWidth = 60;
    const imgHeight = 60;
    
    // Largura da página
    const pageWidth = doc.internal.pageSize.getWidth();
    
    // Centralizar a imagem
    const imgX = (pageWidth - imgWidth) / 2;
    
    // Adicionar imagem ao cabeçalho APENAS na primeira página
    doc.addImage(logoBase64, 'PNG', imgX, 10, imgWidth, imgHeight);
    
    doc.setFontSize(18);
    doc.setTextColor(40);
    
    // Título do PDF
    doc.text("Relatório de Visitas", 14, 50);
    
    // Cabeçalho da tabela
    const headers = [["#", "Área Administrativa", "Motivo", "Visitante", "Telefone do Visitante", "Objeto Deixado", "Visitado", "Entrada", "Saida"]];
    
    // Dados da tabela
    const rows = this.filteredItems.map((item, index) => [
        // Adicionando índice incremental
        index + 1,
        
        // Concatenando os valores para "Área Visitada"
        [
             item.administrative?.name
           
        ].filter(Boolean).join(' / '), // Juntar apenas valores existentes com " / "
        
        item.motive,
        item.visitor.name,
        item.visitor.phone_number,
        item.object_left,
        `${item.user_name}`,
        item.created_at,
        item.updated_at == item.created_at ? "00/00/0000" : item.updated_at,
    ]);
    
    // Adicionar a tabela ao PDF
    doc.autoTable({
        head: headers,
        body: rows,
        startY: 75,
        styles: {
            fontSize: 10,
            cellPadding: 3,
            overflow: 'linebreak',
            valign: 'middle',
            fillColor: [245, 245, 245], // cor das linhas
            textColor: [40, 40, 40], // cor do texto
            lineWidth: 0.1,
        },
        headStyles: {
            fillColor: [41, 128, 185], // cor do cabeçalho
            textColor: 255, // cor do texto do cabeçalho
            fontSize: 12,
        },
        alternateRowStyles: {
            fillColor: [255, 255, 255], // cor das linhas alternadas
        },
        margin: { top: 30 },
        didDrawPage: (data) => {
            // Número da página no rodapé
            const pageCount = doc.internal.getNumberOfPages();
            const pageSize = doc.internal.pageSize;
            const pageHeight = pageSize.height ? pageSize.height : pageSize.getHeight();
            
            doc.setFontSize(10);
            doc.text(`Página ${data.pageNumber} de ${pageCount}`, data.settings.margin.left, pageHeight - 10);
        },
    });
    
    // Salvar o PDF
    doc.save('Relatorio_de_Visitas.pdf');
},

  // Fechar modal de prévia
  closePreviewModal() {
    this.showPreviewModal = false;
    this.pdfPreview = null;
  },




dashboard() {
  this.$axios.get('v1/dashboard').then((response) => {
    this.manage = response.data.data;

    console.log(this.manage, "filtro admin");

    const hoje = new Date().toLocaleDateString('pt-BR'); // ex: "14/11/2025"
    let visitantesHoje = [];

    this.totalVisitantes = 0;
    this.totalEstrangeiros = 0;

    this.manage.forEach(item => {
      
      // Contagem Angola
      if (item.visitor?.nacionality?.name === 'Angola') {
        this.totalVisitantes++;
      }

      // Contagem Estrangeiros
      if (item.visitor?.nacionality?.name !== 'Angola') {
        this.totalEstrangeiros++;
      }

      // Data da API vem com hora: "14/11/2025 10:44"
      const dataItem = item.created_at.split(' ')[0]; // "14/11/2025"

      if (dataItem === hoje) {
        visitantesHoje.push(item);
      }
    });

    this.visitantesToday = visitantesHoje;
   // console.log("Visitantes hoje:", this.visitantesToday);

  }).catch((error) => {
    console.error(error);
  });
},

    AdminArea(){

    this.$axios.get('v1/dashboard/areaadmin').then((response) => {
                  
                  this.AreaAdmins = response.data.data
                
                
              }
          )},
    department(){

    this.$axios.get('v1/department').then((response) => {
                  
                  this.departments = response.data.data

                //  console.log('departamento', response.data.data)
                
              }
          )},

    section(){

    this.$axios.get('v1/section').then((response) => {
                  
                  this.sections = response.data.data
                
              }
          )},

    getVisitor(){
              this.$axios.get('v1/visitor').then((response) => {
               
                  const visitors = response.data.data;
                 
                            
              }
          )}, 

          

   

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

    console.log(userId, "userId echo");
    window.Echo.private(`manage.${userId}`)
      .listen('PrivateNotification', async (e) => {
        try {
          const response = await this.$axios.get('v1/dashboard');
          
          if (Array.isArray(response.data.data)) {
            this.manage = response.data.data;
            //console.log(this.manage, "manage");
            // Reset counters
            this.totalVisitantes = 0;
            this.totalEstrangeiros = 0;
            this.visitantesToday = [];
            
            // Get today's date in the required format
            const hoje = new Date().toLocaleDateString('pt-BR').replace(/\//g, '-');
           
            // Update counters with new data
            this.manage.forEach(item => {
              if (item.visitor && item.visitor.nacionality.name === 'Angola') {
                this.totalVisitantes += item.visitor.nacionality.name === 'Angola';
              }
              
              if (item.visitor.nacionality && item.visitor.nacionality.name !== 'Angola') {
                this.totalEstrangeiros += item.visitor.nacionality.name !== 'Angola';
              }
              
              // Check for today's visitors
              if (item.created_at.split(' ')[0] === hoje.split(' ')[0].replace(/-/g, '/')) {
                this.visitantesToday.push(item);
              //  console.log(this.visitantesToday, "today")
              }
            });
          } else {
            console.error('Dados recebidos não são um array:', response.data.data);
          }
          
          this.playNotificationSound();
          this.$toast.success(`${e.manage_user_firt_name + ' ' + e.manage_user_last_name} cadastrou uma nova visita`);
        } catch (error) {
          console.error('Erro ao atualizar dados:', error);
        }
      });
  },       
  
   echo(){
            
              if (window.Echo) {
          window.Echo.channel('chat').stopListening('message.sent');
          }
              window.Echo.channel('chat').listen('.message.sent', (e)=>{
                console.log('canal austin d', e)
                  this.$axios.get('v1/dashboard').then((response) => {
                    
                     this.manage = response.data.data
                      // this.playNotificationSound();
         // this.$toast.success(` A visita para ${e.message.user_name } foi aprovada`);
                    })  
                })
                 
        
          },

          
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

}
  
}

</script>


<style scoped>

.section{
  margin-top: 50px;
}

.botao-fechar{
  background-color: rgb(242, 76, 76);
}
.agora {
background-color:#ECEFF1;
}

.card-tabela{
width: 100%;
}

.area-card {
    background: var( --background-color-form);
    width: 100%;
    border-radius: 15px;
   
    padding: 40px;
  }

.dash-row {
  padding: 30px;
  margin: 10px 3%;
  background: var( --background-color-form);
  border-radius: 15px;
}

.row-search{

width: 120vh;
}

.card-header-1 {
  background: var(--background-header);

  
}
.card-header-2 {
  background: var(--background-header2);

  
}
.card-header-3 {
  background: var(--background-header3);

  
}

.card-subtitle, h1{
color: white!important;
}

.tabela{
   padding-bottom: 80px; 
 margin: 0px 4%;
  
}



h4{
  padding: 80px 10px 10px 10px;
}

.container{
width: 100%;
margin: auto;
}

.dash-content{
  margin-top: 40px;
}

.card{
 margin: 0px 8px;
 width: 22rem; 
 border-radius: 25px;
 box-shadow: var( --box-shadow-1);
 transition: all 0.3s;


}

.card:hover{
transform: scale(1.05);
}

.card-body{
  background: var(--background-color-form);
  
}

.calendario{

}

.cadir{
  with:  95% !important;
}
.input-search {
border: 1px solid white;
border-radius: 5px;
}

select{
margin-top: 7px;
border: 1px solid white;
border-radius: 5px;
padding: 5px;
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
    color:black;
  }

  .developer-table tr:nth-child(even) {
    background-color: #f9f9f9;
  }

  .tdcolor{
    color: white;
  }


.span-gerar{
font-size: 18px;
}


.border-Pdf d-flex justify-content-end{
      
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

  .visitor-card{
    background: var( --background-color-form);
    border-radius: 15px;
    margin: 80px 40px;
  }

  .home {
    overflow-x: hidden;
  }

</style>








