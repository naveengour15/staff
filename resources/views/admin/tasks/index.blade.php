@extends('layouts.admin')

@section('title', 'Task Assignments')
@section('page-title', 'Task Assignments')
@section('page-sub', 'Task Assignments')

@section('content')
<style>
    .form-grid-02{
        grid-template-columns: 1fr;
    }
    .task-assign-box {
        box-shadow: rgba(99, 99, 99, 0.2) 0px 2px 8px 0px;
        background: var(--w);
        padding: 20px;
        border-radius: 16px;
    }

    .task-board {
     display: flex;
    gap: 14px;
    overflow-x: auto;
    padding-bottom: 20px; /* Horizontal scrollbar card ko hide na kare */
    align-items: flex-start;
    }

    .task-board::-webkit-scrollbar {
        height: 6px;
    }

    .task-board::-webkit-scrollbar-thumb {
        background: #C9CBD0;
        border-radius: 6px;
    }

    .column {
        background: #F0F2F5;
        border-radius: 16px;
        padding: 14px 10px;
        min-width: 325px;
        width: 325px;
        flex-shrink: 0;
        display: flex;
        flex-direction: column;
        max-height: 600px;
    }


    .task-board-wrapper {
        overflow-x: auto;
        scrollbar-width: thin;
        scrollbar-color: #C9CBD0 transparent;
    }

    .col-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 4px 12px;
    }

    .col-title {
        font-size: 0.95rem;
        font-weight: 700;
        color: #111827;
    }

    .col-count {
        font-size: 14px;
        font-weight: 600;
        background: #D1D5DB;
        color: #6B7280;
        padding: 2px 10px;
        border-radius: 20px;
    }


    .cards-scroll {
        display: flex;
        flex-direction: column;
        gap: 8px;
        overflow-y: visible;
        flex: 1;
        padding-right: 2px;
    }

    .cards-scroll::-webkit-scrollbar {
        width: 4px;
    }

    .cards-scroll::-webkit-scrollbar-thumb {
        background: #C9CBD0;
        border-radius: 4px;
    } 

     .main-task-board {
        /* height: 100vh;
        overflow-y: auto;
        overflow-x: hidden;
        padding-bottom: 20px;
        scrollbar-width: thin;
        scrollbar-color: #C9CBD0 transparent; */
        height: calc(100vh - 180px); /* 180px header aur padding ke liye chhoda hai */
        overflow-y: auto;
        overflow-x: hidden;
        scrollbar-width: thin;
        scrollbar-color: #C9CBD0 transparent;
    }

    .main-task-board::after {
        content: "";
        display: block;
        height: 20px;
    }

    .display-flex {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .display-flex>.form-control {
        flex: 1;
    }

    /* ── CARD ── */
    .task-card {
        display: block;
        background: var(--w);
        border-radius: 14px;
        padding: 14px 14px 12px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.07);
        text-decoration: none;
        color: inherit;
        transition: box-shadow 0.18s, transform 0.15s;
        cursor: grab;
        user-select: none;
    }

    .task-card:active {
        cursor: grabbing;
    }

    .task-card.dragging {
        opacity: 0.5;
    }

    .task-card:hover {
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.11);
        transform: translateY(-2px);
    }

    .card-title {
        font-size: 0.9rem;
        font-weight: 700;
        color: #111827;
        margin-bottom: 10px;
        letter-spacing: -0.2px;
    }

    .meta-row {
        display: flex;
        gap: 6px;
        font-size: 0.75rem;
        margin-bottom: 3px;
    }

    .meta-label {
        color: #9CA3AF;
        min-width: 62px;
        flex-shrink: 0;
    }

    .meta-value {
        color: #6B7280;
        font-weight: 500;
    }

    .card-bottom-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: 10px;
        gap: 8px;
    }

    /* ── BADGES ── */
    .badge {
        font-size: 0.72rem;
        font-weight: 600;
        border-radius: 20px;
        padding: 3px 11px;
        flex-shrink: 0;
    }

    .urgent {
        background: #FEE2E2;
        color: #DC2626;
        float: right;
    }

    .high {
        background: #FEF3C7;
        color: #D97706;
        float: right;
    }

    .medium {
        background: #DBEAFE;
        color: #2563EB;
        float: right;
    }

    .low {
        background: #DCFCE7;
        color: #16A34A;
        float: right;
    }

    /* ── PROGRESS ── */
    .progress-group {
        display: flex;
        align-items: center;
        gap: 7px;
        flex: 1;
        justify-content: flex-end;
    }

    .progress-track {
        width: 72px;
        height: 5px;
        background: #E5E7EB;
        border-radius: 10px;
        overflow: hidden;
    }

    .progress-fill {
        height: 100%;
        background: #3B82F6;
        border-radius: 10px;
    }

    .progress-pct {
        font-size: 0.73rem;
        font-weight: 600;
        color: #6B7280;
        min-width: 30px;
        text-align: right;
    }

    /* ── DUE DATE ── */
    .due-date {
        font-size: 0.72rem;
        color: #9CA3AF;
        margin-top: 8px;
    }

    .due-date.overdue {
        color: #EF4444;
    }

    .column.drag-over {
        background: #E5E7EB;
        border: 2px dashed #3B82F6;
    }

    /* ── AVATAR ── */
    .av {
        width: 32px;
        height: 32px;
        background: var(--g2);
        color: var(--w);
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        font-weight: 700;
        font-size: 14px;
        text-transform: uppercase;
    }

    .emp-header {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 20px 0 10px;
        border-top: 1px solid #EEE;
        margin-top: 20px;
    }

    .emp-header:first-child {
        border-top: none;
        margin-top: 0;
    }

    .task-row {
        display: flex;
        flex-direction: column;
        gap: 10px;
        margin-bottom: 20px;
    }

    @media(max-width:767px) {
        .task-board {
            flex-wrap: wrap;
        }

        .modal-body {
            padding: 16px;
        }

        .column {
            min-width: inherit;
            width: 47%;
            justify-content: center;
        }
    }

    @media(max-width:575px) {

        .form-grid {
            grid-template-columns: 1fr;
        }

        .field.span2 {
            grid-column: span 1;
        }

        .column {
            width: 100%;
        }
    }

    @media(max-width:450px){
        .display-flex {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-direction: column;
        }
    }
