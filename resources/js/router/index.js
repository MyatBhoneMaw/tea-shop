import { createRouter, createWebHistory } from 'vue-router';

import Home from '@/pages/home.vue';
import Login from '@/pages/login.vue';
import PageNotFound from '@/pages/404.vue';
import Table from '../pages/table.vue'

const routes = [
  {
    path: '/',
    name: 'Home',
    component: Home,
  },
  {
    path: '/login',
    name : 'login',
    component : Login
  },
  {
    path: '/table',
    name : 'Table',
    component : Table
  },
  { 
    path: '/:pathMatch(.*)*',
    name: 'NotFound',
    component: PageNotFound
  },
];

const router = createRouter({
  history: createWebHistory(),
  routes,
});

router.beforeEach((to, from, next) => {
  const user = localStorage.getItem('user');

  if (to.path == '/login') {
    return next();
  }

  if (!user) {
    return next('/login');
  }

  next();
});

export default router;
