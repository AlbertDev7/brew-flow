import { createApp } from 'vue'
import AppWrapper from './AppWrapper.vue' // Importa o novo Wrapper
import router from './router'
import './style.css'

const app = createApp(AppWrapper) // Monta o Wrapper
app.use(router) // Ativa o roteador
app.mount('#app')