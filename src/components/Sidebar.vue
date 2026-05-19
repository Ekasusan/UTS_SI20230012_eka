<template>

  <div class="sidebar">

    <h2>Silventaris</h2>

    <ul>

      <li>
        <router-link to="/">
          🏠 Dashboard
        </router-link>
      </li>

      <li>
        <router-link to="/barang">
          📦 Data Barang
        </router-link>
      </li>

    </ul>

  </div>

</template>

<style scoped>

.sidebar{
  width:260px;
  height:100vh;
  background:#0f172a;
  color:white;
  padding:30px 20px;
  position:fixed;
}

.sidebar h2{
  margin-bottom:40px;
  font-size:32px;
}

.sidebar ul{
  list-style:none;
  padding:0;
}

.sidebar li{
  margin-bottom:15px;
  border-radius:10px;
  transition:0.3s;
}

.sidebar li:hover{
  background:#1e293b;
}

a{
  display:block;
  padding:15px;
  color:white;
  text-decoration:none;
  font-size:17px;
}

.router-link-active{
  background:#2563eb;
  border-radius:10px;
}

</style>