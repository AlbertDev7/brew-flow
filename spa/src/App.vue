<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import './style.css'

interface Tarefa {
  id: number;
  titulo: string;
}

const router = useRouter()
const tarefas = ref<Tarefa[]>([])
const novoTitulo = ref('')
const usuarioNome = ref('')
const API_URL = 'http://localhost:8080/tarefas'

// 1. Carregar dados ao iniciar
onMounted(() => {
  listarTarefas()
  
  // Recupera o nome do barista logado para a saudação
  const session = localStorage.getItem('user_session')
  if (session) {
    const user = JSON.parse(session)
    usuarioNome.value = user.nome
  } else {
    // Se por algum motivo cair aqui sem sessão, volta para o login
    router.push('/')
  }
})

// 2. Função de Logout
const logout = () => {
  localStorage.removeItem('user_session')
  router.push('/')
}

// 3. Lógica da API
const listarTarefas = async () => {
  try {
    const response = await fetch(API_URL)
    const data = await response.json()
    // Garante que tarefas seja um array mesmo que o banco retorne vazio
    tarefas.value = Array.isArray(data) ? data : []
  } catch (error) { 
    console.error("Erro ao listar tarefas:", error) 
  }
}

const adicionarTarefa = async () => {
  if (!novoTitulo.value.trim()) return
  try {
    await fetch(API_URL, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ titulo: novoTitulo.value })
    })
    novoTitulo.value = ''
    await listarTarefas()
  } catch (error) {
    console.error("Erro ao adicionar:", error)
  }
}

const excluirTarefa = async (id: number) => {
  if (!confirm("Deseja remover esta tarefa?")) return
  try {
    await fetch(`${API_URL}?id=${id}`, { method: 'DELETE' })
    await listarTarefas()
  } catch (error) {
    console.error("Erro ao excluir:", error)
  }
}

const userRole = ref('');

onMounted(() => {
  listarTarefas();
  const session = localStorage.getItem('user_session');
  if (session) {
    const user = JSON.parse(session);
    usuarioNome.value = user.nome;
    userRole.value = user.role; // Captura o cargo
  }
});
</script>

<template>
  <main class="container">
    <header>
      <div class="header-top">
        <h1>☕ Coffee Tasks</h1>
        <div class="nav-links">
          <button v-if="userRole === 'admin'" 
                  @click="router.push('/admin')" 
                  class="btn-admin-view">
            ⚙️ Painel Admin
          </button>
          <button @click="router.push('/profile')" class="btn-profile">👤 Perfil</button>
          <button @click="logout" class="btn-exit-small">Sair</button>
        </div>
      </div>
    </header>

    <section class="input-area">
      <input 
        v-model="novoTitulo" 
        @keyup.enter="adicionarTarefa"
        placeholder="Adicione um grão de tarefa..."
      >
      <button class="btn-add" @click="adicionarTarefa">Moer</button>
    </section>

    <ul class="task-list">
      <li v-for="t in tarefas" :key="t.id" class="task-item">
        <span>{{ t.titulo }}</span>
        <button @click="excluirTarefa(t.id)" class="btn-delete">🗑️</button>
      </li>
      <li v-if="tarefas.length === 0" class="empty">Xícara vazia. Nenhuma tarefa para este café.</li>
    </ul>
  </main>
</template>

<style scoped>

.btn-admin-view {
  background-color: var(--cafe-accent);
  color: white;
  border: none;
  padding: 5px 12px;
  border-radius: 5px;
  cursor: pointer;
  font-size: 0.8rem;
  margin-right: 10px;
}

.header-top {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 5px;
}

.welcome-text {
  color: var(--cafe-mocha);
  font-size: 0.95rem;
  margin-bottom: 20px;
  text-align: left;
  border-bottom: 1px solid var(--cafe-leite);
  padding-bottom: 10px;
}

.btn-profile {
  background-color: #8d6e63;
  color: white;
  border: none;
  padding: 5px 12px;
  border-radius: 5px;
  cursor: pointer;
  font-size: 0.8rem;
  margin-right: 10px;
}

.btn-exit-small {
  background-color: var(--cafe-mocha);
  color: white;
  border: none;
  padding: 5px 12px;
  border-radius: 5px;
  cursor: pointer;
  font-size: 0.8rem;
  transition: opacity 0.2s;
}

.btn-exit-small:hover {
  opacity: 0.8;
}

/* Ajuste para que o texto longo não quebre o layout */
.task-item span {
  flex: 1;
  margin-right: 10px;
  word-break: break-word;
}
</style>