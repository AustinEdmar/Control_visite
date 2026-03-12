<template>
  <div class="profile-panel">
      <header>
      <TheHeader />
  
      </header>
     <div class="row mt-5 ">
      <div class="col-md-2  ml-auto mr-auto mt-2">
        <TheSidebar />
      

      </div>

      <div class="col-md-8 ml-auto mr-auto opacity-1  manage-card mb-3 mt-5">
        <main class=" w-100">
        
          <div
          v-if="response.message"
          :class="`rounded-sm bg-${response.color}-100 p-4 mb-4`"
      >
          <h3 :class="`text-sm leading-5 font-medium text-${response.color}-800`">
              {{ response.message }}
          </h3>
      </div>

      <ValidationObserver
          ref="profileForm"
          tag="form"
          @submit.stop.prevent="update"
      >

     
         <div class=" ">
             <div class="card card-color ">
                 <div class="card-headers">
                   Editar a Minha Conta
                 </div>
                 <div class="card-body">
                   <form role="form" >
                    <div class="row">

                      <div class="col-md-12">
                        <div class="foto mb-2">
                          <div class="foto mb-2">
    <img 
      :src="previewImage || displayImage" 
      alt="User avatar" 
      class="rounded"
      style="width: 150px; height: 150px;"
    >
  </div>
  
  <div class="form-group">
    <input 
      type="file" 
      class="form-control" 
      @change="handleImageUpload"
      accept="image/*"
      ref="fileInput"
    >
  </div>
                        </div>
                      </div>
        <div class="col-md-4">
          <div class="m-1 ">

<ValidationProvider 
v-slot="{ errors }"
rules="required"
  name="Primeiro nome"
    > 
              <label>Nome</label>
              <div class="">
                <input
                v-model="firstName"
                 type="text" class=" " 
                 placeholder="Escreva o seu nome" 
                 >
              </div>

              <div 
              v-if="!!errors[0]"
              class="text-white text-sm">
              {{errors[0]}}

          </div>
      </ValidationProvider> 



</div>
        </div>
        <div class="col-md-4">
          <div class="m-1 ">
                            
                            <label>Sobrenome</label>
                            <div class="">
                              <input
                              v-model="lastName"
                               type="text" class=" " 
                               placeholder="Escreva o seu sobrenome" 
                               >
                            </div>
                            
                          </div>
        </div>
        <div class="col-md-4">
          <div class=" ">
                             <label>Patente</label>
                            
                         

                             <select  id="police.id" name="police.id" v-model="police_rank_select"
                             class=" ">
                                 <option disabled value="">Seleccione a Patente</option>
                                 <option v-for="(police, index) in police_ranks" 
                                 :value="police.id" :key="index">{{ police.nome }} </option>
                             </select>
                         
                             


                         
                           </div>
        </div>
        <div class="col-md-4">
          <div class="m-1 ">

                             
<label>Telefone</label>
<div class="">
  <input
 v-model="phoneNumber"
   type="number" class=" " 
   placeholder="Escreva o seu numero" 
   >
</div>

</div>
        </div>
        <div class="col-md-4">
          <div class="m-1 ">

                  
<label>Data de Nascimento</label>
<div class="">
  <input
  v-model="birthday"
   type="date" class=" " 
   min="1950-01-02"
   max="2023-12-31"
   placeholder="Seleccione a sua data" 
   >
</div>



</div>
        </div>
        <div class="col-md-4"> <div class="m-1 ">
                             <label >Genero</label>
                             
                         
                     <select id="gender.id" name="gender.id" v-model="genderSelect"
                     class="">
                 <option disabled value="" >Seleccione o genero  </option>
                 <option v-for="(gender, index) in genders" 
                 :value="gender.id" :key="index">{{ gender.nome }} 
                 </option>
                
                      </select> 
   
                  </div>
                </div>
        <div class="col-md-4"> <div class="m-1 ">
                          <label v-if="visible1 ">Direcção</label>
                         
                     

                         
               <select id="direction.id" name="direction.id" v-if="visible1" @click="select1()" v-model="directionSelect" 
                 class="">
                    
                    <option disabled value="">Seleccione a sua Area </option>
                   
                    <option v-for="(direction, index) in directions" 
                    :value="direction.id" :key="index">{{ direction.name }} 
                    </option>
           
                </select>
                         


                     
              </div>
            
            </div>
        <div class="col-md-4">   <div class=" m-1">
               <label v-if="visible2">Departamento</label>
              
           

               
       <select id="department.id" name="department.id" v-if="visible2 " @click="select2()"  v-model="departmentSelect"
       class="">
   <option disabled value=""  >Seleccione a sua Area </option>
   <option v-for="(department, index) in departments" 
   :value="department.id" :key="index">{{ department.name }} 
   </option>
  
       </select>
   
    </div>
  </div>
        <div class="col-md-4"><div class="m-1 ">
                         <label v-if="visible3 ">Secção</label>
                         
                     
                 <select id="section.id" name="section.id" v-if="visible3 " @click="select3()" v-model="sectionSelect"
                 class="">
              <option disabled value="" >Seleccione a sua Area</option>
             <option v-for="(section, index) in sections" 
             :value="section.id" :key="index">{{ section.nome }} 
             </option> 
            
                  </select>
                         


                     

              </div>
            </div>
        <div class="col-md-4">   <div class="m-1 ">

         
