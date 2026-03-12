<template>
  <div class="manage-panel">
    
      <header>
        <TheHeader v-show="showHeader" />
  
      </header>
     <div class="row">
      <div class="col-md-2   ml-auto mr-auto mt-5">
        <TheSidebar />
      

      </div>

      <div class="col-md-9  manage-card  ">
        
       
       
          <main class="container   mt-5">
           
          
          <ValidationObserver
              ref="ManageStoreForm"
              tag="form"
             
          >
             
                 <div class=" card-color ">
                    
                    

                  <!-- ai -->
                 
                  <div>
                    <div class="">
                      <div>
  <b-card no-body class="p-4 mt-2 w-60 ">
    
     
        <div class=" d-flex justify-content-center">
          <button @click.stop.prevent="show" class="btn-login  "> Abrir Menu Cadastrar Visitas</button>
        </div>
    
   
  
  </b-card>
</div>
                      <div class="flex flex-center">
                        
                       
                       
                       
                        
          
                        <modal name="my-first-modal"  
                        @before-open="hideHeader"
                        @before-close="showHeaderAgain"
                         width="980" height="590" draggable>
                         
                          <div class="bg-modal ">
                            <div class=" ">

                            <div>
        <ul class="tabs">
          <li :class="{ active: activeTab === tab }" v-for="tab in tabs" :key="tab" @click="activeTab = tab">
            {{ tab }}
          </li>
        </ul>

        <div class="tab-content">
          <div v-if="activeTab === 'Nacional Sem Registro'">
            
            
            <section class="register " v-if="!hasSeenCongrats">
  <div class="register-stepper">
    <div class="step" :class="{'step-active' : step === 1, 'step-done': step > 1}"><span class="step-number">1</span></div>
    <div class="step" :class="{'step-active' : step === 2, 'step-done': step > 2}"><span class="step-number">2</span></div>
  </div>

  <transition name="slide-fade">
    <section v-show="step === 1">
      <form class="form" method="post" action="#" @submit.prevent="next">
        <div class="form-group modal-scroll">

          <div class="row w-100">
            <div class="col-6">
                 
                <div class="d-flex">
                  <input type="text" v-model="numeroBi" autocomplete="customer.bi" placeholder="Procurar pelo numero do BI" />
                 
                 <button @click.stop.prevent="fetchDataBi" class=" btn-bi">
        <img 
                
                :disabled="spinner.manage"
                v-if="spinner.manage"
               src="@/assets/img/spinner.svg" 
         
          alt=""
          class="svg-login">
          <span v-if="spinner.manage === true">...buscando</span>
          <p v-if="spinner.manage === false" class="text-white">
            <span>Buscar</span>
            
            </p>
          
        </button>
                </div>
                 
            </div>
            <div class="col-6">
              <div class="d-flex ">
                 <div>
                  <input id="loyaltyCivilityMr" class="input-line" type="radio" value="1" v-model="customer.gender">
          <label class="input-label" for="loyaltyCivilityMr">Masculino</label>
                 </div>
                 <div>
          <input id="loyaltyCivilityMrs" class="input-line" type="radio" value="2" v-model="customer.gender">
          <label class="input-label" for="loyaltyCivilityMrs">Femenino</label>
                 </div>
              </div>
            </div>
          </div>

         
        </div>

        

        <div class="form-group">
         
          <div class="row">

                 <div class="col-4"> 
                  <label for="">Nome do Cidadao</label>
                  <input type="text" readonly class="bg-white" v-model="movimentoApi.firstName" autocomplete='customer.firstName' placeholder="insira o nome " />
                  </div>
                 <div class="col-4"> 
                  <label for="">Telemovel</label>
                  <input type="text" readonly v-model="movimentoApi.phoneNumber" autocomplete="customer.phoneNumber" placeholder="insira o numero" required/>
                  </div>
                 <div class="col-4"> 
                  <label for="">Data de nascimento</label>
                  <input readonly
                           v-model="movimentoApi.Birthday"
                            type="date" 
                            min="1950-01-02"
                            max="2023-12-31"
                            placeholder="Seleccione a sua data" 
                            >
                  </div>
          </div>
          
         
         
        </div>
        <div class="form-group">
          <div class="row">
                
               

                 <div class="col">
                
                  <input hidden type="text" v-model="movimentoApi.Doc_Emition" autocomplete="movimentoApi.Doc_Emition" placeholder="insira a data"  />
                 </div>
                 <div class="col"> 
              
                  <input hidden type="text" v-model="movimentoApi.Doc_Number" autocomplete="movimentoApi.Doc_Number" placeholder="insira o numero"   />
                 </div>
            <div class="col "> 
                  
                <input hidden type="text" v-model="movimentoApi.Nacionality" autocomplete="movimentoApi.Nacionality" placeholder="insira a nacionalidade"   />    
                 </div>
               
          </div>
          </div>

          
          

                        
        
        <div class="cta" data-style="see-through" data-alignment="right" data-text-color="custom">
          <p class="cta-color">
            <span class="link_wrap">
              <input type="submit" value="Proximo" class="link_text" />
              <span class="arrow-next"></span>
            </span>
          </p>
        </div>
      </form>
    </section>
  </transition>

  <transition name="slide-fade">
    <section v-show="step === 2">
      <form class="form" action="#" @submit.prevent="customerRegister">
        
          <div class="row">
            <div class="col-md-4">
              <label >Visitante</label>
              <input type="text" v-model="customer.visita" autocomplete="customer.visita" placeholder="Usuario" />
              <input type="hidden" v-model="customer.id" />
            </div>
            <div class="col-md-4">
              <label >Visita para o(a) ?</label>
               <div class="">
                <input type="text" v-model="user_name" autocomplete="customer.visita" placeholder="Escreva o nome" />
    
               </div>
            </div>

            <div class="col-md-4">

<div class="">
<label>Area Administrativa</label>


<select
  id="section.id"
  name="section.id"
  v-model="AreaAdminSelect"
  class="mt-5"
 @change="logSelected"
>
  <option disabled value="">Seleccione a sua Área Administrativa</option>
  <option
    v-for="(area, index) in AreaAdmin"
    :key="index"
    :value="Number(area.id)"
    class="text-dark"
  >
    {{ area.name }}
  </option>
</select>





</div>

</div>
          </div>

         

          <div class="row">
             <div class="col">
              <div v-for='(tag, index) in tags' :key='tag' class='tag-input__tag '>
                        {{ tag }}
                        <span @click='removeTag(index)'>x</span>
                      </div>
                <label >Objectos deixados</label>
              <div class='tag-input '>
                      
                      <input
                        type='text'
                        placeholder="Escreva os Objectos a deixar"
                        v-model="object_left"
                        class='tag-input__text '
                        @keydown.enter='addTag'
                        @keydown.188='addTag'
                        @keydown.delete='removeLastTag'
                      />
                      
                    </div>
             </div>
              <div class="col mt-5">
                 
                  <label for="">Numero Pvc</label>
                        <select id="pvc.id" name="pvc.id" v-model="pvcSelect"
                            class="mt-3">
                            <option disabled value="" >Seleccione o pvc  </option>
                            <option v-for="(pvc, index) in pvcs" 
                            :value="pvc.id" :key="index">{{ pvc.number }} 
                            </option>
                   
                         </select>
                        
                       
                </div>
          </div>

          <div class="row">
            <div class="col mt-2">
                  <div class="d-flex justify-content-center">
                    <label >Motivos da Visita</label>
                  </div>
                 
                  <textarea id="w3review" name="w3review" v-model="editorData" rows="2" cols="50">

                          </textarea>
                 <!--  <ckeditor :editor="editor" v-model="editorData" :config="editorConfig"></ckeditor> -->
                </div>

          </div>
          
      
       <!--  <div class="form-group">
          <input type="date" v-model="customer.birthDay" placeholder="Birthday ('day'/'month'/'year')" />
        </div> -->

        <div class="form-group cta-step">
          <div class="cta prev">
            <p class="cta-color">
              <span class="link_wrap">
                <a class="link_text" href="#" @click.prevent="prev()"><span class="arrow-prev"></span>Passo Anterior
                </a>
              </span>
            </p>
          </div>
        </div>
        <div class="register-btn">
          <button type="submit" class="btn botao-login font-weight-bolder w-gin100 mt-1 mb-0">
            <img 
                
                :disabled="spinner.manage"
                v-if="spinner.manage"
               src="@/assets/img/spinner.svg" 
         
          alt=""
          class="svg-login">
            Agendar Visita
          </button>
        </div>
      </form>

      
    </section>
  </transition>
