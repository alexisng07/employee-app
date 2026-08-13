<template>
  <div style="display:flex; align-items:center; justify-content:center; height:100vh;">
    <form class="card" style="width:340px;" @submit.prevent="handleLogin">
      <h2 style="margin-top:0;">Employee Management</h2>
      <div class="form-row">
        <label>Email</label>
        <input v-model="email" type="email" required placeholder="admin@example.com" />
      </div>
      <div class="form-row">
        <label>Password</label>
        <input v-model="password" type="password" required placeholder="password" />
      </div>
      <p v-if="error" class="error-text">{{ error }}</p>
      <button class="btn btn-primary" type="submit" style="width:100%;" :disabled="loading">
        {{ loading ? 'Signing in...' : 'Sign In' }}
      </button>
      <p style="font-size:12px; color:#666; margin-bottom:0;">
        Seeded login: admin@example.com / password
      </p>
    </form>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'

const email = ref('')
const password = ref('')
const error = ref('')
const loading = ref(false)
const router = useRouter()
const auth = useAuthStore()

async function handleLogin() {
  error.value = ''
  loading.value = true
  try {
    await auth.login(email.value, password.value)
    router.push({ name: 'employees' })
  } catch (e) {
    error.value = e.response?.data?.message || 'Login failed. Check your credentials.'
  } finally {
    loading.value = false
  }
}
</script>
