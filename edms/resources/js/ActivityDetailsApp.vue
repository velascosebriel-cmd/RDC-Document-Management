<template>
  <ActivityDetails
    v-if="activityData && attachments"
    :activity-prop="activityData"
    :default-attachments="attachments"
  />
  
  <div v-else class="p-6 bg-red-100 text-red-800">
    <h3>Error: Missing data</h3>
    <p>activityData: {{ !!activityData }}</p>
    <p>attachments: {{ !!attachments }}</p>
  </div>
</template>

<script setup>
import ActivityDetails from './components/ActivityDetails.vue'

const props = defineProps({
  activityData: {
    type: Object,
    default: null
  },
  attachments: {
    type: Array,
    default: () => []
  }
})

console.log('===== ActivityDetailsApp Props =====')
console.log('activityData:', props.activityData)
console.log('attachments:', props.attachments)
</script>