<template>
    <div >
     
        <main class=" w-100">
             <!-- 1 onpen-Observer -->
             <ValidationObserver
             ref="registerForm"
             tag="form"
             @submit.stop.prevent="register">
     
            <div class="container form-auth ">
                <div class="card card-bg">
                    <div class="card-header">
                      <h3 class="font-weight-bolder"> Registro de Usuario </h3>
                 
                    </div>
                    <div class="card-body ">
                      <form role="form" >
                        <div class="row">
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
                                <ValidationProvider 
                  v-slot="{ errors }"
                  rules="required"
                    name="sobrenome"
                      > 
                                <label>Sobrenome</label>
                                <div class="">
                                  <input
                                  v-model="lastName"
                                   type="text" class=" " 
                                   placeholder="Escreva o seu sobrenome" 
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
                            <div class="mt-3 ">
                                <label>Patente</label>
                                <ValidationProvider
                            v-slot="{ errors }"
                            rules="required"
                            name=" Patente"
                        >
                            

                                <select  id="police.id" name="police.id" v-model="police_rank_select"
                                class=" ">
                                    <option disabled value="">Seleccione a Patente</option>
                                    <option v-for="(police, index) in police_ranks" 
                                    :value="police.id" :key="index" class="text-dark">{{ police.nome }} </option>
                                </select>
                            
                                


                            <div
                                v-if="!!errors[0]"
                                class="text-red-500 text-sm mb-2"
                            >
                                {{ errors[0] }}
                            </div>
                        </ValidationProvider>
                              </div>
                          </div>

            <div class="col-md-4">
                            <div class="m-1 ">

<ValidationProvider 
v-slot="{ errors }"
rules="required|min:9|max:9"
name=" Telefone"
> 
<label>Telefone</label>
<div class="">
  <input
  v-model="phoneNumber"
   type="number" class=" " 
   placeholder="Escreva o seu numero" 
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

<ValidationProvider 
v-slot="{ errors }"
rules="required"
name="Data"
> 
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

<div 
v-if="!!errors[0]"
class="text-white text-sm">
{{errors[0]}}

</div>
</ValidationProvider> 

</div>
                          </div>
                          <div class="col-md-4">
                            <div class="mt-3 ">
                                <label >Genero</label>
                                <ValidationProvider
                            v-slot="{ errors }"
                            name=" genero"
                        >
                            
                        <select id="gender.id" name="gender.id" v-model="genderSelect"
                        class="">
                    <option disabled value="" >Seleccione o genero  </option>
                    <option v-for="(gender, index) in genders" 
                    :value="gender.id" :key="index" class="text-dark">{{ gender.name }} 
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
                          </div>
                         <!--  <div class="col-md-4">
                            <div class="m-1 ">
                            <label v-if="visible1 ">Direcção</label>
                            <ValidationProvider
                        v-slot="{ errors }"
                        name=" direcção"
                    >
                        

                            
                  <select id="direction.id" name="direction.id" v-if="visible1" @click="select1()" v-model="directionSelect" 
                    class="">
                       
                    <option disabled value="" >Seleccione a sua Area</option>
                    <option v-for="(direction, index) in directions" 
                    :value="direction.id" :key="index" class="text-dark">{{ direction.name }} 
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
                          </div>
                          <div class="col-md-4">
                            <div class=" m-1">
                  <label v-if="visible2">Departamento</label>
                  <ValidationProvider
              v-slot="{ errors }"
              
              name=" departamento"
          >
              

                  
          <select id="department.id" name="department.id" v-if="visible2 " @click="select2()"  v-model="departmentSelect"
          class="">
         

      <option disabled value="" >Seleccione a sua Area</option>
      <option v-for="(department, index) in departments" 
      :value="department.id" :key="index" class="text-dark">{{ department.name }} 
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
                          </div> -->
                          <div class="col-md-4">

                            <div class="m-1 ">
                            <label>Area Administrativa</label>
                            <ValidationProvider
                        v-slot="{ errors }"
                       
                        name=" Area Administrativa"
                    >


                    <select v-model="AreaAdminSelect" class="">
                      <option disabled value="">Seleccione a sua Área Administrativa</option>
                      <option v-for="(area, index) in AreaAdmin" 
                      :value="area.id" :key="index" class="text-dark">{{ area.name }} 
                      </option>
                    </select>
                        
  <!--                   <select v-model="AreaAdminSelect" class="form-control">
  <option disabled value="">Seleccione a sua Área Administrativa</option>
  <optgroup
    v-for="(group, gIndex) in groupedByDirection"
    :key="gIndex"
    :label="group.directionName"
  >
    <option
      v-for="(area, index) in group.areas"
      :key="index"
      :value="area.id"
    >
      {{ area.name }}
      — [Departamentos: {{ area.departments.map(d => d.name).join(', ') || 'Nenhum' }}]
      — [Seções: {{ area.sections.map(s => s.name).join(', ') || 'Nenhuma' }}]
    </option>
  </optgroup>
