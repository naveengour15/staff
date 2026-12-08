@extends('layouts.admin')

@section('title', 'Holiday')
@section('page-title', 'Holiday')
@section('page-sub', 'Process and manage employee salaries')

@section('content')
 @php
        $routePrefix = request()->routeIs('staff.*') ? 'staff' : 'admin';
    @endphp

<style>
    .holiday-table-wrapper{
        overflow-x: auto;
    }

    .holiday-table-wrapper table{
        min-width: 900px; /* apne hisab se adjust kar sakte ho */
        white-space: nowrap;
    }

    .web-inquiry-search-box{
      width: 100%;
       display: grid;
       grid-template-columns: repeat(3, 1fr);
       gap: 10px;
    }

    .web-inquery-search-filter-box{
      display: flex;
      gap: 10px;
      align-items: flex-end;
    }

    .web-inquery-filter-btn{
      display: flex;
      gap: 10px;
    }

  @media (max-width:991px){
    .web-inquery-search-filter-box{
      flex-direction: column;
    }

    .card-02{
      background: transparent;
      box-shadow: none;
    }

    .card-02 tbody{
      padding: 0;
    }

    .holiday-table-wrapper table{
        min-width: inherit;
    }
    .holiday-table-wrapper tbody{
        display:flex !important;
        flex-direction:column;
        gap:16px;
    }

    .holiday-table-wrapper table,
    .holiday-table-wrapper thead,
    .holiday-table-wrapper tbody,
    .holiday-table-wrapper th,
    .holiday-table-wrapper td,
    .holiday-table-wrapper tr{
        display:block;
        width:100%;
    }

    .holiday-table-wrapper thead{
        display:none;
    }

    .holiday-table-wrapper tr{
        background:#fff;
        border:1px solid #e5e7eb;
        border-radius:12px;
        padding:14px;
        box-shadow:0 2px 8px rgba(0,0,0,.05);
    }

    .holiday-table-wrapper td{
        border:none !important;
        padding:10px 0;
        display:flex;
        justify-content:space-between;
        gap:12px;
        font-size:14px;
    }

    .holiday-table-wrapper td::before{
        font-weight:600;
        color:#6b7280;
    }

    .holiday-table-wrapper td:nth-child(1)::before{
        content:"Title";
    }

    .holiday-table-wrapper td:nth-child(2)::before{
        content:"Start Date";
    }

    .holiday-table-wrapper td:nth-child(3)::before{
        content:"End Date";
    }

    .holiday-table-wrapper td:nth-child(4){
        align-items:flex-start;
    }

    .holiday-table-wrapper td:nth-child(4)::before{
        content:"Description";
        margin-bottom:4px;
    }

   .holiday-table-wrapper td:nth-child(5)::before{
        content:"Action";
    }
  }
@media(max-width:575px){
      .form-grid {
      grid-template-columns: 1fr;
  }
  .field.span2 {
      grid-column: span 1;
  }
    .web-inquery-filter-btn{
      width: 100%;
    }
    .web-inquery-filter-btn .btn{
      width: 50%;
      justify-content: center;
    }
}
  
        
</style>

<div class="page-hdr">
  <div class="page-hdr-left">
    <h1>Holiday</h1>
  </div>
  <div style="display:flex;gap:10px;">
    @if(\App\Helpers\PermissionHelper::checkPermission('holiday', 'add'))
    <button class="btn btn-yellow" onclick='openAddModal()'> + Add Holiday</button>
    @endif
</div>
</div>
{{-- ── Filter Card ──────────────────────────────── --}}
    <div class="performance-card" style="margin-bottom: 25px; border-radius:12px; padding: 20px; background: var(--w); box-shadow: var(--shadow);">
        <form method="GET" action="{{ route('admin.holidays.index') }}">
            <div class="web-inquery-search-filter-box">
                <div class="form-grid web-inquiry-search-box" style="align-items: flex-end;">
                    <div class="field">
                        <label class="lbl">Search</label>
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="search Title...">
                    </div>


                    {{-- <div class="field">
                        <label class="lbl">Start Date</label>
                        <input type="date" name="start_date" value="{{ request('start_date') }}">
                    </div>

                    <div class="field">
                        <label class="lbl">End Date</label>
                        <input type="date" name="end_date" value="{{ request('end_date') }}">
                    </div> --}}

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
                    <a href="{{ route('admin.holidays.index') }}" class="btn btn-outline"
                        style="width: 100%; height: 39px;  white-space:nowrap; justify-content: center;">
                        🧹 Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
<div class="card card-02">
 <div class="holiday-table-wrapper">
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Title</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Description</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($holidays as $holiday)
            <tr>
                <td>{{ $holiday->title }}</td>
                <td>{{ \Carbon\Carbon::parse($holiday->from_date)->format('d M Y') }}</td>
                <td>{{ \Carbon\Carbon::parse($holiday->to_date)->format('d M Y') }}</td>
                <td>{{ $holiday->description }}</td>
                <!-- <td>{{ $holiday->is_optional ? 'Yes' : 'No' }}</td> -->
                <td>
                  <div>
                    @if(\App\Helpers\PermissionHelper::checkPermission('holiday', 'edit'))
                    <button 
                    class="btn btn-outline btn-sm"
                    onclick='openEditModal(@json($holiday))'>
                    Edit
                </button>
                 @endif

                 @if(\App\Helpers\PermissionHelper::checkPermission('holiday', 'delete'))
                   <form action="{{ route($routePrefix .'.holidays.destroy', $holiday) }}" method="POST" style="display:inline;" class="delete-form">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="btn btn-danger btn-sm delete-btn">
                            Delete
                        </button>
                    </form>
                    @endif
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
 </div>
