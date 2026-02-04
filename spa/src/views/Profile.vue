<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import '../style.css';

const router = useRouter();
const API_URL = 'http://localhost:8080/usuarios';

const user = ref({
  id: 0,
  nome: '',
  email: '',
  senha: ''
});

onMounted(() => {
  const session = localStorage.getItem('user_session');
  if (session) {
    const sessionUser = JSON.parse(session);
    user.value.id = sessionUser.id;
    user.value.nome = sessionUser.nome;
    user.value.email = sessionUser.email;
  } else {
    router.push('/');
  }
});

const updateProfile = async () => {
  if (!user.value.nome) return alert("Nome é obrigatório!");

  try {
    const payload: any = { nome: user.value.nome, email: user.value.email, role: 'user' };
    
    const session = localStorage.getItem('user_session');
    if(session) {
        payload.role = JSON.parse(session).role;
    }

    if (user.value.senha) {
      payload.senha = user.value.senha;
    }

    const res = await fetch(`${API_URL}?id=${user.value.id}`, {
      method: 'PUT',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload)
    });

    if (res.ok) {
      alert("Perfil atualizado com sucesso!");
      
      const currentSession = localStorage.getItem('user_session');
      if (currentSession) {
        const sessionData = JSON.parse(currentSession);
        sessionData.nome = user.value.nome;
        localStorage.setItem('user_session', JSON.stringify(sessionData));
      }
    } else {
      alert("Erro ao atualizar perfil.");
    }
  } catch (e) {
    console.error(e);
    alert("Erro de conexão.");
  }
};
</script>

<template>
  <div class="container" style="max-width: 500px;">
    <header>
      <div class="header-top">
        <h1>👤 Meu Perfil</h1>
        <button @click="router.back()" class="btn-back">Voltar</button>
      </div>
    </header>

    <section class="input-area profile-card">
      <div class="form-group">
        <label>Nome:</label>
        <input v-model="user.nome" placeholder="Seu nome">
      </div>
      
      <div class="form-group">
        <label>E-mail (Login):</label>
        <input v-model="user.email" disabled title="Não é possível alterar o e-mail" style="background-color: #eee; cursor: not-allowed;">
      </div>

      <div class="form-group">
        <label>Nova Senha:</label>
        <input v-model="user.senha" type="password" placeholder="Deixe em branco para manter a atual">
      </div>

      <button class="btn-save" @click="updateProfile">💾 Salvar Alterações</button>
    </section>
  </div>
</template>

<style scoped>
.header-top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
.profile-card { display: flex; flex-direction: column; gap: 15px; background: #fff; padding: 25px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
.form-group { display: flex; flex-direction: column; text-align: left; }
.form-group label { font-weight: bold; margin-bottom: 5px; color: var(--cafe-mocha, #5d4037); }
.btn-back { background-color: #8d6e63; color: white; border: none; padding: 8px 15px; border-radius: 5px; cursor: pointer; }
.btn-save { background-color: var(--cafe-accent, #d84315); color: white; border: none; padding: 12px; border-radius: 5px; cursor: pointer; font-weight: bold; margin-top: 10px; font-size: 1rem; }
.btn-save:hover { opacity: 0.9; }
</style>