</section>

            
      </div>
      <!-- nacional pre-registrado -->
  
          <div v-if="activeTab === 'Procurar Estrangeiro'">

            <ul class="tabs">
          <li :class="{ active: activeTabApi === tabApi }" v-for="tabApi in tabsApi" :key="tabApi" @click="activeTabApi = tabApi">
            {{ tabApi }}
          </li>
        </ul>


         <div class="tab-content">
          <div v-if="activeTabApi === 'Procurar pelo cartao de Refugiado'">
            
            <section class="register" v-if="!hasSeenCongrats">
  <div class="register-stepper">
    <div class="step" :class="{'step-active' : step === 1, 'step-done': step > 1}"><span class="step-number">1</span></div>
    <div class="step" :class="{'step-active' : step === 2, 'step-done': step > 2}"><span class="step-number">2</span></div>
  </div>

  <transition name="slide-fade">
    <section v-show="step === 1">
      <p class="text-white">insira o numero do cartao de refugiado </p>
        <div class="form-group">
        
          
      <input type="text" v-model="numero" id="numero" placeholder="numero do cartao" />

      
      

      <button @click.stop.prevent="fetchData">
        <img 
                
                :disabled="spinner.manage"
                v-if="spinner.manage"
               src="@/assets/img/spinner.svg" 
         
          alt=""
          class="svg-login">
          <span v-if="spinner.manage === true">...buscando</span>
          <p v-if="spinner.manage === false" class="text-white">
            <span>Buscar</span>
            
            </p>
          
        </button>

        </div>
      <form class="form" method="post" action="#" @submit.prevent="nextApi">
              

        <div class="form-group">
          <div class="row">
                 <div class="col-4"> 
                  <label for="">Nome do estrangeiro </label>
                  <input type="text" class="text-white" v-model="refugee.firstName" autocomplete='refugee.firstName' placeholder="insira o nome " />
                  </div>
                 <div class="col-4"> 
                  <label for="">Telemovel</label>
                  <input type="text" class="text-white" v-model="refugee.phoneNumber" autocomplete="refugee.phone" placeholder="insira o numero" required />
                  <input type="hidden" class="text-white" v-model="refugee.gender" autocomplete="refugee.gender" />
                  </div>
                 <div class="col-4"> 
                  <label for="">Data de nascimento</label>
                  <input
                           v-model="refugee.Birthday"
                            type="text" 
                            
                            placeholder="Seleccione a sua data"
                            >
                  </div>
          </div>
          
         
         
        </div>
        <div class="form-group">
          <div class="row">
                
                 <div > 
               
                        <input type="hidden" id="movimentoApi.document" name="movimentoApi.document" v-model="refugee.document" />

                 </div>
                 
             
                 <div class="col"> 
              
                  <input type="hidden" v-model="refugee.Doc_Number" autocomplete="movimentoApi.Doc_Number" placeholder="insira o numero"  />
                 </div>
            <div class="col "> 
                  
                  <input type="hidden" v-model="refugee.Nacionality" autocomplete="movimentoApi.Nacionality"  />
                
                 </div>
               
          </div>
          </div>

          
          

                        
        
        <div class="cta" data-style="see-through" data-alignment="right" data-text-color="custom">
          <p class="cta-color">
            <span class="link_wrap">
              <input type="submit" value="Proximo" class="link_text" />
              <span class="arrow-next"></span>
            </span>
          </p>
        </div>
      </form>
    </section>
  </transition>

  <transition name="slide-fade">
    <section v-show="step === 2">
      <form class="form" action="#" @submit.prevent="customerRegister">
        
          <div class="row">
            <div class="col-6">
              <label >Visitante</label>
              <input type="text" v-model="customer.visita" autocomplete="customer.visita" placeholder="Usuario" />
              <input type="hidden" v-model="customer.id" />
            </div>
            <div class="col-6">
              <label >Funcionario a ser Visitado </label>
               <div class="mt-3">
                <UserAutocomplete @selected="handleSelectedUser" />
               </div>
            </div>
          </div>

         

          <div class="row">
             <div class="col">
              <div v-for='(tag, index) in tags' :key='tag' class='tag-input__tag '>
                        {{ tag }}
                        <span @click='removeTag(index)'>x</span>
                      </div>
                <label >Objectos deixados</label>
              <div class='tag-input '>
                      
                      <input
                        type='text'
                        placeholder="Escreva os Objectos a deixar"
                        v-model="object_left"
                        class='tag-input__text '
                        @keydown.enter='addTag'
                        @keydown.188='addTag'
                        @keydown.delete='removeLastTag'
                      />
                      
                    </div>
             </div>
              <div class="col mt-5">
                 
                  <label for="">Numero Pvc</label>
                        <select id="pvc.id" name="pvc.id" v-model="pvcSelect"
                            class="">
                            <option disabled value="" >Seleccione o pvc  </option>
                            <option v-for="(pvc, index) in pvcs" 
                            :value="pvc.id" :key="index">{{ pvc.number }} 
                            </option>
                   
                         </select>
                        
                       
                </div>
          </div>

          <div class="row">
            <div class="col mt-2">
                  <div class="d-flex justify-content-center">
                    <label >Motivos da Visita</label>
                  </div>
                 
                  <textarea id="w3review" name="w3review" v-model="editorData" rows="2" cols="50">

                          </textarea>
                 <!--  <ckeditor :editor="editor" v-model="editorData" :config="editorConfig"></ckeditor> -->
                </div>

          </div>
          
      
       <!--  <div class="form-group">
          <input type="date" v-model="customer.birthDay" placeholder="Birthday ('day'/'month'/'year')" />
        </div> -->

        <div class="form-group cta-step">
          <div class="cta prev">
            <p class="cta-color">
              <span class="link_wrap">
                <a class="link_text" href="#" @click.prevent="prev()"><span class="arrow-prev"></span>Passo Anterior
                </a>
              </span>
            </p>
          </div>
        </div>
        <div class="register-btn">
          <button type="submit" class="btn botao-login font-weight-bolder w-gin100 mt-1 mb-0">
            <img 
                
                :disabled="spinner.manage"
                v-if="spinner.manage"
               src="@/assets/img/spinner.svg" 
         
          alt=""
          class="svg-login">
            Agendar Visita
          </button>
        </div>
      </form>
    </section>
  </transition>