</style>

<div class="page-hdr">
  <div class="page-hdr-left">
    <h1>Task Assignments</h1>
    <p>Manage and track employee tasks</p>
  </div>
  <div style="display:flex; gap:10px; align-items:center;">
    <form method="GET" action="{{ route('admin.tasks.index') }}" id="dateFilterForm" style="display:flex; gap:10px; align-items:center;">
        <input type="date" name="date" value="{{ $date }}" class="form-control" onchange="document.getElementById('dateFilterForm').submit()" style="width:160px;">
    </form>
    {{-- @if(auth()->user()->role_id !== 1 || optional($modulePermission)->add) --}}
   @if(auth()->user()->role_id !== 1 )
      {{-- <button class="btn btn-primary" onclick="openModal('addTaskModal')">
          + Add Task
      </button> --}}
    @endif
  </div>
</div>
<div class="main-task-board">
@php
    $groupedAssignments = [];
    foreach($tasks as $task) {
        foreach($task->assignments as $assignment) {
            $empId = $assignment->employee_id ?? 0;
            $empName = $assignment->assignedTo->full_name ?? 'Unassigned';
            $groupedAssignments[$empId]['name'] = $empName;
            $groupedAssignments[$empId]['assignments'][] = [
                'id' => $assignment->id,
                'task_id' => $task->id,
                'employee_id' => $assignment->employee_id,
                'work_date' => $assignment->work_date->format('Y-m-d'),
                'title' => $task->title,
                'description' => $task->description,
                'priority' => $task->priority,
                'status' => $assignment->status,
                'approve_status' => $task->approve_status,
                'assigned_by' => $task->assigned_by,
                'reporting_manager_id' => $assignment->assignedTo->reporting_manager_id ?? null,
                'due_date' => $task->due_date?->format('d-m-Y'),
                'is_overdue' => $task->due_date && $task->due_date->isPast() && $assignment->status !== 'completed'
            ];
        }
    }
@endphp

@forelse($groupedAssignments as $empId => $group)
<div class="emp-header">
    <div class="av">{{ substr($group['name'], 0, 1) }}</div>
    <div style="flex:1;">
        <h3 style="font-family:'Syne',sans-serif; font-size:18px; font-weight:700; margin:0;">{{ $group['name'] }}</h3>
        <span style="font-size:12px; color:var(--muted);">Managing {{ count($group['assignments']) }} assignments</span>
    </div>
