<script setup lang="ts">
import { ref } from 'vue';
import { useRouter } from 'vue-router';

const email = ref('');
const senha = ref('');
const erro = ref('');
const router = useRouter();

const handleLogin = async () => {
  erro.value = '';
  try {
    const response = await fetch('http://localhost:8080/login', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ email: email.value, senha: senha.value })
    });

    const data = await response.json();

    if (response.ok) {
      // 💾 SALVA OS DADOS NO NAVEGADOR
      localStorage.setItem('user_session', JSON.stringify(data.usuario));

      if (data.usuario.role === 'admin') {
        router.push('/admin');
      } else {
        router.push('/tasks');
      }
    } else {
      erro.value = data.erro;
    }
  } catch (e) {
    erro.value = "Erro ao conectar com a cafeteira!";
  }
};
</script>

<template>
  <div class="login-card">
    <h1>☕ Login</h1>
    <p v-if="erro" style="color: red; text-align: center;">{{ erro }}</p>
    
    <div class="form-group">
      <label>E-mail</label>
      <input v-model="email" type="email" placeholder="seu@cafe.com">
    </div>
    <div class="form-group">
      <label>Senha</label>
      <input v-model="senha" type="password" placeholder="******" @keyup.enter="handleLogin">
    </div>
    <button class="btn-add" style="width: 100%" @click="handleLogin">Entrar</button>
  </div>
</template>