@extends('layouts.admin')

@section('title', 'Employee Documents')
@section('page-title', 'Employee Documents')
@section('page-sub', $employee->full_name . ' - Document Management')

@section('content')
<div class="page-hdr">
  <div class="page-hdr-left">
    <h1>Employee Documents</h1>
    <p>{{ $employee->full_name }} ({{ $employee->employee_code }})</p>
  </div>
  @if(\App\Helpers\PermissionHelper::checkPermission('employees', 'view'))
  <a href="{{ route('admin.employees.show', $employee) }}" class="btn btn-outline">← Back to Profile</a>
  @endif
</div>

{{-- Status Update Modal --}}
<div id="statusModal" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.6);z-index:1000;align-items:center;justify-content:center;">
  <div style="background:white;border-radius:12px;padding:24px;max-width:400px;width:90%;box-shadow:0 20px 60px rgba(0,0,0,0.3);">
    <h3 style="margin:0 0 8px;font-size:18px;">Update Document Status</h3>
    <p style="color:var(--muted);font-size:13px;margin:0 0 16px;" id="modalDocType"></p>
    
    <form id="statusForm" method="POST">
      @csrf
      @method('PATCH')
      
      <label class="lbl" style="display:block;margin-bottom:8px;font-size:13px;font-weight:600;">Status</label>
      <select name="status" id="statusSelect" style="width:100%;padding:10px;border:1px solid var(--border);border-radius:8px;margin-bottom:16px;font-size:14px;">
        <option value="uploaded">📄 Uploaded (Pending Review)</option>
        <option value="verified">✅ Verified</option>
        <option value="rejected">❌ Rejected</option>
      </select>

      <div id="rejectionReasonField" style="display:none;margin-bottom:16px;">
        <label class="lbl" style="display:block;margin-bottom:8px;font-size:13px;font-weight:600;">Rejection Reason (Optional)</label>
        <textarea name="rejection_reason" id="rejectionReason" rows="3" style="width:100%;padding:10px;border:1px solid var(--border);border-radius:8px;font-size:13px;resize:vertical;" placeholder="Provide reason for rejection..."></textarea>
      </div>

      <div style="display:flex;gap:10px;">
        <button type="button" onclick="closeStatusModal()" class="btn btn-outline" style="flex:1;">Cancel</button>
        <button type="submit" class="btn btn-primary" style="flex:1;">Update Status</button>
      </div>
    </form>
  </div>
</div>

<div class="card">
  <div class="card-hdr">
    <span class="card-hdr-title">Uploaded Documents ({{ $documents->count() }})</span>
  </div>
  <div class="card-body">
    @if($documents->count() > 0)
    <div class="tbl-wrap">
      <table>
        <thead>
          <tr>
            <th>Type</th>
            <th>File Name</th>
            <th>Upload Date</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach($documents as $doc)
          <tr>
            <td><span class="badge badge-blue">{{ ucfirst(str_replace('_', ' ', $doc->type)) }}</span></td>
            <td>{{ $doc->original_name }}</td>
            <td>{{ $doc->created_at?->format('d M Y, h:i A') ?? 'N/A' }}</td>
            <td>
              @if($doc->status === 'verified')
                <span class="badge badge-green">✅ Verified</span>
              @elseif($doc->status === 'uploaded')
                <span class="badge badge-yellow">📄 Uploaded</span>
              @elseif($doc->status === 'rejected')
                <span class="badge badge-red">❌ Rejected</span>
              @else
                <span class="badge badge-gray">{{ ucfirst($doc->status) }}</span>
              @endif
            </td>
            <td style="display:flex;gap:6px;flex-wrap:wrap;">
              {{-- View/Download Button --}}
              @if(\App\Helpers\PermissionHelper::checkPermission('employees', 'view'))
              <a href="{{ route('admin.employees.documents.download', $doc->id) }}" target="_blank" class="btn btn-outline btn-xs">
                👁️ View/Download
              </a>
              @endif
              {{-- Update Status Button --}}
              @if(\App\Helpers\PermissionHelper::checkPermission('employees', 'edit'))
              <button onclick="openStatusModal({{ $doc->id }}, '{{ $doc->type }}', '{{ $doc->status }}')" 
                      class="btn btn-xs" 
                      style="background:var(--black);color:var(--white);border:none;">
                ✏️ Update Status
              </button>
              @endif
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    @else
    <div class="alert-strip info">
      ℹ️ No documents have been uploaded yet.
    </div>
    @endif
  </div>
</div>

@endsection

@push('scripts')
<script>
function openStatusModal(docId, docType, currentStatus) {
  document.getElementById('statusModal').style.display = 'flex';
  document.getElementById('modalDocType').textContent = 'Document: ' + docType.replace(/_/g, ' ').toUpperCase();
  document.getElementById('statusForm').action = '/admin/employees/documents/' + docId + '/status';
  document.getElementById('statusSelect').value = currentStatus;
  
  // Show/hide rejection reason field
  toggleRejectionReason(currentStatus);
  
  // Listen for status change
  document.getElementById('statusSelect').addEventListener('change', function() {
    toggleRejectionReason(this.value);
  });
}

function closeStatusModal() {
  document.getElementById('statusModal').style.display = 'none';
  document.getElementById('statusForm').reset();
}

function toggleRejectionReason(status) {
  const field = document.getElementById('rejectionReasonField');
  if (status === 'rejected') {
    field.style.display = 'block';
    document.getElementById('rejectionReason').setAttribute('required', 'required');
  } else {
    field.style.display = 'none';
    document.getElementById('rejectionReason').removeAttribute('required');
  }
}

// Close modal on outside click
document.getElementById('statusModal').addEventListener('click', function(e) {
  if (e.target === this) {
    closeStatusModal();
  }
});
</script>
@endpush