</select> -->
<!-- <v-select
  v-model="AreaAdminSelect"
  :options="AreaAdmin"
  label="name"
  :reduce="area => area.id"
>
  <template #option="{ name, direction, departments, sections }">
    <div class="p-2 border-b border-gray-200">
      <div><strong>Área:</strong> {{ name }}</div>
      <div v-if="direction"><strong>Direção:</strong> {{ direction.name }}</div>
      <div v-if="departments.length">
        <strong>Departamentos:</strong>
        <ul class="ms-3">
          <li v-for="d in departments" :key="d.id">{{ d.name }}</li>
        </ul>
      </div>
      <div v-if="sections.length">
        <strong>Seções:</strong>
        <ul class="ms-3">
          <li v-for="s in sections" :key="s.id">{{ s.name }}</li>
        </ul>
      </div>
    </div>
  </template>

  <template #selected-option="{ name, direction }">
    {{ name }} — {{ direction?.name }}
  </template>
</v-select> -->


<!-- 🔍 vue-select estilizado -->
<!-- <v-select
    v-model="selectedItem"
    :options="flatAreas"
    label="displayName"
    :reduce="item => item"
    class="custom-select"
    placeholder="Selecione uma área administrativa"
  > -->
    <!-- 🔹 Opções exibidas na lista -->
   <!--  <template #option="{ group, name, direction, departments, sections }">
      <div v-if="group === 'administrative'">
        <strong>{{ name }}</strong>
        <div><b>Direção:</b> {{ direction?.name }}</div>

        <div v-if="departments && departments.length">
          <b>Departamentos:</b>
          <ul class="pl-3">
            <li v-for="(dep, i) in departments" :key="i">
              {{ dep.name }}
            </li>
          </ul>
        </div>

        <div v-if="sections && sections.length">
          <b>Seções:</b>
          <ul class="pl-3">
            <li v-for="(sec, i) in sections" :key="i">
              {{ sec.name }}
            </li>
          </ul>
        </div>
      </div>

      <div v-else-if="group === 'department'">
        <i>Departamento:</i> {{ name }}
      </div>

      <div v-else-if="group === 'section'">
        <i>Seção:</i> {{ name }}
      </div>
    </template> -->

    <!-- 🔹 Exibição após selecionar -->
   <!--  <template #selected-option="{ displayName }">
      {{ displayName }}
    </template>
  </v-select> -->


    <!-- Exibe resultado selecionado -->
   <!--  <div v-if="AreaAdminSelect" class="alert alert-info mt-3 p-2 small">
      <b>Selecionado:</b> {{ AreaAdminSelect }}
    </div> -->


                            


                        <div
                            v-if="!!errors[0]"
                            class="text-red-500 text-sm mb-2"
                        >
                            {{ errors[0] }}
                        </div>
                    </ValidationProvider>
                 </div>

                          </div>

                        <!--   {{ AreaAdmin }} -->
                          <div class="col-md-4">
                            <div class="m-1 ">

<ValidationProvider 
v-slot="{ errors }"
rules="required"
name=" Email"
> 
<label>Email</label>
<div class="">
  <input
  class=""
  v-model="email"
  type="email"
   placeholder="Escreva o seu email" 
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

