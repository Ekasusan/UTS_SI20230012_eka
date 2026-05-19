import { createRouter, createWebHistory } from 'vue-router'

import DashboardView from '../views/DashboardView.vue'
import BarangView from '../views/BarangView.vue'

const routes = [
  {
    path: '/',
    component: DashboardView
  },

  {
    path: '/barang',
    component: BarangView
  }
]

const router = createRouter({
  history: createWebHistory(),
  routes
})

export default router