</div>
<div style="margin-top:18px;">
        {{ $holidays->links() }}
    </div>
    </div>
</div>

{{-- Add  Modal --}}
<div class="modal-overlay" id="addModal"  style="z-index: 9999;">
  <div class="modal">
    <div class="modal-hdr">
      <h3>Add Holiday</h3>
      <span class="modal-close" onclick="this.closest('.modal-overlay').style.display='none'">&times;</span>
    </div>
        <form action="{{ route($routePrefix .'.holidays.store') }}" method="POST">
        @csrf

      <div class="modal-body">
        <div class="form-grid">
          <div class="field">
            <label class="lbl">Title</label>
            
             <input type="text" name="title" placeholder="Title" class="form-control mb-2" required>
           </div> 
            <div class="field">
            <label class="lbl">From Date</label>
            <input type="date" id="from_date" name="from_date" class="form-control mb-2" required>
          </div> 
          
          <div class="field">
            <label class="lbl">To Date</label>
            <input type="date" id="to_date" name="to_date" class="form-control mb-2"  min=""   required>
          </div> 
        
            <div class="field span2">
            <label class="lbl">Description</label>
            
            <textarea name="description" placeholder="Description" class="form-control mb-2"></textarea>

           </div> 
      
        </div>
        
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline" onclick="this.closest('.modal-overlay').style.display='none'">Cancel</button>
        <button type="submit" class="btn btn-primary">Process Payroll</button>
      </div>
    </form>
  </div>
</div>

{{-- Edit Modal --}}
<div class="modal-overlay" id="editModal" style="z-index: 9999;">
  <div class="modal">
    <div class="modal-hdr">
      <h3>Edit Holiday</h3>
      <span class="modal-close" onclick="this.closest('.modal-overlay').style.display='none'">&times;</span>
    </div>

    <form id="editForm" method="POST">
        @csrf
        @method('PUT')

      <div class="modal-body">
        <div class="form-grid">

          <div class="field">
            <label class="lbl">Title</label>
            <input type="text" id="edit_title" name="title" class="form-control mb-2" required>
          </div> 

          <div class="field">
            <label class="lbl">From Date</label>
            <input type="date" id="edit_from_date" name="from_date" class="form-control mb-2" required>
          </div> 
          
          <div class="field">
            <label class="lbl">To Date</label>
            <input type="date" id="edit_to_date" name="to_date" class="form-control mb-2"  min="" required>
          </div> 
        
          <div class="field span2">
            <label class="lbl">Description</label>
            <textarea id="edit_description" name="description" class="form-control mb-2"></textarea>
          </div> 

        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-outline" onclick="this.closest('.modal-overlay').style.display='none'">Cancel</button>
        <button type="submit" class="btn btn-primary">Update Holiday</button>
      </div>
    </form>
  </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function handleDateValidation(fromId, toId) {
  const from = document.getElementById(fromId);
  const to   = document.getElementById(toId);

  if (!from || !to) return; // safety

  // ✅ Set min on page load (important for edit form)
  if (from.value) {
    to.min = from.value;
  }

  from.addEventListener('change', function () {
    to.value = this.value;
    to.min = this.value;
  });

  to.addEventListener('change', function () {
    if (this.value < from.value) {
      alert('To Date cannot be less than From Date');
      this.value = from.value;
    }
  });
}

// Apply for both
handleDateValidation('from_date', 'to_date');
handleDateValidation('edit_from_date', 'edit_to_date');
</script>

<script>
  
function openEditModal(data) {
    let url = "{{ route($routePrefix .'.holidays.update', ':id') }}";
    url = url.replace(':id', data.id);

    document.getElementById('editForm').action = url;
    document.getElementById('edit_title').value = data.title;
    document.getElementById('edit_from_date').value = data.from_date;
    document.getElementById('edit_to_date').value = data.to_date;
    document.getElementById('edit_description').value = data.description ?? '';

    document.getElementById('editModal').style.display = 'flex';
}

function openAddModal() {
    
    document.getElementById('addModal').style.display = 'flex';
}



document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.delete-btn').forEach(function(button) {

        button.addEventListener('click', function(e) {
            let form = this.closest('form');

            Swal.fire({
                title: 'Are you sure?',
                text: "This holiday will be deleted!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });

    });

});

document.addEventListener('DOMContentLoaded', function () {

    const startDate = document.getElementById('start_date');
    const endDate = document.getElementById('end_date');

    // Page load par bhi min set ho
    if (startDate.value) {
        endDate.min = startDate.value;
    }

    startDate.addEventListener('change', function () {

        endDate.min = this.value;

        // Agar end date start date se chhoti hai to clear kar do
        if (endDate.value && endDate.value < this.value) {
            endDate.value = '';
        }
    });

});
</script>

@endsection