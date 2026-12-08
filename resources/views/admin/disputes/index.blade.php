@extends('layouts.admin')

@section('title', 'Dispute Register')
@section('page-title', 'Dispute Register')
@section('page-sub', 'Track and resolve employee disputes')
<link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">
@section('content')

<style>
    .select2-selection__rendered{
    background: var(--g1);
    border-radius: 7px;
    }
   .select2-container .select2-selection--single {
    height: 38px !important;
    border: 1.5px solid var(--border) !important;
   }

  .select2-container--default .select2-selection--single .select2-selection__placeholder {
    display: flex;
    justify-content: start;
    align-items: center;
    padding: 4px;
  }

  .select2-container--default .select2-selection--single .select2-selection__arrow {
    top: 6px !important;
  }

  /* ================================
   TABLE → CARD (991px and below)
================================ */

@media (max-width: 991px){
    .web-inquiry-search-box{
        grid-template-columns: repeat(2, 1fr) !important;
    }
   .card-02{
      background: transparent;
      box-shadow: none;
    }

    .card-02 .card-body{
      padding: 0;
    }

    .card-02 .card-hdr{
      padding: 14px 0px;
      border-bottom: none;
    }

  .tbl-wrap table,
  .tbl-wrap thead,
  .tbl-wrap tbody,
  .tbl-wrap th,
  .tbl-wrap td,
  .tbl-wrap tr{
    display: block;
    width: 100%;
  }

  /* hide table header */
  .tbl-wrap thead{
    display: none;
  }

  /* each row = card */
  .tbl-wrap tbody tr{
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 14px;
    padding: 16px;
    margin-bottom: 16px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
  }

  .tbl-wrap tbody td{
    border: none;
    padding: 10px 0;
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 14px;
    text-align: right;
    font-size: 14px;
  }

  /* labels */
  .tbl-wrap tbody td::before{
    font-weight: 700;
    color: #111827;
    text-align: left;
    min-width: 60px;
  }

  /* column labels */
  .tbl-wrap tbody td:nth-child(1)::before{
    content: "Reference";
  }

  .tbl-wrap tbody td:nth-child(2)::before{
    content: "Employee";
  }

  .tbl-wrap tbody td:nth-child(3)::before{
    content: "Type";
  }

  .tbl-wrap tbody td:nth-child(4)::before{
    content: "Subject";
  }

  .tbl-wrap tbody td:nth-child(5)::before{
    content: "Raised Date";
  }

  .tbl-wrap tbody td:nth-child(6)::before{
    content: "Status";
  }

  .tbl-wrap tbody td:nth-child(7)::before{
    content: "Actions";
  }

  /* employee alignment */
  .tbl-wrap tbody td:nth-child(2) > div{
   justify-content: flex-end;
        flex-direction: column;
        align-items: end !important;
  }

  /* action button */
  .tbl-wrap .btn{
    width: auto;
    white-space: nowrap;
  }

}

  @media(max-width:575px){
    .form-grid {
      grid-template-columns: 1fr;
    }
    .field.span2 {
      grid-column: span 1;
     }
      .web-inquiry-search-box {
        grid-template-columns: repeat(1, 1fr) !important;
    }
  }

    .web-inquiry-search-box{
      width:100%;
      display:grid;
      grid-template-columns: repeat(4, 1fr);
      gap:10px;
  }

  .web-inquery-search-filter-box{
      display:flex;
      align-items:flex-end;
      gap:15px;
  }

  .web-inquery-filter-btn{
      display:flex;
      gap:10px;
      min-width:220px;
  }

  .web-inquery-filter-btn .btn{
      height:42px;
  }

  .performance-card .field label{
      margin-bottom:6px;
      display:block;
      font-size:12px;
      font-weight:600;
      text-transform:uppercase;
      color:#6b7280;
  }

  .performance-card input,
  .performance-card select{
      width:100%;
      height:42px;
      border:1px solid #d1d5db;
      border-radius:8px;
      padding:0 12px;
  }
</style>

<div class="page-hdr">
  <div class="page-hdr-left">
    <h1>Dispute Register</h1>
    <p>Manage and track employee dispute resolutions</p>
  </div>
   
  <button class="btn btn-yellow" onclick="openModal('addDisputeModal')">+ Log Dispute</button>
 
