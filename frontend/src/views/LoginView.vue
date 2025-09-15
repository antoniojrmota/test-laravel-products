<template>
  <div class="container d-flex align-items-center justify-content-center min-vh-100">
    <div class="card shadow w-100" style="max-width: 400px;">
      <div class="card-body p-4">
        <h2 class="card-title text-center mb-4">Login</h2>
        <form @submit.prevent="login">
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
            Entrar
          </button>
        </form>
        <div
          v-if="error"
          class="alert alert-danger mt-3"
          role="alert"
        >
          {{ error }}
        </div>
        <div
          v-if="success"
          class="alert alert-success mt-3"
          role="alert"
        >
          {{ success }}
        </div>
        <div class="mt-3 text-center">
          <a
            href="/forgot-password"
            class="link-primary"
          >
            Esqueceu sua senha?
          </a>
        </div>
      </div>
    </div>
  </div>
</template>

<script lang="ts">
import { defineComponent, ref } from 'vue';
import axios from 'axios';

export default defineComponent({
  setup() {
    const email = ref('');
    const password = ref('');
    const error = ref('');
    const success = ref('');

    const login = async () => {
      error.value = '';
      success.value = '';
      try {
        const response = await axios.post('http://localhost/api/issueToken', {
          email: email.value,
          password: password.value
        });
        const token = response.data.data.token;
        localStorage.setItem('token', token);
        success.value = 'Login realizado com sucesso!';
        window.location.href = '/products';
      } catch (err: any) {
        error.value = err.response?.data?.message || 'Erro ao fazer login';
      }
    };

    return { email, password, error, success, login };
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