<label>Email</label>
<div class="">
  <input
  class=""
  v-model="email"
  type="email"
   placeholder="Escreva o seu email" 
   >
</div>



</div>

</div>
        <div class="col-md-4">  <div class="m-1 ">


<label>Senha</label>
<div class="">
 <input
 class=""
 v-model="password"
 type="password"
  placeholder="Digite sua senha" 
  >
</div>



</div>
</div>
      </div>
                
                  

                  <div class="text-center font-weight-bolder ">
                   <button 
                   @click.stop.prevent="update()"
                   type="submit"
                   :disabled="spinner.update_user"
                   class="btn  btn-login font-weight-bolder w-gin100 mt-4 mb-0 ">
                   <img 
             
                   v-if="spinner.update_user"
             src="@/assets/img/spinner.svg" 
            
             alt=""
             class=" svg-login"
             >
                   Actualizar
                 </button>
                 </div>

                 </form>

                 </div>
                 
                 
                
               </div>
         
         </div>
        </ValidationObserver>
       
       </main>
      </div>
     </div>
      
      
      
  </div>
</template>

<script>
import { mapState, mapMutations } from 'vuex';
import { ValidationObserver, ValidationProvider } from 'vee-validate';
import TheHeader from '@/components/Partials/TheHeader';
import TheSidebar from '@/components/Partials/TheSidebar';
import messages from '@/utils/messages';
import avatarDefault from '../assets/img/avatar.png'

