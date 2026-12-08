<!-- Add task Modal -->
<div class="modal-overlay" id="addTaskModal">
    <div class="modal">
        <form id="taskForm">
            <div class="modal-hdr">
                <h3>Add Task</h3>
                <span class="modal-close" onclick="closeModal('addTaskModal')">&times;</span>
            </div>

                <div class="modal-body">

                    <div class="form-grid form-grid-02">
                       <div class="field">
                            <label>Employee</label>
                            <select name="employee_id" class="form-control" required>
                                <option value="">Select Employee</option>
                                @foreach($employees as $employee)
                                    <option value="{{ $employee->id }}">{{ $employee->full_name }} </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="field">
                            <label>Work Date</label>
                            <div class="display-flex">
                                <input type="date" name="start_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                                <span>-</span>
                                <input type="date" name="end_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                            </div>
                        </div>
                    </div>

                    <label style="margin:10px 0px; display: inline-flex;">Tasks</label>
                    <div id="tasksWrapper">
                        <div class="task-row task-description border p-2 mb-2" style="position: relative;">
                            <label>Title</label>
                            <input type="text" name="tasks[0][title]" class="form-control mb-2" placeholder="Title" required>

                            <label>Description</label>
                            <textarea name="tasks[0][description]" class="form-control mb-2" placeholder="Description"></textarea>

                            <button type="button" class="btn btn-danger btn-sm" onclick="removeTaskRow(this)" style="position: absolute; top: 10px; right: 10px; display: none;">×</button>
                        </div>
                    </div>

                    <button type="button" class="btn btn-primary mb-3 btn-sm" onclick="addTaskRow()">
                        + Add More Task
                    </button>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline" onclick="closeModal('addTaskModal')">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save</button>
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
                <div class="row mb-3">
                    <div class="col">
                        <label for="reassign_user">Assign To</label>
                        <select id="reassign_user" class="form-control mb-2" required>
                            @foreach($employees as $employee)
                                <option value="{{ $employee->id }}">{{ $employee->full_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col">
                        <label for="reassign_date">Work Date</label><br>
                        <div class="display-flex">
                            <input type="date" id="reassign_start_date" class="form-control" required>
                            <span>-</span>
                            <input type="date" id="reassign_end_date" class="form-control" required>
                        </div>
                    </div>
                </div>

            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('reassignModal')">Cancel</button>
                <button type="submit" class="btn btn-warning">Reassign</button>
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

 