<template>
    <div class="manage-panel">
        <header>
        <TheHeader />
    
        </header>
       <div class="row">
        <div class="col-md-2   ml-auto mr-auto mt-5">
          <TheSidebar />
        
  
        </div>
  
        <div class="col-md-9 visitor-card ">
         
         
          <main class="container mt-5">
            <!-- message erro -->
           
            <!--fim message erro -->

          <ValidationObserver
            ref="VisitorStoreForm"
            tag="form"
            @submit.stop.prevent="visitante()">
            <div class=" ">
              <div class="card ">
                  <div class="card-header color-thead">
                    Cadastrar Visitantes
                  </div>
                  <div class="card-body ">
                    <form role="form" >
                      <!-- row 1 -->
                        <div class="row">
                         
                        <div class="d-flex justify-content-center text-center">
                               <!-- inicio div -->
                         <div
                         class="input-div"
                         >
                         <!-- validation provider -->
                         <ValidationProvider
                            v-slot="{ errors }"
                            rules="required"
                            name=" nome"
                        >
                          <label for="">Nome</label>
                          <input
                                  v-model="firstName"
                                   type="text" class="" 
                                   placeholder="Escreva o seu nome" 
                                   >
                                   <div
                                v-if="!!errors[0]"
                                class="text-red-500 text-sm mb-2"
                            >
                                {{ errors[0] }}
                            </div>
                        </ValidationProvider>
                              <!-- validation fim -->
                         </div>
                         <!-- fim div -->

                          <!-- inicio div -->
                          <div
                          class="input-div"
                          >
                          <!-- validation provider -->
                         <ValidationProvider
                            v-slot="{ errors }"
                            rules="required"
                            name="data de nascimento"
                        >
                           <label for="">Data de Nascimento</label>
                           <input
                           v-model="Birthday"
                            type="date" 
                            min="1950-01-02"
                            max="2023-12-31"
                            placeholder="Seleccione a sua data" 
                            >
                            <div
                                v-if="!!errors[0]"
                                class="text-red-500 text-sm mb-2"
                            >
                                {{ errors[0] }}
                            </div>
                        </ValidationProvider>
                              <!-- validation fim -->
                         </div>
                          
                          <!-- fim div -->
                           <!-- inicio div -->
                        <!--  <div
                         class="input-div"
                         >
                          <label for="">Foto</label>
                          <input type="image" 
                          v-model="Image"
                            placeholder="tirar foto" 
                            >
                         </div> -->
                         <!-- fim div -->
                          <!-- inicio div -->
                          <div
                          class="input-div"
                          >
                          <ValidationProvider
                            v-slot="{ errors }"
                            rules="required"
                            name="numero do documento"
                        >
                           <label for="">Número Documento</label>
                           <input type="text" 
                           v-model="Doc_Number"
                             placeholder="Qual o seu numero doc" 
                             >
                             <div
                                v-if="!!errors[0]"
                                class="text-red-500 text-sm mb-2"
                            >
                                {{ errors[0] }}
                            </div>
                        </ValidationProvider>
                          </div>
                          <!-- fim div -->
                           <!-- inicio div -->
                         <div
                         class="input-div"
                         >
                         <ValidationProvider
                            v-slot="{ errors }"
                            rules="required"
                            name="Data de Emissão"
                        >
                          <label for="">date emition</label>
                          <input type="date" 
                          v-model="Doc_Emition"
                            placeholder="Qual da emition" 
                            >
                            <div
                                v-if="!!errors[0]"
                                class="text-red-500 text-sm mb-2"
                            >
                                {{ errors[0] }}
                            </div>
                        </ValidationProvider>
                         </div>
                         <!-- fim div -->
                         <!-- inicio div -->
                         <div
                         class="input-div"
                         >
                         <ValidationProvider
                            v-slot="{ errors }"
                            rules="required"
                            name="Filiacao"
                        >
                          <label for=""> Filicao</label>
                          <input type="text" 
                          v-model="Affiliation"
                            placeholder="Nome dos pais" 
                            >
                            <div
                                v-if="!!errors[0]"
                                class="text-red-500 text-sm mb-2"
                            >
                                {{ errors[0] }}
                            </div>
                        </ValidationProvider>
                         </div>
                         <!-- fim div -->
                            </div>
                            
                         
                         

                         
                        </div>
            <!-- row 1 -->
                        <div class="row">
                         
                          <div class="d-flex justify-content-center text-center">
                             <!-- inicio div -->
                       <div
                       class="input-div"
                       >
                       <ValidationProvider
                            v-slot="{ errors }"
                            rules="required"
                            name="Telefone"
                        >
                        <label for="">Telefone</label>
                        <input
                        v-model="phoneNumber" 
                         type="number" class=" " 
                         placeholder="Escreva o seu numero" 
                         >
                         <div
                                v-if="!!errors[0]"
                                class="text-red-500 text-sm mb-2"
                            >
                                {{ errors[0] }}
                            </div>
                        </ValidationProvider>
                       </div>
                       <!-- fim div -->

                        <!-- inicio div -->
                        <div
                        class="input-div"
                        >
                        <ValidationProvider
                            v-slot="{ errors }"
                            rules="required"
                            name="Genero"
                        >
                         <label for="">Genero</label>
                         <select id="gender.id" name="gender.id" v-model="genderSelect"
                        class="">
                            <option disabled value="" >Seleccione o genero  </option>
                            <option v-for="(gender, index) in Genders" 
                            :value="gender.id" :key="index">{{ gender.name }} 
                            </option>
                   
                         </select>
                         <div
                                v-if="!!errors[0]"
                                class="text-red-500 text-sm mb-2"
                            >
                                {{ errors[0] }}
                            </div>
                        </ValidationProvider>
                        </div>
                        <!-- fim div -->
                         <!-- inicio div document_id-->
                       <div
                       class="input-div"
                       >
                       <ValidationProvider
                            v-slot="{ errors }"
                            rules="required"
                            name="Nacionalidade"
                        >
                        <label for="">Nacionalidade</label>

                          <select id="nacionality.id" name="nacionality.id" v-model="nacionalitySelect"
                            class="option-color">
                            <option disabled value="" >Seleccione a nacionalidade  </option>
                            <option 
                            class=""
                            v-for="(nacionality, index) in Nacionalities" 
                            :value="nacionality.id" :key="index">{{ nacionality.name }} 
                            </option>
                   
                         </select>
                         <div
                                v-if="!!errors[0]"
                                class="text-red-500 text-sm mb-2"
                            >
                                {{ errors[0] }}
                            </div>
                        </ValidationProvider>

                       </div>
                       <!-- fim div -->

                       <!-- inicio div -->
                       <div
                       class="input-div"
                       >
                       <ValidationProvider
                            v-slot="{ errors }"
                            rules="required"
                            name="Tipo de documento"
                        >

                        <label for="">Tipo de Documento</label>
                        <select id="document.id" name="document.id" v-model="documentSelect"
                            class="">
                            <option disabled value="" >Seleccione a nacionalidade  </option>
                            <option v-for="(document, index) in Documents" 
                            :value="document.id" :key="index">{{ document.name }} 
                            </option>
                   
                         </select>
                         <div
                                v-if="!!errors[0]"
                                class="text-red-500 text-sm mb-2"
                            >
                                {{ errors[0] }}
                            </div>
                        </ValidationProvider>
                       </div>
                       <!-- fim div -->
                       
                       
                          </div>

                      </div>

                      <button 
                    
                      type="submit"
                      @click.stop.prevent="visitante()"
                      class="btn  botao-login font-weight-bolder w-gin100 mt-4 mb-0 ">
                      <img 
                
                      :disabled="spinner.visitor"
                      v-if="spinner.visitor"
                     src="@/assets/img/spinner.svg" 
               
                alt=""
                class="svg-login"
                >
                      Cadastrar
                    </button>

                  </form>
 
                
               </div>
                </div>
          
          </div>
        </ValidationObserver>


        

          </main>
          <div class=" card m-5 card-color-body mb-5 card-visita">
            <div id="card-body">
              <div class="card-header color-thead">
                Filtro de Visitas:
                  </div>
		
		<div class="row">
      <div class="col-md-4 m-2">
        <label class="search-input" for="search-input" >Nacionalidade:</label>
      <select id="category-filter" v-model="selectedCategory" >
			<option  v-for="category in categories" :key="category">{{ category }}</option>
		</select>
		
    </div >
    <div class="col-md-4 m-2">
      <label class="search-input" for="search-input" >Procurar:</label>
		<input type="text" id="search-input" class="label-color" v-model="searchQuery">
  </div >
      
    </div>
		<table class="developer-table table-hover">
			<thead>
				<tr>
					<th>Id</th>
					<th> Nome </th>
					<th>Nacionalidade</th>
					<th>Acção</th>
				</tr>
			</thead>

      
			<tbody
      v-for="(item, index) in paginatedItems" :key="item.id"
      >
				<tr>
          

         
					<td>{{ index+1}}</td>
					 <!-- <td>
            <input 
          type="text"
          v-model="item.name"
          @keyup.enter="updateVisitor(item)"
          >
           </td> -->

				 <td v-b-tooltip.hover.top="'Clique para mais detalhes!'">
          
          
          <router-link
          
                class="tdcolor"
                 :to="{name: 'edit', params: {id: item.id}}"
                   >
                   {{ item.name }}
               </router-link >
        
        </td>
					<td v-b-tooltip.hover.top="'Clique para mais detalhes!'">
            
           
            <router-link
            
                class="tdcolor"
                 :to="{name: 'edit', params: {id: item.id}}"
                   >
                   {{ item.nacionality.name || '' }}
               </router-link >
          
          </td>
          <td style="width: 10px; margin-right:10px; ">
            
            <template>
              <b-icon icon="x-circle" scale="1" variant="danger"
              @click.stop.prevent="VisitorDestroy(item)">
                
              </b-icon>
            </template>
          </td>
       
				</tr> 
         

       
			</tbody>
    <!-- Modal de edição do visitante-->
      <b-modal id="modal-1" title="Editar Visitante">
      
          <input 
          type="text"
          
         
          >
  
