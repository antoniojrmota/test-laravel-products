<template>
  <MainLayout>
    <div class="container mt-4 d-flex flex-column align-items-center product-form-container">
      <h1 class="mb-4 text-center">Cadastrar Produto</h1>
      <div class="card w-100" style="max-width: 600px;">
        <div class="card-body">
          <form @submit.prevent="submitForm">
            <div class="mb-3">
              <label for="name" class="form-label">Nome</label>
              <input v-model="name" id="name" class="form-control" required />
            </div>
            <div class="mb-3">
              <label for="description" class="form-label">Descrição</label>
              <textarea v-model="description" id="description" class="form-control" required></textarea>
            </div>
            <div class="mb-3">
              <label for="price" class="form-label">Preço</label>
              <input v-model.number="price" id="price" type="number" class="form-control" required />
            </div>
            <div class="mb-3">
              <label for="stock_quantity" class="form-label">Quantidade</label>
              <input v-model.number="stock_quantity" id="stock_quantity" type="number" class="form-control" required />
            </div>
            <div class="mb-3">
              <label for="image" class="form-label">Imagem</label>
              <input type="file" id="image" class="form-control" @change="onFileChange" />
            </div>
            <div class="d-flex justify-content-center">
              <button type="submit" class="btn btn-primary">Salvar</button>
            </div>
          </form>
          <div v-if="message" class="alert alert-info mt-3 text-center">{{ message }}</div>
          <div v-if="errors.length" class="alert alert-danger mt-3">
            <ul class="mb-0">
              <li v-for="(err, idx) in errors" :key="idx">{{ err }}</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </MainLayout>
</template>

<script lang="ts">
import { defineComponent, ref, onMounted } from 'vue';
import { createProduct, updateProduct, getProduct, uploadProductImage } from '../services/productService';
import MainLayout from '../components/MainLayout.vue';
import { useRouter, useRoute } from 'vue-router';

export default defineComponent({
  components: { MainLayout },
  setup() {
    const name = ref('');
    const description = ref('');
    const price = ref(0);
    const stock_quantity = ref(0);
    const image = ref<File|null>(null);
    const message = ref('');
    const errors = ref<string[]>([]);
    const token = localStorage.getItem('token') || '';
    const router = useRouter();
    const route = useRoute();
    const isEdit = ref(false);

    onMounted(async () => {
      if (route.params.id) {
        isEdit.value = true;
        const response = await getProduct(Number(route.params.id), token);
        const prod = response.data.data;
        name.value = prod.name;
        description.value = prod.description;
        price.value = Number(prod.price);
        stock_quantity.value = Number(prod.stock_quantity);
      }
    });

    const onFileChange = (e: Event) => {
      const files = (e.target as HTMLInputElement).files;
      if (files && files.length > 0) {
        image.value = files[0];
      }
    };

    const submitForm = async () => {
      const formData = new FormData();
      formData.append('name', name.value);
      formData.append('description', description.value);
      formData.append('price', price.value.toString());
      formData.append('stock_quantity', stock_quantity.value.toString());
      let response;
      errors.value = [];
      try {
        if (isEdit.value) {
          response = await updateProduct(Number(route.params.id), formData, token);
          if (image.value instanceof File) {
            await uploadProductImage(Number(route.params.id), image.value, token);
          }
        } else {
          if (image.value instanceof File) {
            formData.append('image', image.value);
          }
          response = await createProduct(formData, token);
        }
        message.value = response.data.message;
        if (response.data.message?.toLowerCase().includes('sucesso')) {
          setTimeout(() => {
            router.push('/products');
          }, 1200);
        }
      } catch (error: any) {
        if (error.response?.data?.errors) {
          errors.value = Object.values(error.response.data.errors).flat() as string[];
        } else if (error.response?.data?.message) {
          errors.value = [error.response.data.message];
        } else {
          errors.value = ['Erro desconhecido ao salvar produto.'];
        }
      }
    };
    return {
      name, description, price, stock_quantity, image, message, errors, onFileChange, submitForm, isEdit
    };
  }
});
</script>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500&display=swap');
.product-form-container {
  font-family: 'Roboto', sans-serif;
  min-height: 70vh;
  justify-content: center;
}
h1 {
  font-size: 2.5rem;
  font-weight: 300;
}
</style>
