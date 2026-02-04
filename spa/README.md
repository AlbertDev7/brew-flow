# Brew Flow - Coffee Tasks (SPA)

Interface de usuário para o sistema de gerenciamento de tarefas de cafeteria "Brew Flow". Desenvolvida como uma Single Page Application (SPA) utilizando Vue 3 e TypeScript.

## ☕ Sobre o Projeto

O **Coffee Tasks** permite que a equipe da cafeteria gerencie suas atividades diárias de forma colaborativa. O sistema possui controle de acesso baseado em cargos (Barista e Gerente).

### Funcionalidades

*   **Autenticação**: Login seguro para acesso ao sistema.
*   **Tarefas**: Listagem, adição e remoção de tarefas.
*   **Painel do Gerente (Admin)**:
    *   Gerenciamento de equipe (CRUD de usuários).
    *   Visualização de todos os baristas e seus cargos.
*   **Perfil**: Atualização de dados do usuário logado (nome, senha).
*   **Segurança**: Rotas protegidas que exigem autenticação e permissões específicas (Admin).

## 🛠️ Tecnologias

*   [Vue.js 3](https://vuejs.org/) (Composition API, `<script setup>`)
*   TypeScript
*   Vue Router
*   CSS Nativo (Variáveis CSS para tema café)

## 🚀 Como Executar

### Pré-requisitos

*   Node.js instalado.
*   API Backend rodando em `http://localhost:8080` (necessário para login e dados).

### Passos

1.  Instale as dependências:
    ```bash
    npm install
    ```

2.  Inicie o servidor de desenvolvimento:
    ```bash
    npm run dev
    ```

3.  Acesse a aplicação no navegador (geralmente em `http://localhost:5173`).

## 📂 Estrutura

*   `src/views`: Telas principais (Login, Admin, Profile).
*   `src/router`: Configuração de rotas e guardas de navegação (auth guards).
*   `src/App.vue`: Layout principal e lógica de tarefas.

---
*Desenvolvido para otimizar o fluxo do seu café.*