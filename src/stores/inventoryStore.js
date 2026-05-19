import { defineStore } from 'pinia'
import { ref, computed, watch } from 'vue'

export const useInventoryStore = defineStore('inventory', () => {

  const products = ref([
    {
      id: 1,
      name: 'Indomie',
      category: 'Makanan',
      stock: 10,
      price: 3500,
    },
    {
      id: 2,
      name: 'Aqua',
      category: 'Minuman',
      stock: 3,
      price: 5000,
    },
  ])

  const history = ref([])

  const totalProducts = computed(() => products.value.length)

  const totalStock = computed(() =>
    products.value.reduce((total, item) => total + item.stock, 0)
  )

  const lowStock = computed(() =>
    products.value.filter((item) => item.stock <= 5)
  )

  const addProduct = (product) => {

    products.value.push({
      id: Date.now(),
      ...product,
    })

    history.value.push({
      name: product.name,
      type: 'Barang Masuk',
      date: new Date().toLocaleString(),
    })
  }

  const deleteProduct = (id) => {

    products.value = products.value.filter(
      (item) => item.id !== id
    )
  }

  const updateProduct = (updatedProduct) => {

    const index = products.value.findIndex(
      item => item.id === updatedProduct.id
    )

    if (index !== -1) {

      products.value[index] = updatedProduct

    }

  }

  watch(
    products,
    (newProducts) => {

      newProducts.forEach((item) => {

        if (item.stock <= 5) {
          alert(`${item.name} stok menipis`)
        }

      })
    },
    { deep: true }
  )

  return {
    products,
    history,
    totalProducts,
    totalStock,
    lowStock,
    addProduct,
    deleteProduct,
    updateProduct,
  }
})