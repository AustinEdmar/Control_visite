<template>
    <div>
     
      <Dropdown />
     
    </div>
  </template>
  
  <script>
  import Dropdown from './Dropdown';
  
  export default {
    name: 'TheNavbar',
    components: {
      Dropdown
    },
    data () {
      return {
        
      }
    }
  }
  </script>
  
  <style>
 
  
   .menu-item {
 
    
    padding: 10px 20px;
    position: relative;
    text-align: center;
    border-bottom: 3px solid transparent;
    display: flex;
    transition: 0.4s;
  }

  .menu-item a{
    
    color: var(--text-primary-color);
  }

   .menu-item a, .menu-item a:hover{
    
    text-decoration: none;
  }
  .serv{
    text-decoration: none;
  }
  </style>