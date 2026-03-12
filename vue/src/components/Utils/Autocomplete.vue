<template lang="">
    <div class="autocomplete">
        <div class="input" @click="toggleVisible" v-text="selectedItem ? selectedItem[filterby] : ''"></div>
        <div class="placeholder" v-if="selectedItem == null" v-text="title || 'Seleccione o visitante...'" >

        </div>
        <div class="popover" v-show="visible">
            <input type="text"
            ref="input"
            v-model="query"
            @keydown.up="up"
            @keydown.down="down"
            @keydown.enter="selectItem"
            placeholder="Procurando visitante..."
            >
            <div class="options" ref="optionsList">
                <ul>
                    <li v-for="(match, index) in matches"
                        :key="match[filterby]"
                        :class= "{ 'selected': (selected == index)}" 
                        @click="itemClicked(index)"
                        v-text="match[filterby]"
                    >                  
                    </li>
                </ul>
            </div>
        </div>
    </div>
</template>
<script>
export default {
    name: "The-Complete",
    props: ['items','filterby', 'title', 'name', 'doc_number', 'shouldReset'],
    data() {
        return {
            itemHeight: 39,
            selectedItem: null,
            selected: 0,
            query: '',
            visible: false
        }
    },
    methods: {
        toggleVisible(){
            this.visible = !this.visible;
        },

        input(){
            setTimeout(() => {
                this.$refs.input.focus()
            }, 0);
        },

        itemClicked(index){
            this.selected = index;
            this.selectItem();
            
         
        },
        selectItem(){
            this.selectedItem = this.matches[this.selected]
            this.visible = false;
            if(this.shouldReset){
                this.query = '';
                this.selected = 0
            }

            this.$emit('selected', JSON.parse(JSON.stringify(this.selectedItem)))
            
        },
        up() {
            if( this.selected == 0){
                return;
            }

            this.selected -= 1;
            this.scrollToItem()
        },
        down (){
            if( this.selected >= this.matches.length -1){
                return;
            }

            this.selected += 1;
            this.scrollToItem()

        },
            scrollToItem(){
                this.$refs.optionsList.scrollTop = this.selected * this.itemHeight;
                
        }
    },

    computed: {
        matches(){
           // this.$emit('change', this.query);
            setTimeout(() => {
                this.$refs.input.focus()
            }, 10);
           
            
          
            if(this.query == ''){
                return [];
            }
            
            console.log('achei visitante')
            return this.items.filter((item) => item[this.filterby].toLowerCase().includes(this.query)|| item[this.filterby].toUpperCase().includes(this.query) )
        }
    }
    
}
</script>
<style scoped>
    .autocomplete{
        width: 100%;
        position: relative;
        
    }

    .input {
        height: 40px;
        border-radius: 3px;
        border: 2px solid lightgray;
        box-shadow: 0 0 10px #eceaea;
        font-size: 15px;
        padding-left: 10px;
        padding-top: 10px;
        padding-bottom: 10px;
        cursor: text;
    }

    .placeholder {
        position: absolute;
        top: 10px;
        left: 10px;
        font-size: 15px;
        color: #d0d0d0;
        pointer-events: none;
    }

    .popover {
        min-height: 50px;
        border: 2px solid lightgray;
        position: absolute;
        top: 46px;
        left: 0;
        right: 0;
        background-color: var( --background-color-form)!important; /* bg-list */
        border-radius: 3px;
        text-align: center;
    }

    .popover input {
        width: 95%;
        margin-top: 5px;
        height: 40px;
        font-size: 16px;
        border-radius: 3px;
        border: 1px solid lightgray;
        padding-left: 8px;
    }

    .options {
        max-height: 150px;
        overflow-y: scroll;
        margin-top: 5px;
    }

    .options ul {
        list-style-type: none;
        text-align: left;
        padding-left: 0;
    }

    .options ul li {
        border-bottom: 1px solid lightgray;
        padding: 10px;
        cursor: pointer;
        background: #141414;
    }

    .options ul li.selected {
        background: #58bd4c;
        color: white;
        font-weight: 600;
    }
</style>