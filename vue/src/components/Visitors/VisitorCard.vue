<template lang="">
 <div>
        <VisitorCardShow v-if="isShowing"
        :visitor="visitor"
        />
        
      


    
    <div v-if="isUpdating">
       Updating - {{ visitor.state}}
       <button class="" 
       @click.stop.prevent="changeStateToShow"
       >cancel
       </button>
    </div>


    <div v-if="isDeleting">
       Deleting - {{ visitor.state}}
       <button class="" 
       @click.stop.prevent="changeStateToShow"
       >cancel
       </button>
    </div>

</div>


</template>
<script>

import VisitorCardShow from './VisitorCardShow.vue';
export default {
    name: 'VisitorCard',
    data() {
        return{

        }
    },

    components:{
        VisitorCardShow
    },

    props:{
        visitor:{
            type: Object,
            default: () => ({})

        }
    },

    computed: {
        isShowing(){
            return this.visitor.state === 'show';
        },
        isUpdating(){
            return this.visitor.state === 'update';
        },
        isDeleting(){
            return this.visitor.state === 'delete';
        },
    },

    methods: {
        changeStateToShow(){
            this.visitor.state = 'show'
        },
        changeStateToUpdate(){
            this.visitor.state = 'update'
        },
        changeStateToDelete(){
            this.visitor.state = 'delete'
        }
    }
}
</script>
<style lang="">
    
</style>