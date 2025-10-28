<template>
  <div class="p-4">
    <!-- Create New Activity Button -->
    <div class="mb-3">
      <button @click="openModal" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow">
        + Schedule A Meeting
      </button>
    </div>

    <!-- Schedule Modal -->
    <div v-if="showScheduleModal" class="fixed inset-0 flex items-center justify-center bg-gray-900 bg-opacity-50 z-50">
      <div class="bg-white p-6 rounded-lg shadow-lg max-w-md w-full relative">
        <button @click="closeModal" class="absolute top-3 right-3 text-gray-600 hover:text-black">×</button>
        
        <h2 class="text-lg font-semibold mb-4">{{ form.id ? 'Edit Schedule' : 'Set Schedule' }}</h2>
        
        <input 
          type="text" 
          v-model="form.activity" 
          placeholder="Activity Name" 
          class="border w-full p-2 rounded mb-2" 
          required
        />
        
        <input 
          type="text" 
          v-model="form.type" 
          placeholder="Type (e.g., meeting, conference)" 
          class="border w-full p-2 rounded mb-2" 
          required
        />
        
        <input 
          type="datetime-local" 
          v-model="form.date" 
          class="border w-full p-2 rounded mb-2" 
          required
        />
        
        <input 
          type="text" 
          v-model="form.location" 
          placeholder="Location" 
          class="border w-full p-2 rounded mb-2" 
          required
        />

        <select 
          v-model="form.status" 
          class="border w-full p-2 rounded mb-2"
          required
        >
          <option value="Pending">Pending</option>
          <option value="Completed">Completed</option>
          <option value="Cancelled">Cancelled</option>
        </select>

        <div class="flex justify-end gap-2 mt-4">
          <button @click="closeModal" class="px-3 py-2 rounded bg-gray-300">Cancel</button>
          <button @click="saveActivity" class="px-3 py-2 rounded bg-blue-600 text-white" :disabled="loading">
            {{ loading ? 'Saving...' : 'Save' }}
          </button>
        </div>
      </div>
    </div>

    <!-- Activities Table -->
    <div class="overflow-x-auto mt-6">
      <table class="min-w-full border border-gray-200 rounded-lg shadow-md">
        <thead>
          <tr class="bg-blue-500 text-white">
            <th class="px-4 py-2 text-left">Activity</th>
            <th class="px-4 py-2 text-left">Type</th>
            <th class="px-4 py-2 text-left">Date</th>
            <th class="px-4 py-2 text-left">Venue</th>
            <th class="px-4 py-2 text-left">Status</th>
            <th class="px-4 py-2 text-left">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="a in activities" :key="a.id">
            <td class="border px-4 py-2">{{ a.activity }}</td>
            <td class="border px-4 py-2">{{ a.type }}</td>
            <td class="border px-4 py-2">{{ formatDate(a.date) }}</td>
            <td class="border px-4 py-2">{{ a.location }}</td>
            <td class="border px-4 py-2">{{ a.status }}</td>
            <td class="border px-4 py-2">
              <button @click="viewActivity(a.id)" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded shadow mr-2">
                View
              </button>
              <button @click="editActivity(a)" class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded shadow mr-2">
                Edit
              </button>
              <button @click="deleteActivity(a.id)" class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded shadow">
                Delete
              </button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'

const activities = ref([])
const loading = ref(false)
const showScheduleModal = ref(false)
const form = ref({ 
  id: null, 
  activity: '', 
  type: '', 
  date: '', 
  location: '', 
  status: 'Pending' 
})

const fetchActivities = async () => {
  const res = await fetch('/api/activities')
  activities.value = await res.json()
}

const openModal = () => {
  form.value = { 
    id: null, 
    activity: '', 
    type: '', 
    date: '', 
    location: '', 
    status: 'Pending' 
  }
  showScheduleModal.value = true
}

const closeModal = () => {
  showScheduleModal.value = false
}

const editActivity = (a) => {
  form.value = { ...a }
  showScheduleModal.value = true
}

const viewActivity = (id) => {
  window.location.href = `/activities/${id}`
}

const deleteActivity = async (id) => {
  if (!confirm('Are you sure you want to delete this activity?')) return
  
  const res = await fetch(`/api/activities/${id}`, {
    method: 'DELETE',
    headers: {
      Accept: 'application/json',
      'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
    },
  })
  
  if (res.ok) {
    activities.value = activities.value.filter((a) => a.id !== id)
    alert('Activity deleted ✅')
  } else {
    alert('Failed to delete ❌')
  }
}

const saveActivity = async () => {
  loading.value = true
  
  console.log('=== SAVING ACTIVITY ===')
  console.log('Form data:', form.value)
  
  const method = form.value.id ? 'PUT' : 'POST'
  const url = form.value.id ? `/api/activities/${form.value.id}` : '/api/activities'

  try {
    const res = await fetch(url, {
      method,
      headers: {
        'Content-Type': 'application/json',
        Accept: 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
      },
      body: JSON.stringify(form.value),
    })

    console.log('Response status:', res.status)
    
    const text = await res.text()
    console.log('Response text:', text)
    
    let data
    try {
      data = JSON.parse(text)
    } catch (e) {
      console.error('Could not parse JSON:', text)
      alert('Server error: ' + text)
      loading.value = false
      return
    }

    if (res.ok && data.success) {
      if (form.value.id) {
        const idx = activities.value.findIndex((a) => a.id === form.value.id)
        if (idx !== -1) activities.value[idx] = data.activity
      } else {
        activities.value.unshift(data.activity)
      }
      closeModal()
      alert('Activity saved successfully! ✅')
    } else {
      console.error('Save failed:', data)
      
      if (data.errors) {
        let errorMsg = 'Validation failed:\n\n'
        for (let field in data.errors) {
          errorMsg += `${field}: ${data.errors[field].join(', ')}\n`
        }
        alert(errorMsg)
      } else if (data.message) {
        alert('Error: ' + data.message)
      } else {
        alert('Failed to save activity ❌')
      }
    }
  } catch (error) {
    console.error('=== ERROR ===')
    console.error(error)
    alert('Network error: ' + error.message)
  } finally {
    loading.value = false
  }
}

const formatDate = (dateString) => {
  if (!dateString) return ''
  const date = new Date(dateString)
  return date.toLocaleString('en-US', {
    year: 'numeric',
    month: 'short',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  })
}

onMounted(fetchActivities)
</script>