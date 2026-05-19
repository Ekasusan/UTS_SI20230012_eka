<script setup>
import { reactive } from 'vue'

import { useInventoryStore } from '../stores/inventoryStore'

const store = useInventoryStore()

const form = reactive({
  name: '',
  category: '',
  stock: 0,
  price: 0,
})

const submitForm = () => {

  store.addProduct(form)

  form.name = ''
  form.category = ''
  form.stock = 0
  form.price = 0
}
</script>

<template>
  <div style="padding: 20px">

    <h1>Products</h1>

    <hr>

    <h2>Tambah Produk</h2>

    <input
      v-model="form.name"
      v-autofocus
      type="text"
      placeholder="Nama Produk"
    >

    <br><br>

    <input
      v-model="form.category"
      type="text"
      placeholder="Kategori"
    >

    <br><br>

    <input
      v-model="form.stock"
      type="number"
      placeholder="Stock"
    >

    <br><br>

    <input
      v-model="form.price"
      type="number"
      placeholder="Harga"
    >

    <br><br>

    <button @click="submitForm">
      Simpan
    </button>

    <hr>

    <h2>Data Produk</h2>

    <table
      border="1"
      cellpadding="10"
      width="100%"
    >
      <thead>
        <tr>
          <th>Nama</th>
          <th>Kategori</th>
          <th>Stock</th>
          <th>Harga</th>
          <th>Aksi</th>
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

          <td>
            <button
              @click="store.deleteProduct(item.id)"
            >
              Hapus
            </button>
          </td>
        </tr>
      </tbody>
    </table>

  </div>
</template>