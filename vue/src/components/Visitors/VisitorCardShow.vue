<template lang="">
    <div>
        <div>
    <td>{{visitor.id }} </td>
    <td>{{visitor.name }} </td>

        
    </div>

        <div>

            
            <b-dropdown size="sm"  variant="link" id="dropdown-dropleft" dropleft text="Drop-Left" toggle-class="text-decoration-none border-none" no-caret>
    <template #button-content>
      <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-three-dots-vertical" viewBox="0 0 16 16">
                <path d="M9.5 13a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0zm0-5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0zm0-5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0z"/>
            </svg>
    </template>

    <b-dropdown-item href="#">Editar</b-dropdown-item>
    <b-dropdown-item href="#">Deletar</b-dropdown-item>
   
  </b-dropdown>
          
        </div>


    </div>

    
</template>
<script>
export default {
    name: 'VisitorcardShow',
    props:{
        visitor:{
            type: Object,
            default: () => ({})

        }
    }

}
</script>
<style lang="" >
    
</style>