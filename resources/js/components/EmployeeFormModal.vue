<template>
  <div class="modal-overlay" @click.self="$emit('close')">
    <div class="modal">
      <h3 style="margin-top:0;">{{ employee?.id ? 'Edit Employee' : 'Add Employee' }}</h3>
      <form @submit.prevent="submit">
        <div class="form-row">
          <label>Employee Code</label>
          <input v-model="form.employee_code" required />
        </div>
        <div class="form-row">
          <label>Name</label>
          <input v-model="form.name" required />
        </div>
        <div class="form-row">
          <label>Email</label>
          <input
            v-model="form.email"
            type="email"
            required
            @blur="touchedEmail = true"
          />
          <span v-if="touchedEmail && form.email && !isValidEmail" class="error-text">
            Enter a valid email address (e.g. name@example.com).
          </span>
          <span v-if="fieldErrors.email" class="error-text">{{ fieldErrors.email[0] }}</span>
        </div>
        <div class="form-row">
          <label>Phone</label>
          <input v-model="form.phone" />
        </div>
        <div class="form-row">
          <label>Department</label>
          <input v-model="form.department" required />
        </div>
        <div class="form-row">
          <label>Position</label>
          <input v-model="form.position" required />
        </div>
        <div class="form-row">
          <label>Salary</label>
          <input v-model="form.salary" type="number" step="0.01" required />
        </div>
        <div class="form-row">
          <label>Hire Date</label>
          <input v-model="form.hire_date" type="date" required />
        </div>
        <div class="form-row">
          <label>Status</label>
          <select v-model="form.status">
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
          </select>
        </div>
        <p v-if="error" class="error-text">{{ error }}</p>
        <div style="display:flex; gap:10px; justify-content:flex-end; margin-top:16px;">
          <button type="button" class="btn btn-secondary" @click="$emit('close')">Cancel</button>
          <button type="submit" class="btn btn-primary" :disabled="saving">
            {{ saving ? 'Saving...' : 'Save' }}
          </button>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import api from '../services/api'

const props = defineProps({
  employee: { type: Object, default: null },
})
const emit = defineEmits(['close', 'saved'])

const form = ref({
  employee_code: props.employee?.employee_code || '',
  name: props.employee?.name || '',
  email: props.employee?.email || '',
  phone: props.employee?.phone || '',
  department: props.employee?.department || '',
  position: props.employee?.position || '',
  salary: props.employee?.salary || '',
  hire_date: props.employee?.hire_date || '',
  status: props.employee?.status || 'active',
})

const saving = ref(false)
const error = ref('')
const fieldErrors = ref({})
const touchedEmail = ref(false)

const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/
const isValidEmail = computed(() => emailPattern.test(form.value.email))

async function submit() {
  touchedEmail.value = true
  if (!isValidEmail.value) {
    return
  }

  saving.value = true
  error.value = ''
  fieldErrors.value = {}
  try {
    if (props.employee?.id) {
      await api.put(`/employees/${props.employee.id}`, form.value)
    } else {
      await api.post('/employees', form.value)
    }
    emit('saved')
  } catch (e) {
    if (e.response?.status === 422) {
      fieldErrors.value = e.response.data.errors || {}
      error.value = 'Please fix the highlighted fields.'
    } else {
      error.value = e.response?.data?.message || 'Failed to save employee.'
    }
  } finally {
    saving.value = false
  }
}
</script>
