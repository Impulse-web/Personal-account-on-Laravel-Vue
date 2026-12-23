<template>
  <div class="login-page">
    <h1>Войти в личный кабинет</h1>
    <form @submit.prevent="handleLogin">
      <div class="form-group">
        <input type="email" name="email" v-model="email" placeholder="E-mail">
      </div>
      <div class="form-group">
        <input type="password" name="password" v-model="password" placeholder="Пароль">
      </div>
      <button type="submit" class="button button-aqua">Войти</button>
      <div v-if="error" class="error">{{ error }}</div>
    </form>
  </div>
</template>

<script>
export default {
  data () {
    return {
      email: '',
      password: ''
    }
  }
}
</script>

<script setup>
  import { ref } from 'vue'
  import { useUserStore } from '@/store/user';
  import { useRouter } from 'vue-router'

  const email = ref('')
  const password = ref('')
  const error = ref(null)
  const userStore = useUserStore();

  const router = useRouter()

  const handleLogin = async () => {
      error.value = null
      try{
          await userStore.login({ email: email.value, password: password.value });
          router.push({ name: 'Profile' })
      }catch(e){
          error.value = 'Ошибка входа: ' + e.response.data.message;
      }
  }
</script>

<style scoped>
    .login-page{
        max-width: 500px;
        margin: 60px auto;
        text-align: center;
        padding: 30px;
        background: #FFF;
        border-radius: 10px;
        box-shadow: 0px 10px 10px -5px #CCC;
    }
</style>