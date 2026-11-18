import { createRouter, createWebHistory } from 'vue-router'
import ListaView from "@/views/ListaView.vue";
import HomeView from "@/views/HomeView.vue";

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
      component: ListaView
    }
  ],
})

export default router