</div>



    {{-- Success Message --}}
    @if (session('success'))
        <div class="alert alert-success">
            <span>✅ {{ session('success') }}</span>
            <button type="button" class="alert-close" onclick="this.parentElement.remove()">×</button>
        </div>
    @endif

    {{-- Error Message --}}
    @if (session('error'))
        <div class="alert alert-danger">
            <span>❌ {{ session('error') }}</span>
            <button type="button" class="alert-close" onclick="this.parentElement.remove()">×</button>
        </div>
    @endif

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="alert alert-warning">
            <button type="button" class="alert-close" onclick="this.parentElement.remove()">×</button>

            <ul style="margin:0;padding-left:18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
 {{-- ── Filter Card ──────────────────────────────── --}}
    <div class="performance-card" style="margin-bottom: 25px; border-radius:12px; padding: 20px; background: var(--w); box-shadow: var(--shadow);">
        <form method="GET" action="{{ route('admin.disputes.index') }}">
            <div class="web-inquery-search-filter-box">
                <div class="form-grid web-inquiry-search-box" style="align-items: flex-end;">
                    <div class="field">
                        <label class="lbl">Search</label>
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Search Name....">
                    </div>

                    <div class="field">
                      <label class="lbl">Status</label>
                      <select name="status">
                          <option value="">All Status</option>

                          <option value="open"
                              {{ request('status') == 'open' ? 'selected' : '' }}>
                              Open
                          </option>

                          <option value="under_review"
                              {{ request('status') == 'under_review' ? 'selected' : '' }}>
                              Under Review
                          </option>

                          <option value="resolved"
                              {{ request('status') == 'resolved' ? 'selected' : '' }}>
                              Resolved
                          </option>

                          <option value="escalated"
                              {{ request('status') == 'escalated' ? 'selected' : '' }}>
                              Escalated
                          </option>
                      </select>
                  </div>

                    <div class="field">
                      <label class="lbl">Start Date</label>
                      <input type="date" id="start_date" name="start_date"
                          value="{{ request('start_date') }}">
                  </div>

                  <div class="field">
                      <label class="lbl">End Date</label>
                      <input type="date" id="end_date" name="end_date"
                          value="{{ request('end_date') }}">
                  </div>
                </div>
                <div class="web-inquery-filter-btn">
                    <button type="submit" class="btn btn-primary" style="width: 100%; height: 39px; white-space:nowrap; justify-content: center;">
                        Filter
                    </button>
                    <a href="{{ route('admin.disputes.index') }}" class="btn btn-outline"
                        style="width: 100%; height: 39px;  white-space:nowrap; justify-content: center;">
                        🧹 Reset
                    </a>
                </div>
            </div>
        </form>
    </div>

<div class="card card-02">
  <div class="card-hdr">
    <span class="card-hdr-title">Disputes ({{ $disputes->total() }})</span>
  </div>
  <div class="card-body">
    <div class="tbl-wrap">
      <table>
        <thead>
          <tr>
            <th>Reference</th>
            <th>Employee</th>
            <th>Type</th>
            <th>Subject</th>
            {{-- <th>Description</th> --}}
            <th>Raised Date</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach($disputes as $dispute)
          <tr>
            <td><code style="font-size:11px;">{{ $dispute->reference_number }}</code></td>
            <td>
              <div style="display:flex;align-items:center;gap:10px;">
                <span class="av">{{ $dispute->employee->initials ?? 'U' }}</span>
                <div>
                  <div style="font-weight:600;">{{ $dispute->employee->full_name ?? 'Unknown' }}</div>
                </div>
              </div>
            </td>
            <td><span class="badge badge-blue">{{ ucfirst(str_replace('_', ' ', $dispute->type)) }}</span></td>
            <td>{{ Str::limit($dispute->subject, 40) }}</td>
            {{-- <td>
              <div style="max-width:250px;" title="{{ $dispute->description }}">
                {{ Str::limit(strip_tags($dispute->description), 60) }}
              </div>
            </td> --}}
            <td>{{ $dispute->raised_at?->format('d M Y') ?? 'N/A' }}</td>
            <td>
              @if($dispute->status === 'open')
                <span class="badge badge-yellow">📂 Open</span>
              @elseif($dispute->status === 'under_review')
                <span class="badge badge-orange">🔍 Under Review</span>
              @elseif($dispute->status === 'resolved')
                <span class="badge badge-green">✅ Resolved</span>
              @else
                <span class="badge badge-red">⬆️ Escalated</span>
              @endif
            </td>
            <td>    
              <div>
                  <button class="chat btn btn-success btn-sm" onclick="openChatModal({{ $dispute->id }})">Chat</button>          
                  @if(\App\Helpers\PermissionHelper::checkPermission('disputes', 'view'))
                    <a href="{{ route($panel.'.disputes.show', $dispute) }}" class="btn btn-outline btn-xs">👁️ View</a>
                  @endif
              </div>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <div style="margin-top:18px;">
      {{ $disputes->links() }}
    </div>
  </div>
