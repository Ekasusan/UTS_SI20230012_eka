<script setup>
import { useInventoryStore } from '../stores/inventoryStore'

const store = useInventoryStore()
</script>

<template>

  <div class="dashboard">

    <h1 class="title">
      Dashboard
    </h1>

    <!-- CARD -->

    <div class="card-container">

      <div class="card blue">

        <h2>Total Produk</h2>

        <h1>
          {{ store.totalProducts }}
        </h1>

      </div>

      <div class="card green">

        <h2>Total Stock</h2>

        <h1>
          {{ store.totalStock }}
        </h1>

      </div>

      <div class="card red">

        <h2>Stock Menipis</h2>

        <h1>
          {{ store.lowStock.length }}
        </h1>

      </div>

    </div>

    <!-- DATA BARANG -->

    <div class="table-box">

      <h2 class="sub-title">
        Daftar Barang
      </h2>

      <table>

        <thead>

          <tr>

            <th>Nama</th>
            <th>Kategori</th>
            <th>Stock</th>
            <th>Harga</th>

          </tr>

        </thead>

        <tbody>

          <tr
            v-for="item in store.products"
            :key="item.id"
          >

            <td>{{ item.name }}</td>

            <td>{{ item.category }}</td>

            <td>{{ item.stock }}</td>

            <td>Rp {{ item.price }}</td>

          </tr>

        </tbody>

      </table>

    </div>

  </div>

</template>

<style scoped>

.dashboard {
  padding: 30px;
  background: #f4f6f9;
  min-height: 100vh;
}

.title {
  margin-bottom: 30px;
  color: #333;
}

.card-container {
  display: flex;
  gap: 20px;
  flex-wrap: wrap;
  margin-bottom: 30px;
}

.card {
  flex: 1;
  min-width: 250px;
  padding: 25px;
  border-radius: 12px;
  color: white;
  box-shadow: 0px 2px 10px rgba(0,0,0,0.1);
}

.card h2 {
  margin-bottom: 10px;
  font-size: 18px;
}

.card h1 {
  font-size: 40px;
}

.blue {
  background: #2563eb;
}

.green {
  background: #16a34a;
}

.red {
  background: #dc2626;
}

.table-box {
  background: white;
  padding: 20px;
  border-radius: 12px;
  box-shadow: 0px 2px 10px rgba(0,0,0,0.1);
}

.sub-title {
  margin-bottom: 20px;
  color: #333;
}

table {
  width: 100%;
  border-collapse: collapse;
}

thead {
  background: #2563eb;
  color: white;
}

th,
td {
  padding: 15px;
  text-align: center;
  border-bottom: 1px solid #ddd;
}

tbody tr:hover {
  background: #f1f5f9;
}

</style>