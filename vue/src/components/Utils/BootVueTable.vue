<template lang="">
    <div>
        <div class="container ">
                    
                    <b-row>
                        <b-col md="3">
                            oiii
                            <b-form-input
                             id="filter-input"
                             v-model="filter"
                             type="search"
                             placeholder="Type to Search"
                     ></b-form-input>

                        </b-col>
                    </b-row>
                    <b-row>
                        <b-col>
                            <b-table striped hover :items="visitors" 
                            sticky-header
                            responsive="sm"
                            :filter="filter" 
                            :fields="fields"
                            :per-page="perPage"
                            :current-page="currentPage"
                            >
                    <template #cell(Nacionality Id)="data">
                        {{ visitors.nacionality.name }}
                     </template>
                        </b-table>
                        <b-pagination v-model="currentPage" 
    
                        :total-rows="row"
                            :per-page="perPage"
                            >
                             
           value.             </b-pagination>
                        </b-col>
                    </b-row>
                    
        </div>
    </div>
</template>
<script>
export default {
    props: ["visitors"],
    data: () => ({
        perPage: 4,
        currentPage: 1,
        //fields: [],
        
        filter: ""
    }),

    computed: {
        row(){
            return this.visitors.length

        }
    }
}
</script>
<style lang="">
    
</style>