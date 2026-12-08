@extends('layouts.admin')

@section('title', 'Dispute Register')
@section('page-title', 'Dispute Register')
@section('page-sub', 'Raise and track workplace grievances')

@section('content')
<style>
.dispute-form-popoup{
    gap: 10px;
    display: flex;
    flex-direction: column;
}

@media (max-width: 767px) {

  .leave-table thead {
    display: none;
  }

  .leave-table,
  .leave-table tbody,
  .leave-table tr,
  .leave-table td {
    display: block;
    width: 100%;
  }

  .leave-table tr {
    background: #fff;
    border-radius: 10px;
    padding: 12px;
    margin-bottom: 15px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
  }

  .leave-table td {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    padding: 8px 0;
    font-size: 13px;
    border-bottom: 1px solid #eee;
    gap: 10px;
  }

  .leave-table td:last-child {
    border-bottom: none;
  }

  .leave-table td::before {
    content: attr(data-label);
    font-weight: 600;
    color: #666;
    min-width: 100px;
  }

  .leave-table td > * {
    text-align: right;
  }

  /* better for text fields */
  .leave-table td[data-label="Subject"],
  .leave-table td[data-label="Actions"] {
    /* flex-direction: column; */
    align-items: flex-start;
  }

  .leave-table td[data-label="Subject"] > *,
  .leave-table td[data-label="Actions"] > * {
    text-align: left;
  }
}

@media(max-width:575px){
      .modal-body {
    padding: 14px;
  }
  .modal-footer {
      padding: 16px 14px;
  }
  .btn {
      padding: 9px 14px;
  }
}

</style>


<div class="page-hdr">
  <div class="page-hdr-left">
    <h1>Dispute Register</h1>
    <p>Raise and track your workplace grievances</p>
  </div>
  {{-- @if(auth()->user()->role_id == 1 || optional($modulePermission)->add) --}}


  <button class="btn btn-yellow" onclick="openModal('raiseDisputeModal')">+ Raise Dispute</button>

</div>

<div class="card">
  <div class="card-hdr">
    <span class="card-hdr-title">My Disputes ({{ $disputes->total() }})</span>
  </div>
  <div class="card-body">
    <div class="tbl-wrap">
      <table class="leave-table">
        <thead>
          <tr>
            <th>Reference</th>
            <th>Subject</th>
            <th>Type</th>
            <th>Raised On</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($disputes as $dispute)
          <tr>
            <td data-label="Reference"><code style="font-size:12px;">{{ $dispute->reference }}</code></td>
            <td data-label="Subject">{{ Str::limit($dispute->subject, 40) }}</td>
            <td data-label="Type"><span class="badge badge-blue">{{ ucfirst(str_replace('_', ' ', $dispute->type)) }}</span></td>
            <td data-label="Raised On">{{ $dispute->raised_at->format('d M Y') }}</td>
            <td data-label="Status">
              @if($dispute->status === 'open')
                <span class="badge badge-yellow">📂 Open</span>
              @elseif($dispute->status === 'under_review')
                <span class="badge badge-blue">🔍 Under Review</span>
              @elseif($dispute->status === 'resolved')
                <span class="badge badge-green">✅ Resolved</span>
              @elseif($dispute->status === 'escalated')
                <span class="badge badge-red">⬆️ Escalated</span>
              @endif
            </td>
            <td data-label="Actions">
               <button class="chat" onclick="openChatModal({{ $dispute->id }})">Chat</button>          
             
                 <a href="{{ route('staff.my_disputes.show', $dispute) }}" class="btn btn-outline btn-xs">View Details</a>
              
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="6" style="text-align:center;padding:30px;color:var(--muted);">
              No disputes raised yet. Click "Raise Dispute" to submit a grievance.
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    @if($disputes->hasPages())
    <div style="margin-top:18px;">
      {{ $disputes->links() }}
    </div>
    @endif
  </div>
</div>