<ValidationProvider 
      v-slot="{ errors }"
  vid="password"
  :rules="{ required: true, regex: /^(?=.*[A-Z])(?=.*[a-z])(?=.*\d).+$/ }"
  name=" Senha"
    > 
<label>Senha</label>
<div class="">
<input
class=""
v-model="password"
type="password"
placeholder="Escreva a sua password" 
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

<ValidationProvider 
    v-slot="{ errors }"
rules="required|confirmed:password"
                  name="Repetir senha"
> 
<label>Repetir senha</label>
<div class="">
  <input
  class=""
  v-model="password_confirmation"
  type="password"
   placeholder="Escreva a sua Senha" 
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
                        
                          

                         
                        </div>



                     

                     <div class="text-center font-weight-bolder ">
                      <button 
                      @click.stop.prevent="register()"
                      type="submit"

                      class="btn  btn-logins font-weight-bolder w-gin100 mt-4 mb-0 ">
                      <img 
                
                      :disabled="spinner.register"
                      v-if="spinner.register"
                src="@/assets/img/spinner.svg" 
               
                alt=""
                class=" svg-login"
                >
                      Registrar-se
                    </button>
                    </div>

                    </form>

                    </div>
                    
                    
                    <div class="card-footer text-center pt-0 px-lg-2 px-1">
                      <span class=" mt-1 mb-2 ">
                        <RouterLink
                        :to="{ name: 'forgotPassword' }"
                        class=" not-cada"
                    >
                    Esqueci a minha senha
                    </RouterLink>
                      </span>
                      <p class="mb-4 text-sm mx-auto text-white ">
                        Ja esta cadastrado ?
                        <RouterLink
                        :to="{ name: 'login' }"
                        class="font-weight-bold not-cada"
                    >
                    Entrar na Conta
                    </RouterLink>
                      
                      </p>
                      
                    </div>
                  </div>
            
            </div>
          </ValidationObserver>

          
          </main>

      
      </div>
</template>


