<template>
  <div class="min-h-screen bg-gray-100">
    <!-- Header -->
    <div class="bg-white border-b shadow-sm sticky top-0 z-10">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
        <div class="flex items-center justify-between">
          <div class="flex items-center gap-4">
            <button 
              @click="goBack"
              class="text-gray-600 hover:text-gray-900"
            >
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
              </svg>
            </button>
            <div>
              <h1 class="text-xl font-bold text-gray-900">{{ attachment.name }}</h1>
              <p class="text-sm text-gray-500">
                {{ activity.activity }} • {{ formatFileSize(attachment.size) }}
              </p>
            </div>
          </div>

          <!-- Toolbar -->
          <div class="flex items-center gap-3">
            <div class="flex items-center gap-2 mr-4">
              <label class="text-sm font-medium text-gray-700">Zoom:</label>
              <select v-model="zoomLevel" class="border rounded px-3 py-1">
                <option value="0.5">50%</option>
                <option value="0.75">75%</option>
                <option value="1">100%</option>
                <option value="1.25">125%</option>
                <option value="1.5">150%</option>
                <option value="2">200%</option>
              </select>
            </div>

            <button 
              @click="printDocument"
              class="flex items-center gap-2 px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
              </svg>
              Print
            </button>
            
            <button 
              @click="downloadDocument"
              class="flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
              </svg>
              Download
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
      <div class="flex gap-6">
        <!-- Document Preview (Left - 70%) -->
        <div class="flex-1 bg-white rounded-lg shadow-lg p-6">
          <!-- Loading State -->
          <div v-if="loading" class="flex items-center justify-center" style="min-height: 600px;">
            <div class="text-center">
              <div class="animate-spin rounded-full h-16 w-16 border-b-4 border-indigo-600 mx-auto mb-4"></div>
              <p class="text-gray-600">Loading document...</p>
            </div>
          </div>

          <!-- Error State -->
          <div v-else-if="error" class="bg-red-50 border-2 border-red-300 rounded-lg p-8 text-center">
            <svg class="w-16 h-16 mx-auto mb-4 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <p class="text-red-600 font-medium text-lg mb-2">{{ error }}</p>
            <button 
              @click="generateDocument"
              class="mt-4 bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg"
            >
              Generate Document
            </button>
          </div>

          <!-- Document Content -->
          <div v-else-if="documentContent" class="overflow-auto">
            <div 
              class="mx-auto bg-white shadow-xl"
              :style="{ 
                transform: `scale(${zoomLevel})`, 
                transformOrigin: 'top center',
                width: '8.5in',
                minHeight: '11in',
                padding: '1in',
                marginBottom: `${(zoomLevel - 1) * 11}in`
              }"
            >
              <div v-html="documentContent" class="document-content"></div>
            </div>
          </div>
        </div>

        <!-- Comments Sidebar (Right - 30%) -->
        <div class="w-96 bg-white rounded-lg shadow-lg p-6" style="max-height: calc(100vh - 140px); overflow-y: auto;">
          <div class="sticky top-0 bg-white pb-4 border-b mb-4">
            <h2 class="text-xl font-bold flex items-center gap-2">
              <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
              </svg>
              Comments ({{ comments.length }})
            </h2>
          </div>

          <!-- Add Comment Form -->
          <div class="mb-6">
            <textarea 
              v-model="newComment"
              placeholder="Add a comment..."
              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 resize-none"
              rows="3"
            ></textarea>
            <button 
              @click="addComment"
              :disabled="!newComment.trim() || submittingComment"
              class="w-full mt-3 bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg disabled:bg-gray-400 font-medium"
            >
              {{ submittingComment ? 'Posting...' : 'Post Comment' }}
            </button>
          </div>

          <!-- Comments List -->
          <div v-if="loadingComments" class="text-center py-8 text-gray-500">
            <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-indigo-600 mx-auto mb-2"></div>
            <p class="text-sm">Loading comments...</p>
          </div>
          
          <div v-else-if="comments.length > 0" class="space-y-4">
            <div 
              v-for="comment in comments" 
              :key="comment.id"
              class="bg-gray-50 rounded-lg p-4 hover:bg-gray-100 transition"
            >
              <div class="flex justify-between items-start mb-2">
                <div>
                  <p class="font-semibold text-gray-900">{{ comment.user_name || 'Anonymous' }}</p>
                  <p class="text-xs text-gray-500">{{ formatDateTime(comment.created_at) }}</p>
                </div>
                <button 
                  @click="deleteComment(comment.id)"
                  class="text-red-500 hover:text-red-700 text-lg font-bold"
                  title="Delete comment"
                >
                  ×
                </button>
              </div>
              <p class="text-gray-700 whitespace-pre-wrap text-sm">{{ comment.comment }}</p>
            </div>
          </div>
          
          <div v-else class="text-center py-12 text-gray-400">
            <svg class="w-16 h-16 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
            </svg>
            <p class="text-sm font-medium">No comments yet</p>
            <p class="text-xs mt-1">Be the first to comment!</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'

