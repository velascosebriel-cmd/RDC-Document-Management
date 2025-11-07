<template>
 
  <div class="">
    <!-- Activity Info Card -->     
    <div class=" flex gap-2 ">
      <button 
        @click="backToList"
        class="text-white bg-blue-600 px-4 py-2 rounded-lg shadow text-sm font-semibold"
      >
        ← Back to Meeting List
       </button>
    </div>
    <div class="bg-white rounded-lg shadow p-4 mb-4">
      <p class="text-xl font-bold">{{ activityProp.activity }}</p>      
        <div>
          
          <p class="text-base">Date: <strong>{{ formatDate(activityProp.date) }}</strong></p>
        </div>
        <div>
          <p class=" text-base">Location:<strong>{{ activityProp.location }}</strong></p>
        </div>                
    </div>
    
    <!-- Attachments Section -->
    <div class="bg-white rounded-lg shadow p-4 mb-4">
      <div class="flex justify-between items-center mb-4">
        <h2 class="text-xl font-bold">Attachments & Documents</h2>
        <div class="flex items-center space-x-2">
      <!-- Upload Button -->
      <div class="relative group">
        <button 
          @click="showUploadModal = true"
          class="flex items-center justify-center bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow focus:outline-none focus:ring-2 focus:ring-blue-400 transition duration-200"
        >
          <!-- Icon -->
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
          </svg>
          <span>Upload</span>
        </button>

        <!-- Tooltip -->
        <span
          class="absolute bottom-full mb-2 left-1/2 transform -translate-x-1/2 
                 bg-gray-800 text-white text-xs rounded py-1 px-2 opacity-0 
                 group-hover:opacity-100 transition-opacity duration-200 pointer-events-none"
        >
          Upload Attachment
        </span>
      </div>

      <!-- Print Attendance Button -->
      <a 
        :href="`/activities/${activityProp.id}/print-attendance`" 
        target="_blank"
        class="flex items-center justify-center bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg shadow focus:outline-none focus:ring-2 focus:ring-green-400 transition duration-200"
      >
        <!-- Icon -->
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 9h12M6 13h12M8 17h8M5 5h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z" />
        </svg>
        <span>Attendace Sheet</span>
      </a>
    </div>
        
      </div>
      <!-- Attachments List -->
      <div v-if="attachments.length > 0" class="space-y-2">
        <div 
          v-for="attachment in attachments" 
          :key="attachment.id"
          class="flex items-center justify-between p-3 border rounded-lg hover:bg-gray-50 bg-white"
        >
          <div class="flex items-center gap-3 flex-1 min-w-0">
            <!-- File Icon -->
            <div class="flex-shrink-0">
              <svg class="w-8 h-8 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
              </svg>
            </div>
            <!-- File Info -->
            <div class="flex-1 min-w-0">
              <p class="font-medium text-gray-900 truncate text-base">{{ attachment.name }}
                <span v-if="attachment.revision" class="ml-2 text-sm text-gray-500">
      (Rev. {{ attachment.revision }})
    </span>
              </p>
              <p class="text-sm text-gray-500">{{ attachment.size || 'Unknown size' }}
               
              <span v-if="attachment.updated_at" class="ml-2">
      • Updated: {{ formatDateTime(attachment.updated_at) }}
    </span>
              </p>

              <div class="flex gap-2 mt-1">
                
                <span v-if="attachment.comments_count > 0" class="text-xs bg-orange-100 text-orange-700 px-2 py-1 rounded">💬 {{ attachment.comments_count }}</span>
              </div>
            </div>
          </div>
          <!-- Action Buttons -->
          <div class="flex gap-2 ml-4">
            <button @click="viewAttachment(attachment)"
              class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg shadow text-sm flex items-center gap-2"
              title="View Document & Comments"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
              </svg>
              View
            </button>
            <button 
              @click="openRevisionModal(attachment)"
              class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg shadow text-sm flex items-center gap-2"
              title="Upload Revision"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4-4m0 0l-4 4m4-4v12"></path>
              </svg>
              Upload Revision
            </button>
            <button v-if="attachment.has_document"
              @click="downloadDocument(attachment)"
              class="bg-blue-200 hover:bg-blue-300 text-blue-900 px-4 py-2 rounded-lg shadow text-sm"
              title="Download as HTML"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
              </svg>
              Download
            </button>
            <button @click="deleteAttachment(attachment.id)"
              class="bg-red-600 hover:bg-red-800 text-white px-4 py-2 rounded-lg shadow text-sm"
              title="Delete"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
              </svg>
              Delete
            </button>
          </div>
        </div>
      </div>
      <div v-else class="text-center py-8 text-gray-500 text-sm">
        <svg class="w-16 h-16 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
        </svg>
        <p class="text-lg font-medium">No attachments yet</p>
        <p class="text-base mt-2">Upload files or generate default documents</p>
      </div>
    </div>
    <!-- Upload Modal -->
    <div v-if="showUploadModal" class="fixed inset-0 flex items-center justify-center bg-gray-900 bg-opacity-50 z-50">
      <div class="bg-white p-6 rounded-lg shadow-lg max-w-md w-full relative">
        <button @click="closeUploadModal" class="absolute top-2 right-3 text-white hover:bg-blue-700 ">X</button>
        <h2 class="text-lg font-semibold mb-4">Upload Attachment</h2>
 
        <div class="mb-4">
          <label class="block text-sm font-medium text-gray-700 mb-2">
            Document Name
          </label>
          <input
            type="text"
            v-model="newAttachmentName"
            placeholder="Enter document name"
            class="block w-full text-sm border rounded p-2"
          />
        </div>
        <div class="mb-4">
          <label class="block text-sm font-medium text-gray-700 mb-2">
            Select PDF File
          </label>
          <input 
            type="file" 
            @change="handleFileSelect"
            ref="fileInput"
            class="block w-full text-sm border rounded p-2"
            accept=".pdf"
          />
          <p v-if="selectedFile" class="mt-2 text-sm text-gray-600">
            Selected: {{ selectedFile.name }}
          </p>
        </div>
        <div class="flex justify-end gap-2 mt-4">
          <button @click="closeUploadModal" class="px-4 py-2 rounded-lg bg-gray-300 font-semibold">Cancel</button>
          <button 
            @click="uploadFile" 
            :disabled="!selectedFile || uploading || !newAttachmentName || !isPdfSelected"
            class="px-4 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700 disabled:bg-gray-400 font-semibold"
          >
            {{ uploading ? 'Uploading...' : 'Upload' }}
          </button>
        </div>
      </div>
    </div>
    
