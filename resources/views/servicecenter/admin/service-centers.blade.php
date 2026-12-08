@extends('servicecenter.admin.layouts.app')
@section('title', 'Service Centers')
@section('page-title', 'Service Centers')
@section('page-sub', 'Manage registered service centers')

@section('topbar-action')
<button type="button" class="btn btn-yellow" onclick="openModal('modal-sc-admin')">
    + Register Service Center
</button>

@endsection
{{-- Success/Error Messages --}}

@section('content')

<style>
    @media (max-width:991px){
        .service-center-table-wrapper thead{
            display:none;
        }

        .service-center-table-wrapper,
        .service-center-table-wrapper tbody,
        .service-center-table-wrapper tr,
        .service-center-table-wrapper td{
            display:block;
            width:100%;
        }

        .service-center-table-wrapper tr{
            background:#fff;
            margin-bottom:15px;
            border:1px solid #e5e7eb;
            border-radius:10px;
            overflow:hidden;
            box-shadow:0 2px 8px rgba(0,0,0,.05);
        }

        .service-center-table-wrapper td{
            display:flex;
            justify-content:space-between;
            align-items:flex-start;
            gap:15px;
            padding:12px 15px;
            border-bottom:1px solid #f1f1f1;
            text-align:right !important;
        }

        .service-center-table-wrapper td:last-child{
            border-bottom:none;
        }

        .service-center-table-wrapper td::before{
            content:attr(data-label);
            font-weight:600;
            color:#374151;
            text-align:left;
            white-space:nowrap;
        }

        .service-center-table-wrapper td strong,
        .service-center-table-wrapper td span,
        .service-center-table-wrapper td form,
        .service-center-table-wrapper td .toggle-wrap{
            margin-left:auto;
            text-align:right;
        }

        .service-center-table-wrapper td .toggle-wrap{
            display:flex;
            align-items:center;
            justify-content:flex-end;
            gap:8px;
        }

        .service-center-table-wrapper td.text-center{
            text-align:right !important;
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

@if(session('status'))
    <div class="alert alert-success alert-dismissible fade show" role="alert" style="margin-bottom: 20px;">
        <i class="fas fa-check-circle me-2"></i>
        {{ session('status') }}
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
    <div class="tbl-wrap service-center-table-box">
        <table class="service-center-table-wrapper">
            <thead>
                <tr>
                    <th>Service Center</th>
                    <th>Owner</th>
                    <th>Mobile</th>
                    <th>City</th>
                    <th class="text-center">Engineers</th>
                    <th class="text-center">Tickets</th>
                    <th>Status</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($serviceCenters as $center)
                    <tr>
                        <td data-label="Service Center">
                            <div class="center-name-box">
                                <strong>{{ $center->service_center_name }}</strong><br>
                                
                                <span style="font-size:10.5px;color:var(--muted);">
                                    {{ $center->service_center_code }}
                                    ·
                                    {{ $center->address }}
                                </span><br>
                                <strong>{{ $center->email }}</strong>
                            </div>
                        </td>
                        <td data-label="Owner">{{ $center->owner_name }}</td>
                        <td data-label="Mobile">{{ $center->mobile_no ?: '-' }}</td>
                        <td data-label="City">{{ $center->cityData->name ?? '-' }}</td>
                        <td data-label="Engineers" style="text-align:center;">
                            {{ $center->engineers_count ?? 0 }}
                        </td>
                        <td data-label="Tickets" style="text-align:center;">
                            {{ $center->tickets_count ?? 0 }}
                        </td>
                       
                        <td data-label="Status">
                            <div class="toggle-wrap">
                                <label class="toggle-switch">
                                    <input type="checkbox" 
                                           {{ $center->status == 'active' ? 'checked' : '' }} 
                                           onchange="toggleSCStatusAdmin({{ $center->id }}, this)">
                                    <span class="toggle-slider"></span>
                                </label>
                                <span class="badge {{ $center->status == 'active' ? 'badge-green' : 'badge-gray' }}" id="badge-{{ $center->id }}">
                                    {{ ucfirst($center->status) }}
                                </span>
                            </div>
                        </td>
                        <td data-label="Actions" class="text-center">
                         
                            <form action="{{ route('service-center.admin.service-center.destroy', $center->id) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Delete Service Center?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-red btn-xs">✕</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="tbl-empty">No service centers registered</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- ═══════════ REGISTER SERVICE CENTER MODAL ═══════════ -->
<div class="modal-overlay" id="modal-sc-admin">
    <div class="modal">
        <form action="{{ route('service-center.admin.service-center.store') }}" method="POST">
            @csrf
            <div class="modal-hdr">
                <h3>🏢 Register Service Center</h3>
                <span class="modal-close" onclick="closeModal('modal-sc-admin')">✕</span>
            </div>
            <div class="modal-body">
                <div class="form-grid">
                    <div class="field span2">
                        <label class="lbl">Service Center Name *</label>
                        <input type="text" name="service_center_name" class="input" placeholder="e.g. Bhopal Care Point" required>
                    </div>
                    <div class="field">
                        <label class="lbl">Owner / Manager Name *</label>
                        <input type="text" name="owner_name" class="input" required>
                    </div>
                   <div class="field">
                      <label class="lbl">Mobile No *</label>
                      <input type="text"
                            name="mobile_no"
                            class="input"
                            placeholder="10-digit mobile"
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
                        <label class="lbl">City *</label>

                        <select name="city" id="city" class="form-control select2" required>
                            <option value="">Select City</option>

                            @foreach($cities as $city)
                                <option value="{{ $city->id }}">
                                    {{ $city->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field span2">
                        <label class="lbl">Full Address *</label>
                        <textarea name="address" class="input" rows="2" required></textarea>
                    </div>
                    <div class="field">
                        <label class="lbl">Login Password *</label>
                        <input type="password" name="password" class="input" placeholder="Set login password" required>
                    </div>
                    <div class="field">
                        <label class="lbl">Status</label>
                        <select name="status" class="input">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('modal-sc-admin')">Cancel</button>
                <button type="submit" class="btn btn-yellow">Register Service Center</button>
            </div>
        </form>
    </div>
</div>



@endsection
<script>
document.addEventListener('DOMContentLoaded', function () {
    new TomSelect('#city', {
        create: false,
        sortField: {
            field: 'text',
            direction: 'asc'
        },
        placeholder: 'Search City...'
    });
});
</script>
<script>
  function toggleSCStatusAdmin(id, checkbox) {
    // alert('dfdsfdf');
    const status = checkbox.checked ? 'active' : 'inactive';
    const badge = document.getElementById(`badge-${id}`);
    const url = "{{ route('service-centers.admin.toggle-status', ':id') }}".replace(':id', id);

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

