<template>
  <div class="">
    <!-- Add New Participant Button -->
    <div class="mb-3 flex justify-end">
      <button
        @click="openModal"
        class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg shadow"
      >
        + Add Member
      </button>
    </div>

    <!-- Participant Modal -->
    <div
      v-if="showModal"
      class="fixed inset-0 flex items-center justify-center bg-gray-900 bg-opacity-50 z-50"
    >
      <div class="bg-white p-6 rounded-lg shadow-lg max-w-md w-full relative">
        <button
          @click="closeModal"
          class="absolute top-3 right-3 text-white hover:text-black"
        >
          ×
        </button>

        <h2 class="text-lg font-semibold mb-4">
          {{ form.id ? 'Edit Participant' : 'Add Participant' }}
        </h2>

        
        <input
          type="text"
          v-model="form.name"
          placeholder="Full Name"
          class="border w-full p-2 rounded mb-2"
        />
        <input
          type="text"
          v-model="form.position"
          placeholder="Position / Designation"
          class="border w-full p-2 rounded mb-2"
        />
        <input
          type="text"
          v-model="form.office_agency"
          placeholder="Agency Name"
          class="border w-full p-2 rounded mb-2"
        />
        <select
          v-model="form.category"
          class="border w-full p-2 rounded mb-2"
        >
          <option value="">Select Category</option>
          <option v-for="category in categories" 
                  :key="category" 
                  :value="category">
            {{ category }}
          </option>
        </select>


        <div class="flex justify-end gap-2 mt-4">
          <button @click="closeModal" class="px-3 py-2 rounded bg-gray-300">
            Cancel
          </button>
          <button
            @click="saveParticipant"
            class="px-3 py-2 rounded bg-green-600 text-white"
            :disabled="loading"
          >
            {{ loading ? 'Saving...' : 'Save' }}
          </button>
        </div>
      </div>
    </div>

    <!-- Participants Table -->
    <div class="overflow-x-auto mt-6">
    <div v-for="category in categories" :key="category" class="mb-6">
      <h3 class="text-lg font-semibold mb-2 text-blue-600">{{ category }}</h3>
      <table class="min-w-full border border-gray-200 rounded-lg shadow-md">
        <thead>
          <tr class="bg-blue-600 text-white">
            <th class="px-4 py-2 text-left">Name</th>
            <th class="px-4 py-2 text-left">Agency</th>
            <th class="px-4 py-2 text-left">Position</th>
            <th class="px-4 py-2 text-left">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="p in groupedParticipants[category]" :key="p.id">
            <td class="border px-4 py-2">{{ p.name }}</td>
            <td class="border px-4 py-2">{{ p.office_agency }}</td>
            <td class="border px-4 py-2">{{ p.position }}</td>
            <td class="border px-4 py-2">
              <button
                @click="editParticipant(p)"
                class="text-white bg-gray-300 hover:text-white p-2  focus:outline-none focus:ring-2 focus:ring-blue-500 mx-1"
                title="Edit"
              >
                      <svg
                        class="w-5 h-5"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
                        ></path>
                      </svg>
              </button>
              <button
                @click="deleteParticipant(p.id)"
                class="text-white bg-gray-300 hover:text-red-400  p-2  focus:outline-none focus:ring-2 focus:ring-blue-500 mx-1"
                title="Delete"
              >
                <svg
                  class="w-5 h-5"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                  xmlns="http://www.w3.org/2000/svg"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                  ></path>
                </svg>
              </button>
            </td>
          </tr>
          <tr v-if="!groupedParticipants[category]?.length">
            <td colspan="4" class="text-center text-gray-500 py-4">
              No participants in this category.
            </td>
          </tr>
        </tbody>
      </table>
    </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'

const participants = ref([])
const loading = ref(false)
const showModal = ref(false)
const categories = ref([
'RDC',  
'HOR',
  'LGUs',
  'RLAs/NGAs',
  'PSRs',
  'SNVMs'
])

const groupedParticipants = computed(() => {
  const groups = {}
  categories.value.forEach(category => {
    groups[category] = participants.value.filter(p => p.category === category)
  })
  return groups
})

const form = ref({
  id: null,
  agency_name: '',
  name: '',
  position: '',
  gender: '',
  category: '',
})

// Fetch Participants
const fetchParticipants = async () => {
  try {
    const res = await fetch('/api/participants')
    if (!res.ok) throw new Error('Failed to fetch participants')
    participants.value = await res.json()
  } catch (e) {
    console.error(e)
  }
}

const openModal = () => {
  form.value = { id: null, name: '',  position: '', agency_name: '', gender: '',category: '' }
  showModal.value = true
}

const closeModal = () => {
  showModal.value = false
}

const editParticipant = (p) => {
  form.value = { ...p }
  showModal.value = true
}

const deleteParticipant = async (id) => {
  if (!confirm('Are you sure you want to delete this participant?')) return
  try {
    const res = await fetch(`/api/participants/${id}`, {
      method: 'DELETE',
      headers: {
        Accept: 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
      },
    })
    if (res.ok) {
      participants.value = participants.value.filter((p) => p.id !== id)
      alert('Participant deleted ✅')
    } else {
      alert('Failed to delete ❌')
    }
  } catch (e) {
    console.error(e)
    alert('Error deleting participant ❌')
  }
}

const saveParticipant = async () => {
  loading.value = true
  const method = form.value.id ? 'PUT' : 'POST'
  const url = form.value.id
    ? `/api/participants/${form.value.id}`
    : '/api/participants'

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

    const data = await res.json()

    if (res.ok && data.success) {
      if (form.value.id) {
        const idx = participants.value.findIndex((p) => p.id === form.value.id)
        if (idx !== -1) participants.value[idx] = data.participant
        alert('Participant updated successfully ✅')
      } else {
        participants.value.unshift(data.participant)
        alert('Participant added successfully ✅')
      }
      closeModal()
    } else {
      alert('Failed to save participant ❌')
      console.error(data)
    }
  } catch (e) {
    console.error(e)
    alert('Error saving participant ❌')
  }

  loading.value = false
}

onMounted(fetchParticipants)
</script>