<script>
   
    import { ValidationObserver  , ValidationProvider  } from 'vee-validate';
    import messages from '@/utils/messages';
    import "vue-select/dist/vue-select.css";

    export default {
        name: 'Register-comp',

        components: {
  
            ValidationObserver,
         ValidationProvider,
        },

        data() {
            return {
              selectedItem: null,
                firstName: '',
                lastName: '',
                email: '',
                birthday: '',
                password: '',
                password_confirmation: '', 
                phoneNumber: '',
               
                imageFile: null,
               /*  levels: null,
                levelSelect: '', */
                directions: null,
                directionSelect: '',
                departments: null,
                departmentSelect: '',
                AreaAdmin: [],
                AreaAdminSelect: '',
                
                genders: null,
                genderSelect: '',
                
                
                police_ranks: null,
                police_rank_select: '',

               
                isLoading: false,
                selfie: null,
                link: '#',
                response: {
                    color: '',
                    message: '',
                },
                spinner: {
                    register: false,
                },
            };
        },
       
        created(){
            this.getPolice();
           
            this.getGenders();
            this.getDirections();
            this.getDepartments();
            this.getAreaAdmin();
            

        },

 /*        computed: {
  groupedByDirection() {
    if (!this.AreaAdmin || !Array.isArray(this.AreaAdmin)) return [];

    // Agrupa por direção
    const groups = {};

    this.AreaAdmin.forEach(area => {
      const directionName = area.direction?.name || "Sem Direção";

      if (!groups[directionName]) {
        groups[directionName] = {
          directionName,
          areas: []
        };
      }

      groups[directionName].areas.push(area);
    });

    // Retorna um array para facilitar o uso no v-for
    return Object.values(groups);
  }
}, */

computed: {
    // 🔹 Gera uma lista "achatada" de todas as opções possíveis
    flatAreas() {
      const flat = [];

      this.AreaAdmin.forEach((admin) => {
        // Área administrativa principal
        flat.push({
          id: admin.id,
          name: admin.name,
          displayName: admin.name,
          group: 'administrative',
          direction: admin.direction,
          departments: admin.departments,
          sections: admin.sections,
        });

        // Departamentos
        admin.departments?.forEach((dep) => {
          flat.push({
            id: `${admin.id}-dep-${dep.id}`,
            name: dep.name,
            displayName: dep.name,
            group: 'department',
          });
        });

        // Seções
        admin.sections?.forEach((sec) => {
          flat.push({
            id: `${admin.id}-sec-${sec.id}`,
            name: sec.name,
            displayName: sec.name,
            group: 'section',
          });
        });
      });

      return flat;
    },
  },
        methods: {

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
           
           
  
    async register() {
      const validator = await this.$refs.registerForm.validate()
      if (!validator) return

      this.resetResponse()

      const formData = new FormData()
      formData.append('first_name', this.firstName)
      formData.append('last_name', this.lastName)
      formData.append('email', this.email)
      formData.append('birthday', this.birthday)
      formData.append('police_rank_id', String(this.police_rank_select))
      formData.append('phone_number', this.phoneNumber)
/*       formData.append('direction_id', String(this.directionSelect))
      formData.append('department_id', String(this.departmentSelect)) */
      formData.append('administrative_id', String(this.AreaAdminSelect))
      formData.append('gender_id', String(this.genderSelect))
      formData.append('password_confirmation', this.password_confirmation)
      formData.append('password', this.password)

      if (this.imageFile) {
        formData.append('image', this.imageFile)
      }

      this.spinner.register = true

      try {
        await this.$axios.post('v1/register', formData, {
          headers: {
            'Content-Type': 'multipart/form-data'
          }
        })

        this.response.color = 'success'
        this.response.message = 'Seu cadastro foi feito com sucesso.'
        this.$toast.success("Seu cadastro foi feito com sucesso, verifique seu email por favor para obter mais instruções!", {
          timeout: 8000,
        })
        this.$router.push({ name: 'login' })
        this.resetForm()
      } catch (e) {
        const errorCode = e?.response?.data?.error || 'ServerError'
        this.response.color = 'error'
        if(e.response.data.message){
         this.$toast.error("Este email ja esta cadastrado", {
          timeout: 5000,
         })
        }else{
          this.response.message = messages[errorCode]
        }
      } finally {
        this.spinner.register = false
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
            getAreaAdmin(){
                this.$axios.get('v1/areaadmin').then((response) => {
                    
                    this.AreaAdmin = response.data.data;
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
                this.isCameraOpen = false;
                this.stopCameraStream();
                this.imageFile = null;
            }, 

            /* methods camera */

     

  

  
    
 
    
        },
    };
</script>


<style lang="scss">
body {
  display: flex;
  justify-content: center;
 
}

label{
  font-weight:bold;
  letter-spacing: 2px;
}






.o{
  margin: 11px 0px 0px 5px ;
}

/* --- Personalização do vue-select --- */
.custom-select .vs__dropdown-menu {
  background-color: #fff !important; /* fundo branco */
  color: #000 !important; /* texto preto */
}

.custom-select .vs__dropdown-option {
  color: #000 !important;
  background-color: #fff !important;
  padding: 8px 10px;
}

.custom-select .vs__dropdown-option:hover,
.custom-select .vs__dropdown-option--highlight {
  background-color: #f3f3f3 !important; /* hover cinza claro */
  color: #000 !important;
}

/* Campo selecionado */
.custom-select .vs__selected {
  color: #000 !important;
}

/* Placeholder */
.custom-select .vs__placeholder {
  color: #777 !important;
}

.card{
    opacity: 1.5;
    color: var(--bs-white);
    background-color: var(--bs-dark-rgb)!important;
    border-radius: var(--bs-border-radius)!important;
    box-shadow: 50 68px 298px rgba(50, 50, 93, 0.15), 30 70px 30 rgba(0, 0, 0, 0.02)!important;
    border:1px solid white!important;
  }

  .card-bg{
   
    opacity: 0.9;
  }

</style>