{{-- Raise Dispute Modal --}}
<div class="modal-overlay" id="raiseDisputeModal">
  <div class="modal">
    <div class="modal-hdr">
      <h3>Raise a Dispute</h3>
      <span class="modal-close" onclick="closeModal('raiseDisputeModal')">&times;</span>
    </div>
    <form method="POST" action="{{ route('staff.my_disputes.store') }}">
      @csrf
      <div class="modal-body">
        <div class="form-grid dispute-form-popoup">
          <div class="field">
            <label class="lbl">Dispute Type <span style="color:var(--red);">*</span></label>
            <select name="type" required>
              <option value="">Select Type</option>
              <option value="salary">Salary Issue</option>
              <option value="conduct">Workplace Conduct</option>
              <option value="posh">POSH Complaint</option>
              <option value="fnf">Full & Final Settlement</option>
              <option value="general">General Grievance</option>
            </select>
          </div>
          <div class="field span2">
            <label class="lbl">Subject <span style="color:var(--red);">*</span></label>
            <input type="text" name="subject" required placeholder="Brief subject of your dispute" maxlength="200">
          </div>
          <div class="field span2">
            <label class="lbl">Description <span style="color:var(--red);">*</span></label>
            <textarea name="description" rows="5" required placeholder="Please describe your dispute in detail..." maxlength="2000"></textarea>
          </div>
        </div>
        <div style="margin-top:12px;padding:12px;background:var(--bg);border-radius:6px;font-size:12px;color:var(--muted);">
          ⚠️ <strong>Note:</strong> Your dispute will be reviewed by the HR team. Please provide accurate and honest information.
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline" onclick="closeModal('raiseDisputeModal')">Cancel</button>
        <button type="submit" class="btn btn-primary">Submit Dispute</button>
      </div>
    </form>
  </div>
</div>


{{-- Chat Modal --}}
<div class="modal-overlay" id="chatModal" style="display: none;">
  <div class="modal" style="width: 90%; max-width: 700px; height: 80vh; display: flex; flex-direction: column;">
    <div class="modal-hdr" style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--border); padding: 16px;">
      <h3 id="chatModalTitle" style="margin: 0;">Chat</h3>
      <span class="modal-close" onclick="closeChatModal()" style="cursor: pointer; font-size: 24px;">&times;</span>
    </div>

    <div id="chatMessages" style="flex: 1; overflow-y: auto; padding: 16px; background: #f9f9f9; border: 1px solid #e5e7eb; border-radius: 8px; margin-bottom: 16px; display: flex; flex-direction: column; gap: 12px;">
      <div style="text-align: center; color: #999; padding: 20px;">Loading messages...</div>
    </div>

    <form id="chatForm" style="display: flex; gap: 8px; margin-bottom: 16px;">
      <input type="file" id="fileInput" multiple style="display: none;" accept="*/*">
      <input type="text" id="messageInput" placeholder="Type your message..." style="flex: 1; padding: 10px; border: 1px solid var(--border); border-radius: 6px; font-size: 14px;" required>
      {{-- <button type="button" class="btn btn-sm" onclick="triggerFileInput()" style="padding: 10px 15px;" title="Attach files">📎</button> --}}
      <button type="submit" class="btn btn-primary btn-sm" style="padding: 10px 20px;">Send</button>
    </form>

    <div id="selectedFiles" style="display: none; margin-bottom: 10px; padding: 8px; background: #f0f0f0; border-radius: 6px;">
      <div style="font-size: 12px; color: #666; margin-bottom: 8px;">Selected files:</div>
      <div id="fileList" style="display: flex; flex-wrap: wrap; gap: 8px;"></div>
    </div>

    <div id="uploadProgress" style="display: none; margin-bottom: 10px; padding: 8px; background: #e8f4f8; border-radius: 6px; border: 1px solid #b3d9e6;">
      <div style="font-size: 12px; color: #0066cc;">Uploading files...</div>
      <div id="progressBar" style="width: 100%; height: 6px; background: #ddd; border-radius: 3px; margin-top: 4px;">
        <div id="progressFill" style="width: 0%; height: 100%; background: #0066cc; border-radius: 3px; transition: width 0.3s;"></div>
      </div>
    </div>
  </div>