<!-- Revision Upload Modal -->
<div v-if="showRevisionModal" class="fixed inset-0 flex items-center justify-center bg-gray-900 bg-opacity-50 z-50">
  <div class="bg-white p-6 rounded-lg shadow-lg max-w-md w-full relative">
    <button @click="closeRevisionModal" class="absolute top-2 right-3 text-white hover:bg-blue-700 ">X</button>
    <h2 class="text-lg font-semibold mb-4">Upload Revision for "{{ selectedAttachment?.name }}"</h2>
    <div class="mb-4">
      <label class="block text-sm font-medium text-gray-700 mb-2">
        Select New Version (PDF Only)
      </label>
      <input 
        type="file" 
        @change="handleFileSelect"
        ref="revisionFileInput"
        class="block w-full text-sm border rounded p-2"
        accept=".pdf"
      />
      <p v-if="selectedFile" class="mt-2 text-sm text-gray-600">
        Selected: {{ selectedFile.name }}
      </p>
    </div>
    <div class="flex justify-end gap-2 mt-4">
      <button @click="closeRevisionModal" class="px-4 py-2 rounded-lg bg-gray-300 font-semibold">Cancel</button>
      <button 
        @click="() => uploadRevision(selectedAttachment)"
        :disabled="!selectedFile || uploading || !isPdfSelected"
        class="px-4 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700 disabled:bg-gray-400 font-semibold"
      >
        {{ uploading ? 'Uploading...' : 'Upload Revision' }}
      </button>

    </div>
  </div>