export default {
  name: 'TheProfile',
  components: {
        TheHeader,
        TheSidebar,
        ValidationObserver,
          ValidationProvider
         
      },

      data() {
          return {
              visible1: true,
              visible2: true,
              visible3: true,
              firstName: '',
              lastName: '',
              email: '',
              birthday: '',
              password: '',
             
              phoneNumber: '',
             /*  levels: null,
              levelSelect: '', */
              directions: null,
              directionSelect: '',
              departments: null,
              departmentSelect: '',
              sections: null,
              sectionSelect: '',
              genders: null,
              genderSelect: '',
              previewImage: null,
              imageFile: null,
              
              police_ranks: null,
              police_rank_select: '',

              isCameraOpen: false,
              isPhotoTaken: false,
              isShotPhoto: false,
              isLoading: false,
              selfie: null,
              link: '#',
              response: {
                  color: '',
                  message: '',
              },
              spinner: {
                update_user: false,
              },
          };
      },

      computed: {
          ...mapState({
              user: state => state.user.user,
          }),

          displayImage() {
    console.log(`${process.env.VUE_APP_API_URL}/storage/${this.user.image}`)
    return this.user.image 
      ? `${this.user.image}`
     // ? `${process.env.VUE_APP_API_URL}/storage/${this.user.image}`
      : avatarDefault
  }
      },
     
      created(){
          this.getPolice();
         
          this.getGenders();
          this.getDirections();
          this.getDepartments();
          this.getSections();

          this.firstName = this.user.first_name;
          this.lastName = this.user.last_name;
          this.email = this.user.email;
          this.birthday = this.user.birthday;
          this.police_rank_select = this.user.police_rank_id;
          this.genderSelect = this.user.gender_id;
          this.directionSelect = this.user.direction_id;
          this.departmentSelect = this.user.department_id;
          this.sectionSelect = this.user.section_id;
          this.phoneNumber = this.user.phone_number;
          


      },

      methods: {
        ...mapMutations('user', ['STORE_USER']),

        handleImageUpload(event) {
          const file = event.target.files[0];
          if (!file) return;

          // Validar tipo de arquivo
          if (!file.type.includes('image/')) {
              alert('Por favor, selecione apenas arquivos de imagem');
              this.$refs.fileInput.value = '';
              return;
          }

          // Validar tamanho do arquivo (opcional - 5MB max)
          if (file.size > 5 * 1024 * 1024) {
              alert('Arquivo muito grande. Selecione uma imagem menor que 5MB');
              this.$refs.fileInput.value = '';
              return;
          }

          this.imageFile = file;

          // Criar preview
          const reader = new FileReader();
          reader.onload = e => {
              this.previewImage = e.target.result;
          };
          reader.readAsDataURL(file);

          console.log('Arquivo selecionado:', file.name, file.size, file.type);
      },

       select1(){
              this.departmentSelect = '',
              this.sectionSelect = '',
              this.visible2 = !this.visible2,
              this.visible3 = !this.visible3
              
          },
       select2(){
              this.sectionSelect = '',
              this.directionSelect = '',
              this.visible1 = !this.visible1,
              this.visible3 = !this.visible3
              
          },
       select3(){
              this.departmentSelect = '',
              this.directionSelect = '',
              this.visible1 = !this.visible1,
              this.visible2 = !this.visible2
              
          },
         
          async update() {
              const validator = await this.$refs.profileForm.validate();
              if (!validator) { return; }

              this.resetResponse();
              this.spinner.update_user = true;

              try {
                  // Criar FormData para enviar todos os dados incluindo a imagem
                  const formData = new FormData();
                  formData.append('_method', 'PUT');
                  // Adicionar todos os campos de texto
                  formData.append('first_name', this.firstName);
                  formData.append('last_name', this.lastName);
                  formData.append('email', this.email);
                  formData.append('birthday', this.birthday);
                  formData.append('police_rank_id', String(this.police_rank_select));
                  formData.append('phone_number', String(this.phoneNumber));
                  formData.append('direction_id', this.directionSelect ?? '');
                  formData.append('department_id', this.departmentSelect ?? '');
                  formData.append('section_id', this.sectionSelect ?? '');
                  formData.append('gender_id', this.genderSelect ?? '');

                  // Adicionar senha apenas se preenchida
                  if (this.password) {
                      formData.append('password', this.password);
                  }

                  // Adicionar imagem apenas se selecionada
                  if (this.imageFile) {
                      formData.append('image', this.imageFile);
                      console.log('Imagem adicionada ao FormData:', this.imageFile.name);
                  }

                  // Debug: Mostrar conteúdo do FormData
                  console.log('FormData conteúdo:');
                  for (let pair of formData.entries()) {
                      console.log(pair[0] + ':', pair[1]);
                  }

                  // Fazer requisição
                  const response = await this.$axios.post('v1/me', formData, {
                      headers: {
                          'Content-Type': 'multipart/form-data'
                      }
                  });

                  this.response.color = 'green';
                  this.$toast.success("Seus dados foram atualizados com sucesso!");
                  
                  // Atualizar dados no Vuex
                  this.STORE_USER(response.data.data);
                  
                  // Limpar preview e arquivo após sucesso
                  this.previewImage = null;
                  this.imageFile = null;
                  this.$refs.fileInput.value = '';

              } catch (e) {
                  console.error('Erro na requisição:', e);
                  const errorCode = e?.response?.data?.error || 'ServerError';
                  this.response.color = 'red';
                  this.response.message = messages[errorCode];
                  
                  // Mostrar erro detalhado se disponível
                  if (e.response?.data?.message) {
                      console.error('Erro do servidor:', e.response.data.message);
                  }
              } finally {
                  this.spinner.update_user = false;
              }
          },


          getPolice(){
              this.$axios.get('v1/police').then((response) => {
                  
                  this.police_ranks = response.data.data;
              }
          )},

         
          getGenders(){
              this.$axios.get('v1/gender').then((response) => {
                  
                  this.genders = response.data.data;
              }
          )},
          getDirections(){
              this.$axios.get('v1/direction').then((response) => {
                  
                  this.directions = response.data.data;
              }
          )},
          getDepartments(){
              this.$axios.get('v1/department').then((response) => {
                  
                  this.departments = response.data.data;
              }
          )},
          getSections(){
              this.$axios.get('v1/section').then((response) => {
                  
                  this.sections = response.data.data;
              }
          )},



           resetResponse() {
            
              this.response.color = '';
              this.response.message = '';
          },

          resetForm() {
              console.log('cheguei')
              this.$refs.registerForm.reset();
              this.firstName = '';
              this.lastName = '';
              this.email = '';
              this.password = '';
              
          }, 

          /* methods camera */

 

 


  
 
  
      },
}
</script>

<style scoped>


  .profile-panel{
      top: 8%;
     
     position: relative;
  }

  .card-body{
    
    background-color: var( --background-color-form)!important;
    box-shadow: var( --box-shadow-sidebar);
  }


 

  .manage-card {
    background: var( --background-color-form);
    border-radius: 15px;

    padding: 40px 10px;
    
  }


</style>