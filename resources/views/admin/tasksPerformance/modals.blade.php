<style>
    .assign-new-task-form{
         display:grid;
         grid-template-columns: repeat(2, 1fr) !important;
    }
    .reassign-work-date{
       display: flex;
       align-items: center;
       gap: 10px;
    }
    @media(max-width:991px){
        .reassign-task-form{
            display: flex;
            flex-direction: column;
        }
    }
    @media(max-width:575px){
        .assign-new-task-form{
            grid-template-columns: repeat(1, 1fr) !important;
        }
         .reassign-work-date{
         flex-wrap: wrap;
        }
    }
</style>

<!-- Add task Modal -->
<div class="modal-overlay" id="addTaskModalAdmin">
    <div class="modal">
        <form id="taskForm">
            @csrf
            <div class="modal-hdr">
                <h3>Assign New Task</h3>
                <span class="modal-close" onclick="closeModal('addTaskModalAdmin')">&times;</span>
            </div>

            <div class="modal-body">
                <div id="assign-alert"></div>
                <div class="form-grid  assign-new-task-form">
                    <div class="field">
                        <label class="lbl">Task Title *</label>
                        <input type="text" name="title" id="t-title" placeholder="Clear, actionable task name" required>
                    </div>
                    <div class="field">
                        <label class="lbl">Priority *</label>
                        <select name="priority" id="t-priority">
                            <!-- <option value="critical">🔴 Critical</option> -->
                            <option value="high">🟠 High</option>
                            <option value="medium" selected>🔵 Medium</option>
                            <option value="low">🟢 Low</option>
                        </select>
                    </div>
                    <div class="field">
                        <label class="lbl">Description / Instructions</label>
                        <textarea name="description" id="t-desc" rows="2" placeholder="Detailed task instructions, expected output, any dependencies…"></textarea>
                    </div>
                    <div class="field">
                        <label class="lbl">Assign To *</label>
                        <select name="employee_id" id="t-emp" onchange="onTaskEmpChange()" required>
                            <option value="">Select employee…</option>
                            @foreach($employees as $employee)
                            @php
                                $deprtmentName = $employee->department->name ?? ($employee->getRawOriginal('department') ?? 'N/A') ;      
                                $deprtmentName = '('.$deprtmentName.')';
                            @endphp
                                <option value="{{ $employee->id }}" 
                                        data-dept="{{ $deprtmentName }}" 
                                        data-dept-id="{{ $employee->department_id ?? (\App\Models\Department::where('name', (is_object($employee->department) ? $employee->department->name : $employee->department))->first()?->id ?? '') }}">{{ $employee->full_name.' '.$deprtmentName }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field">
                        <label class="lbl">Department</label>
                        <input type="text" id="t-dept" readonly style="color:var(--muted);" placeholder="Auto-filled">
                        <input type="hidden" name="department_id" id="t-dept-id">
                    </div>
                    <div class="field">
                        <label class="lbl">Category</label>
                        <select name="category" id="t-cat">
                            <option value="">General</option>
                        </select>
                    </div>
                    <div class="field">
                        <label class="lbl">Start Date *</label>
                        <input type="date" name="start_date" id="t-start" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="field">
                        <label class="lbl">Due Date *</label>
                        <input type="date" name="due_date" id="t-due" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="field">
                        <label class="lbl">Estimated Hours</label>
                        <input type="number" name="estimated_hours" id="t-hrs" min="0.5" step="0.5" placeholder="e.g. 4">
                    </div>
                    <div class="field">
                        <label class="lbl">Recurring?</label>
                        <select name="recurring" id="t-recur">
                            <option value="no">No — One Time</option>
                            <option value="daily">Daily</option>
                            <option value="weekly">Weekly</option>
                            <option value="monthly">Monthly</option>
                        </select>
                    </div>
                    <div class="field">
                        <label class="lbl">Tags / Labels (comma-separated)</label>
                        <input type="text" name="tags" id="t-tags" placeholder="e.g. client-facing, urgent, Q2">
                    </div>
                    <!-- <div class="field">
                        <label class="lbl">Assigned By</label>
                        <input type="text" name="assigned_by_name" id="t-assigner" placeholder="Your name" value="{{ auth()->user()->name }}">
                    </div> -->
                    <div class="field">
                        <label class="lbl">Success Criteria / Expected Output</label>
                        <textarea name="success_criteria" id="t-success" rows="2" placeholder="What does 'done' look like for this task?"></textarea>
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('addTaskModalAdmin')">Cancel</button>
                <button type="submit" class="btn btn-yellow">✅ Assign Task</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Task Modal -->
<div class="modal-overlay" id="editTaskModal">
    <div class="modal">
        <form id="editTaskForm">
            <div class="modal-hdr">
                <h3>Edit Task</h3>
                <span class="modal-close" onclick="closeModal('editTaskModal')">&times;</span>
            </div>

                <div class="modal-body">
                    <input type="hidden" id="edit_task_id">

                    <label for="edit_title">Title</label>
                    <input type="text" id="edit_title" class="form-control mb-2" placeholder="Title">

                    <label for="edit_description">Description</label>
                    <textarea id="edit_description" class="form-control mb-3" placeholder="Description"></textarea>
                </div>  

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline" onclick="closeModal('editTaskModal')">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
</div>

<div class="modal-overlay" id="reassignModal">
    <div class="modal">
        <form id="reassignForm">
            <div class="modal-hdr">
                <h3>Reassign Task</h3>
                <span class="modal-close" onclick="closeModal('reassignModal')">&times;</span>
            </div>

            <div class="modal-body">

                <input type="hidden" id="reassign_id">
                <input type="hidden" id="reassign_dept_id">
                <div class="form-grid reassign-task-form">
                    <div class="field">
                        <label for="reassign_user">Assign To <span id="reassign_dept_label" style="font-size:10px; color:var(--muted); margin-left:5px;"></span></label>
                        <select id="reassign_user" class="form-control mb-2" required>
                            @foreach($employees as $employee)
                                <option value="{{ $employee->id }}" 
                                        data-dept="{{ $employee->department->name ?? ($employee->getRawOriginal('department') ?? 'N/A') }}"
                                        data-dept-id="{{ $employee->department_id ?? (\App\Models\Department::where('name', (is_object($employee->department) ? $employee->department->name : $employee->department))->first()?->id ?? '') }}">{{ $employee->full_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field">
                        <label for="reassign_date">Work Date</label>
                        <div class="reassign-work-date">
                            <input type="date" id="reassign_start_date" class="form-control" required>
                            <span>-</span>
                            <input type="date" id="reassign_end_date" class="form-control" required>
                        </div>
                    </div>
                </div>

            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('reassignModal')">Cancel</button>
                <button type="submit" class="btn btn-primary">Reassign</button>
            </div>
        </form>
    </div>
</div>

<!-- View Task Modal -->
<div class="modal-overlay" id="viewTaskModal">
    <div class="modal">
        <div class="modal-hdr">
            <h3 id="view_task_title">Task Details</h3>
            <span class="modal-close" onclick="closeModal('viewTaskModal')">&times;</span>
        </div>
        <div class="modal-body">
            <div id="view_task_description" style="white-space: pre-wrap; font-size: 14px; color: #444; line-height: 1.6;"></div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline" onclick="closeModal('viewTaskModal')">Close</button>
        </div>
    </div>
</div>