</div>

{{-- Add Dispute Modal --}}
<div class="modal-overlay" id="addDisputeModal">
  <div class="modal">
    <div class="modal-hdr">
      <h3>Log New Dispute</h3>
      <span class="modal-close" onclick="closeModal('addDisputeModal')">&times;</span>
    </div>
    <form method="POST" action="{{ route('admin.disputes.store') }}">
      @csrf
      <div class="modal-body">
        <div class="form-grid">
          <x-employee-select 
            name="employee_id" 
            label="Employee" 
            :selected="old('employee_id')"
          />
          <div class="field">
            <label class="lbl">Dispute Type</label>
            <select name="type" required>
              <option value="salary">Salary</option>
              <option value="conduct">Conduct</option>
              <option value="posh">POSH</option>
              <option value="fnf">FNF</option>
              <option value="general">General</option>
            </select>
          </div>
          <div class="field span2">
            <label class="lbl">Subject</label>
            <input type="text" name="subject" required maxlength="200" placeholder="Brief subject of the dispute">
          </div>
          <div class="field span2">
            <label class="lbl">Description</label>
            <textarea name="description" rows="4" required placeholder="Detailed description of the dispute"></textarea>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline" onclick="closeModal('addDisputeModal')">Cancel</button>
        <button type="submit" class="btn btn-primary">Log Dispute</button>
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

    <div id="chatMessages" style="flex: 1; overflow-y: auto; padding: 16px; margin:10px; background: #f9f9f9; border: 1px solid #e5e7eb; border-radius: 8px; margin-bottom: 16px; display: flex; flex-direction: column; gap: 12px;">
      <div style="text-align: center; color: #999; padding: 20px;">Loading messages...</div>
    </div>

    <form id="chatForm" class="chat-form-box" >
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
    background: var(--k);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 12px;
    flex-shrink: 0;
  }

  .chat-content {
    display: inline-flex;
    flex-direction: column;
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
    padding: 8px 12px;
    border-radius: 0px 14px 0px 14px;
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
  
  let lastMessageId = 0;
  let firstLoad = true;
  const panel = @json($panel ?? 'admin');

  const chatsUrlTemplate =
        "{{ route(($panel ?? 'admin') .'.disputes.chats.index', ['dispute' => '__ID__']) }}";
  const chatStoreUrl =
    "{{ route(($panel ?? 'admin') .'.disputes.chats.store', ['dispute' => '__ID__']) }}";
  const chatUpdateUrl =
    "{{ route(($panel ?? 'admin') .'.disputes.chats.update', ['dispute' => '__DISPUTE__', 'chat' => '__CHAT__']) }}";

  const chatDeleteUrl =
    "{{ route(($panel ?? 'admin') .'.disputes.chats.destroy', ['dispute' => '__DISPUTE__', 'chat' => '__CHAT__']) }}";

  function openChatModal(disputeId) {
    currentDisputeId = disputeId;
    document.getElementById('chatModal').style.display = 'flex';
    document.getElementById('chatModal').style.justifyContent = 'center';
    document.getElementById('chatModal').style.alignItems = 'center';
    lastMessageId = 0;
    
    firstLoad = true;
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
