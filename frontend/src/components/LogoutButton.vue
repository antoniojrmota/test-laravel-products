<template>
  <a href="#" class="nav-link" @click.prevent="logout">Sair</a>
</template>

<script lang="ts">
import { defineComponent } from 'vue';
import { useRouter } from 'vue-router';

export default defineComponent({
  setup() {
    const router = useRouter();
    const logout = () => {
      localStorage.removeItem('token');
      router.push('/login');
    };
    return { logout };
  }
});
</script>