</div>
<div class="task-board-wrapper">
<div class="task-board">
    @php
        $columns = [
            'pending' => ['title' => 'To Do'],
            'in_progress' => ['title' => 'In Progress'],
            'completed' => ['title' => 'Done'],
            'cancelled' => ['title' => 'Cancelled']
        ];

        
    @endphp
   

    @foreach($columns as $statusKey => $col)
        @php
            $colAssignments = array_filter($group['assignments'], fn($a) => $a['status'] === $statusKey);
        @endphp
        <div class="column" 
             ondragover="allowDrop(event)" 
             ondragenter="allowDrop(event)"
             ondragleave="removeDragOver(event)"
             ondrop="handleDrop(event, '{{ $statusKey }}')"
             data-status="{{ $statusKey }}">
            <div class="col-header">
                <span class="col-title">{{ $col['title'] }}</span>
                <span class="col-count">{{ count($colAssignments) }}</span>
            </div>
            <div class="cards-scroll">
                @foreach($colAssignments as $a)
                    <div class="task-card" 
                         draggable="true" 
                         ondragstart="handleDragStart(event, '{{ $a['id'] }}')"
                         id="task-{{ $a['id'] }}">
                        <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:8px;">
                            <div class="card-title" style="margin:0; flex:1;">
                                {{ $a['title'] }}
                                @if($a['approve_status'] && $a['approve_status'] !== 'pending')
                                    <span class="badge {{ $a['approve_status'] === 'approved' ? 'low' : 'urgent' }}" style="font-size:10px; margin-left:5px;">
                                        {{ ucfirst($a['approve_status']) }}
                                    </span>
                                @endif
                            </div>
                            
                            @if($a['status'] === 'completed')
                                <div style="display:flex; gap:5px;">
                                    @if(
                                            $a['approve_status'] !== 'approved' 
                                            &&
                                            (auth()->user()->role_id == 1 || 
                                             ($a['reporting_manager_id'] == $currentEmployeeId)
                                            )
                                        )

                                       @if(auth()->user()->role_id == 1 || optional($modulePermission)->edit) 
                                            
                                            <button class="btn btn-xs btn-green" onclick="approveTask({{ $a['task_id'] }}, 'approved')" title="Approve">✓</button>
                                            
                                            <a href="javascript:void(0)" onclick='openReassignModal(@json($a))' class="badge medium">Reassign</a>
                                        @endif
                                    @endif
                                    <!-- @if($a['approve_status'] !== 'rejected')
                                        <button class="btn btn-xs btn-danger" onclick="approveTask({{ $a['task_id'] }}, 'rejected')" title="Reject">✕</button>
                                    @endif -->
                                      
                                </div>
                            @else
                                <div class="dropdown">
                                    <button class="btn btn-xs" style="padding:0px 5px; border:none; background:none; font-size:16px;" onclick="toggleTaskMenu(event, {{ $a['id'] }})">⋮</button>
                                    <div id="menu-{{ $a['id'] }}" class="task-menu" style="display:none; position:absolute; right:0; background:white; border:1px solid #EEE; border-radius:8px; box-shadow:0 4px 12px rgba(0,0,0,0.1); z-index:100; min-width:120px;">
                                       
                                        @if(auth()->user()->role_id == 1 ||  ($a['reporting_manager_id'] == $currentEmployeeId || $a['assigned_by'] == auth()->id()))
                                        <a href="javascript:void(0)" onclick="editTask({{ json_encode($a) }})" style="display:block; padding:8px 12px; font-size:12px; color:#444; text-decoration:none;">Edit</a>
                                            <a href="javascript:void(0)" onclick='openReassignModal(@json($a))' style="display:block; padding:8px 12px; font-size:12px; color:#444; text-decoration:none;">Reassign</a>
                                        @endif
                                       @if(auth()->user()->role_id == 1 || ($a['reporting_manager_id'] == $currentEmployeeId || $a['assigned_by'] == auth()->id()))
                                            <form method="POST" action="{{ route('admin.tasks.destroy', $a['task_id']) }}" onsubmit="return confirm('Delete task?')" style="margin:0;">
                                                @csrf @method('DELETE')
                                                <button type="submit" style="display:block; width:100%; text-align:left; border:none; background:none; padding:8px 12px; font-size:12px; color:var(--red); cursor:pointer;">Delete</button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        </div>
                        
                        <div class="meta-row">
                            <span class="meta-value view-detail" onclick='viewTask(@json($a))' style="display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; cursor:pointer;">{{ $a['description'] ?: 'No description' }}</span>
                        </div>

                          @if($a['approve_status'] !== 'approved' && ((auth()->user()->role_id == 1 || $a['employee_id'] == $currentEmployeeId) || (optional($modulePermission)->edit && ($a['reporting_manager_id'] == $currentEmployeeId || $a['assigned_by'] == auth()->id() ))))
                        <div class="card-bottom-row" >
                                <select onchange="updateStatus('{{ $a['id'] }}', this.value)" style="font-size:11px; padding:2px 5px; border:1px solid #EEE; border-radius:4px; background:#F9FAFB; cursor:pointer;">
                                @foreach($columns as $sk => $c)
                                    <option value="{{ $sk }}" {{ $a['status'] == $sk ? 'selected' : '' }}>{{ $c['title'] }}</option>
                                @endforeach
                            </select>
                        </div>
                           @endif
                        <div class="due-date {{ $a['is_overdue'] ? 'overdue' : '' }}">
                            Due: {{ $a['due_date'] }}

                            <span class="badge {{ $a['priority'] }}">{{ ucfirst($a['priority']) }}</span>
                      
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach
</div>
</div>
@empty
    <div class="task-assign-box" style="text-align:center; padding:60px 20px; margin-top:20px; border:2px dashed #EEE; background:transparent;">
        <div style="font-size:48px; margin-bottom:15px; opacity:0.5;">📅</div>
        <h3 style="font-weight:700; color:#374151;">No tasks scheduled for this day</h3>
        <p style="color:#6B7280; max-width:400px; margin:0 auto 20px;">There are no task assignments found for {{ \Carbon\Carbon::parse($date)->format('F d, Y') }}.</p>
        @if(auth()->user()->role_id == 1 || optional($modulePermission)->add)
            {{-- <button class="btn btn-primary" onclick="openModal('addTaskModal')">+ Create New Task</button> --}}
        @endif
    </div>
