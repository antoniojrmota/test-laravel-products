<template>
  <MainLayout>
    <div class="home-container text-center mt-5">
      <h1 class="display-4 mb-4 light-text">Bem-vindo ao Gerenciador de Produtos</h1>
      <div class="d-flex justify-content-center gap-3">
        <router-link class="btn btn-primary btn-lg flex-fill" style="min-width:180px;" to="/products">
          Ver Produtos
        </router-link>
        <router-link class="btn btn-success btn-lg flex-fill" style="min-width:180px;" to="/products/new">
          Cadastrar Produto
        </router-link>
      </div>
    </div>
  </MainLayout>
</template>

<script lang="ts">
import MainLayout from '../components/MainLayout.vue';
export default {
  name: 'HomeView',
  components: { MainLayout }
};
</script>

<style scoped>

@import url('https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500&display=swap');

.home-container {
  min-height: 70vh;
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  font-family: 'Roboto', sans-serif;
}

.light-text {
  font-weight: 300;
}
</style>