</div>

  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'

const props = defineProps({
  activityProp: {
    type: Object,
    required: true
  },
  defaultAttachments: {
    type: Array,
    default: () => []
  }
})

// State
const attachments = ref(
  Array.isArray(props.defaultAttachments) 
    ? props.defaultAttachments.map(att => ({
        id: att?.id,
        name: att?.name || 'Unknown',
        size: att?.size || '0 Bytes',
        template_type: att?.template_type || 'general',
        comments_count: 0,
        has_document: false
      }))
    : []
)

const viewingAttachment = ref(null)
const attachmentComments = ref([])
const loadingComments = ref(false)
const loadingPreview = ref(false)
const previewError = ref(null)
const documentContent = ref(null)
const newComment = ref('')
const submittingComment = ref(false)
const generatingDocId = ref(null)
const showUploadModal = ref(false)
const selectedFile = ref(null)
const uploading = ref(false)
const fileInput = ref(null)
const zoomLevel = ref(1)
const showRevisionModal = ref(false)
const selectedAttachment = ref(null)
const revisionFileInput = ref(null)
const newAttachmentName = ref('')
// Computed
const statusClass = computed(() => {
  const status = props.activityProp.status?.toLowerCase()
  return {
    'pending': 'text-yellow-600 bg-yellow-100 px-2 py-1 rounded',
    'completed': 'text-green-600 bg-green-100 px-2 py-1 rounded',
    'cancelled': 'text-red-600 bg-red-100 px-2 py-1 rounded',
  }[status] || 'text-gray-600'
})

// Lifecycle
onMounted(() => {
  fetchAttachmentsStatus()
})

// Methods

const handleRevisionModal = (attachment) => {
  selectedAttachment.value = attachment
  showRevisionModal.value = true
}
const openRevisionModal = (attachment) => {
  selectedAttachment.value = attachment
  showRevisionModal.value = true
}
const closeRevisionModal = () => {
  showRevisionModal.value = false
  selectedAttachment.value = null
  selectedFile.value = null
  if (revisionFileInput.value) {
    revisionFileInput.value.value = ''
  }
}
const fetchAttachmentsStatus = async () => {
  for (const attachment of attachments.value) {
    try {
      const response = await fetch(`/api/attachments/${attachment.id}/status`)
      const data = await response.json()
      attachment.comments_count = data.comments_count || 0
      attachment.has_document = data.has_document || false
    } catch (error) {
      console.error('Error fetching attachment status:', error)
    }
  }
}

const generateDocument = async (attachment) => {
  const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
  if (!csrfToken) {
    alert('CSRF token missing. Please refresh the page.')
    return
  }
  
  generatingDocId.value = attachment.id
  
  try {
    const response = await fetch('/api/documents/generate', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': csrfToken.content,
      },
      body: JSON.stringify({
        activity_id: props.activityProp.id,
        attachment_id: attachment.id,
        attachment_name: attachment.name,
        template_type: attachment.template_type
      })
    })

    const data = await response.json()
    
    if (data.success) {
      attachment.has_document = true
      alert('Document generated successfully! ✅')
      // Automatically open the document
      await viewAttachment(attachment)
    } else {
      throw new Error(data.message || 'Failed to generate document')
    }
  } catch (error) {
    console.error('Error:', error)
    alert('Failed to generate document: ' + error.message)
  } finally {
    generatingDocId.value = null
  }
}


function viewAttachment(attachment) {
  // Use activityProp id (route-model binding expects activity id in URL)
  const activityId = props.activityProp.id
  let url = `/activities/${activityId}/attachments/${attachment.id}/view`

  if (attachment.revision) {
    url += `?revision=${attachment.revision}`
  }
  // Open in a new tab so the viewer loads independently
  window.location.href = url;
}


