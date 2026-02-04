<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';

// Interface para garantir a tipagem correta dos dados
interface Usuario {
  id?: number;
  nome: string;
  email: string;
  senha?: string;
  role: string;
}

const router = useRouter();
const API_URL = 'http://localhost:8080/usuarios';
const users = ref<Usuario[]>([]);
const adminNome = ref('');

// Estado inicial do formulário
const emptyUser: Usuario = { nome: '', email: '', senha: '', role: 'user' };
const newUser = ref<Usuario>({ ...emptyUser });
const editMode = ref(false);

// 1. Carregar dados ao iniciar
onMounted(() => {
  fetchUsers();
  
  // Recupera dados do administrador logado para a saudação
  const session = localStorage.getItem('user_session');
  if (session) {
    const user = JSON.parse(session);
    adminNome.value = user.nome;
  }
});

// 2. Função de Logout
const logout = () => {
  localStorage.removeItem('user_session'); // Limpa o "crachá"
  router.push('/'); // Volta para o login
};

// 3. Buscar usuários da API
const fetchUsers = async () => {
  try {
    const res = await fetch(API_URL);
    users.value = await res.json();
  } catch (e) {
    console.error("Erro ao listar baristas", e);
  }
};

// 4. Salvar (Criar ou Atualizar)
const saveUser = async () => {
  if (!newUser.value.nome || !newUser.value.email) return alert("Preencha os campos!");
  if (!editMode.value && !newUser.value.senha) return alert("Defina uma senha!");

  try {
    const method = editMode.value ? 'PUT' : 'POST';
    const url = editMode.value ? `${API_URL}?id=${newUser.value.id}` : API_URL;

    const res = await fetch(url, {
      method: method,
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(newUser.value)
    });

    if (res.ok) {
      cancelEdit();
      fetchUsers();
    }
  } catch (e) {
    alert("Erro ao salvar usuário");
  }
};

// 5. Preparar Edição
const editUser = (user: Usuario) => {
  editMode.value = true;
  // Carrega os dados, limpando o campo de senha por segurança
  newUser.value = { ...user, senha: '' }; 
};

const cancelEdit = () => {
  editMode.value = false;
  newUser.value = { ...emptyUser };
};

// 6. Remover Usuário
const deleteUser = async (id: number) => {
  if (!confirm("Deseja demitir este barista?")) return;
  
  try {
    await fetch(`${API_URL}?id=${id}`, { method: 'DELETE' });
    fetchUsers();
  } catch (e) {
    console.error("Erro ao deletar");
  }
};
</script>

<template>
  <div class="container" style="max-width: 800px">
    <header>
      <div class="header-top">
        <h1>🛠️ Painel do Gerente</h1>
        <div class="nav-links">
          <router-link to="/tasks" class="nav-item">📋 Minhas Tarefas</router-link>
          <router-link to="/profile" class="nav-item">👤 Meu Perfil</router-link>
          <button class="btn-exit" @click="logout">Sair</button>
        </div>
      </div>
      <p class="welcome-text">
        Bem-vindo, <strong>{{ adminNome }}</strong>! Gerencie sua equipe abaixo.
      </p>
    </header>

    <section class="input-area admin-form">
      <div class="fields-grid">
        <input v-model="newUser.nome" placeholder="Nome completo">
        <input v-model="newUser.email" type="email" placeholder="E-mail (Login)">
        <input 
          v-model="newUser.senha" 
          type="password" 
          :placeholder="editMode ? 'Nova senha (opcional)' : 'Senha de acesso'"
        >
        
        <select v-model="newUser.role" class="cafe-select">
          <option value="user">Barista (Usuário Comum)</option>
          <option value="admin">Gerente (Administrador)</option>
        </select>
      </div>
      
      <div class="actions">
        <button class="btn-add" @click="saveUser">
          {{ editMode ? '☕ Atualizar Barista' : '➕ Contratar Barista' }}
        </button>
        <button v-if="editMode" @click="cancelEdit" class="btn-cancel">Cancelar</button>
      </div>
    </section>

    <table class="admin-table">
      <thead>
        <tr>
          <th>Nome</th>
          <th>E-mail</th>
          <th>Cargo</th>
          <th>Ações</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="user in users" :key="user.id">
          <td>{{ user.nome }}</td>
          <td>{{ user.email }}</td>
          <td><span class="badge">{{ user.role }}</span></td>
          <td>
            <button @click="editUser(user)" class="btn-icon" title="Editar">✏️</button>
            <button @click="deleteUser(user.id!)" class="btn-icon" title="Excluir">🗑️</button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<style scoped>
.header-top {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 5px;
}

.nav-links {
  display: flex;
  align-items: center;
  gap: 20px;
}
.nav-item {
  color: var(--cafe-espresso);
  text-decoration: none;
  font-weight: bold;
  border-bottom: 2px solid transparent;
}
.nav-item:hover {
  border-bottom: 2px solid var(--cafe-espresso);
}

.welcome-text {
  color: #5d4037; /* cafe-mocha */
  font-size: 1rem;
  border-bottom: 1px solid #d7ccc8; /* cafe-leite */
  padding-bottom: 15px;
  margin-bottom: 25px;
  text-align: left;
}

.fields-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 12px;
  width: 100%;
}

.admin-form {
  flex-direction: column;
  align-items: flex-start;
  background: #fdfdfb;
  padding: 20px;
  border-radius: 12px;
  border: 1px dashed #8d6e63;
}

.actions {
  margin-top: 20px;
  display: flex;
  gap: 12px;
}

.btn-cancel {
  background: #e0e0e0;
  color: #444;
  padding: 10px 20px;
  border-radius: 6px;
  border: none;
  cursor: pointer;
}

.badge {
  background: #d7ccc8;
  padding: 4px 10px;
  border-radius: 20px;
  font-size: 0.75rem;
  font-weight: bold;
  text-transform: uppercase;
  color: #3e2723;
}

.btn-icon {
  background: none;
  border: none;
  cursor: pointer;
  font-size: 1.2rem;
  margin-right: 8px;
  transition: transform 0.1s;
}

.btn-icon:hover {
  transform: scale(1.2);
}

.btn-exit {
  background-color: #3e2723; /* cafe-espresso */
  color: #f5f5f4;
  padding: 8px 18px;
  border-radius: 8px;
  border: none;
  font-weight: bold;
  cursor: pointer;
  transition: background 0.2s;
}

.btn-exit:hover {
  background-color: #5d4037;
}
</style>