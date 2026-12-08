@extends('servicecenter.admin.layouts.app')
@section('title', 'Engineers')
@section('page-title', 'Engineers')
@section('page-sub', 'Manage registered Engineers')

@section('topbar-action')
<button type="button" class="btn btn-yellow" onclick="openModal('modal-eng-admin')">
     + Register Engineer
</button>

@endsection

@section('content')

<style>
    @media (max-width:991px){
       .engineers-table-wrapper thead{
            display:none;
        }

        .engineers-table-wrapper,
        .engineers-table-wrapper tbody,
        .engineers-table-wrapper tr,
        .engineers-table-wrapper td{
            display:block;
            width:100%;
        }

        .engineers-table-wrapper tr{
            background:#fff;
            margin-bottom:15px;
            border:1px solid #e5e7eb;
            border-radius:10px;
            overflow:hidden;
            box-shadow:0 2px 8px rgba(0,0,0,.05);
        }

        .engineers-table-wrapper td{
            display:flex;
            justify-content:space-between;
            align-items:flex-start;
            gap:15px;
            padding:12px 15px;
            border-bottom:1px solid #f1f1f1;
            text-align:right !important;
        }

        .engineers-table-wrapper td:last-child{
            border-bottom:none;
        }

        .engineers-table-wrapper td::before{
            content:attr(data-label);
            font-weight:600;
            color:#374151;
            text-align:left;
            white-space:nowrap;
        }

        .engineers-table-wrapper td strong,
        .engineers-table-wrapper td small,
        .engineers-table-wrapper td form,
        .engineers-table-wrapper td .toggle-wrap{
            margin-left:auto;
            text-align:right;
        }

        .engineers-table-wrapper td .toggle-wrap{
            display:flex;
            align-items:center;
            justify-content:flex-end;
            gap:8px;
        }

        .engineers-table-wrapper td.text-center{
            text-align:right !important;
        }

        .engineers-table-wrapper .btn-icon,
        .engineers-table-wrapper .btn-xs{
            margin-left:5px;
        }

    }

    @media(max-width:575px){
        .card-02{
                background: none;
                border-radius:none;
                box-shadow:none;
            }
    }
</style>


@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert" style="margin-bottom: 20px;">
        <i class="fas fa-check-circle me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert" style="margin-bottom: 20px;">
        <i class="fas fa-exclamation-circle me-2"></i>
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
<div class="card card-02">
    <div class="tbl-wrap engineers-table-box">
        <table class="engineers-table-wrapper">
            <thead>
                <tr>
                    <th>Staff Name</th>
                    <th>Service Center</th>
                    <th>Mobile</th>
                    <th>Specialization</th>
                    <th>Designation</th>
                    <th>Open Tickets</th>
                    <th>Closed Tickets</th>
                    <th>Status</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($staffs as $staff)
                    <tr>
                        <td data-label="Staff Name">
                            <div>
                                <strong>{{ $staff->full_name }}</strong><br>
                                <small style="color:#888;">
                                    {{ $staff->staff_code }}
                                </small>
                                 <small style="color:#888;">
                                    {{ $staff->email }}
                                </small>
                            </div>
                        </td>

                        <td data-label="Service Center">
                            <div>
                            <strong>{{ $staff->serviceCenter->service_center_name ?? '-' }}</strong><br>
                            <small style="color:#888;">
                                {{ $staff->serviceCenter->service_center_code ?? '' }}
                            </small>
                            </div>
                        </td>

                        <td data-label="Mobile">
                            {{ $staff->mobile_no }}
                        </td>

                        <td data-label="Specialization">
                            {{ $staff->specialization ?? '-' }}
                        </td>

                        <td data-label="Designation">
                            {{ $staff->designation ?? '-' }}
                        </td>
                        <td data-label="Open Tickets">
                            0
                        </td>
                        <td data-label="Closed Tickets">
                            0
                        </td>

                        <td data-label="Status">
                            <div class="toggle-wrap">
                                <label class="toggle-switch">
                                    <input type="checkbox"
                                           {{ $staff->status == 'active' ? 'checked' : '' }}
                                           onchange="toggleSCStatusAdmin({{ $staff->id }}, this)">
                                    <span class="toggle-slider"></span>
                                </label>

                                <span class="badge {{ $staff->status == 'active' ? 'badge-green' : 'badge-gray' }}"
                                      id="badge-{{ $staff->id }}">
                                    {{ ucfirst($staff->status) }}
                                </span>
                            </div>
                        </td>

                        <td data-label="Actions" class="text-center">

                            <button type="button"
                                    class="btn-icon"
                                    onclick="editStaff({{ $staff->id }})"
                                    title="Edit">
                                <i class="fas fa-edit"></i>
                            </button>

                            <form action="{{ route('service-center.admin.engineers.destroy', $staff->id) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Delete Service Center?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-red btn-xs">✕</button>
                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="tbl-empty">
                            No Staff Found
                        </td>
                    </tr>

                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- ═══════════ REGISTER ENGINEER MODAL ═══════════ -->
