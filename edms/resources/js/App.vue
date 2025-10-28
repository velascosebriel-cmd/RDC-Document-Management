<template>
  <div>
    <Activities v-if="!activityData" />
    
    <ActivityDetails
      v-else
      :activity-prop="activityData"
      :default-attachments="attachments"
    />
  </div>
</template>

<script setup>
import Activities from './components/Activities.vue'
import ActivityDetails from './components/ActivityDetails.vue'

const props = defineProps({
  activityData: Object,
  attachments: Array
})

console.log('Props received:', props)
</script>

