<template>
  <MainLayout>
    <div class="container mt-4 d-flex flex-column align-items-center product-list-container">
      <h1 class="mb-4 text-center">Produtos</h1>
      <div class="row mb-3 w-100 justify-content-center" style="max-width: 800px;">
        <div class="col-md-4">
          <input v-model="filterName" type="text" class="form-control" placeholder="Filtrar por nome..." />
        </div>
        <div class="col-md-4">
          <input v-model="filterMinPrice" type="text" class="form-control" placeholder="Preço mínimo" />
        </div>
        <div class="col-md-4">
          <input v-model="filterMaxPrice" type="text" class="form-control" placeholder="Preço máximo" />
        </div>
      </div>
      <ul class="list-group mb-4 w-100" style="max-width: 800px;">
        <li v-for="product in products" :key="product.id" class="list-group-item d-flex justify-content-between align-items-center">
          <span>
            <strong>{{ product.name }}</strong> <span class="text-muted">- R$ {{ product.price }}</span>
          </span>
          <div class="d-flex gap-2">
              <router-link :to="`/products/${product.id}`" class="btn btn-outline-primary btn-sm">Detalhes</router-link>
              <router-link :to="`/products/${product.id}/edit`" class="btn btn-outline-warning btn-sm">Editar</router-link>
              <button class="btn btn-outline-danger btn-sm" @click="handleDelete(product.id)">Excluir</button>
          </div>
        </li>
      </ul>
      <nav v-if="totalPages > 1" style="max-width: 800px;">
        <ul class="pagination justify-content-center">
          <li class="page-item" :class="{ disabled: currentPage === 1 }">
            <button class="page-link" @click="goToPage(currentPage - 1)">Anterior</button>
          </li>
          <li v-for="page in totalPages" :key="page" class="page-item" :class="{ active: page === currentPage }">
            <button class="page-link" @click="goToPage(page)">{{ page }}</button>
          </li>
          <li class="page-item" :class="{ disabled: currentPage === totalPages }">
            <button class="page-link" @click="goToPage(currentPage + 1)">Próxima</button>
          </li>
        </ul>
      </nav>
    </div>
  </MainLayout>
</template>

<script lang="ts">
import { defineComponent, onMounted, ref } from 'vue';
import { getProducts, deleteProduct } from '../services/productService';
import MainLayout from '../components/MainLayout.vue';

export default defineComponent({
  components: { MainLayout },
  setup() {
  const products = ref<any[]>([]);
  const token = ref(localStorage.getItem('token') || '');
    const filterName = ref('');
    const filterMinPrice = ref('');
    const filterMaxPrice = ref('');
    const currentPage = ref(1);
    const pageSize = ref(10);
    const totalPages = ref(1);
    const totalProducts = ref(0);

    const fetchProducts = async () => {
      try {
        const response = await getProducts(token.value, currentPage.value, pageSize.value);
        const data = response.data.data;
        if (!data || !Array.isArray(data.data)) {
          products.value = [];
          totalPages.value = 1;
          totalProducts.value = 0;
          return;
        }
        products.value = data.data.map((product: any) => ({
          ...product,
          price: Number(product.price),
          stock_quantity: Number(product.stock_quantity)
        }));
        totalPages.value = data.last_page;
        totalProducts.value = data.total;
      } catch (error) {
        products.value = [];
        totalPages.value = 1;
        totalProducts.value = 0;
        // Opcional: exibir mensagem de erro para o usuário
        console.error('Erro ao carregar produtos:', error);
      }
    };

    onMounted(fetchProducts);

    const goToPage = (page: number) => {
      if (page >= 1 && page <= totalPages.value) {
        currentPage.value = page;
        fetchProducts();
      }
    };


  // Filtros podem ser aplicados no backend futuramente, se necessário

    const handleDelete = async (id: number) => {
      if (confirm('Tem certeza que deseja excluir este produto?')) {
        try {
          await deleteProduct(id, token.value);
          await fetchProducts();
        } catch (error) {
          alert('Erro ao excluir produto.');
          console.log('Erro detalhado ao excluir produto:', error);
        }
      }
    };

    return {
      products,
      filterName,
      filterMinPrice,
      filterMaxPrice,
      currentPage,
      totalPages,
      totalProducts,
      pageSize,
      goToPage,
      handleDelete
    };
  }
});
</script>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500&display=swap');
.product-list-container {
  font-family: 'Roboto', sans-serif;
  min-height: 70vh;
  justify-content: center;
}

.container {
  max-width: 800px;
  margin: 0 auto;
}

h1 {
  font-size: 2.5rem;
  font-weight: 300;
}

.list-group-item {
  transition: background-color 0.3s;
}

.list-group-item:hover {
  background-color: #f8f9fa;
}

.page-item.disabled .page-link {
  pointer-events: none;
  opacity: 0.5;
}
</style>
