@extends('layouts.admin')

@section('title', 'Communications')
@section('page-title', 'HR Communications')
@section('page-sub', 'Send broadcast messages to employees')
<link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">
@section('content')
    @php
        $routePrefix = request()->routeIs('staff.*') ? 'staff' : 'admin';
    @endphp
    <style>
        .reciption-type{
            height: 38px;
        }
        .modal-overlay {
            z-index: 99999;
        }

        .form-grid-popoup {
            display: flex;
            flex-direction: column;
        }

        .communication-history-search-filter {
            width: 100%;
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 10px;
        }

        .communication-history-search-filter-box{
            width: 100%;
            display: flex;
            gap: 10px;
            align-items: flex-end;
        }

        .commu-btn {
            display: flex;
            justify-content: end;
            gap: 10px;
        }

        .send-message-btn {
            display: flex;
            justify-content: end;
            margin-top: 20px;
        }

        .send-message-btn .btn {
            justify-content: center;
        }

        .hr-communication-filter-form {
            display: flex;
            gap: 10px;
            align-items: end;
            margin-bottom: 20px;
        }

        @media(max-width:1199px){
            .communication-history-search-filter {
                grid-template-columns: repeat(4, 1fr);
            }
            .communication-history-search-filter-box {
                flex-direction: column;
              }
        }

        @media(max-width:991px) {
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
            .communication-history-search-filter{
                grid-template-columns: repeat(2, 1fr);
            }

            .hr-communication-filter-form {
                flex-direction: column;
            }
        }

        @media(max-width:575px) {
            .commu-btn {
                width: 100%;
            }

            .commu-btn .btn {
                width: 50%;
                justify-content: center;
            }

            .communication-history-search-filter {
                grid-template-columns: repeat(1, 1fr);
            }
        }
    </style>
    <div class="page-hdr">
        <div class="page-hdr-left">
            <h1>HR Communications</h1>
            <p>Send announcements and messages to employees</p>
        </div>

        <div style="display:flex;gap:8px;">
            {{-- @if (\App\Helpers\PermissionHelper::checkPermission('communication', 'add'))

    <button type="button" class="btn btn-yellow" onclick="document.getElementById('sendWhatsAppModal').style.display='flex'">＋ Send WhatsApp</button>
  @endif --}}
        </div>
    </div>
    @if (\App\Helpers\PermissionHelper::checkPermission('communication', 'add'))
        <div class="card" style="max-width:800px;">
            <div class="card-hdr">
                <span class="card-hdr-title">Send Broadcast Message</span>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route($routePrefix . '.communication.send') }}">
                    @csrf
                    <div class="form-grid">
                        <div class="field span2">
                            <label class="lbl">Subject</label>
                            <input type="text" name="subject" required placeholder="Message subject" maxlength="200">
                        </div>
                        <div class="field span2">
                            <label class="lbl">Recipient Type</label>
                            <select name="recipient_type" id="recipientType" required onchange="toggleRecipientFields()">
                                <option value="all">All Employees</option>
                                <option value="department">Specific Department</option>
                                <option value="individual">Individual Employee</option>
                            </select>
                        </div>
                        <div class="field" id="departmentField" style="display:none;">
                            <label class="lbl">Department</label>
                            <select name="department" id="departmentSelect">
                                @foreach ($departments as $department)
                                    <option value="{{ $department }}">{{ $department }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="field" id="employeeField" style="display:none;">
                            <x-employee-select name="employee_id" label="Employee" id="employeeSelect" :required="false"
                                :selected="old('employee_id')" />
                        </div>
                        <div class="field span2">
                            <label class="lbl">Message</label>
                            <textarea name="message" rows="8" required placeholder="Type your message here..."></textarea>
                        </div>
                    </div>
                    <div style="margin-top:18px;text-align:right;">
                        <button type="submit" class="btn btn-primary">📧 Send Message</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
    @if (\App\Helpers\PermissionHelper::checkPermission('communication', 'view'))
        <div class="card" style="margin-top:20px;">
            <div class="card-hdr">
                <span class="card-hdr-title">Communication History ({{ $broadcasts->total() }})</span>
            </div>
            <div class="card-body">

                <!-- Filter Form -->
                <form method="GET" class="hr-communication-filter-form"
                    action="{{ route($routePrefix . '.communication.index') }}">
                    <div class="communication-history-search-filter-box">
                    <div class="communication-history-search-filter">
                        <div>
                            <label style="font-size:12px; font-weight:600; display:block; margin-bottom:4px;">Search
                                Subject</label>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search..."
                                style="padding:6px 10px; border:1px solid var(--border); border-radius:4px; height:36px;">
                        </div>
                        <div>
                            <label style="font-size:12px; font-weight:600; display:block; margin-bottom:4px;">Recipient
                                Type</label>
                            <select name="recipient_type"
                                style="padding:6px 10px; border:1px solid var(--border); border-radius:4px; height:36px; min-width:140px;">
                                <option value="">All Types</option>
                                <option value="all" {{ request('recipient_type') === 'all' ? 'selected' : '' }}>All
                                    Employees</option>
                                <option value="department"
                                    {{ request('recipient_type') === 'department' ? 'selected' : '' }}>Department</option>
                                <option value="individual"
                                    {{ request('recipient_type') === 'individual' ? 'selected' : '' }}>Individual</option>
                            </select>
                        </div>
                        <div>
                            <label style="font-size:12px; font-weight:600; display:block; margin-bottom:4px;">Status</label>
                            <select name="status"
                                style="padding:6px 10px; border:1px solid var(--border); border-radius:4px; height:36px; min-width:120px;">
                                <option value="">All Statuses</option>
                                <option value="sent" {{ request('status') === 'sent' ? 'selected' : '' }}>Sent</option>
                                <option value="processing" {{ request('status') === 'processing' ? 'selected' : '' }}>
                                    Processing</option>
                            </select>
                        </div>
                        <div>
                            <label style="font-size:12px; font-weight:600; display:block; margin-bottom:4px;">From
                                Date</label>
                            <input type="date" name="start_date" value="{{ request('start_date') }}"
                                style="padding:6px 10px; border:1px solid var(--border); border-radius:4px; height:36px;">
                        </div>
                        <div>
                            <label style="font-size:12px; font-weight:600; display:block; margin-bottom:4px;">To
                                Date</label>
                            <input type="date" name="end_date" value="{{ request('end_date') }}"
                                style="padding:6px 10px; border:1px solid var(--border); border-radius:4px; height:36px;">
                        </div>
                    </div>
                    <div class="commu-btn">
                        <button type="submit" class="btn btn-primary" style="height:36px; padding:0 15px;">Filter</button>
                        <a href="{{ route($routePrefix . '.communication.index') }}" class="btn btn-outline"
                            style="height:36px; padding:0 15px; display:inline-flex; align-items:center;">Clear</a>
                    </div>
                    </div>
                </form>
                </div>
            </div>
              <div class="card card-02">
                <div class="tbl-wrap communication-history-table-box">
                    <table class="communication-history-table-wrapper">
                        <thead>
                            <tr>
                                <th>Date Sent</th>
                                <th>Subject</th>
                                <th>Recipient Type</th>
                                <th>Sent By</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($broadcasts as $broadcast)
                                <tr>
                                    <td data-label="Date Sent">{{ $broadcast->created_at->format('d M Y, h:i A') }}</td>
                                    <td data-label="Subject"><strong>{{ Str::limit($broadcast->subject, 50) }}</strong></td>
                                    <td data-label="Recipient Type">
                                        @if ($broadcast->recipient_type === 'all')
                                            <span class="badge badge-green">All Employees</span>
                                        @elseif($broadcast->recipient_type === 'department')
                                            <span class="badge badge-blue">Dept:
                                                {{ $broadcast->department->name ?? 'Unknown' }}</span>
                                        @elseif($broadcast->recipient_type === 'individual')
                                            <span class="badge badge-yellow">Individual
                                                ({{ $broadcast->employee->full_name ?? 'Unknown' }})
                                            </span>
                                        @else
                                            {{ ucfirst($broadcast->recipient_type) }}
                                        @endif
                                    </td>
                                    <td data-label="Sent By">{{ $broadcast->sender_name ?? 'System' }}</td>
                                    <td data-label="Status">
                                        <span
                                            class="badge {{ $broadcast->status === 'sent' ? 'badge-green' : 'badge-grey' }}">
                                            {{ ucfirst($broadcast->status) }}
                                        </span>
                                    </td>
                                    <td data-label="Actions">
                                        <div class="communication-action-btn ">
                                            <button type="button" class="btn btn-outline btn-xs"
                                                onclick="showMessage({{ $broadcast->id }})"
                                                style="padding: 2px 8px; font-size: 11px; margin-right: 4px;">
                                                View Details
                                            </button>
                                            <button type="button" class="btn btn-outline btn-xs"
                                                onclick="showReads({{ $broadcast->id }})"
                                                style="padding: 2px 8px; font-size: 11px;">
                                                View Reads ({{ $broadcast->reads->count() }})
                                            </button>
                                        </div>
                                        <div id="msg-data-{{ $broadcast->id }}" style="display:none;">
                                            {!! nl2br(e($broadcast->message)) !!}
                                        </div>
                                        <div id="reads-data-{{ $broadcast->id }}" style="display:none;">
                                            @foreach ($broadcast->reads as $read)
                                                <div class="read-recipt-box">

                                                    <!-- 1. Name (Left side) -->
                                                    <span
                                                        style="font-weight: 600; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                                        {{ $read->employee->full_name ?? 'Unknown' }}
                                                    </span>

                                                    <!-- 2. Status (Perfect Center) -->
                                                    <span
                                                        style="padding: 2px 8px; font-size: 0.7rem; font-weight: 600; border-radius: 4px; background: {{ $read->status === 'accept' ? '#28a745' : ($read->status === 'reject' ? '#dc3545' : '#6c757d') }}; color: #fff; text-align: center;">
                                                        {{ ucfirst($read->status ?? 'No Check') }}
                                                    </span>

                                                    <!-- 3. Date (Right side, aligned properly) -->
                                                    <span
                                                        style="color: #888; white-space: nowrap; font-size: 12px; text-align: right; justify-self: end;">
                                                        {{ $read->read_at ? $read->read_at->format('d M Y, h:i A') : 'Read' }}
                                                    </span>

                                                </div>
                                            @endforeach
                                            @if ($broadcast->reads->isEmpty())
                                                <div style="color:var(--muted); text-align:center; padding:10px 0;">No one
                                                    has read this yet.</div>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" style="text-align:center;color:var(--muted);padding:20px;">No
                                        communications sent yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                     <div style="margin-top:20px; margin-bottom:20px; display:flex; justify-content:end;">
                    {{ $broadcasts->links() }}
                </div>
                </div>
        </div>
    @endif
    @if (\App\Helpers\PermissionHelper::checkPermission('communication', 'view'))
        <div class="modal-overlay" id="viewMessageModal" style="display:none;">
            <div class="modal" style="max-width:500px;">
                <div class="modal-hdr">
                    <h3>Message Details</h3>
                    <span class="modal-close"
                        onclick="document.getElementById('viewMessageModal').style.display='none'">&times;</span>
                </div>
                <div class="modal-body">
                    <div id="messageContainer"
                        style="max-height:300px; overflow-y:auto; padding:10px 0; font-size: 14px; line-height: 1.5;">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline"
                        onclick="document.getElementById('viewMessageModal').style.display='none'">Close</button>
                </div>
            </div>
        </div>
    @endif
    @if (\App\Helpers\PermissionHelper::checkPermission('communication', 'view'))
        <div class="modal-overlay" id="viewReadsModal" style="display:none;">
            <div class="modal read-receipt-modal" style="max-width:500px;">
                <div class="modal-hdr">
                    <h3>Read Receipts</h3>
                    <span class="modal-close"
                        onclick="document.getElementById('viewReadsModal').style.display='none'">&times;</span>
                </div>
                <div class="modal-body">
                    <div id="readsListContainer" style="max-height:300px; overflow-y:auto; padding-right:10px;">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline"
                        onclick="document.getElementById('viewReadsModal').style.display='none'">Close</button>
                </div>
            </div>
        </div>
    @endif

    <div class="modal-overlay" id="sendWhatsAppModal" style="display:none;">
        <div class="modal" style="max-width:500px;">
            <div class="modal-hdr">
                <h3>Send WhatsApp Message</h3>
                <span class="modal-close"
                    onclick="document.getElementById('sendWhatsAppModal').style.display='none'">&times;</span>
            </div>
            <div class="modal-body">
                <form method="POST" action="{{ route($routePrefix . '.communication.send-whatsapp') }}">
                    @csrf
                    <div class="form-grid form-grid-popoup">
                        <div class="field">
                            <label class="lbl">Mobile Number</label>
                            <input type="text" name="mobile_number" required placeholder="Mobile Number"
                                maxlength="15">
                        </div>
                        <div class="field">
                            <label class="lbl">Message</label>
                            <textarea name="message" rows="8" required placeholder="Type your message here..."></textarea>
                        </div>
                    </div>
                    <div class="send-message-btn">
                        <button type="submit" class="btn btn-primary">📧 Send Message</button>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline"
                    onclick="document.getElementById('sendWhatsAppModal').style.display='none'">Close</button>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function showMessage(broadcastId) {
                var content = document.getElementById('msg-data-' + broadcastId).innerHTML;
                document.getElementById('messageContainer').innerHTML = content;
                document.getElementById('viewMessageModal').style.display = 'flex';
            }

            function showReads(broadcastId) {
                var content = document.getElementById('reads-data-' + broadcastId).innerHTML;
                document.getElementById('readsListContainer').innerHTML = content;
                document.getElementById('viewReadsModal').style.display = 'flex';
            }

            function toggleRecipientFields() {
                const type = document.getElementById('recipientType').value;
                const departmentField = document.getElementById('departmentField');
                const employeeField = document.getElementById('employeeField');
                const departmentSelect = document.getElementById('departmentSelect');
                const employeeSelect = document.getElementById('employeeSelect');

                const showDepartment = type === 'department';
                const showEmployee = type === 'individual';

                departmentField.style.display = showDepartment ? 'block' : 'none';
                employeeField.style.display = showEmployee ? 'block' : 'none';

                departmentSelect.disabled = !showDepartment;
                departmentSelect.required = showDepartment;

                if (employeeSelect) {
                    employeeSelect.disabled = !showEmployee;
                    employeeSelect.required = showEmployee;
                }
            }

            document.addEventListener('DOMContentLoaded', toggleRecipientFields);
        </script>
    @endpush
@endsection
