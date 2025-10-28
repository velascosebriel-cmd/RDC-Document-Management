<template>
  <div class="p-4">
    <!-- Add New Participant Button -->
    <div class="mb-3">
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
          class="absolute top-3 right-3 text-gray-600 hover:text-black"
        >
          ×
        </button>

        <h2 class="text-lg font-semibold mb-4">
          {{ form.id ? 'Edit Participant' : 'Add Participant' }}
        </h2>

        <input
          type="text"
          v-model="form.office_agency"
          placeholder="Agency Name"
          class="border w-full p-2 rounded mb-2"
        />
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
      <table class="min-w-full border border-gray-200 rounded-lg shadow-md">
        <thead>
          <tr class="bg-green-600 text-white">
            <th class="px-4 py-2 text-left">Name</th>
            <th class="px-4 py-2 text-left">Agency</th>
            <th class="px-4 py-2 text-left">Position</th>

            <th class="px-4 py-2 text-left">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="p in participants" :key="p.id">
            
            <td class="border px-4 py-2">{{ p.name }}</td>
            <td class="border px-4 py-2">{{ p.office_agency }}</td>
            <td class="border px-4 py-2">{{ p.position }}</td>

            <td class="border px-4 py-2">
              <button
                @click="editParticipant(p)"
                class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded shadow"
              >
                Edit
              </button>
              <button
                @click="deleteParticipant(p.id)"
                class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded shadow"
              >
                Delete
              </button>
            </td>
          </tr>
          <tr v-if="participants.length === 0">
            <td colspan="5" class="text-center text-gray-500 py-4">
              No participants found.
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'

const participants = ref([])
const loading = ref(false)
const showModal = ref(false)

const form = ref({
  id: null,
  agency_name: '',
  name: '',
  position: '',
  gender: '',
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
  form.value = { id: null, agency_name: '', name: '', position: '', gender: '' }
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
      } else {
        participants.value.unshift(data.participant)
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
