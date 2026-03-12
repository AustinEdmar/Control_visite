<template>
    <div>
        <h1 class="page-header">Vue js Multistep Form</h1>
       <div>
        <Multi1/>
       </div>
       <div>
        <Multi2/>
       </div>
        
    </div>
</template> 

<script>
//import TheHeader from '@/components/Partials/TheHeader';

export default {
    name: 'TheHome',

    components: {
           //TheHeader
         
           
        },
        data(){
            return{
                activePhase: 1,
                user_detail1: {
                    name: '',
                    email: ''
                },
                user_detail2: {
                    city: '',
                    state: ''
                }
            }
        },

        methods: {
            goToStep: function(step){
                this.activePhase = step;
            }
        }
}
</script>








