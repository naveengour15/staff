@extends('servicecenter.engineer.layouts.app')

@section('title', 'All Tickets')
@section('page-title', 'All Tickets')
@section('page-sub', 'Complete ticket list with full tracking')

{{-- @section('topbar-action')
    <button type="button" class="btn btn-yellow btn-sm" onclick="openCreateTicketModalAdmin()">
        <i class="ti ti-plus"></i> Create Ticket
    </button>
@endsection --}}

@section('content')

    <style>
        /* Filter Styles */
        .ticket-filter-box {
            width: 100%;
            display: flex;
            align-items: flex-end;
            gap: 10px;
        }

        .ticket-filter-wrapper {
            width: 100%;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            align-items: center;
        }

        .ticket-filter-btn {
            display: flex;
            gap: 10px;
        }

        .input-field {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .input-field label {
            font-size: 10.5px;
            font-weight: 700;
            color: var(--muted, #6b7280);
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        /* Modal Styles */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 9999;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.2s ease;
        }

        .modal-overlay.active {
            display: flex;
            opacity: 1;
        }

        .modal {
            background: #fff;
            border-radius: 8px;
            width: 90%;
            max-width: 600px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
            transform: scale(0.95);
            transition: transform 0.2s ease;
        }

        .modal-overlay.active .modal {
            transform: scale(1);
        }

        .modal-hdr {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 20px;
            border-bottom: 1px solid var(--border, #e5e7eb);
        }

        .modal-close {
            cursor: pointer;
            font-size: 20px;
            color: #6b7280;
            transition: color 0.2s;
        }

        .modal-close:hover {
            color: #dc2626;
        }

        /* Form & Photo Styles */
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
        }

        .field.span2 {
            grid-column: span 2;
        }

        .lbl {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 6px;
        }

        .field input,
        .field select,
        .field textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid var(--border, #d1d5db);
            border-radius: 6px;
            font-size: 14px;
            background: #fff;
            box-sizing: border-box;
        }

        .field input:focus,
        .field select:focus,
        .field textarea:focus {
            outline: none;
            border-color: #fbbf24;
            box-shadow: 0 0 0 3px rgba(251, 191, 36, 0.1);
        }

        .photo-upload {
            border: 2px dashed var(--border, #d1d5db);
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            cursor: pointer;
            background: #f9fafb;
            transition: all 0.2s;
        }

        .photo-upload:hover {
            background: #f3f4f6;
            border-color: #fbbf24;
        }

        .photo-preview img {
            max-width: 200px;
            border-radius: 8px;
            border: 1px solid var(--border, #d1d5db);
        }

        @media(max-width:1199px) {
            .ticket-filter-box {
                flex-direction: column;
            }
        }

        @media(max-width:991px) {
            .ticket-filter-wrapper {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width:575px) {
            .ticket-filter-wrapper {
                grid-template-columns: repeat(1, 1fr);
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .field.span2 {
                grid-column: span 1;
            }
        }
    </style>

    {{-- Success/Error Messages --}}
    @if (session('status'))
        <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('status') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Filter Row -->
    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('service-center.engineer.tickets') }}" style="width: 100%">
                <div class="ticket-filter-box">
                    <div class="ticket-filter-wrapper">
                        <div class="input-field">
                            <label>Search</label>
                            <div
                                style="display:flex;align-items:center;border:1px solid var(--border, #d1d5db);border-radius:6px;padding:0 12px;background:#fff;">
                                <i class="ti ti-search" style="color:#888;margin-right:8px;"></i>
                                <input type="text" name="search" placeholder="Ticket, Serial, Customer, Mobile…"
                                    value="{{ request('search') }}"
                                    style="border:none;outline:none;padding:10px 0;flex:1;background:transparent;">
                            </div>
                        </div>
                        <div class="input-field">
                            <label>Status</label>
                            <select name="status"
                                style="padding:9px 12px;border:1px solid var(--border, #d1d5db);border-radius:6px;background:#fff;">
                                <option value="">All Status</option>
                                <option value="open" {{ request('status') == 'open' ? 'selected' : '' }}>Open</option>
                                <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>In
                                    Progress
                                </option>
                                <option value="resolved" {{ request('status') == 'resolved' ? 'selected' : '' }}>Resolved
                                </option>
                                <option value="closed" {{ request('status') == 'closed' ? 'selected' : '' }}>Closed</option>
                            </select>
                        </div>
                        <div class="input-field">
                            <label>Priority</label>
                            <select name="priority"
                                style="padding:9px 12px;border:1px solid var(--border, #d1d5db);border-radius:6px;background:#fff;">
                                <option value="">All Priority</option>
                                <option value="Urgent" {{ request('priority') == 'Urgent' ? 'selected' : '' }}>Urgent
                                </option>
                                <option value="High" {{ request('priority') == 'High' ? 'selected' : '' }}>High</option>
                                <option value="Medium" {{ request('priority') == 'Medium' ? 'selected' : '' }}>Medium
                                </option>
                                <option value="Low" {{ request('priority') == 'Low' ? 'selected' : '' }}>Low</option>
                            </select>
                        </div>
                        <div class="input-field">
                            <label>Service Center</label>
                            <select name="service_center_id"
                                style="padding:9px 12px;border:1px solid var(--border, #d1d5db);border-radius:6px;background:#fff;">
                                <option value="">All Service Centers</option>
                                @foreach ($serviceCenters as $sc)
                                    <option value="{{ $sc->id }}"
                                        {{ request('service_center_id') == $sc->id ? 'selected' : '' }}>
                                        {{ $sc->service_center_name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="ticket-filter-btn">
                        @if (request()->filled('search') ||
                                request()->filled('status') ||
                                request()->filled('priority') ||
                                request()->filled('service_center_id'))
                            <a href="{{ route('service-center.engineer.tickets') }}" class="btn btn-outline btn-sm"
                                style="white-space:nowrap; padding:9px 12px;">
                                <i class="ti ti-refresh"></i> Clear
                            </a>
                        @endif
                        <button type="submit" class="btn btn-yellow btn-sm" style="white-space:nowrap; padding:9px 12px;">
                            <i class="ti ti-search"></i> Search
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Tickets Table -->
    <div class="card">
        <div class="tbl-wrap">
            <table style="width:100%; border-collapse: collapse;">
                <thead>
                    <tr style="background:#f9fafb; text-align:left;">
                        <th style="padding:12px;">Ticket</th>
                        <th style="padding:12px;">Customer</th>
                        <th style="padding:12px;">Mobile</th>
                        <th style="padding:12px;">Service Center</th>
                        <th style="padding:12px;">Engineer</th>
                        <th style="padding:12px;">Priority</th>
                        <th style="padding:12px;">Status</th>
                        <th style="padding:12px;">Created</th>
                        <th style="padding:12px;" width="100">Actions</th>
                    </tr>
                </thead>
                <tbody id="tl-body">
                    @forelse($tickets as $ticket)
                        <tr style="border-bottom:1px solid var(--border, #e5e7eb);">
                            <td style="padding:12px;">
                                <strong>{{ $ticket->ticket_number }}</strong><br>
                                <small
                                    style="font-size:11px; color:var(--muted, #6b7280);">{{ $ticket->serial_no }}</small>
                            </td>
                            <td style="padding:12px;">{{ $ticket->customer_name }}</td>
                            <td style="padding:12px;">{{ $ticket->mobile_no }}</td>
                            <td style="padding:12px;">
                                @if ($ticket->serviceCenter)
                                    <span
                                        style="font-size:12px;">{{ Str::limit($ticket->serviceCenter->service_center_name, 25) }}</span>
                                @else
                                    <span style="color:var(--muted, #6b7280); font-size:12px;">— Unassigned —</span>
                                @endif
                            </td>
                            <td style="padding:12px;">
                                @if ($ticket->engineer)
                                    <span style="font-size:12px;">{{ $ticket->engineer->full_name ?? 'N/A' }}</span>
                                @else
                                    <span style="color:var(--muted, #6b7280); font-size:12px;">—</span>
                                @endif
                            </td>
                            <td style="padding:12px;">
                                @php
                                    $priority = $ticket->priority;
                                    $priorityConfig = [
                                        'Urgent' => ['bg' => '#fee2e2', 'color' => '#dc2626', 'label' => '⚡ Urgent'],
                                        'High' => ['bg' => '#ffedd5', 'color' => '#ea580c', 'label' => 'High'],
                                        'Medium' => ['bg' => '#fef3c7', 'color' => '#d97706', 'label' => 'Medium'],
                                        'Low' => ['bg' => '#f3f4f6', 'color' => '#6b7280', 'label' => 'Low'],
                                    ];
                                    $currentPriority = $priorityConfig[$priority] ?? [
                                        'bg' => '#f3f4f6',
                                        'color' => '#6b7280',
                                        'label' => $priority ?? 'N/A',
                                    ];
                                @endphp
                                <span
                                    style="background:{{ $currentPriority['bg'] }}; color:{{ $currentPriority['color'] }}; padding:3px 8px; border-radius:4px; font-size:11px; font-weight:600;">
                                    {{ $currentPriority['label'] }}
                                </span>
                            </td>
                            <td style="padding:12px;">
                                @php
                                    $status = strtolower($ticket->status);
                                    $statusConfig = [
                                        'open' => ['bg' => '#dbeafe', 'color' => '#2563eb', 'label' => 'Open'],
                                        'in_progress' => [
                                            'bg' => '#ffedd5',
                                            'color' => '#ea580c',
                                            'label' => 'In Progress',
                                        ],
                                        'resolved' => ['bg' => '#dcfce7', 'color' => '#16a34a', 'label' => 'Resolved'],
                                        'closed' => ['bg' => '#f3f4f6', 'color' => '#6b7280', 'label' => 'Closed'],
                                    ];
                                    $currentStatus = $statusConfig[$status] ?? [
                                        'bg' => '#f3f4f6',
                                        'color' => '#6b7280',
                                        'label' => ucfirst($status),
                                    ];
                                @endphp
                                <span
                                    style="background:{{ $currentStatus['bg'] }}; color:{{ $currentStatus['color'] }}; padding:3px 8px; border-radius:4px; font-size:11px; font-weight:600;">
                                    {{ $currentStatus['label'] }}
                                </span>
                            </td>
                            <td style="padding:12px; font-size:12px;">{{ $ticket->created_at->format('d M Y') }}</td>
                            <td style="padding:12px;">
                                <a href="{{ route('service-center.engineer.tickets.show', $ticket->id) }}"
                                    class="btn btn-outline btn-xs" title="View Details"
                                    style="padding:4px 8px; font-size:12px; text-decoration:none; display:inline-block; text-align:center; width: 100%;">
                                    View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" style="text-align:center; padding:40px; color:var(--muted, #6b7280);">
                                No tickets found matching your criteria.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($tickets->hasPages())
            <div class="card-footer" style="padding:15px;">
                {{ $tickets->appends(request()->query())->links() }}
            </div>
        @endif
    </div>

    <!-- Create Ticket Modal -->
    <div class="modal-overlay" id="modal-ticket-admin">
        <div class="modal">
            <form action="{{ route('service-center.engineer.tickets.store') }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                <div class="modal-hdr">
                    <h3 style="margin:0; font-size:18px;">🎫 Create New Ticket</h3>
                    <span class="modal-close" onclick="closeModalAdmin('modal-ticket-admin')">✕</span>
                </div>
                <div class="modal-body" style="padding:20px;">
                    <div class="form-grid">

                        <!-- SIMPLE SERIAL NUMBER DROPDOWN -->
                        <div class="field span2">
                            <label class="lbl">Product Serial No *</label>
                            <select name="serial_no" required
                                style="width: 100%; padding: 10px 12px; border: 1px solid var(--border, #d1d5db); border-radius: 6px; font-size: 14px; background: #fff;">
                                <option value="">-- Select Serial Number --</option>
                                @foreach ($productSerialNumbers as $psn)
                                    <option value="{{ $psn->serial_no }}"
                                        {{ old('serial_no') == $psn->serial_no ? 'selected' : '' }}>
                                        {{ $psn->serial_no }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="field">
                            <label class="lbl">Customer Name *</label>
                            <input type="text" name="customer_name" value="{{ old('customer_name') }}" required>
                        </div>
                        <div class="field">
                            <label class="lbl">Mobile No *</label>
                            <input type="text" name="mobile_no" value="{{ old('mobile_no') }}" required>
                        </div>
                        <div class="field">
                            <label class="lbl">Assign Service Center</label>
                            <select name="service_center_id">
                                <option value="">— Assign later —</option>
                                @foreach ($serviceCenters as $sc)
                                    <option value="{{ $sc->id }}"
                                        {{ old('service_center_id') == $sc->id ? 'selected' : '' }}>
                                        {{ $sc->service_center_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="field">
                            <label class="lbl">Priority</label>
                            <select name="priority" required>
                                <option value="Medium" {{ old('priority') == 'Medium' ? 'selected' : '' }}>Medium
                                    (Default)
                                </option>
                                <option value="Low" {{ old('priority') == 'Low' ? 'selected' : '' }}>Low</option>
                                <option value="High" {{ old('priority') == 'High' ? 'selected' : '' }}>High</option>
                                <option value="Urgent" {{ old('priority') == 'Urgent' ? 'selected' : '' }}>Urgent</option>
                            </select>
                        </div>
                        <div class="field span2">
                            <label class="lbl">Customer Address *</label>
                            <textarea name="address" rows="2" required>{{ old('address') }}</textarea>
                        </div>
                        <div class="field span2">
                            <label class="lbl">Issue Detail *</label>
                            <textarea name="issue_detail" rows="3" placeholder="Describe the problem..." required>{{ old('issue_detail') }}</textarea>
                        </div>
                        <div class="field span2">
                            <label class="lbl">Bill / Purchase Photo</label>
                            <div class="photo-upload" onclick="document.getElementById('ntk-bill-input').click()">
                                <span style="color:#6b7280;"> Click to upload bill photo</span>
                            </div>
                            <input type="file" name="bill_photo" id="ntk-bill-input" accept="image/*"
                                style="display:none;" onchange="handlePhotoPreviewAdmin(this, 'ntk-bill-preview')">
                            <div id="ntk-bill-preview" class="photo-preview" style="margin-top:10px;"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-hdr"
                    style="border-top:1px solid var(--border, #e5e7eb); border-bottom:none; justify-content:flex-end; gap:10px;">
                    <button type="button" class="btn btn-gray"
                        onclick="closeModalAdmin('modal-ticket-admin')">Cancel</button>
                    <button type="submit" class="btn btn-yellow">Create Ticket</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Image Lightbox -->
    <div class="modal-overlay" id="modal-img">
        <div class="modal" style="max-width:600px;background:transparent;box-shadow:none;">
            <div style="text-align:right;">
                <span class="modal-close" style="color:#fff;font-size:22px;"
                    onclick="closeModalAdmin('modal-img')">✕</span>
            </div>
            <img id="modal-img-tag" style="width:100%;border-radius:10px;">
        </div>
    </div>

@endsection

<script>
    // --- 1. MODAL FUNCTIONS ---
    function openModalAdmin(id) {
        const el = document.getElementById(id);
        if (el) {
            el.style.display = 'flex';
            setTimeout(() => el.classList.add('active'), 10);
        }
    }

    function closeModalAdmin(id) {
        const el = document.getElementById(id);
        if (el) {
            el.classList.remove('active');
            setTimeout(() => {
                el.style.display = 'none';
                document.body.style.overflow = '';
            }, 200);
        }
    }

    document.querySelectorAll('.modal-overlay').forEach(overlay => {
        overlay.addEventListener('click', function(e) {
            if (e.target === this) closeModalAdmin(this.id);
        });
    });

    // --- 2. CREATE TICKET MODAL RESET ---
    function openCreateTicketModalAdmin() {
        document.querySelector('#modal-ticket-admin form').reset();
        document.getElementById('ntk-bill-preview').innerHTML = '';
        openModalAdmin('modal-ticket-admin');
    }

    // --- 3. PHOTO PREVIEW LOGIC ---
    function handlePhotoPreviewAdmin(input, previewId) {
        const preview = document.getElementById(previewId);
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.innerHTML = `
                    <div style="position:relative; display:inline-block;">
                        <img src="${e.target.result}" style="max-width:200px; border-radius:8px; border:1px solid var(--border, #d1d5db);">
                        <button type="button" onclick="removePhotoAdmin('${previewId}')" style="position:absolute; top:-8px; right:-8px; background:#dc2626; color:#fff; border:none; border-radius:50%; width:24px; height:24px; cursor:pointer; font-weight:bold; line-height:24px;">×</button>
                    </div>`;
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    function removePhotoAdmin(previewId) {
        document.getElementById(previewId).innerHTML = '';
        document.getElementById('ntk-bill-input').value = '';
    }

    function openImageLightbox(src) {
        document.getElementById('modal-img-tag').src = src;
        openModalAdmin('modal-img');
    }
</script>