</section>

            
            </div>
          <div v-if="activeTabApi === 'Procurar pelo Cartao de Residente'">

            <section class="register" v-if="!hasSeenCongrats">
  <div class="register-stepper">
    <div class="step" :class="{'step-active' : step === 1, 'step-done': step > 1}"><span class="step-number">1</span></div>
    <div class="step" :class="{'step-active' : step === 2, 'step-done': step > 2}"><span class="step-number">2</span></div>
  </div>

  <transition name="slide-fade">
    <section v-show="step === 1">
      <p class="text-white">insira o numero do cartao </p>
        <div class="form-group">

         
          
      <input type="text" v-model="cardNumber" id="numero" placeholder="numero do cartao" />

      
      
      
      <button @click.stop.prevent="checkCard">
        <img 
                
                :disabled="spinner.manage"
                v-if="spinner.manage"
               src="@/assets/img/spinner.svg" 
         
          alt=""
          class="svg-login">
          <span v-if="spinner.manage === true">...buscando</span>
          <p v-if="spinner.manage === false" class="text-white">
            <span>Buscar</span>
            
            </p>
          
        </button>

        </div>
      <form class="form" method="post" action="#" @submit.prevent="nextApiCard">
        

        

        <div class="form-group">
          <div class="row">
                 <div class="col-4"> 
                  <label for="">Nome</label>
                  <input type="text" class="text-white" v-model="cardApi.firstName" autocomplete='cardApi.firstName' placeholder="insira o nome " />
                  </div>
                 <div class="col-4"> 
                  <label for="">Telemovel</label>
                  <input type="text" class="text-white" v-model="cardApi.phoneNumber" autocomplete="cardApi.phone" placeholder="insira o numero" required />
                  <input type="hidden" class="text-white" v-model="cardApi.gender" autocomplete="cardApi.gender" />
                  </div>
                 <div class="col-4"> 
                  <label for="">Data de nascimento</label>
                  <input
                           v-model="cardApi.Birthday" class="text-white"
                            type="text" 
                            
                            placeholder="Seleccione a sua data"
                            >
                  </div>
          </div>
          
         
         
        </div>
        <div class="form-group">
          <div class="row">
                
                 <div > 
               
                        <input type="hidden" id="cardApi.document" name="cardApi.document" v-model="cardApi.document" />

                 </div>
                 
              
                 <div class="col"> 
              
                  <input type="hidden" v-model="cardApi.Doc_Number" autocomplete="cardApi.Doc_Number" placeholder="insira o numero"  />
                 </div>
            <div class="col "> 
                  
                  <input type="hidden" v-model="cardApi.Nacionality" autocomplete="cardApi.Nacionality"  />
                      
               
                 </div>
               
          </div>
          </div>

          
          

                        
        
        <div class="cta" data-style="see-through" data-alignment="right" data-text-color="custom">
          <p class="cta-color">
            <span class="link_wrap">
              <input type="submit" value="Proximo" class="link_text" />
              <span class="arrow-next"></span>
            </span>
          </p>
        </div>
      </form>
    </section>
  </transition>

  <transition name="slide-fade">
    <section v-show="step === 2">
      <form class="form" action="#" @submit.prevent="customerRegister">
        
          <div class="row">
            <div class="col-6">
              <label >Visitante</label>
              <input type="text" v-model="customer.visita" autocomplete="customer.visita" placeholder="Usuario" />
              <input type="hidden" v-model="customer.id" />
            </div>
            <div class="col-6">
              <label >Funcionario a ser Visitado</label>
               <div class="mt-3">
                <UserAutocomplete @selected="handleSelectedUser" />
               </div>
            </div>
          </div>

         

          <div class="row">
             <div class="col">
              <div v-for='(tag, index) in tags' :key='tag' class='tag-input__tag '>
                        {{ tag }}
                        <span @click='removeTag(index)'>x</span>
                      </div>
                <label >Objectos deixados</label>
              <div class='tag-input '>
                      
                      <input
                        type='text'
                        placeholder="Escreva os Objectos a deixar"
                        v-model="object_left"
                        class='tag-input__text '
                        @keydown.enter='addTag'
                        @keydown.188='addTag'
                        @keydown.delete='removeLastTag'
                      />
                      
                    </div>
             </div>
              <div class="col mt-5">
                 
                  <label for="">Numero Pvc</label>
                        <select id="pvc.id" name="pvc.id" v-model="pvcSelect"
                            class="">
                            <option disabled value="" >Seleccione o pvc  </option>
                            <option v-for="(pvc, index) in pvcs" 
                            :value="pvc.id" :key="index">{{ pvc.number }} 
                            </option>
                   
                         </select>
                        
                       
                </div>
          </div>

          <div class="row">
            <div class="col mt-2">
                  <div class="d-flex justify-content-center">
                    <label >Motivos da Visita</label>
                  </div>
                 
                  <textarea id="w3review" name="w3review" v-model="editorData" rows="2" cols="50">

                          </textarea>
                 <!--  <ckeditor :editor="editor" v-model="editorData" :config="editorConfig"></ckeditor> -->
                </div>

          </div>
          
      
    

        <div class="form-group cta-step">
          <div class="cta prev">
            <p class="cta-color">
              <span class="link_wrap">
                <a class="link_text" href="#" @click.prevent="prev()"><span class="arrow-prev"></span>Passo Anterior
                </a>
              </span>
            </p>
          </div>
        </div>
        <div class="register-btn">
          <button type="submit" class="btn botao-login font-weight-bolder w-gin100 mt-1 mb-0">
            <img 
                
                :disabled="spinner.manage"
                v-if="spinner.manage"
               src="@/assets/img/spinner.svg" 
         
          alt=""
          class="svg-login">
            Agendar Visita
          </button>
        </div>
      </form>
    </section>
  </transition>
</section>
            
          </div>
          <div v-if="activeTabApi === 'Procurar pelo Visto'">

            <section class="register" v-if="!hasSeenCongrats">
  <div class="register-stepper">
    <div class="step" :class="{'step-active' : step === 1, 'step-done': step > 1}"><span class="step-number">1</span></div>
    <div class="step" :class="{'step-active' : step === 2, 'step-done': step > 2}"><span class="step-number">2</span></div>
  </div>

  <transition name="slide-fade">
    <section v-show="step === 1">
      <p class="text-white">insira o numero do VISA </p>
        <div class="form-group">

          
      <input type="text" v-model="visaNumber" id="numero" placeholder="numero do visto" />

      
      

      <button @click.stop.prevent="checkVisa">
        <img 
                
                :disabled="spinner.manage"
                v-if="spinner.manage"
               src="@/assets/img/spinner.svg" 
         
          alt=""
          class="svg-login">
          <span v-if="spinner.manage === true">...buscando</span>
          <p v-if="spinner.manage === false" class="text-white">
            <span>Buscar</span>
            
            </p>
          
        </button>

        </div>
      <form class="form" method="post" action="#" @submit.prevent="nextApiVisa">
        

        

        <div class="form-group">
          <div class="row">
                 <div class="col-4"> 
                  <label for="">Nome</label>
                  <input type="text" class="text-white" v-model="visaApi.firstName" autocomplete='visaApi.firstName' placeholder="insira o nome " />
                  </div>
                 <div class="col-4"> 
                  <label for="">Telemovel</label>
                  <input type="text" class="text-white" v-model="visaApi.phoneNumber" autocomplete="visaApi.phone" placeholder="insira o numero" required />
                  <input type="hidden" class="text-white" v-model="visaApi.gender" autocomplete="visaApi.gender"  />
                  </div>
                 <div class="col-4"> 
                  <label for="">Data de nascimento</label>
                  <input
                           v-model="visaApi.Birthday" class="text-white"
                            type="text" 
                            
                            placeholder="Seleccione a sua data"
                            >
                  </div>
          </div>
          
         
         
        </div>
        <div class="form-group">
          <div class="row">
                
                 <div > 
               
                        <input type="hidden" id="visaApi.document" name="visaApi.document" v-model="visaApi.document" />

                 </div>
                 
                

                 <div class="col"> 
              
                  <input type="hidden" v-model="visaApi.Doc_Number" autocomplete="visaApi.Doc_Number" placeholder="insira o numero"  />
                 </div>
            <div class="col "> 
                  
                  <input type="hidden" v-model="visaApi.Nacionality" autocomplete="visaApi.Nacionality"  />
                      
                
                 </div>
               
          </div>
          </div>

          
          

                        
        
        <div class="cta" data-style="see-through" data-alignment="right" data-text-color="custom">
          <p class="cta-color">
            <span class="link_wrap">
              <input type="submit" value="Proximo" class="link_text" />
              <span class="arrow-next"></span>
            </span>
          </p>
        </div>
      </form>
    </section>
  </transition>

  <transition name="slide-fade">
    <section v-show="step === 2">
      <form class="form" action="#" @submit.prevent="customerRegister">
        
          <div class="row">
            <div class="col-6">
              <label >Visitante</label>
              <input type="text" v-model="customer.visita" autocomplete="customer.visita" placeholder="Usuario" />
              <input type="hidden" v-model="customer.id" />
            </div>
            <div class="col-6">
              <label >Funcionario a ser Visitado</label>
               <div class="mt-3">
                <UserAutocomplete @selected="handleSelectedUser" />
               </div>
            </div>
          </div>

         

          <div class="row">
             <div class="col">
              <div v-for='(tag, index) in tags' :key='tag' class='tag-input__tag '>
                        {{ tag }}
                        <span @click='removeTag(index)'>x</span>
                      </div>
                <label >Objectos deixados</label>
              <div class='tag-input '>
                      
                      <input
                        type='text'
                        placeholder="Escreva os Objectos a deixar"
                        v-model="object_left"
                        class='tag-input__text '
                        @keydown.enter='addTag'
                        @keydown.188='addTag'
                        @keydown.delete='removeLastTag'
                      />
                      
                    </div>
             </div>
              <div class="col mt-5">
                 
                  <label for="">Numero Pvc</label>
                        <select id="pvc.id" name="pvc.id" v-model="pvcSelect"
                            class="">
                            <option disabled value="" >Seleccione o pvc  </option>
                            <option v-for="(pvc, index) in pvcs" 
                            :value="pvc.id" :key="index">{{ pvc.number }} 
                            </option>
                   
                         </select>
                        
                       
                </div>
          </div>

          <div class="row">
            <div class="col mt-2">
                  <div class="d-flex justify-content-center">
                    <label >Motivos da Visita</label>
                  </div>
                 
                  <textarea id="w3review" name="w3review" v-model="editorData" rows="2" cols="50">

                          </textarea>
                 <!--  <ckeditor :editor="editor" v-model="editorData" :config="editorConfig"></ckeditor> -->
                </div>

          </div>
         
          
   

        <div class="form-group cta-step">
          <div class="cta prev">
            <p class="cta-color">
              <span class="link_wrap">
                <a class="link_text" href="#" @click.prevent="prev()"><span class="arrow-prev"></span>Passo Anterior
                </a>
              </span>
            </p>
          </div>
        </div>
        <div class="register-btn">
          <button type="submit" class="btn botao-login font-weight-bolder w-gin100 mt-1 mb-0">
            <img 
                
                :disabled="spinner.manage"
                v-if="spinner.manage"
               src="@/assets/img/spinner.svg" 
         
          alt=""
          class="svg-login">
            Agendar Visita
          </button>
        </div>
      </form>
    </section>
  </transition>
