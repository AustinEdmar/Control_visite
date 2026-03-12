<template>
    <form class="form-search ">
        <input type="text" name="busca" id="busca" v-model="busca">
        <input type="submit" id="lupa" class="botao-login" value="Buscar" @click.prevent="buscarVisitor">

        {{ busca }}
    </form>
</template>

<script>
    export default {
        data(){
            return{
                busca: ""
            }
        },

      

        methods:{
            buscarVisitor(){
                this.$router.push({ query: { q: this.busca} });
            }
        }
    }
</script>

<style>
    .form-search{
       
        width: 260px;
    }

</style>



