<template>
  <div class="container">
    <div class="topbar">
      <h2>Employee Management System</h2>
      <div>
        <span style="margin-right:12px; font-size:14px; color:#555;">{{ auth.user?.name }}</span>
        <button class="btn btn-secondary" @click="handleLogout">Logout</button>
      </div>
    </div>

    <div class="card">
      <div class="toolbar">
        <input
          v-model="search"
          placeholder="Search name, email, code, department..."
          style="min-width:280px;"
          @input="debouncedSearch"
        />
        <select v-model="status" @change="fetchEmployees(1)">
          <option value="">All Status</option>
          <option value="active">Active</option>
          <option value="inactive">Inactive</option>
        </select>
        <button class="btn btn-primary" @click="openCreate">+ Add Employee</button>
        <button class="btn btn-secondary" @click="exportCsv">Export CSV</button>
      </div>

      <div class="table-wrap">
        <table>
          <colgroup>
            <col class="col-code" />
            <col class="col-name" />
            <col class="col-email" />
            <col class="col-dept" />
            <col class="col-pos" />
            <col class="col-salary" />
            <col class="col-date" />
            <col class="col-status" />
            <col class="col-actions" />
          </colgroup>
          <thead>
            <tr>
              <th>Code</th>
              <th>Name</th>
              <th>Email</th>
              <th>Department</th>
              <th>Position</th>
              <th>Salary</th>
              <th>Hire Date</th>
              <th>Status</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            <tr v-if="loading">
              <td colspan="9">Loading...</td>
            </tr>
            <tr v-else-if="employees.length === 0">
              <td colspan="9">No employees found.</td>
            </tr>
            <tr v-for="emp in employees" :key="emp.id">
              <td :title="emp.employee_code">{{ emp.employee_code }}</td>
              <td :title="emp.name">{{ emp.name }}</td>
              <td :title="emp.email">{{ emp.email }}</td>
              <td :title="emp.department">{{ emp.department }}</td>
              <td :title="emp.position">{{ emp.position }}</td>
              <td>{{ Number(emp.salary).toLocaleString() }}</td>
              <td>{{ emp.hire_date }}</td>
              <td>
                <span :class="['badge', emp.status === 'active' ? 'badge-active' : 'badge-inactive']">
                  {{ emp.status }}
                </span>
              </td>
              <td class="actions-cell">
                <button class="btn btn-secondary" @click="openEdit(emp)">Edit</button>
                <button class="btn btn-danger" @click="removeEmployee(emp)">Delete</button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="pagination" v-if="meta">
        <button class="btn btn-secondary" :disabled="meta.current_page <= 1" @click="fetchEmployees(meta.current_page - 1)">Prev</button>
        <span>Page {{ meta.current_page }} of {{ meta.last_page }} ({{ meta.total }} total)</span>
        <button class="btn btn-secondary" :disabled="meta.current_page >= meta.last_page" @click="fetchEmployees(meta.current_page + 1)">Next</button>
      </div>
    </div>

    <EmployeeFormModal
      v-if="showModal"
      :employee="editingEmployee"
      @close="showModal = false"
      @saved="handleSaved"
    />
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import api from '../services/api'
import { useAuthStore } from '../stores/auth'
import EmployeeFormModal from '../components/EmployeeFormModal.vue'

const auth = useAuthStore()
const router = useRouter()

const employees = ref([])
const meta = ref(null)
const search = ref('')
const status = ref('')
const loading = ref(false)
const showModal = ref(false)
const editingEmployee = ref(null)

let searchTimeout = null
function debouncedSearch() {
  clearTimeout(searchTimeout)
  searchTimeout = setTimeout(() => fetchEmployees(1), 400)
}

async function fetchEmployees(page = 1) {
  loading.value = true
  try {
    const { data } = await api.get('/employees', {
      params: { search: search.value, status: status.value, page, per_page: 10 },
    })
    employees.value = data.data
    meta.value = {
      current_page: data.current_page,
      last_page: data.last_page,
      total: data.total,
    }
  } finally {
    loading.value = false
  }
}

function openCreate() {
  editingEmployee.value = null
  showModal.value = true
}

function openEdit(emp) {
  editingEmployee.value = emp
  showModal.value = true
}

function handleSaved() {
  showModal.value = false
  fetchEmployees(meta.value?.current_page || 1)
}

async function removeEmployee(emp) {
  if (!confirm(`Delete employee ${emp.name}?`)) return
  await api.delete(`/employees/${emp.id}`)
  fetchEmployees(meta.value?.current_page || 1)
}

async function exportCsv() {
  const { data } = await api.get('/employees/export/csv', {
    params: { search: search.value, status: status.value },
    responseType: 'blob',
  })
  const url = window.URL.createObjectURL(new Blob([data]))
  const link = document.createElement('a')
  link.href = url
  link.setAttribute('download', 'employees.csv')
  document.body.appendChild(link)
  link.click()
  link.remove()
}

async function handleLogout() {
  await auth.logout()
  router.push({ name: 'login' })
}

onMounted(() => fetchEmployees(1))
</script>