</section>
                  
          </div>
        </div>
                  
          </div>
        </div>
      </div>


   
	   
  </div>
                            
  </div>

  
                                
                          
    </modal>


    

                    
</div>

  

                    </div>
  </div>
                   </div>
             
             
            </ValidationObserver>
           
           </main>

           <!-- tabela -->
           <div class=" card m-5 card-color-body mb-5  card-visita">
            <div class="card-headers">
                Filtro de Visitas:
                  </div>
            <div id="card-body">
              
		
		<div class="row ">
     
		
    </div > 
    <div class="col-md-4 m-2 ">
      <label class="search-input" for="search-input" >Procurar:</label>
		<input type="text" id="search-input" class="label-color" v-model="searchQuery">
  </div >
      
    </div>
 
		<table class="developer-table table-hover">
			<thead>
				<tr>
					<th>Id</th>
					<th>Visitante </th>
					<th>Funcionario a Visitar</th>
					<th>Motivos da Visita</th>
          <th>Data de Entrada</th>
          <th>Data de Saida</th>
					<th>Acção</th>
				</tr>
			</thead>

     
			<tbody
      v-for="(item, index) in paginatedItems" :key="item.id"
      >
				<tr>
          

         
					<td>{{ index+1}}</td>
	

				
				 			 <td v-b-tooltip.hover.top="'Clique para mais detalhes!'">
         
          <router-link
                class="tdcolor text-white"
                 :to="{name: 'ManageShow', params: {id: item.id}}"
                   >
                   {{ item.visitor && item.visitor.name }} 
               </router-link>
        
        </td>
				 			 <td v-b-tooltip.hover.top="'Clique para mais detalhes!'">
         
          <router-link
          
                class="tdcolor text-white"
                 :to="{name: 'ManageShow', params: {id: item.id}}"
                   >
                   {{ item && item.user_name }}
               </router-link >
        
        </td>
								 <td v-b-tooltip.hover.top="'Clique para mais detalhes!'">
            
            <router-link
          
                class="tdcolor text-white"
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
                 {{item.created_at}}
             </router-link >
        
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
  {{ item.updated_at }}
</div>


  </router-link>
        </td>
          <td style="width: 10px; margin-right:10px; ">

          
            
            <template>
              <b-icon icon="x-circle" scale="1" variant="danger"
              @click.stop.prevent="ManageDestroy(item)">
                
              </b-icon>
            </template>
        
          </td>
       
				</tr> 
         

       
			</tbody>
    <!-- Modal de edição do visitante-->
      
		</table>
		<div class="pagination">
			<button :disabled="currentPage === 1" @click="prevPage">Anterior</button>
			<span>{{ currentPage }} / {{ totalPages }}</span>
			<button :disabled="currentPage === totalPages" @click="nextPage">Proximo</button>
       </div>
   </div>
    
        
      
         </div>
          
          
      </div>
      </div>


 
           
 
</template>

<script>

import Autocomplete from '@/components/Utils/Autocomplete'

