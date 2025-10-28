import { createApp } from 'vue'
import ActivitiesApp from './ActivitiesApp.vue'
import ActivityDetailsApp from './ActivityDetailsApp.vue'
import ParticipantsApp from './ParticipantsApp.vue'
import DocumentViewerApp from './DocumentViewerApp.vue'

// Mount each section dynamically
const mountApp = (selector, component, props = {}) => {
  const element = document.getElementById(selector)
  if (element) {
    createApp(component, props).mount(`#${selector}`)
  }
}

// Mount applications
mountApp('participants-app', ParticipantsApp)
mountApp('activities-app', ActivitiesApp)

const detailsEl = document.getElementById('activity-details-app')
if (detailsEl) {
  const activityData = JSON.parse(detailsEl.dataset.activityData || '{}')
  const attachments = JSON.parse(detailsEl.dataset.attachments || '[]')
  mountApp('activity-details-app', ActivityDetailsApp, { activityData, attachments })
}

const viewerEl = document.getElementById('document-viewer-app')
if (viewerEl) {
  const activity = JSON.parse(viewerEl.dataset.activity || '{}')
  const attachment = JSON.parse(viewerEl.dataset.attachment || '{}')
  const document = JSON.parse(viewerEl.dataset.document || 'null')
  const commentsCount = parseInt(viewerEl.dataset.commentsCount || '0')
  mountApp('document-viewer-app', DocumentViewerApp, { activity, attachment, document, commentsCount })
}
