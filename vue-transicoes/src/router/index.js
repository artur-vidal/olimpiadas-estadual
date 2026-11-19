import { createRouter, createWebHistory } from 'vue-router'
import HomeView from "@/views/HomeView.vue";
import ListaSimplesView from "@/views/ListaSimplesView.vue";
import ListaFiltroView from "@/views/ListaFiltroView.vue";

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: '/',
      name: 'home',
      component: HomeView
    },
    {
      path: '/lista',
      name: 'lista',
      component: ListaSimplesView
    },
    {
      path: '/lista-filtros',
      name: 'listaFiltros',
      component: ListaFiltroView
    }
  ],
})

export default router