const props = defineProps({
  activity: Object,
  attachment: Object,
  document: Object,
  commentsCount: Number
})

// State
const loading = ref(false)
const error = ref(null)
const documentContent = ref(null)
const zoomLevel = ref(1)
const comments = ref([])
const loadingComments = ref(false)
const newComment = ref('')
const submittingComment = ref(false)

// Lifecycle
onMounted(() => {
  if (props.document) {
    loadDocument()
  } else {
    error.value = 'Document not generated yet'
  }
  loadComments()
})

// Methods
const loadDocument = async () => {
  loading.value = true
  error.value = null
  
  try {
    const response = await fetch(`/api/attachments/${props.attachment.id}/preview`)
    const data = await response.json()
    
    if (data.success && data.content) {
      documentContent.value = data.content
    } else {
      error.value = data.message || 'Failed to load document'
    }
  } catch (err) {
    console.error('Error loading document:', err)
    error.value = 'Error loading document'
  } finally {
    loading.value = false
  }
}

const generateDocument = async () => {
  loading.value = true
  const csrfToken = document.querySelector('meta[name=csrf-token]')
  
  try {
    const response = await fetch('/api/documents/generate', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': csrfToken?.content || '',
      },
      body: JSON.stringify({
        activity_id: props.activity.id,
        attachment_id: props.attachment.id,
        attachment_name: props.attachment.name,
        template_type: determineTemplateType(props.attachment.name)
      })
    })

    const data = await response.json()
    
    if (data.success) {
      alert('Document generated successfully! ✅')
      await loadDocument()
    } else {
      throw new Error(data.message || 'Failed to generate document')
    }
  } catch (err) {
    console.error('Error generating document:', err)
    alert('Failed to generate document: ' + err.message)
  } finally {
    loading.value = false
  }
}

const determineTemplateType = (filename) => {
  const name = filename.toLowerCase()
  if (name.includes('attendance')) return 'attendance'
  if (name.includes('minutes')) return 'minutes'
  if (name.includes('report')) return 'report'
  if (name.includes('agenda')) return 'agenda'
  return 'general'
}

const printDocument = () => {
  if (!documentContent.value) return
  
  const printWindow = window.open('', '_blank')
  printWindow.document.write(`
    <!DOCTYPE html>
    <html>
    <head>
        <title>Print - ${props.attachment.name}</title>
        <style>
            @page { size: letter; margin: 1in; }
            body { 
              font-family: 'Times New Roman', Times, serif; 
              font-size: 12pt; 
              line-height: 1.6; 
            }
            table { 
              width: 100%; 
              border-collapse: collapse; 
              page-break-inside: avoid; 
            }
            table th, table td {
              border: 1px solid #000;
              padding: 8px;
            }
        </style>
    </head>
    <body>${documentContent.value}</body>
    </html>
  `)
  printWindow.document.close()
  printWindow.focus()
  setTimeout(() => {
    printWindow.print()
    printWindow.close()
  }, 250)
}