<div class="modal-overlay" id="modal-eng-admin">
    <div class="modal">
        <form action="{{ route('service-center.admin.engineers.store') }}" method="POST">
            @csrf
            <div class="modal-hdr">
                <h3>🧑‍🔧 Register Engineer / Staff admin</h3>
                <span class="modal-close" onclick="closeModal('modal-eng-admin')">✕</span>
            </div>
            <div class="modal-body">
                <div class="form-grid">
                    <div class="field span2">
                        <label class="lbl">Service Center *</label>
                        <select name="service_center_id" class="input" required>
                            <option value="">Select Service Center</option>
                            @foreach($serviceCenters as $center)
                                <option value="{{ $center->id }}">{{ $center->service_center_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field span2">
                        <label class="lbl">Engineer Name *</label>
                        <input type="text" name="name" class="input" required>
                    </div>
                    <div class="field">
                        <label class="lbl">Mobile No *</label>
                        <input type="tel"
                            name="mobile_no"
                            class="input"
                            placeholder="Enter 10 digit mobile number"
                            maxlength="10"
                            pattern="[0-9]{10}"
                            inputmode="numeric"
                            oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,10)"
                            required>
                    </div>
                    <div class="field">
                        <label class="lbl">Email</label>
                        <input type="email" name="email" class="input">
                    </div>
                    <div class="field">
                        <label class="lbl">Specialization</label>
                        <select name="specialization" class="input">
                            <option value="Electronics">Electronics</option>
                            <option value="Mechanical">Mechanical</option>
                            <option value="Electrical">Electrical</option>
                            <option value="General">General</option>
                        </select>
                    </div>
                    <div class="field">
                        <label class="lbl">Login Password *</label>
                        <input type="password" name="password" class="input" placeholder="Set login password" required>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('modal-eng-admin')">Cancel</button>
                <button type="submit" class="btn btn-yellow">Register Engineer</button>
            </div>
        </form>
    </div>
</div>

@endsection

<script>
  function toggleSCStatusAdmin(id, checkbox) {
    // alert('dfdsfdf');
    const status = checkbox.checked ? 'active' : 'inactive';
    const badge = document.getElementById(`badge-${id}`);
    const url = "{{ route('service-centers.admin.engineers.toggle-status', ':id') }}".replace(':id', id);

       fetch(url, {
        method: 'PATCH',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify({ status: status })
    })
    .then(res => res.json())
    .then(data => {
        if(data.success) {
            badge.textContent = status.charAt(0).toUpperCase() + status.slice(1);
            badge.className = `badge ${status === 'active' ? 'badge-green' : 'badge-gray'}`;
        } else {
            checkbox.checked = !checkbox.checked; // Revert on failure
            alert('Failed to update status');
        }
    })
    .catch(err => {
        checkbox.checked = !checkbox.checked; // Revert on error
        console.error('Error:', err);
    });
}
</script>

