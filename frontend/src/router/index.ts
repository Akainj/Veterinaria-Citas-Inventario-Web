import { createRouter, createWebHistory } from 'vue-router'
import type { RouteRecordRaw } from 'vue-router'
import HomeView from '../views/HomeView.vue'

const routes: RouteRecordRaw[] = [
  {
    path: '/',
    name: 'home',
    component: HomeView,
  },
  {
    path: '/about',
    name: 'about',
    component: () => import('../views/AboutView.vue'),
  },
  // Login
  {
    path: '/login',
    name: 'login',
    component: () => import('../views/login/LoginView.vue'),
  },
  {
    path: '/registro',
    name: 'registro',
    component: () => import('../views/login/RegistroView.vue'),
  },
  {
    path:'/verification',
    name: 'verification',
    component: () => import('../views/login/VerificationView.vue'),
  },
  {
    path:'/reclamacion',
    name: 'reclamacion',
    component: () => import('../views/login/ReclamacionView.vue'),
  },
  {
    path: '/dashboard',
    name: 'dashboard',
    component: () => import('../views/DashboardView.vue'),
    meta: {
      requiresAuth: true
    }, 
    children: [
      // Perfil
      {
      path: '/main',
      name: 'main',
      component: () => import('../views/perfil/MainView.vue'),
      },
      {
      path: '/perfil',
      name: 'perfil',
      component: () => import('../views/perfil/PerfilView.vue'),
      },
      {
        path: '/perfil/mascotas',
        name: 'perfil-mascotas',
        component: () => import('../views/perfil/MascotasView.vue'),
      },
      {
        path: '/perfil/citas',
        name: 'perfil-citas',
        component: () => import('../views/perfil/CitasView.vue'),
      },
      // Catalogos
      {
        path: '/animales',
        name: 'animales',
        component: () => import('../views/catalogos/AnimalesView.vue'),
      },
      {
        path: '/productos',
        name: 'productos',
        component: () => import('../views/catalogos/ProductosView.vue'),
      },
      {
        path: '/servicios',
        name: 'servicios',
        component: () => import('../views/catalogos/ServiciosView.vue'),
      },
      {
        path: '/razas',
        name: 'razas',
        component: () => import('../views/catalogos/RazasView.vue'),
      },
      // Admin
      {
        path: 'admin/reportes',
        name: 'admin-reportes',
        component: () => import('../views/admin/ReportesView.vue'),
      },
      {
        path: '/admin/usuarios',
        name: 'admin-usuarios',
        component: () => import('../views/admin/UsersView.vue'),
      },
      {
        path: 'users/clientes',
        name: 'users-clientes',
        component: () => import('../views/admin/ClientesView.vue'),
      },
      {
        path: 'users/trabajadores',
        name: 'users-trabajadores',
        component: () => import('../views/admin/TrabajadoresView.vue'),
      }
    ]
  },
]

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes,
})

router.beforeEach((to, _from, next) => {
  const isAuthenticated = localStorage.getItem('token');
  const requiresAuth = to.matched.some(record => record.meta.requiresAuth);
  if (requiresAuth && !isAuthenticated) {
    next('/login');
  } else {
    next();
  }
});

export default router