@endforelse

<style>
    .task-menu a:hover { background: var(--g1); }
    .task-card { position: relative; }
</style>
    </div>
@include('admin.tasks.modals')

  

@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('success'))
    <script>
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: "{{ session('success') }}",
            showConfirmButton: false,
            timer: 2000
        });
    </script>
@endif

@if(session('error'))
    <script>
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'error',
            title: "{{ session('error') }}",
            showConfirmButton: false,
            timer: 2000
        });
    </script>
@endif

<script>

function toggleTaskMenu(event, id) {
    event.stopPropagation();
    const allMenus = document.querySelectorAll('.task-menu');
    allMenus.forEach(menu => {
        if (menu.id !== 'menu-' + id) menu.style.display = 'none';
    });
    const menu = document.getElementById('menu-' + id);
    menu.style.display = menu.style.display === 'none' ? 'block' : 'none';
}

// DRAG AND DROP HANDLERS
function handleDragStart(e, id) {
    e.dataTransfer.setData("text/plain", id);
    e.dataTransfer.effectAllowed = "move";
    e.currentTarget.classList.add('dragging');
}

function allowDrop(e) {
    e.preventDefault();
    e.dataTransfer.dropEffect = "move";
    const column = e.target.closest('.column');
    if (column) column.classList.add('drag-over');
}

function removeDragOver(e) {
    const column = e.target.closest('.column');
    if (column) column.classList.remove('drag-over');
}

function handleDrop(e, newStatus) {
    e.preventDefault();
    document.querySelectorAll('.column').forEach(c => c.classList.remove('drag-over'));

    const id = e.dataTransfer.getData("text/plain");
    console.log("Dropped ID:", id, "Status:", newStatus);
    
    if (id && newStatus) {
        updateStatus(id, newStatus);
    }
}

document.addEventListener('dragend', function(e) {
    if (e.target.classList.contains('task-card')) {
        e.target.classList.remove('dragging');
    }
    document.querySelectorAll('.column').forEach(c => c.classList.remove('drag-over'));
});

document.addEventListener('dragleave', function(e) {
    if (e.target.classList.contains('column')) {
        e.target.classList.remove('drag-over');
    }
});

document.addEventListener('click', function() {
    const allMenus = document.querySelectorAll('.task-menu');
    allMenus.forEach(menu => menu.style.display = 'none');
});

let taskIndex = 1;
function addTaskRow() {
    let html = `
        <div class="task-row border p-2 mb-2" style="position: relative;">
            <label>Title</label>
            <input type="text" name="tasks[${taskIndex}][title]" class="form-control mb-2" placeholder="Title" required>
            
            <label>Description</label>
            <textarea name="tasks[${taskIndex}][description]" class="form-control mb-2" placeholder="Description"></textarea>
            
            <button type="button" class="btn btn-danger btn-sm" onclick="removeTaskRow(this)" style="position: absolute; top: 10px; right: 10px;">×</button>
        </div>
    `;
    document.getElementById('tasksWrapper').insertAdjacentHTML('beforeend', html);
    taskIndex++;
}

function removeTaskRow(btn) {
    btn.closest('.task-row').remove();
}

