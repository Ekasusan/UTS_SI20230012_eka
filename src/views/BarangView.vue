<script setup>
import { reactive, computed, ref } from 'vue'
import { useInventoryStore } from '../stores/inventoryStore'

const store = useInventoryStore()

const categoryFilter = ref('Semua')

const editId = ref(null)

const form = reactive({
  name: '',
  category: '',
  stock: 0,
  price: 0,
})

const submitForm = () => {

  // EDIT
  if (editId.value !== null) {

    const index = store.products.findIndex(
      item => item.id === editId.value
    )

    if (index !== -1) {

      store.products[index] = {

        id: editId.value,

        name: form.name,
        category: form.category,
        stock: Number(form.stock),
        price: Number(form.price),

      }

    }

    editId.value = null
  }

  // TAMBAH
  else {

    store.addProduct({

      name: form.name,
      category: form.category,
      stock: Number(form.stock),
      price: Number(form.price),

    })

  }

  // RESET FORM
  form.name = ''
  form.category = ''
  form.stock = 0
  form.price = 0
}

const editProduct = (item) => {

  form.name = item.name
  form.category = item.category
  form.stock = item.stock
  form.price = item.price

  editId.value = item.id
}

const filteredProducts = computed(() => {

  if (categoryFilter.value === 'Semua') {
    return store.products
  }

  return store.products.filter(
    (item) => item.category === categoryFilter.value
  )
})
</script>

<template>

  <div class="container">

    <h1 class="title">
      Data Barang
    </h1>

    <!-- FORM -->

    <div class="card">

      <h2>
        {{ editId ? 'Edit Barang' : 'Tambah Barang' }}
      </h2>

      <input
        v-model="form.name"
        v-autofocus
        type="text"
        placeholder="Nama Barang"
      >

      <input
        v-model="form.category"
        type="text"
        placeholder="Kategori"
      >

      <input
        v-model="form.stock"
        type="number"
        placeholder="Stock"
      >

      <input
        v-model="form.price"
        type="number"
        placeholder="Harga"
      >

      <button @click="submitForm">

        {{ editId ? 'Update Barang' : 'Simpan Barang' }}

      </button>

    </div>

    <!-- FILTER -->

    <div class="filter-box">

      <label>Filter :</label>

      <select v-model="categoryFilter">

        <option>Semua</option>
        <option>Makanan</option>
        <option>Minuman</option>
        <option>ATK</option>
        <option>Furniture</option>

      </select>

    </div>

    <!-- TABLE -->

    <table>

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
          v-for="item in filteredProducts"
          :key="item.id"
        >

          <td>{{ item.name }}</td>

          <td>{{ item.category }}</td>

          <td>{{ item.stock }}</td>

          <td>Rp {{ item.price }}</td>

          <td>

            <button
              class="edit"
              @click="editProduct(item)"
            >
              Edit
            </button>

            <button
              class="hapus"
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

<style scoped>

.container {
  padding: 30px;
  background: #f4f6f9;
  min-height: 100vh;
}

.title {
  margin-bottom: 20px;
  color: #333;
}

.card {
  background: white;
  padding: 20px;
  border-radius: 10px;
  margin-bottom: 20px;
  box-shadow: 0px 2px 10px rgba(0,0,0,0.1);
}

.card input {
  width: 100%;
  padding: 12px;
  margin-top: 10px;
  border: 1px solid #ccc;
  border-radius: 6px;
}

.card button {
  margin-top: 15px;
  padding: 12px 20px;
  background: #2563eb;
  color: white;
  border: none;
  border-radius: 6px;
  cursor: pointer;
}

.card button:hover {
  background: #1d4ed8;
}

.filter-box {
  margin-bottom: 15px;
}

.filter-box select {
  padding: 10px;
  border-radius: 6px;
}

table {
  width: 100%;
  border-collapse: collapse;
  background: white;
  border-radius: 10px;
  overflow: hidden;
  box-shadow: 0px 2px 10px rgba(0,0,0,0.1);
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

.edit {
  background: #16a34a;
  color: white;
  padding: 8px 15px;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  margin-right: 5px;
}

.edit:hover {
  background: #15803d;
}

.hapus {
  background: #dc2626;
  color: white;
  padding: 8px 15px;
  border: none;
  border-radius: 6px;
  cursor: pointer;
}

.hapus:hover {
  background: #b91c1c;
}

</style>