const downloadDocument = async (attachment) => {
  try {
    const response = await fetch(`/api/attachments/${attachment.id}/preview`)
    const data = await response.json()
    
    if (data.success && data.content) {
      const htmlContent = `
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>${attachment.name}</title>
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
${data.content}
</body>
</html>
      `
      
      const blob = new Blob([htmlContent], { type: 'text/html' })
      const url = window.URL.createObjectURL(blob)
      const a = document.createElement('a')
      a.href = url
      a.download = attachment.name.replace(/\.[^/.]+$/, '') + '.html'
      document.body.appendChild(a)
      a.click()
      document.body.removeChild(a)
      window.URL.revokeObjectURL(url)
      
      alert('Document downloaded! ✅')
    } else {
      alert('Document not generated yet. Please generate it first.')
    }
  } catch (error) {
    console.error('Download error:', error)
    alert('Failed to download document')
  }
}

const printDocument = () => {
  if (!documentContent.value) return
  
  const printWindow = window.open('', '_blank')
  printWindow.document.write(`
    <!DOCTYPE html>
    <html>
    <head>
        <title>Print - ${viewingAttachment.value.name}</title>
        <style>
            @page { size: letter; margin: 1in; }
            body { font-family: 'Times New Roman', Times, serif; font-size: 12pt; line-height: 1.6; }
            table { width: 100%; border-collapse: collapse; page-break-inside: avoid; }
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

const closeViewModal = () => {
  viewingAttachment.value = null
  attachmentComments.value = []
  documentContent.value = null
  newComment.value = ''
  zoomLevel.value = 1
}

const fetchComments = async (attachmentId) => {
  loadingComments.value = true
  try {
    const response = await fetch(`/api/attachments/${attachmentId}/comments`)
    const data = await response.json()
    attachmentComments.value = data.comments || []
  } catch (error) {
    console.error('Error fetching comments:', error)
    attachmentComments.value = []
  } finally {
    loadingComments.value = false
  }
}

const addComment = async () => {
  if (!newComment.value.trim()) return
  
  submittingComment.value = true
  const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
  
  try {
    const response = await fetch(`/api/attachments/${viewingAttachment.value.id}/comments`, {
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
      attachmentComments.value.unshift(data.comment)
      newComment.value = ''
      
      const attachment = attachments.value.find(a => a.id === viewingAttachment.value.id)
      if (attachment) {
        attachment.comments_count++
        viewingAttachment.value.comments_count++
      }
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
  
  const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
  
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
      attachmentComments.value = attachmentComments.value.filter(c => c.id !== commentId)
      
      const attachment = attachments.value.find(a => a.id === viewingAttachment.value.id)

      if (attachment && attachment.comments_count > 0) {
        attachment.comments_count--
        if (viewingAttachment.value.comments_count > 0) {
          viewingAttachment.value.comments_count--
        }
      }
    } else {
      throw new Error(data.message || 'Failed to delete comment')
    }
  } catch (error) {
    console.error('Error deleting comment:', error)
    alert('Failed to delete comment: ' + error.message)
  }
}

const formatDate = (date) => {
  if (!date) return 'N/A';
  return new Date(date).toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  });
};

const formatDateTime = (datetime) => {
  if (!datetime) return 'N/A';
  return new Date(datetime).toLocaleString('en-US', {
    year: 'numeric',
    month: 'short',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  });
};


const formatFileSize = (bytes) => {
if (!bytes) return '0 Bytes'
  const k = 1024
  const sizes = ['Bytes', 'KB', 'MB', 'GB']
  const i = Math.floor(Math.log(bytes) / Math.log(k))
  return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i]
}

const determineTemplateFromFilename = (filename) => {
  const name = filename.toLowerCase()
  if (name.includes('attendance')) return 'attendance'
  if (name.includes('minutes')) return 'minutes'
  if (name.includes('report')) return 'report'
  if (name.includes('agenda')) return 'agenda'
  return 'general'
}
//Computed property to check file selected
const isPdfSelected = computed(() => {
  return selectedFile.value && selectedFile.value.type === 'application/pdf'
})

const handleFileSelect = (event) => {
  selectedFile.value = event.target.files[0]
}

const closeUploadModal = () => {
  showUploadModal.value = false
  selectedFile.value = null
  newAttachmentName.value = ''
  if (fileInput.value) {
    fileInput.value.value = ''
    }
}


const uploadFile = async () => {
  if (!selectedFile.value) return;

  uploading.value = true;
  const formData = new FormData();
  formData.append('file', selectedFile.value);
  formData.append('name', newAttachmentName.value)

  try {
    const response = await fetch(`/api/activities/${props.activityProp.id}/attachments`, {
      method: 'POST',
      headers: {
        'Accept': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
      },
      body: formData
    });

    if (!response.ok) {
      const errorText = await response.text();
      throw new Error(`Upload failed with status ${response.status}: ${errorText}`);
    }

    const data = await response.json();

    if (data.success && data.attachment) {
      const templateType = determineTemplateFromFilename(data.attachment.name);
      attachments.value.push({
        id: data.attachment.id,
        name: data.attachment.name,
        size: formatFileSize(data.attachment.size),
        template_type: templateType,
        comments_count: 0,
        has_document: false
      });

      alert('File uploaded successfully! ✅');
      closeUploadModal();
    } else {
      throw new Error('Invalid response from server');
    }
  } catch (error) {
    console.error('Upload error:', error);
    alert('Failed to upload file: ' + error.message);
  } finally {
    uploading.value = false;
  }
};


const uploadRevision = async (attachment) => {
  if (!selectedFile.value) {
    alert('Please select a PDF  file to upload as a revision.');
    return;
  }

  const formData = new FormData();
  formData.append('file', selectedFile.value);
  formData.append('is_revision', true);

  try {
    const response = await fetch(`/api/attachments/${attachment.id}/revisions`, {
      method: 'POST',
      headers: {
        'Accept': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
      },
      body: formData
    });

    if (!response.ok) {
      const errorText = await response.text();
      console.error('Upload failed:', errorText);
      alert(`Upload failed: ${errorText}`);
      throw new Error(`Upload failed with status ${response.status}: ${errorText}`);
    }

    const data = await response.json();

    if (data.success && data.attachment) {
      Object.assign(attachment, {
        revision: data.attachment.revision,
        size: formatFileSize(data.attachment.size),
        updated_at: data.attachment.updated_at
      });

      alert('Revision uploaded successfully! ✅');
      closeRevisionModal();
    } else {
      console.error('Invalid response from server:', data);
      alert('Failed to upload revision: Invalid response from server.');
    }
  } catch (error) {
    console.error('Revision upload error:', error);
    alert('Failed to upload revision: ' + error.message);
  } finally {  // ADDED finally block
    uploading.value = false;
  }
};

const deleteAttachment = async (id) => {
  if (!confirm('Are you sure you want to delete this attachment? All associated documents and comments will be deleted.')) return;

  const csrfToken = document.querySelector('meta[name="csrf-token"]');
  if (!csrfToken) {
    alert('CSRF token missing. Please refresh the page.');
    return;
  }

  try {
    const response = await fetch(`/api/attachments/${id}`, {
      method: 'DELETE',
      headers: {
        'Accept': 'application/json',
        'X-CSRF-TOKEN': csrfToken.content
      }
    });

    if (response.ok) {
      attachments.value = attachments.value.filter(a => a.id !== id);
      alert('Attachment deleted successfully! ✅');
    } else {
      throw new Error('Delete failed');
    }
  } catch (error) {
    console.error('Delete error:', error);
    alert('Failed to delete attachment ❌');
  }
};



const backToList = () => {
window.location.href = '/meetings'
}
</script>
<style scoped>
.document-preview {
  font-family: 'Times New Roman', Times, serif;
  font-size: 12pt;
  line-height: 1.6;
}

.document-preview table {
  border-collapse: collapse;
  width: 100%;
}

.document-preview table th,
.document-preview table td {
  border: 1px solid #000;
  padding: 8px;
}

.document-preview h1 {
  font-size: 24pt;
  margin-bottom: 1em;
}

.document-preview h2 {
  font-size: 18pt;
  margin-top: 1em;
  margin-bottom: 0.5em;
}

.document-preview h3 {
  font-size: 14pt;
  margin-top: 0.8em;
  margin-bottom: 0.4em;
}
</style>