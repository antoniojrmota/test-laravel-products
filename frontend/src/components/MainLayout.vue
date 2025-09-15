<template>
  <div class="layout">
    <header>
      <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
          <router-link class="navbar-brand" to="/">Minha Loja</router-link>
          <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarNav"
            aria-controls="navbarNav"
            aria-expanded="false"
            aria-label="Toggle navigation"
          >
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
              <li class="nav-item">
                <router-link class="nav-link" to="/">Home</router-link>
              </li>
              <li class="nav-item">
                <router-link class="nav-link" to="/products">Produtos</router-link>
              </li>
              <li class="nav-item">
                <router-link class="nav-link" to="/products/new">Cadastrar Produto</router-link>
              </li>
              <li class="nav-item">
                <router-link class="nav-link" to="/register">Registrar</router-link>
              </li>
              <li class="nav-item" v-if="!isAuthenticated">
                <router-link class="nav-link" to="/login">Login</router-link>
              </li>
              <li class="nav-item" v-else>
                <LogoutButton />
              </li>
            </ul>
          </div>
        </div>
      </nav>
    </header>
    <main class="container mt-4">
      <slot />
    </main>
  </div>
</template>

<script lang="ts">
import { defineComponent, computed } from 'vue';
import LogoutButton from './LogoutButton.vue';

export default defineComponent({
  components: { LogoutButton },
  setup() {
    const isAuthenticated = computed(() => !!localStorage.getItem('token'));
    return { isAuthenticated };
  }
});
</script>

<style scoped>
.layout {
  font-family: Arial, sans-serif;
}
</style>