// STORE TASK
document.getElementById('taskForm').onsubmit = function(e){
    e.preventDefault();

    fetch("{{ route('admin.tasks.store') }}", {
        method: "POST",
        body: new FormData(this),
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        }
    })
    .then(async res => {
        if (!res.ok) {
            const err = await res.json();
            alert(err.message || "An error occurred");
            throw new Error(err.message);
        }
        return res.json();
    })
    .then(res=>{
        if(res.status) location.reload();
        else alert(res.message || "Failed to save");
    }).catch(err => console.error(err));
};

// EDIT TASK
function editTask(data){
    document.getElementById('edit_task_id').value = data.task_id;
    document.getElementById('edit_title').value = data.title;
    document.getElementById('edit_description').value = data.description;

    openModal('editTaskModal');
}

// UPDATE TASK
document.getElementById('editTaskForm').onsubmit = function(e){
    e.preventDefault();

    let id = document.getElementById('edit_task_id').value;

    let url = "{{ route('admin.tasks.update', ':id') }}".replace(':id', id);
    fetch(url + "?_method=PUT", {
        method: "POST",
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            title: document.getElementById('edit_title').value,
            description: document.getElementById('edit_description').value
        })
    })
    .then(async res => {
        if (!res.ok) {
            const err = await res.json();
            alert(err.message || "An error occurred");
            throw new Error(err.message);
        }
        return res.json();
    })
    .then(()=>location.reload()).catch(err => console.error(err));
};

// UPDATE STATUS
async function updateStatus(id, status) {
    Swal.fire({
        title: 'Updating...',
        text: 'Moving task to ' + status,
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    let url = "{{ route('admin.tasks.assignment.update', ':id') }}".replace(':id', id);
    
    try {
        const res = await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ status: status })
        });
        
        const data = await res.json();

        if (res.ok && data.status) {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: "Status updated!",
                showConfirmButton: false,
                timer: 1500
            });
            setTimeout(() => location.reload(), 300);
        } else {
            throw new Error(data.message || "Failed to update");
        }
    } catch (error) {
        Swal.fire({
            icon: 'error',
            title: 'Update Failed',
            text: error.message
        });
    }
}

async function approveTask(taskId, approveStatus) {
    const result = await Swal.fire({
        title: 'Are you sure?',
        text: "You want to " + approveStatus + " this task?",
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: approveStatus === 'approved' ? '#1A9E5C' : '#D93B3B',
        cancelButtonColor: '#7A7672',
        confirmButtonText: 'Yes, ' + approveStatus + ' it!'
    });

    if (!result.isConfirmed) return;

    Swal.fire({
        title: 'Processing...',
        text: 'Updating approval status...',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    let url = "{{ route('admin.tasks.approve', ':id') }}".replace(':id', taskId);
    
    try {
        const res = await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ approve_status: approveStatus })
        });
        
        const data = await res.json();

        if (res.ok && data.status) {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: "Task " + approveStatus + "!",
                showConfirmButton: false,
                timer: 1500
            });
            setTimeout(() => location.reload(), 300);
        } else {
            throw new Error(data.message || "Failed to update approval status");
        }
    } catch (error) {
        Swal.fire({
            icon: 'error',
            title: 'Approval Failed',
            text: error.message
        });
    }
}

// VIEW TASK
function viewTask(task) {
    document.getElementById('view_task_title').innerText = task.title || 'Task Details';
    document.getElementById('view_task_description').innerText = task.description || 'No description provided.';
    openModal('viewTaskModal');
}

// REASSIGN
function openReassignModal(data){
    document.getElementById('reassign_id').value = data.id;
    document.getElementById('reassign_user').value = data.employee_id;
    document.getElementById('reassign_start_date').value = data.work_date;
    document.getElementById('reassign_end_date').value = data.due_date;
    openModal('reassignModal');
}

document.getElementById('reassignForm').onsubmit = function(e){
    e.preventDefault();

    let id = document.getElementById('reassign_id').value;

    let url = "{{ route('admin.tasks.assignment.reassign', ':id') }}".replace(':id', id);
    fetch(url, {
        method: "POST",
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            assigned_to: document.getElementById('reassign_user').value,
            start_date: document.getElementById('reassign_start_date').value,
            end_date: document.getElementById('reassign_end_date').value
        })
    })
    .then(async res => {
        if (!res.ok) {
            const err = await res.json();
            alert(err.message || "An error occurred");
            throw new Error(err.message);
        }
        return res.json();
    })
    .then(()=>location.reload()).catch(err => console.error(err));
};

</script>   
@endpush