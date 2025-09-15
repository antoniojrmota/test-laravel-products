<template>
  <MainLayout>
    <div class="container mt-4 d-flex flex-column align-items-center product-detail-container">
      <h1 class="mb-4 text-center">Detalhes do Produto</h1>
      <div v-if="product" class="card w-100" style="max-width: 600px;">
        <div class="d-flex justify-content-center align-items-center" style="background:#f8f9fa;min-height:220px;">
          <img v-if="product.image_url" :src="product.image_url" class="img-fluid rounded shadow" alt="Imagem do produto" style="max-height:200px;max-width:90%;object-fit:contain;" />
        </div>
        <div class="card-body">
          <h5 class="card-title">{{ product.name }}</h5>
          <p class="card-text">{{ product.description }}</p>
          <ul class="list-group list-group-flush mb-3">
            <li class="list-group-item"><strong>Preço:</strong> R$ {{ product.price }}</li>
            <li class="list-group-item"><strong>Quantidade em estoque:</strong> {{ product.stock_quantity }}</li>
            <li class="list-group-item"><strong>ID:</strong> {{ product.id }}</li>
          </ul>
          <div class="d-flex justify-content-center">
            <router-link to="/products" class="btn btn-primary">Voltar</router-link>
          </div>
        </div>
      </div>
      <div v-else class="alert alert-warning mt-4">Produto não encontrado.</div>
    </div>
  </MainLayout>
</template>

<script lang="ts">
import { defineComponent, ref, onMounted } from 'vue';
import { useRoute } from 'vue-router';
import { getProduct } from '../services/productService';
import MainLayout from '../components/MainLayout.vue';

export default defineComponent({
  components: { MainLayout },
  setup() {
    const route = useRoute();
    const product = ref<any|null>(null);
    const token = localStorage.getItem('token') || '';

    onMounted(async () => {
      const id = route.params.id;
      const response = await getProduct(Number(id), token);
      product.value = response.data.data;
    });

    return { product };
  }
});
</script>

<style scoped>
.product-detail-container {
  font-family: 'Roboto', sans-serif;
  min-height: 70vh;
  justify-content: center;
}
</style>
