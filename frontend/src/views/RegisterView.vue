<template>
  <MainLayout>
    <div class="container d-flex align-items-center justify-content-center min-vh-100">
      <div class="card shadow w-100" style="max-width: 400px;">
        <div class="card-body p-4">
          <h2 class="card-title text-center mb-4">Registrar Usuário</h2>
          <form @submit.prevent="register">
            <div class="mb-3">
              <label for="name" class="form-label">Nome</label>
              <input
                v-model="name"
                type="text"
                id="name"
                class="form-control"
                required
              />
            </div>
            <div class="mb-3">
              <label for="email" class="form-label">Email</label>
              <input
                v-model="email"
                type="email"
                id="email"
                class="form-control"
                required
              />
            </div>
            <div class="mb-3">
              <label for="password" class="form-label">Senha</label>
              <input
                v-model="password"
                type="password"
                id="password"
                class="form-control"
                required
              />
            </div>
            <button type="submit" class="btn btn-primary w-100">
              Registrar
            </button>
          </form>
          <div v-if="error" class="alert alert-danger mt-3" role="alert">
            {{ error }}
          </div>
          <div v-if="success" class="alert alert-success mt-3" role="alert">
            {{ success }}
          </div>
          <div v-if="!isAuthenticated" class="mt-3 text-center">
            <router-link to="/login" class="link-primary">Já tem uma conta? Entrar</router-link>
          </div>
        </div>
      </div>
    </div>
  </MainLayout>
</template>

<script lang="ts">
import { defineComponent, ref, computed } from 'vue';
import MainLayout from '../components/MainLayout.vue';
import axios from 'axios';

export default defineComponent({
  components: { MainLayout },
  setup() {
    const name = ref('');
    const email = ref('');
    const password = ref('');
    const error = ref('');
    const success = ref('');
  const isAuthenticated = computed(() => !!localStorage.getItem('token'));

    const register = async () => {
      error.value = '';
      success.value = '';
      try {
        await axios.post('http://localhost/api/register', {
          name: name.value,
          email: email.value,
          password: password.value
        });
        success.value = 'Usuário registrado com sucesso!';
        setTimeout(() => {
          window.location.href = '/login';
        }, 1500);
      } catch (err: any) {
        error.value = err.response?.data?.message || 'Erro ao registrar usuário';
      }
    };

  return { name, email, password, error, success, register, isAuthenticated };
  }
});
</script>

<style scoped>
.container {
  max-width: 100%;
}

.card {
  width: 100%;
}
</style>
