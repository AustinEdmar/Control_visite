<template>
    <div class="manage-panel">
        <header>
        <TheHeader />
    
        </header>
       <div class="row">
        <div class="col-md-2   ml-auto mr-auto mt-3">
          <TheSidebar />
        
  
        </div>
  
        <div class="col-md-10  mt-5">
         
         
          <main class="container">
            <!-- message erro -->
           
            <!--fim message erro -->

          
            <div class=" ">
              <div class="card ">
                  <div class="card-header color-thead">
                    Editar Visitante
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
                         
                          <label for="">Nome</label>
                          <input
                                  v-model="visitors.name"
                                   type="text" class="" 
                                   placeholder="Escreva o seu nome" 
                                   >
                                  
                         </div>
                         <!-- fim div -->

                          <!-- inicio div -->
                          <div
                          class="input-div"
                          >
                          <!-- validation provider -->
                       
                           <label for="">Data de Nascimento</label>
                           <input
                           v-model="visitors.birthday"
                            type="date" class=" " 
                            min="1950-01-02"
                            max="2023-12-31"
                            placeholder="Seleccione a sua data" 
                            >
                           
                         </div>
                          
                          <!-- fim div -->
                           <!-- inicio div -->
                         <!-- <div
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
                         
                           <label for="">Número Documento</label>
                           <input type="text" 
                           v-model="visitors.doc_number"
                             placeholder="Qual o seu numero doc" 
                             >
                             
                          </div>
                          <!-- fim div -->
                           <!-- inicio div -->
                         <div
                         class="input-div"
                         >
                        
                          <label for="">Data de Emissão</label>
                          <input type="date" 
                          v-model="visitors.doc_emition"
                            placeholder="Qual da emition" 
                            >
                            
                         </div>
                         <!-- fim div -->
                         <!-- inicio div -->
                         <div
                         class="input-div"
                         >
                       
                          <label for=""> Filiação</label>
                          <input type="text" 
                          v-model="visitors.affiliation"
                            placeholder="Nome dos pais" 
                            >
                            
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
                       
                        <label for="">Telefone</label>
                        <input
                        v-model="visitors.phone_number" 
                         type="number" class=" " 
                         placeholder="Escreva o seu numero" 
                         >
                         
                       </div>
                       <!-- fim div -->

                        <!-- inicio div -->
                        <div
                        class="input-div"
                        >
                       
                         <label for="">Genero</label>
                         <select id="gender.id" name="gender.id" v-model="visitors.gender_id"
                        class="">
                            
                            <option v-for="(gender, index) in Genders" 
                            :value="gender.id" 
                            :key="index"
                            :selected="gender.name === visitors.gender_id ? 'selected' : ''"
                            >{{ gender.name }} 
                            </option>
                   
                         </select>
                         
                        </div>
                        <!-- fim div -->
                         <!-- inicio div document_id-->
                       <div
                       class="input-div"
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
                        

                       </div>
                       <!-- fim div -->

                       <!-- inicio div -->
                       <div
                       class="input-div"
                       >
                      

                        <label for="">Tipo de Documento</label>
                        <select id="document.id" name="document.id" v-model="documentSelect"
                            class="">
                            <option disabled value="" >Seleccione a nacionalidade  </option>
                            <option v-for="(document, index) in Documents" 
                            :value="document.id" :key="index">{{ document.name }} 
                            </option>
                   
                         </select>
                         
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
                      Editar Visitante
                    </button>

                  </form>
 
                
               </div>
                </div>
          
          </div>
    


        

          </main>
         

       
        </div>

        <div>
          
        </div>
        
        </div>
  

        

       
        
    </div>
  </template>
  
  <script>
  
  import TheHeader from '@/components/Partials/TheHeader';
  import TheSidebar from '@/components/Partials/TheSidebar';
  import messages from '@/utils/messages';
  
  export default {
    name: 'TheManage',
    components: {
        TheHeader,
        
          TheSidebar,
         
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
              documentSelect: '',
              TotalPaginate: 0,
              visitors: {},
              response: {
                    color: '',
                    message: '',
                },
              spinner: {
                    visitor: false,
                },

            
              
            }
        },


        /* computed de pesquisa, ele vai ter o que eu mudar no router */


        mounted(){
          this.getGenders(),
          this.getNacionality(),
          this.getDocument(),
          this.getVisitor()
        }, 

       

     
  
      methods:{

       visitante(){
        
                
                this.resetResponse();
            const payload = {
            name: this.visitors.name,
            birthday: this.visitors.birthday,
            image: this.Image,
            doc_emition: this.visitors.doc_emition,
            doc_number: this.visitors.doc_number,
            affiliation: this.visitors.affiliation,
            phone_number: this.visitors.phone_number,
            gender_id: String(this.genderSelect),
            nacionality_id: String(this.nacionalitySelect),
            document_id: String(this.documentSelect),
            
            }

            this.$axios.put(`v1/visitor/${this.$route.params.id}`, payload).then((response) => {
                
                this.$toast("Visitante actualizado com sucesso !");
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
                this.$axios.get('v1/visitor/' + this.$route.params.id).then((response) => {
                  
                  
                    this.visitors = response.data.data;
                    //console.log(response.data)
                }).catch((error) => {
                 // console.log(error)
               });
        }, 

            
        
            updateVisitor(item){
              const payload = {
                name: item.name
              }
              this.$axios.put(`v1/visitor/${item.id}`, payload)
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

		
  
  </style>