</div>

<style>
  .chat-message {
    display: flex;
    gap: 10px;
    margin-bottom: 12px;
    animation: slideIn 0.3s ease;
  }

  @keyframes slideIn {
    from {
      opacity: 0;
      transform: translateY(10px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  .chat-avatar {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: var(--primary);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 12px;
    flex-shrink: 0;
  }

  .chat-content {
    flex: 1;
  }

  .chat-header {
    display: flex;
    gap: 8px;
    align-items: center;
    margin-bottom: 4px;
    font-size: 13px;
  }

  .chat-user-name {
    font-weight: 600;
    color: #111827;
  }

  .chat-timestamp {
    color: #999;
    font-size: 11px;
  }

  .chat-edited-badge {
    color: #666;
    font-size: 11px;
    font-style: italic;
  }

  .chat-text {
    background: white;
    padding: 10px 12px;
    border-radius: 8px;
    border: 1px solid #e5e7eb;
    word-wrap: break-word;
    line-height: 1.4;
  }

  .chat-attachments {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: 8px;
  }

  .chat-attachment {
    display: flex;
    align-items: center;
    gap: 6px;
    padding: 6px 10px;
    background: #f3f4f6;
    border-radius: 6px;
    font-size: 12px;
    text-decoration: none;
    color: var(--primary);
    border: 1px solid #e5e7eb;
  }

  .chat-attachment:hover {
    background: #e5e7eb;
  }

  .chat-actions {
    display: flex;
    gap: 6px;
    margin-top: 6px;
    font-size: 12px;
  }

  .chat-action-btn {
    background: none;
    border: none;
    color: var(--primary);
    cursor: pointer;
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 11px;
  }

  .chat-action-btn:hover {
    background: #f3f4f6;
  }

  .chat-action-btn:disabled {
    opacity: 0.5;
    cursor: not-allowed;
  }

  .file-item {
    display: flex;
    align-items: center;
    gap: 6px;
    padding: 6px 10px;
    background: white;
    border-radius: 4px;
    font-size: 12px;
    border: 1px solid #e5e7eb;
  }

  .file-item-close {
    cursor: pointer;
    color: #d32f2f;
    font-weight: bold;
  }
</style>

<script>
  let currentDisputeId = null;
  let selectedFiles = [];
  let messageRefreshInterval = null;

  const chatsUrlTemplate = "{{ route('staff.my_disputes.chats.index', ['dispute' => '__ID__']) }}";
 
  const chatStoreUrl =
    "{{ route('staff.my_disputes.chats.store', ['dispute' => '__ID__']) }}";
  const chatUpdateUrl =
    "{{ route('staff.my_disputes.chats.update', ['dispute' => '__DISPUTE__', 'chat' => '__CHAT__']) }}";

  const chatDeleteUrl =
    "{{ route('staff.my_disputes.chats.destroy', ['dispute' => '__DISPUTE__', 'chat' => '__CHAT__']) }}";

  function openChatModal(disputeId) {
    currentDisputeId = disputeId;
    document.getElementById('chatModal').style.display = 'flex';
    document.getElementById('chatModal').style.justifyContent = 'center';
    document.getElementById('chatModal').style.alignItems = 'center';
   lastMessageId = 0;
    loadMessages();
    messageRefreshInterval = setInterval(loadMessages, 2000); // Auto-refresh every 2 seconds
  }

  function closeChatModal() {
    document.getElementById('chatModal').style.display = 'none';
    currentDisputeId = null;
    selectedFiles = [];
    document.getElementById('messageInput').value = '';
    document.getElementById('selectedFiles').style.display = 'none';
    document.getElementById('fileList').innerHTML = '';
    if (messageRefreshInterval) {
      clearInterval(messageRefreshInterval);
    }
  }

  function triggerFileInput() {
    document.getElementById('fileInput').click();
  }

  document.getElementById('fileInput').addEventListener('change', function(e) {
    selectedFiles = Array.from(e.target.files);
    updateFileDisplay();
  });

  function updateFileDisplay() {
    const fileList = document.getElementById('fileList');
    const selectedFilesDiv = document.getElementById('selectedFiles');

    if (selectedFiles.length === 0) {
      selectedFilesDiv.style.display = 'none';
      fileList.innerHTML = '';
      return;
    }

    selectedFilesDiv.style.display = 'block';
    fileList.innerHTML = selectedFiles.map((file, index) => `
      <div class="file-item">
        <span>📄 ${file.name} (${(file.size / 1024).toFixed(2)} KB)</span>
        <span class="file-item-close" onclick="removeFile(${index})">✕</span>
      </div>
    `).join('');
  }

  function removeFile(index) {
    selectedFiles.splice(index, 1);
    updateFileDisplay();
    document.getElementById('fileInput').value = '';
  }
  
  let lastMessageId = 0;
  let firstLoad = true;

  function loadMessages() {
      if (!currentDisputeId) return;

      const url = firstLoad
          ? chatsUrlTemplate.replace('__ID__', currentDisputeId)
          : chatsUrlTemplate.replace('__ID__', currentDisputeId) + '?last_id=' + lastMessageId;

      fetch(url, {
          headers: {
              'Accept': 'application/json'
          }
      })
      .then(response => response.json())
      .then(data => {

          if (!data.success) return;

          if (firstLoad) {

              // show all messages
              renderMessages(data.chats);

              firstLoad = false;

          } else {

              // append only new messages
              data.chats.forEach(chat => {
                  appendMessage(chat);
              });

          }

          if (data.chats.length > 0) {
          
              lastMessageId = data.chats[data.chats.length - 1].id;
          }

      })
      .catch(error => {
          console.error('Error loading messages:', error);
      });
  }

  function appendMessage(chat) {
    const container = document.getElementById('chatMessages');

    container.insertAdjacentHTML('beforeend', `
        <div class="message">
            <strong>${chat.user_name}</strong>
            <p>${chat.message}</p>
            <small>${chat.created_at}</small>
        </div>
    `);
}


  function renderMessages(chats) {
    const container = document.getElementById('chatMessages');
    
    if (chats.length === 0) {
      container.innerHTML = '<div style="text-align: center; color: #999; padding: 20px;">No messages yet. Start the conversation!</div>';
      return;
    }

    const userId = parseInt(document.querySelector('[data-user-id]')?.dataset.userId || '0');

    container.innerHTML = chats.map(chat => {
      const isOwn = chat.user_id === userId;
      const attachmentsHtml = chat.attachments && chat.attachments.length > 0
        ? `<div class="chat-attachments">${chat.attachments.map(att => 
            `<a href="${att.path}" target="_blank" class="chat-attachment" download>
              📎 ${att.name} (${(att.size / 1024).toFixed(2)} KB)
            </a>`
          ).join('')}</div>`
        : '';

      const actionsHtml = isOwn
        ? `<div class="chat-actions">
            ${chat.is_editable ? `<button class="chat-action-btn" onclick="editMessage(${chat.id})">Edit</button>` : ''}
            <button class="chat-action-btn" onclick="deleteMessage(${chat.id})">Delete</button>
          </div>`
        : '';

      return `
        <div class="chat-message">
          <div class="chat-avatar">${chat.user_avatar}</div>
          <div class="chat-content">
            <div class="chat-header">
              <span class="chat-user-name">${chat.user_name}</span>
              <span class="chat-timestamp">${formatTime(chat.created_at)}</span>
              ${chat.edited_at ? `<span class="chat-edited-badge">(edited ${formatTime(chat.edited_at)})</span>` : ''}
            </div>
            <div class="chat-text">${escapeHtml(chat.message)}</div>
            ${attachmentsHtml}
            ${actionsHtml}
          </div>
        </div>
      `;
    }).join('');

    // Scroll to bottom
    container.scrollTop = container.scrollHeight;
  }

  function formatTime(datetime) {
    const date = new Date(datetime);
    const today = new Date();
    
    if (date.toDateString() === today.toDateString()) {
      return date.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' });
    }
    
    return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' });
  }

  function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
  }

  function editMessage(chatId) {

    const newMessage = prompt('Edit your message:');

    if (newMessage && newMessage.trim()) {

        const url = chatUpdateUrl
            .replace('__DISPUTE__', currentDisputeId)
            .replace('__CHAT__', chatId);

        fetch(url, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                message: newMessage
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                loadMessages();
            } else {
                alert(data.error || 'Failed to update message');
            }
        })
        .catch(error => {
            console.error('Error updating message:', error);
        });
    }
  }

  function deleteMessage(chatId) {

    if (confirm('Are you sure you want to delete this message?')) {

        const url = chatDeleteUrl
            .replace('__DISPUTE__', currentDisputeId)
            .replace('__CHAT__', chatId);

        fetch(url, {
            method: 'DELETE',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                loadMessages();
            } else {
                alert(data.error || 'Failed to delete message');
            }
        })
        .catch(error => {
            console.error('Error deleting message:', error);
        });
    }
  }

  document.getElementById('chatForm').addEventListener('submit', async function(e) {
    e.preventDefault();

    const message = document.getElementById('messageInput').value.trim();
    if (!message && selectedFiles.length === 0) {
      alert('Please enter a message or select files');
      return;
    }

    const formData = new FormData();
    formData.append('message', message);

    selectedFiles.forEach(file => {
      formData.append('attachments[]', file);
    });

    // Show upload progress
    if (selectedFiles.length > 0) {
      document.getElementById('uploadProgress').style.display = 'block';
    }

    try {
      const xhr = new XMLHttpRequest();

      xhr.upload.addEventListener('progress', function(e) {
        if (e.lengthComputable) {
          const percentComplete = (e.loaded / e.total) * 100;
          document.getElementById('progressFill').style.width = percentComplete + '%';
        }
      });

      xhr.addEventListener('load', function() {
        document.getElementById('uploadProgress').style.display = 'none';

        if (xhr.status === 200) {
          const data = JSON.parse(xhr.responseText);
          if (data.success) {
            document.getElementById('messageInput').value = '';
            selectedFiles = [];
            document.getElementById('fileInput').value = '';
            updateFileDisplay();
            loadMessages();
          } else {
            alert(data.error || 'Failed to send message');
          }
        } else {
          alert('Error sending message. Status: ' + xhr.status);
        }
      });

      xhr.addEventListener('error', function() {
        document.getElementById('uploadProgress').style.display = 'none';
        alert('Error sending message');
      });

      const url = chatStoreUrl.replace('__ID__', currentDisputeId);
      
      console.log(url);

      xhr.open('POST', url);

      xhr.setRequestHeader(
          'X-CSRF-TOKEN',
          document.querySelector('meta[name="csrf-token"]').content
      );

      xhr.setRequestHeader(
          'Accept',
          'application/json'
      );

      xhr.send(formData);
    } catch (error) {
      console.error('Error sending message:', error);
      alert('Error sending message');
    }
  });

  // Add user ID to DOM for access in JavaScript
  if (!document.querySelector('[data-user-id]')) {
    const userIdSpan = document.createElement('span');
    userIdSpan.setAttribute('data-user-id', '{{ auth()->user()->id }}');
    userIdSpan.style.display = 'none';
    document.body.appendChild(userIdSpan);
  }
</script>
@endsection