import TheHeader from '@/components/Partials/TheHeader';
import TheSidebar from '@/components/Partials/TheSidebar';
import messages from '@/utils/messages';
import { ValidationObserver,  ValidationProvider  } from 'vee-validate';
import AutocompleteUser from '@/components/Utils/AutocompleteUser.vue';
import VisitorAutocomplete from '@/components/Visitors/VisitorAutocomplete.vue';
import UserAutocomplete from '@/components/Visitors/UserAutocomplete.vue';
import VueMultiSelect from "vue-simple-multi-select";
export default {
  name: 'TheManage',
  components: {
    
    ValidationProvider,
    VueMultiSelect,
    TheHeader,
    ValidationObserver,
    Autocomplete,
    TheSidebar,
    AutocompleteUser,
    VisitorAutocomplete,
    UserAutocomplete
},
  data() {
    
          return {
            /* search suspendido visitas */
            selectedVisitor: null,
         /* search suspendido visitas */
         user_name: "",
         AreaAdmin: [],
         AreaAdminSelect: null,
         /* search suspendido visitas */
             showHeader: true,
            cardNumber: '', //0006015B03
      response: null,
      visaNumber: '', //000901173/SME/20
            /* tabs */
            activeTab: 'Nacional Sem Registro',
      tabs: ['Nacional Sem Registro', 'Procurar Estrangeiro'],

      activeTabApi: 'Procurar pelo cartao de Refugiado',
      tabsApi: ['Procurar pelo cartao de Refugiado', 'Procurar pelo Cartao de Residente', 'Procurar pelo Visto'],
            /* multi step in */
            steps: {},
      step: 1,
      Birthday: '',
      numeroBi: '000233542LA034', //000233542LA034
      dadosBi: [], 
      
      customer: {
        
        bi: "",
        gender: "1",
        firstName: "",
        lastName: "",
        phoneNumber: "",
        address: "",
        zipCode: "",
        city: "",
        Doc_Emition: "",
        Doc_Number: "",
        
        termOfService: "",
        pinCode: "",
        visita: "",
        eMail: ""
      },
      hasSeenCongrats: false,
	
      numero: '241-0005502', //241-0005502
      nascimento: '',
      dados: null,
      CardNo: '',
      movimentoApi: {
        id: "",
        gender: null,
        Nacionality: null,
        matchedNationalities: null,
        Birthday: "",
        firstName: "",
        lastName: "",
        phoneNumber: "",
        document: null,
        Doc_Emition: "",
        Doc_Number: "",
      
      },

      refugee: {
        id: "",
        gender: null,
        Nacionality: null,
        matchedNationalities: null,
        Birthday: "",
        firstName: "",
        lastName: "",
        phoneNumber: "",
        document: null,
        Doc_Emition: "",
        Doc_Number: "",
      
      },

      cardApi: {
        id: "",
        gender: null,
        Nacionality: null,
        matchedNationalities: null,
        Birthday: "",
        firstName: "",
        lastName: "",
        phoneNumber: "",
        document: null,
        Doc_Emition: "",
        Doc_Number: "",
      
      },
      visaApi: {
        id: "",
        gender: null,
        Nacionality: null,
        matchedNationalities: null,
        Birthday: "",
        firstName: "",
        lastName: "",
        phoneNumber: "",
        document: null,
        Doc_Emition: "",
        Doc_Number: "",
      
      },

      /* fim movimento */
            tags: [],
            userSelect: [],
            customers: [],
            object_left: [],
            editorData: '',
            visitors: '',
            visitorBi: null,
            users: '',
              isCameraOpen: false,
              isPhotoTaken: false,
              isShotPhoto: false,
              isLoading: false,
              selfie: null,
              pvcs: null,
              pvcSelect: '',
              items: [],
              link: '#',
              response: {
                  color: '',
                  message: '',
              },

              searchQuer: '',
      options: [],
      selectedOptions: [],
      isLoading: false,
              spinner: {
                manage: false,
              },
              /* paginate */
              categories: ["Todos", "Angola"],
					   selectedCategory: "Todos",
					   searchQuery: "",
					   itemManage: [],
					   currentPage: 1,
					   itemsPerPage: 5,
                /* fm paginate */
            /* nacionality */
            Nacionalities: null,
              nacionalitySelect: '',
              Documents: null,
            
              documentSelect: '',

          };
      },
       mounted() {
        this.getVisitor(),
        this.getUser(),
        this.getPvc(),
        this.getManage(),
        this.getNacionality(),
        this.getDocument(),
        this.getAreaAdmin()
       
        
       
   // this.customers = clients; //aq
  },

  computed: {
   

				filteredItems() {
					let filteredItems = this.items;
          //console.log('austin33' +filteredItems)
					if (this.selectedCategory !== "Todos") {
						filteredItems = filteredItems.filter(item => item.nacionality_id === this.selectedCategory);
					}

          if (this.searchQuery !== "") {
						filteredItems = filteredItems.filter(item => 
            item.motive.toLowerCase().includes(this.searchQuery.toLowerCase()) ||
            item.user.first_name.toLowerCase().includes(this.searchQuery.toLowerCase()) ||
            item.visitor.name.toLowerCase().includes(this.searchQuery.toLowerCase()) ||
             item.object_left.toLowerCase().includes(this.searchQuery.toLowerCase()));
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
			},
  

      methods: {
        getAreaAdmin(){
                this.$axios.get('v1/areaadmin').then((response) => {
                    
                    this.AreaAdmin = response.data.data;
                }
            )},
        /* search visitorautocomplete visitor */
        handleSelectedVisitor(visitor) {
      this.customer.visita = visitor
      console.log( this.customer.visita.id)
     // this.visitor_id = visitor.id
    },

    handleSelectedUser(user) {
      this.selectedUser = user
      console.log( this.selectedUser.id)
     // this.user_id = user.id
    },
     
        open() {
        this.$refs.myBottomSheet.open();
      },
      /* close() {
        this.$refs.myBottomSheet.close();
      }, */
        show() {
      this.$modal.show('my-first-modal')
    },
    hideHeader() {
      this.showHeader = false
    },
    showHeaderAgain() {
      this.showHeader = true
    },

    logSelected() {
    console.log('Selecionado:', this.AreaAdminSelect);
  },
       

      

        customerSelected(customer){
       this.visitorBi = JSON.parse(JSON.stringify(customer))},

       UserSelected(custom){
       this.users = JSON.parse(JSON.stringify(custom))},
    
    


    getVisitor(){
                this.$axios.get('v1/visitor').then((response) => {
                 
                    this.customers = response.data.data;
                   
                              
                }
            )}, 
    getUser(){
               this.$axios.get('v1/users').then((response) => {
                 
                    this.userSelect = response.data.data;
                    
                              
                }
            )}, 

            getPvc(){
                this.$axios.get('v1/pvc').then((response) => {
                    
                    this.pvcs = response.data.data;
                    
                }
            )}, 

             getManage(){ 
                this.$axios.get('v1/manage').then((response) => {
                    // console.log(response.data.data, 'oh-vhoe')
                         //this.itemManage.push(response.data.data);
                      this.items = response.data.data.map((o) => ({
                      ...o,
                      state: 'show'
                    }))  
                }
            )}, 

            getNacionality(){
                this.$axios.get('v1/nacionality').then((response) => {
                 //console.log(response.data.data)
                    this.Nacionalities = response.data.data;
                }
            )},


            getDocument(){
                this.$axios.get('v1/document').then((response) => {
                 
                    this.Documents = response.data.data;
                }
            )}, 
            
         /*    formatDate(nascimento) {
      const [year, month, day] = nascimento.split('-');
      return `${day}/${month}/${year}`;
    }, */
    
            async fetchData() {
              /* const formattedDate = this.formatDate(this.nascimento); */
      try {
        this.spinner.manage = true;
        const response = await this.$axios.post('v1/manage/fetch-data', {
          
        
          numero: this.numero,

        });

       console.log(response, 'refugiados');
        

if (response.data && response.data.length > 0) {
          this.dados = response.data[0];

          

          // Atualize as propriedades com os dados retornados
          this.refugee.firstName = this.dados.SURNAME +' '+ this.dados.FORENAME ||  '';
          /* "SEX": "M", */
          
          if(this.dados.SEX ==='M'){
             this.refugee.gender = 2;
          } else{
             this.refugee.gender = 1;
          }
          this.refugee.Birthday = this.dados.DATE_BIRTH || '';
          console.log(this.movimentoApi.Birthday, 'ola mundo birth');
          if(this.dados.ID_TYPE === 'DC'){
            this.refugee.document = 3;
          } 
          
          this.refugee.Doc_Number = this.dados.ID_NO || '';
          console.log(this.movimentoApi.Doc_Number, 'ola mundo');

          const nationalityCode = this.dados.NATIONALITY;
          
        this.refugee.matchedNationalities = this.Nacionalities.find(nationality => nationality.iso === nationalityCode);

          this.refugee.Nacionality = this.refugee.matchedNationalities.id;
        
          
        } else {
          console.error('Nenhum dado encontrado.');
        }
      } catch (error) {
        console.error('Erro ao buscar dados:', error);
      }
      this.spinner.manage = false;
    
    },

    async fetchDataBi() {
             
      try {
        this.spinner.manage = true;
        const response = await this.$axios.post('v1/manage/fetch-data-bi', {
          
        
          numeroBi: this.numeroBi,

        });

     
        

if (response.data && response.data.length > 0) {
          this.dadosBi = response.data[0];
          console.log(this.dadosBi, 'este dado');

          this.movimentoApi.firstName = this.dadosBi.FIRST_NAME +' '+ this.dadosBi.LAST_NAME ||  '';
         
          
          if(this.dadosBi.GENDER_NAME ==='MASCULINO'){
             this.movimentoApi.gender = 2;
          } else{
             this.movimentoApi.gender = 1;
          }
          this.movimentoApi.Birthday = this.dadosBi.BIRTH_DATE || '';
          
            this.movimentoApi.document = 4; 
          
          
          this.movimentoApi.Doc_Number = this.dadosBi.ID_NUMBER || '';
          this.movimentoApi.phoneNumber = this.dadosBi.PHONE_CONTACT || '';
          this.movimentoApi.Doc_Emition = this.dadosBi.ID_CARD_ISSUING_DATE || '';
          this.movimentoApi.Doc_Number = this.dadosBi.ID_NUMBER || '';

        

          this.movimentoApi.Nacionality = 6;
          
        } else {
          console.error('Nenhum dado encontrado.');
        }
      } catch (error) {
        console.error('Erro ao buscar dados:', error);
      }
      this.spinner.manage = false;
    
    },

    async checkCard() {
      try {
        this.spinner.manage = true;

        const res = await this.$axios.post('v1/manage/check-card', {
          cardNumber: this.cardNumber,
        });

     this.dados = res.data[0]
     

     //console.log(res, 'testando dados');

     this.cardApi.firstName = this.dados.SURNAME +' '+ this.dados.FORENAME ||  '';
     
     this.cardApi.Birthday = this.dados.DOB_DISP ||  ''; 

     this.cardApi.Nacionality = this.dados.NATIONALITY ||  ''; 


     this.cardApi.Doc_Number = this.dados.FC_NO ||  '';

     this.cardApi.Doc_Emition = this.dados.REGISTER_DATE ||  '';

     //console.log(this.dados.Doc_Emition, this.dados.REGISTER_DATE, 'emit data');

     if(this.dados.SEX === 'M'){
            this.cardApi.gender = 2;
      } else {
        this.cardApi.gender = 1;
      }

     if(this.dados.FC_TYPE){
            this.cardApi.document = 2;
          } 

     this.cardApi.Doc_Emition = this.dados.FC_TYPE ||  ''; 

     const nationalityCode = this.dados.NATIONALITY;
          
       this.cardApi.matchedNationalities = this.Nacionalities.find(nationality => nationality.iso === nationalityCode);

      this.cardApi.Nacionality = this.cardApi.matchedNationalities.id;
      // console.log(this.cardApi.Nacionality, 'ola mundo');

  
 // console.log(this.res.data.length, 'testando nome');


      } catch (error) {
        console.error('Error checking card:', error);
        this.response = error.response ? error.response.data : 'An error occurred';
      }
      
      this.spinner.manage = false;

    },

    async checkVisa() {
      
        this.spinner.manage = true;

        const res = await this.$axios.post('v1/manage/check-visa', {
          visaNumber: this.visaNumber,
        });
        
        this.dados = res.data[0]

     console.log(res.data[0], 'testando');

     this.visaApi.firstName = this.dados.Surname +' '+ this.dados.Forename ||  '';

     this.visaApi.phoneNumber =  this.dados.TELE_PHONE || '';

     if(this.dados.SEX === 'M'){
            this.visaApi.gender = 2;
      } else {
        this.visaApi.gender = 1;
      }


      this.visaApi.document = 1;

     this.visaApi.Birthday = this.dados.DateOfBirth || '';
     this.visaApi.Doc_Number = this.dados.VISA_NO_FULL || '';

     const nationalityCode = this.dados.Nationality;
          
       this.visaApi.matchedNationalities = this.Nacionalities.find(nationality => nationality.iso === nationalityCode);

      this.visaApi.Nacionality = this.visaApi.matchedNationalities.id;
       console.log(this.visaApi.Nacionality, 'ola mundo');
    
      this.spinner.manage = false;

    },

   
    async next() {
  try {
    const docNumber = this.movimentoApi.Doc_Number;

    // Primeiro: tentar buscar visitante existente
    const checkResponse = await this.$axios.post('v1/visitor/find-by-doc', {
      doc_number: docNumber,
    });

    if (checkResponse.data && checkResponse.data.data) {
      // Visitante já existe — usar os dados dele
      this.customer.visita = checkResponse.data.data.name;
      this.customer.id = checkResponse.data.data.id;

      alert(`Visitante já registrado:\nNome: ${checkResponse.data.data.name}`);
      this.step = 2;
      return;
    }
  } catch (error) {
    // ⚠️ Se erro for 404 "Visitante não encontrado", podemos criar
    if (error.response && error.response.status === 404) {
      // Continuar e criar novo visitante
      try {
        const createResponse = await this.$axios.post('v1/visitor/store', {
          name: this.movimentoApi.firstName,
          birthday: this.movimentoApi.Birthday,
          doc_emition: this.movimentoApi.Doc_Emition,
          doc_number: this.movimentoApi.Doc_Number,
          phone_number: this.movimentoApi.phoneNumber,
          gender_id: String(this.movimentoApi.gender),
          nacionality_id: String(this.movimentoApi.Nacionality),
          document_id: String(this.movimentoApi.document),
        });

        this.customer.visita = createResponse.data.data.name;
        this.customer.id = createResponse.data.data.id;

        alert(`Novo visitante criado:\nNome: ${this.customer.visita}`);
        this.step = 2;
        return;

      } catch (createError) {
        console.error('Erro ao criar visitante:', createError);
        alert('Erro ao tentar registrar visitante.');
        return;
      }
    }

    // Qualquer outro erro que não seja 404
    console.error('Erro inesperado:', error);
    alert('Erro ao buscar ou registrar visitante.');
  }
},
    async nextApi() {
      try {
        const response = await this.$axios.post('v1/visitor/store', {
          name: this.refugee.firstName,
          birthday: this.refugee.Birthday,
        // dc_emition: this.refugee.Doc_Emition, 
          doc_number: this.refugee.Doc_Number,
         
          phone_number: this.refugee.phoneNumber,
          gender_id: String(this.refugee.gender),
          nacionality_id: String(this.refugee.Nacionality),
          document_id: "3"

        });
        
        // Supondo que a resposta da API contenha um campo chamado "visita"
        this.customer.visita = response.data.data.name;
        this.customer.id = response.data.data.id;
        console.log(response.data.data)
        alert(`Dados preenchidos:\nNome: ${this.customer.firstName} ${this.customer.lastName}\nTelefone: ${this.customer.phoneNumber}`);
        this.step = 2;
        //this.resetNextApi();
      } catch (error) {
        console.error('Erro ao enviar dados para a API:', error);
        alert('Ocorreu um erro ao enviar os dados. Tente novamente.');
      }
    },

    async nextApiCard() {
      try {
        const response = await this.$axios.post('v1/visitor/store', {
          name: this.cardApi.firstName,
          birthday: this.cardApi.Birthday,
          doc_emition: this.customer.Doc_Emition,
          doc_number: this.cardApi.Doc_Number,
         
          phone_number: this.cardApi.phoneNumber,
          gender_id: String(this.cardApi.gender),
          nacionality_id: String (this.cardApi.Nacionality),
          document_id: String(this.cardApi.document)

        });
        
        // Supondo que a resposta da API contenha um campo chamado "visita"
        this.customer.visita = response.data.data.name;
        this.customer.id = response.data.data.id;
        console.log(response.data.data)
        alert(`Dados preenchidos:\nNome: ${this.customer.firstName} ${this.customer.lastName}\nTelefone: ${this.customer.phoneNumber}`);
        this.step = 2;
        //this.resetNextApi();
      } catch (error) {
        console.error('Erro ao enviar dados para a API:', error);
        alert('Ocorreu um erro ao enviar os dados. Tente novamente.');
      }
    },

    async nextApiVisa() {
      try {
        const response = await this.$axios.post('v1/visitor/store', {
          name: this.visaApi.firstName,
          birthday: this.visaApi.Birthday,
         // doc_emition: this.customer.Doc_Emition,
          doc_number: this.visaApi.Doc_Number,
         
          phone_number: this.visaApi.phoneNumber,
          //gender_id: String(this.visaApi.gender),
         // nacionality_id: String(this.visaApi.Nacionality),
          document_id: String(this.visaApi.document)

        });
        
        // Supondo que a resposta da API contenha um campo chamado "visita"
        this.customer.visita = response.data.data.name;
        this.customer.id = response.data.data.id;
        console.log(response.data.data)
        alert(`Dados preenchidos:\nNome: ${this.customer.firstName} ${this.customer.lastName}\nTelefone: ${this.customer.phoneNumber}`);
        this.step = 2;
        //this.resetNextApi();
      } catch (error) {
        console.error('Erro ao enviar dados para a API:', error);
        alert('Ocorreu um erro ao enviar os dados. Tente novamente.');
      }
    },


    prev() {
      this.step = 1;
    },

    customerRegister: function () {
    
     // this.hasSeenCongrats = true;

     const payload = { 
                  number_pvc: String(this.pvcSelect),
                  motive: String(this.editorData),
                  object_left: String(this.tags),
                  user_name: String(this.user_name),
                  administrative_id: String(this.AreaAdminSelect),
                  visitor_id: String(this.customer.id),
                   
                }

                // ✅ Alerta de confirmação
    const confirmar = window.confirm("Deseja realmente cadastrar esta visita?");
    if (!confirmar) return;

                console.log(payload, "payload")

                this.$axios.post('v1/manage/store', payload).then((response) => {
                //  console.log(response.data.data)
               this.items.unshift(response.data.data);
                this.$toast.success("Visita agendada com sucesso !");
                   this.response.color = 'green';
                   this.response.message = 'Agendar Visita foi feito com sucesso.';
                   
                   this.getManage();

                   this.resetForm();
  
               }).catch((e) => {
                
                   const errorCode = e?.response?.data?.error ;
                   
                   this.$toast.error("Erro ao agendar visita !");
                   this.response.color = 'red';
                   this.response.message = messages[errorCode];
               }).finally(() => {
                   this.spinner.manage = false;
                   this.resetForm();
               });

               /* fechar modal */
           // this.hide();
            this.resetForm();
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
        
        ManageDestroy(item){
          const confirmar = window.confirm("Deseja realmente remover esta visita?");
          if (!confirmar) return;
              this.$axios.delete(`v1/manage/${item.id}`).then(() =>{
                const idx = this.items.findIndex( o => o.id === item.id);

                this.items.splice(idx, 1)
                this.$toast.warning(`Visita deletada com sucesso !` );
              });
              
            },


    addTag(event) {
      event.preventDefault()
      let val = event.target.value.trim()
      if (val.length > 0) {
        if (this.tags.length >= 1) {
          for (let i = 0; i < this.tags.length; i++) {
            if (this.tags[i] === val) {
              return false
            }
          }
        }
        this.tags.push(val)
        event.target.value = ''
        
      }
    },
    removeTag(index) {
      this.tags.splice(index, 1)
    },

   


    removeLastTag(event) {
      if (event.target.value.length === 0) {
        this.removeTag(this.tags.length - 1)
      }
    },

    resetResponse() {
              
              this.response.color = '';
              this.response.message = '';
          },

          resetNextApi(){
            this.movimentoApi.firstName = '',
            this.movimentoApi.Birthday = '',
         // doc_emition: this.customer.Doc_Emition,
            this.movimentoApi.Doc_Number = '',
         
           this.movimentoApi.phoneNumber = '',
          this.movimentoApi.gender = null,
           this.movimentoApi.Nacionality = null,
           this.movimentoApi.document = null
          },

          resetForm() {
             
              this.$refs.ManageStoreForm.reset();
              this.tags = [];
              /* this.customers = [];
              this.userSelect = []; */
              this.object_left = '';
              this.pvcSelect = '';
              this.editorData = '';
              this.step = 1;
      this.customer = {
        gender: '',
        firstName: '',
        phoneNumber: '',
        Doc_Emition: '',
        Doc_Number: '',
        visita: '',
        id: '',
      };
      this.Birthday = '';
      this.documentSelect = '';
      this.nacionalitySelect = '';
      this.tags = [];
      this.object_left = '';
     // this.userSelect = [];
      this.editorData = '';    
            
        },
      
        
        resetModal(){
          this.customer.visita = '';
          this.object_left = '';
          this.pvcSelect = '';
          this.editorData = '';
        },

    /* fim methods */

  }

}




</script>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,300;0,400;0,500;0,700;1,300;1,400&display=swap');


.manage-panel{
  top: 8%;
 overflow-x: hidden;
 position: relative;
}


.modal-body-scroll {
  max-height: calc(810px - 100px); /* altura do modal menos header/footer */
  overflow-y: auto;
  overflow-x: hidden;
}

/* Estilização da scrollbar (opcional) */
.modal-body-scroll::-webkit-scrollbar {
  width: 8px;
}

.modal-body-scroll::-webkit-scrollbar-track {
  background: #f1f1f1;
}

.modal-body-scroll::-webkit-scrollbar-thumb {
  background: #888;
  border-radius: 4px;
}

.modal-body-scroll::-webkit-scrollbar-thumb:hover {
  background: #555;
}

textarea
{
border: none;
border-radius: 4px;
padding: 10px; 
width: 100%;
resize: both;
overflow: auto;
}

/*tag input style*/

.tdcolor{
    color: white;
  }

.tag-input {
  width: 100%;
 
 
  border-radius: 4px;
  color: black;
  font-size: 0.9em;
  min-height: 45px;
  box-sizing: border-box;
  padding: 0 10px;
  font-family: "Roboto";
 
}

.bg-modal{
   background-color: var( --background-color-form)!important;
    width: 100%;
    height: 100%;
    overflow-y: scroll;
}


.modal-scroll{
  width: 100%;
    height: 100%;
    
}

.tag-input__tag {
  display: inline-block;
  height: 24px;
  color: rgb(243, 234, 234);
  float: left;
  font-size: 14px;
  margin: 0 20px;
  background-color: #667EEA;
  border-radius: 15px;
  margin-top: 10px;
  line-height: 24px;
  padding: 0 8px;
  font-family: "Roboto";
}

.tag-input__tag > span {
  
  cursor: pointer;
  opacity: 0.75;
  
  margin-left: 8px;
}

.tag-input__text {

  
  font-size: 1em;
line-height: 40px;
background: #4a417a;
}





.modal-bottom{
  outline:none;
  text-decoration: none;
  cursor: pointer;

}
/deep/ .modal-color{
  
 background-color: var( --background-color-form)!important;

}

/deep/ .my-class {
  border-radius: 0px 0px 5px 5px;
  background-color: var( --background-color-form)!important;
  box-shadow: var( --box-shadow-sidebar);
}
/deep/ .my-class-b {
  outline:none;
  background-color: var( --background-color-form)!important;
  box-shadow: var( --box-shadow-sidebar);
}
/deep/ .my-class-header{
  outline:none;
  color:white;
  background-color: var( --background-color-form)!important;
  box-shadow: var( --box-shadow-sidebar);
}



  
  .editazul{
  color: rgb(176, 136, 43);
  }
  .botao-modal{
    background-color: #aabb55!important;
    border: none!important;
  }
  .input-div{
    padding: 10px;
  }
  
  


  .btn-bi{
    margin-top: 25px;
    width: 100px;
    height: 50px;
  }

  .modal-scroll {
  max-height: 100%; /* ou ajuste para algo menor, como 700px */
  overflow-y: auto;
  padding: 1rem;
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

		

		#category-filter {
			font-size: 14px;
			margin-top: 10px;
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

   .borda{
   border: 1px solid red;
   }

    .manage-card{
      background: var( --background-color-form);
      border-radius: 15px;
      margin: 80px 40px;
    }


    .async-multiselect {
  width: 300px;
  margin: 0 auto;
  position: relative;
}

input {
  width: 100%;
  padding: 8px;
  box-sizing: border-box;
}

ul {
  list-style: none;
  padding: 0;
  margin: 0;
  border: 1px solid #ccc;
  max-height: 150px;
  overflow-y: auto;
}

li {
  padding: 8px;
  cursor: pointer;
}

li:hover {
  background-color: #f0f0f0;
}

.selected-options {
  margin-top: 10px;
}

.selected-option {
  display: inline-block;
  padding: 5px;
  background-color: #e0e0e0;
  margin-right: 5px;
  margin-bottom: 5px;
  border-radius: 3px;
}

.selected-option button {
  background: none;
  border: none;
  cursor: pointer;
  margin-left: 5px;
}












/* multi step */
/* COLORS */
:root {
  --brand-primary: rgb(128, 7, 107);
  --brand-secondary: #dedc00;
  --brand-lemon: #fff219;
  --brand-quaternary: #f282a5;
  --brand-menthol: #14877d;
  --brand-coral: rgb(250, 90, 85);
  --brand-paprika: rgb(205, 0, 125);
  --color-white: #fff;
  --color-green: #ffffff;
  --color-dark: #676767;
  --color-gray: #cecece;
  --color-lightgray: #ededed;
  --color-jungle: #193805;
  --font-montserrat: "Montserrat", sans-serif;
}

body {
  background-color: var(--color-jungle);
  font-family: var(--font-montserrat);
  -webkit-font-smoothing: antialiased;
  -moz-osx-font-smoothing: grayscale;
}

.pen-description {
  display: flex;
  flex-flow: column;
  align-items: center;
  font-family: var(--font-montserrat);
}

.pen-description h1 {
  text-align: center;
  margin-top: 2rem;
  color: var(--color-white);
}

.pen-description p {
  margin: 0;
  line-height: 1;
}

.pen-description .pen-copyright img {
  border-radius: 25px;
  padding: 5px;
  margin: 5px;
  transition: box-shadow .5s ease-in-out;
}

.pen-description .pen-copyright:hover img {
  box-shadow: 0 10px 20px #0e2101;
}

.register {
  display: block;
  color: var(--color-white);
  max-width: 840px;
  margin: 0rem auto;
  padding: 2rem;
  border-radius: 4rem;
  
}

.register-icon {
  display: flex;
  background: var(--color-white);
  border-radius: 2rem;
  width: 50px;
  height: 50px;
  padding: 1rem;
  margin: -50px auto 20px;
}

.register-icon-item {
  width: 100%;
}

.register-title {
  font-weight: 300;
  font-size: 1.5rem;
  text-transform: uppercase;
  letter-spacing: 0.2rem;
  text-align: center;
  color: var(--color-white);
  padding: 0 2rem;
  margin-top: 2rem;
}

.register-stepper {
  display: flex;
  justify-content: space-between;
  width: 100%;
  position: relative;
  margin: 0 auto 1.5em;

}

.register-stepper::before {
  z-index: 0;
  content: "";
  display: block;
  position: absolute;
  border: 1px solid white;
  height: 2px;
  top: calc(50% - 1px);
  background: var(--color-gray);
  width: calc(100% - 20px);
}

.register-stepper .step {
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 2;
  border: 2px solid white;
  
  color: var(--color-gray);
  background-color: white;
  border-radius: 50%;
  min-width: 25px;
  min-height: 25px;
  line-height: 20px;
  font-size: 16px;
}

.register-stepper .step-active {
  color: white;
  background-color: rgb(26, 154, 135);
  border-color: green;
}

.register-stepper .step-done {
  color: #a7e4b5;
  border-color: #a7e4b5;
}

.register-stepper .step-number {
  font-family: var(--font-montserrat);
  font-weight: 800;
  line-height: 1;
  vertical-align: middle;
}

.form-group {
  display: flex;
  flex-flow: row;
  justify-content: flex-start;
  align-items: baseline;
}

.form-group label {
  text-align: left;
  font-size: 1.1rem;
  line-height: 1.1;
  padding-bottom: 0.5rem;
}

.form-group.cta-step {
  color: var(--color-white);
  justify-content: space-between;
}

.form-group.cta-step .cta.prev {
  padding: 10px 30px;
}

.form-group.new-password {
  margin-top: 2rem;
}

.cta-color, .cta-color input, .cta-color .link_text {
  color: var(--color-white);
  font-family: var(--font-montserrat);
  font-size: 1.1rem;
  text-decoration: none;
}

.cta-color .link_wrap {
  position: relative;
  display: flex;
  align-items: center;
  justify-content: center;
  width: 100%;
}

.cta-color .arrow-prev {
  position: relative;
  display: inline-block;
  transform: translate(0);
  transition: transform .3s ease-in-out;
}

.cta-color .arrow-prev::before {
  content: '<';
  position: absolute;
  top: -17px;
  left: -25px;
}

.cta-color .arrow-next {
  position: relative;
  display: inline-block;
  transform: translate(0);
  transition: transform .3s ease-in-out;
}

.cta-color .arrow-next::before {
  content: '>';
  position: absolute;
  top: -10px;
  left: -25px;
}

.cta-color .link_wrap:hover .arrow-prev {
  transform: translate(-5px);
}

.cta-color .link_wrap:hover .arrow-next {
  transform: translate(5px);
}

input[type="submit"],
input[type="text"],
input[type="tel"],
input[type="email"],
input[type="date"] {
  -webkit-appearance: none;
 

  padding: 1.3rem 1rem;
  width: 100%;
  margin: 0.5rem;
}

input[type="submit"] {
  cursor: pointer;
  position: relative;
  padding-right: 36px;
  background: none;
  width: fit-content;
}

input[type="submit"]:hover,
input[type="submit"]:focus {
  box-shadow: unset;
  transform: none;
}

input[type="submit"]::after {
  content: "";
  display: block;
  position: absolute;
  right: 0;
  top: 50%;
  border-radius: 50px;
  border: 1px solid var(--brand-primary);
  height: 25px;
  width: 25px;
  margin-top: -14px;
  pointer-events: none;
  transition: all 0.33s cubic-bezier(0.12, 0.75, 0.4, 1);
}

.register-btn input {
  color: var(--color-white);
  font-size: 1.2rem;
  font-family: var(--font-montserrat);
  font-weight: 800;
  line-height: 1;
  width: fit-content;
  background: linear-gradient(145deg, #1b3c05, #173205);
  box-shadow: 20px 20px 60px #142c04, -20px -20px 60px #1f4406;
}

.register-btn input:hover {
  background: linear-gradient(145deg, #173205, #1b3c05);
  box-shadow: 20px 20px 60px #142c04, -20px -20px 60px #1f4406;
}

.slide-fade-enter-active {
  transition: all .3s ease;
}

.slide-fade-leave-active {
  display: none;
  transition: all .4s cubic-bezier(1.0, 0.5, 0.8, 1.0);
}

.slide-fade-enter, .slide-fade-leave-to {
  transform: translateX(10px);
  opacity: 0;
}

.congrats {
  background: var(--color-white);
  color: var(--brand-primary);
  padding: 4rem;
  text-align: center;
}

.congrats-subtitle {
  line-height: 1.3;
}

.congrats-subtitle strong {
  font-size: 2rem;
}


/* Custom CSS for tabs */
.tabs {
  list-style-type: none;
  justify-content: center; /* Centraliza a lista */
  padding: 0;
  display: flex;
  border-bottom: 1px solid #ccc;
}

.tabs li {
  padding: 10px 40px;
  cursor: pointer;
  border: 1px solid #ccc;
  border-bottom: none;
  margin-right: 5px;
}

.tabs li.active {
  background-color: #372c9a;
}

.tab-content {
  padding: 20px;
  border: 1px solid #ccc;
}

.card-color{
  color: white;
}

</style>

