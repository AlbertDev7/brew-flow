import { createRouter, createWebHistory } from 'vue-router'
import Login from '../views/Login.vue'
import Tasks from '../App.vue'
import Admin from '../views/Admin.vue'
import Profile from '../views/Profile.vue'

const routes = [
  { 
    path: '/', 
    name: 'Login',
    component: Login 
  },
  { 
    path: '/tasks', 
    name: 'Tasks',
    component: Tasks, 
    meta: { requiresAuth: true } // Bloqueia acesso anônimo
  },
  { 
    path: '/admin', 
    name: 'Admin',
    component: Admin, 
    meta: { requiresAuth: true, requiresAdmin: true } // Bloqueia anônimos e usuários comuns
  },
  {
    path: '/profile',
    name: 'Profile',
    component: Profile,
    meta: { requiresAuth: true }
  }
]

const router = createRouter({
  history: createWebHistory(),
  routes
})

// O GUARDA DE ROTA (O "Segurança" do Café)
router.beforeEach((to, from, next) => {
  const session = localStorage.getItem('user_session');
  const user = session ? JSON.parse(session) : null;

  // 1. Verificar se a rota exige login
  if (to.meta.requiresAuth && !user) {
    return next('/'); // Redireciona para o login se não houver sessão
  }

  // 2. Verificar se a rota exige ser Administrador
  if (to.meta.requiresAdmin && user?.role !== 'admin') {
    alert("☕ Acesso restrito! Apenas gerentes podem entrar aqui.");
    return next('/tasks'); // Redireciona o barista comum para a lista de tarefas
  }

  next(); // Se passar em tudo, libera a entrada
})

export default router