const downloadDocument = async () => {
  if (!documentContent.value) return
  
  const htmlContent = `
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>${props.attachment.name}</title>
    <style>
        @page {
            size: letter;
            margin: 1in;
        }
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 12pt;
            line-height: 1.6;
            margin: 0;
            padding: 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            page-break-inside: avoid;
        }
        table th, table td {
            border: 1px solid #000;
            padding: 8px;
        }
        h1, h2, h3 {
            page-break-after: avoid;
        }
        @media print {
            body {
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }
        }
    </style>
</head>
<body>
${documentContent.value}
</body>
</html>
  `
  
  const blob = new Blob([htmlContent], { type: 'text/html' })
  const url = window.URL.createObjectURL(blob)
  const a = document.createElement('a')
  a.href = url
  a.download = props.attachment.name.replace(/\.[^/.]+$/, '') + '.html'
  document.body.appendChild(a)
  a.click()
  document.body.removeChild(a)
  window.URL.revokeObjectURL(url)
  
  alert('Document downloaded! ✅')
}

const loadComments = async () => {
  loadingComments.value = true
  try {
    const response = await fetch(`/api/attachments/${props.attachment.id}/comments`)
    const data = await response.json()
    comments.value = data.comments || []
  } catch (error) {
    console.error('Error fetching comments:', error)
    comments.value = []
  } finally {
    loadingComments.value = false
  }
}

const addComment = async () => {
  if (!newComment.value.trim()) return
  
  submittingComment.value = true
  const csrfToken = document.querySelector('meta[name=csrf-token]')
  
  try {
    const response = await fetch(`/api/attachments/${props.attachment.id}/comments`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': csrfToken?.content || '',
      },
      body: JSON.stringify({ comment: newComment.value })
    })

    const data = await response.json()
    
    if (data.success) {
      comments.value.unshift(data.comment)
      newComment.value = ''
    } else {
      throw new Error(data.message || 'Failed to post comment')
    }
  } catch (error) {
    console.error('Error posting comment:', error)
    alert('Failed to post comment: ' + error.message)
  } finally {
    submittingComment.value = false
  }
}

const deleteComment = async (commentId) => {
  if (!confirm('Delete this comment?')) return
  
  const csrfToken = document.querySelector('meta[name=csrf-token]')
  
  try {
    const response = await fetch(`/api/comments/${commentId}`, {
      method: 'DELETE',
      headers: {
        'Accept': 'application/json',
        'X-CSRF-TOKEN': csrfToken?.content || '',
      }
    })

    const data = await response.json()
    
    if (data.success) {
      comments.value = comments.value.filter(c => c.id !== commentId)
    } else {
      throw new Error(data.message || 'Failed to delete comment')
    }
  } catch (error) {
    console.error('Error deleting comment:', error)
    alert('Failed to delete comment: ' + error.message)
  }
}

const formatDateTime = (datetime) => {
  if (!datetime) return 'N/A'
  return new Date(datetime).toLocaleString('en-US', {
    year: 'numeric',
    month: 'short',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  })
}

const formatFileSize = (bytes) => {
  if (!bytes) return '0 Bytes'
  const k = 1024
  const sizes = ['Bytes', 'KB', 'MB', 'GB']
  const i = Math.floor(Math.log(bytes) / Math.log(k))
  return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i]
}

const goBack = () => {
  window.location.href = `/activities/${props.activity.id}`
}
</script>

<style scoped>
.document-content {
  font-family: 'Times New Roman', Times, serif;
  font-size: 12pt;
  line-height: 1.6;
}

.document-content table {
  border-collapse: collapse;
  width: 100%;
}

.document-content table th,
.document-content table td {
  border: 1px solid #000;
  padding: 8px;
}

.document-content h1 {
  font-size: 24pt;
  margin-bottom: 1em;
}

.document-content h2 {
  font-size: 18pt;
  margin-top: 1em;
  margin-bottom: 0.5em;
}

.document-content h3 {
  font-size: 14pt;
  margin-top: 0.8em;
  margin-bottom: 0.4em;
}
</style>