<script setup>

import Sidebar from './components/Sidebar.vue'

</script>

<template>

  <div class="app">

    <Sidebar />

    <div class="content">

      <router-view />

    </div>

  </div>

</template>

<style>

*{
  margin:0;
  padding:0;
  box-sizing:border-box;
  font-family:Arial;
}

body{
  background:#f1f5f9;
}

.app{
  display:flex;
}

.content{
  margin-left:260px;
  width:100%;
  padding:30px;
}

</style>