</b-modal>
		</table>
		<div class="pagination">
			<button :disabled="currentPage === 1" @click="prevPage">Anterior</button>
			<span>{{ currentPage }} / {{ totalPages }}</span>
			<button :disabled="currentPage === totalPages" @click="nextPage">Proximo</button>
       </div>
   </div>
    
     
      
         </div>

       
        </div>

        <div>
          
        </div>
        
        </div>
  

        

       
        
    </div>
  </template>
  
  <script>
  import VisitorCard from '../components/Visitors/VisitorCard.vue';
  import TheHeader from '@/components/Partials/TheHeader';
  import TheSidebar from '@/components/Partials/TheSidebar';
  import messages from '@/utils/messages';
  import { ValidationObserver, ValidationProvider } from 'vee-validate';
  export default {
    name: 'TheManage',
    components: {
        TheHeader,
        VisitorCard,
          TheSidebar,
          ValidationProvider,
          ValidationObserver
    },
    data() {
            return{
              firstName: '',
              Birthday: '',
              Image:'',
              Doc_Number:'',
              Doc_Emition:'',
              Affiliation:'',
              phoneNumber:'',
              Genders: null,
              genderSelect: '', 
              Nacionalities: null,
              nacionalitySelect: '',
              Documents: null,
              items: null,
              documentSelect: '',
              TotalPaginate: 0,
              visitors: [],
              response: {
                    color: '',
                    message: '',
                },
              spinner: {
                    visitor: false,
                },

                /* paginate */
              categories: ["Todos", "Angola"],
					   selectedCategory: "Todos",
					   searchQuery: "",
					   items: [],
					   currentPage: 1,
					   itemsPerPage: 4,
                /* fm paginate */

              
            }
        },


        /* computed de pesquisa, ele vai ter o que eu mudar no router */


        mounted(){
          this.getGenders(),
          this.getNacionality(),
          this.getDocument(),
          this.getVisitor()
         // this.getEstrangeiro()
        }, 

        

        computed: {
				filteredItems() {
					let filteredItems = this.items;
          
					if (this.selectedCategory !== "Todos") {
						filteredItems = filteredItems.filter(item => item.nacionality_id === this.selectedCategory);
            
					}
					if (this.searchQuery !== "") {
						filteredItems = filteredItems.filter(item => item.name.toLowerCase().includes(this.searchQuery.toLowerCase()) || item.nacionality_id.toLowerCase().includes(this.searchQuery.toLowerCase()));
					}
          console.log(filteredItems);
					return filteredItems; 
          
				},
           
				totalPages() {
					return Math.ceil(this.filteredItems.length / this.itemsPerPage);
				},
				paginatedItems() {
					const startIndex = (this.currentPage - 1) * this.itemsPerPage;
          
					return this.filteredItems.slice(startIndex, startIndex + this.itemsPerPage);
				},
			},
  
      methods:{

      async  visitante(){
        const validator = await this.$refs.VisitorStoreForm.validate();
                if (!validator) { return; }
                this.resetResponse();
          const payload = {
            name: this.firstName,
            birthday: this.Birthday,
            image: this.Image,
            doc_emition: this.Doc_Emition,
            doc_number: this.Doc_Number,
            affiliation: this.Affiliation,
            phone_number: this.phoneNumber,
            gender_id: String(this.genderSelect),
            nacionality_id: String(this.nacionalitySelect),
            document_id: String(this.documentSelect),
            
            }

            this.$axios.post('v1/visitor/store', payload).then((response) => {
                this.items.unshift(response.data.data);
                this.$toast("Visitante cadastrado com sucesso !");
                   this.response.color = 'green';
                   this.response.message = 'Seu cadastro foi feito com sucesso.';

                  this.resetForm();

               }).catch((e) => {
                   const errorCode = e?.response?.data?.error || 'ServerError';
                   this.response.color = 'red';
                   this.response.message = messages[errorCode];
               }).finally(() => {
                   this.spinner.register = false;
               });
        },


        getGenders(){
                this.$axios.get('v1/gender').then((response) => {
                    
                    this.Genders = response.data.data;
                }
            )},

        getNacionality(){
                this.$axios.get('v1/nacionality').then((response) => {
                 
                    this.Nacionalities = response.data.data;
                }
            )},

        getDocument(){
                this.$axios.get('v1/document').then((response) => {
                 
                    this.Documents = response.data.data;
                }
            )}, 

        getVisitor(){
                this.$axios.get('v1/visitor').then((response) => {
                 
                  
                    //this.items.push(response.data.data);
                    this.items = response.data.data;
                    /* const item = response.data.data;
                    this.items = item; */
                 // console.log('Djeymars' + response.data.data )
                }
            )}, 

            /* getEstrangeiro() {

              const numero = {
            numero: 'E33860474',
             }
             const encodedUserPswd = btoa(`'sme@gov.ao':'Passw0rd!'`);
             const URL = 'http://192.168.1.74/api/NumeroDocumentoMovimentos?numero='+encodeURIComponent(JSON.stringify(numero));

             this.$axios.get(URL, {}, {headers: { `Authorization: Basic ${encodedUserPswd}` }}).then((response) => {
  
})


    }, */

            /* const encodedUserPswd = btoa(`${user}:${pswd}`);
axios.get(URL, {}, {
  headers: { `Authorization: Basic ${encodedUserPswd}` },
}).then((response) => {
  // ...
}); */

/* var session_url = 'http://api_address/api/session_endpoint';
var username = 'user';
var password = 'password';
var basicAuth = 'Basic ' + btoa(username + ':' + password);
axios.post(session_url, {}, {
      headers: { 'Authorization': + basicAuth }
}).then(function(response) {
      console.log('Authenticated');
}).catch(function(error) {
      console.log('Error on Authentication');
}); */

     /*   async getEstrangeiro(){

           
           const numero = 'E33860474';
             
             const username = '';
             const password = '';

             //const encodedUserPswd = btoa(`'sme@gov.ao':'Passw0rd!'`);
             const basicAuth = 'Basic ' + btoa(username + ':' + password);
             const URL = 'http://192.168.1.39/api/dataMovimento'
             
             //const URL = 'http://192.168.1.74/api/NumeroDocumentoMovimentos?numero='+encodeURIComponent(JSON.stringify(numero));

              await this.$axios.post(URL+'/'+ 'numero='+ numero,{headers:{authorization :basicAuth}}).then((response) => {
                  
                     console.log('mars' + response.data.data )
                    //this.items = response.data.data;
                   
                }
            )},  */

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
        

            VisitorDestroy(item){
              this.$axios.delete(`v1/visitor/${item.id}`).then(() =>{
                const idx = this.items.findIndex( o => o.id === item.id);

                this.items.splice(idx, 1)
                this.$toast(`Visitante ${item.name} deletado com sucesso !` );
              });
              
            },

            resetResponse() {
              
              this.response.color = '';
              this.response.message = '';
          },

          resetForm() {
             // console.log('cheguei')
              this.$refs.VisitorStoreForm.reset();
              this.firstName = '';
              this.Birthday = '';
              this.Image = '';
              this.Doc_Emition = '';
              this.Doc_Number = '';
              this.Affiliation = '';
              this.phoneNumber = '';
              /* this.Nacionalities = '';
              this.Genders = '';
              this.Documents = ''; */
            
          }, 

       }
  
  }
  
  
  </script>
  
  <style scoped>
  @import url('https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,300;0,400;0,500;0,700;1,300;1,400&display=swap');
  
  .manage-panel{
    top: 8%;
   
   position: relative;
  }
  
  .editazul{
  color: rgb(176, 136, 43);
  }
  .tdcolor{
  color: white;
  }
  .botao-modal{
    background-color: #aabb55!important;
    border: none!important;
  }
  .input-div{
    padding: 10px;
  }
  
  .card-body, .card-header {
    border-radius: 0px 0px 5px 5px;
    background-color: var( --background-color-form)!important;
    box-shadow: var( --box-shadow-sidebar);
  
  }


   

 .search-input, select, input[type=text]{
  color: var( --accent-serv-color)!important;
}

 
.card-visita{
  border-radius: 1px solid red;
  margin-bottom: 40px;;
}
 

td{
  cursor:pointer;
}

  input{
     box-sizing: border-box;
    border: none;
    border-bottom: 1px solid white;
    outline:none;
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

    .visitor-card{
      background: var( --background-color-form);
      border-radius: 15px;
      margin: 80px 40px;
    }

		
  
  </style>