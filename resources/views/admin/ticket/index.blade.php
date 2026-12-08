@extends('layouts.admin')

@section('title', 'Ticket Master')
@section('page-title', 'Ticket Master')
@section('page-sub', 'Manage Master Category, Category & Sub Category')

@section('content')


    @php
        $routePrefix = request()->routeIs('staff.*') ? 'staff' : 'admin';
    @endphp
{{-- CUSTOM TOAST MESSAGE --}}
{{-- @if(session('success'))
    <div class="toast-msg toast-success" id="toastMessage">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="toast-msg toast-error" id="toastMessage">
        {{ session('error') }}
    </div>
@endif --}}


    <style>
        /* :root {
            --y: #F5C400;
            --k: #111827;
            --w: #ffffff;
            --border: #e5e7eb;
            --muted: #6b7280;
            --shadow: 0 4px 18px rgba(0, 0, 0, .08);
            --radius: 14px;
            --blue: #2563eb;
            --red: #dc2626;
            --green: #16a34a;
        } */

        .ticket-wrapper {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .top-btns {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 16px;
        }

        .top-card {
            background: #fff;
            border-radius: 8px;
            padding: 12px 18px;
            cursor: pointer;
            box-shadow: 0 2px 10px rgba(0, 0, 0, .05);
            border: 1px solid var(--border);
            border-bottom: 3px solid var(--y);
            transition: .2s;
            text-align: center;
        }

        .top-card:hover {
            transform: translateY(-2px);
            background: #fafafa;
        }

        .top-card h3 {
            margin: 0;
            font-size: 14px;
            font-weight: 700;
        }

        .card {
            background: #fff;
            border-radius: 16px;
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        .card-header {
            padding: 18px 22px;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .card-header h3 {
            margin: 0;
            font-size: 18px;
            font-weight: 800;
        }

        .card-body {
            padding: 20px;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead th {
            background: var(--k); 
            color: var(--y);
            padding: 12px;
            font-size: 12px;
            text-transform: uppercase;
            text-align: left;
        }

        tbody td {
            padding: 14px 12px;
            border-bottom: 1px solid var(--border);
            font-size: 13px;
        }

        tbody tr:hover {
            background: #fafafa;
        }

        .btn {
            /* border: none; */
            border-radius: 8px;
            padding: 8px 14px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 700;
        }

        .btn-yellow {
            background: var(--y);
            color: var(--k);
        }

        .btn-blue {
            background: var(--blue);
            color: var(--w);
        }

        .btn-red {
            background: var(--red);
            color: var(--w);
        }

        .action-btns {
            display: flex;
            gap: 8px;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: var(--muted);
        }

        /* MODAL */

      .modal {
            position: fixed !important;
            inset: 0 !important;
            display: none;
            max-width: 100% !important;
            max-height: 100% !important;
            align-items: center;
            justify-content: center;
            width: 100%;
            height: 100%;
            margin: 0 auto;
            background: rgba(0, 0, 0, .7) !important;
            z-index: 9999999 !important;
            padding: 20px;
            overflow-y: auto;
            backdrop-filter: blur(5px);
        }

        .modal.open {
            display: flex;
        }

        .modal-box {
            width: 100%;
            max-width: 550px;
            max-height: 90vh;
            overflow-y: auto;
            background: var(--w);
            border-radius: 16px;
            animation: popup .2s ease;
        }

        @keyframes popup {
            from {
                transform: scale(.95);
                opacity: 0;
            }

            to {
                transform: scale(1);
                opacity: 1;
            }
        }

        .modal-header {
            padding: 18px 22px;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: var(--k);
        }

        .modal-header h3 {
            margin: 0;
            font-size: 18px;
            color: var(--w);
        }

        .modal-close {
            background: none;
            border: none;
            font-size: 22px;
            cursor: pointer;
            color: var(--w);
        }

        .modal-body {
            padding: 22px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-size: 12px;
            font-weight: 700;
        }

        .form-control {
            width: 100%;
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 11px 12px;
            font-size: 13px;
        }

        textarea.form-control {
            height: 90px;
            resize: none;
        }

        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            padding-top: 10px;
        }

        @media(max-width: 991px) {
           .top-btns {
                display: grid;
                grid-template-columns: repeat(3, 1fr);
                gap: 16px;
            }
        }

        @media(max-width:768px) {
            .card-02{
                background: transparent;
                box-shadow: none;
            }

            .card-02 .card-header{
                padding: 14px 0px;
                border-bottom: none;
            }

            .card-02 .card-body{
                padding: 0;
            }
            .top-btns {
                grid-template-columns: 1fr;
            }

            table,
            thead,
            tbody,
            tr,
            th,
            td {
                display: block;
                width: 100%;
            }

            thead {
                display: none;
            }

            tbody tr {
                border: 1px solid var(--border);
                border-radius: 12px;
                background: var(--w);
                margin-bottom: 15px;
                padding: 10px;
            }

            tbody td {
                display: flex;
                justify-content: space-between;
                gap: 10px;
            }

            tbody td::before {
                content: attr(data-label);
                font-weight: 700;
            }

            .action-btns {
                justify-content: flex-end;
            }
            .master-name{
                text-align:right;
            }
        }
    </style>

    <div class="ticket-wrapper">

        {{-- TOP BUTTONS --}}
        <div class="top-btns">

            <div class="top-card" onclick="showSection('master')">
                <h3>📁 Master Category</h3>
            </div>

            <div class="top-card" onclick="showSection('category')">
                <h3>📂 Category</h3>
            </div>

            <div class="top-card" onclick="showSection('sub')">
                <h3>🗂️ Sub Category</h3>
            </div>

            <div class="top-card" onclick="showSection('desc')">
                <h3>📝 Description</h3>
            </div>

            <div class="top-card" onclick="showSection('call')">
                <h3>📞 Call Category</h3>
            </div>

        </div>

        {{-- MASTER SECTION --}}
        <div class="card card-02 section-box" id="master-section">
            <div class="card-header">
                <h3>Master Category List</h3>

                <button class="btn btn-yellow" onclick="resetMasterForm();openModal('masterModal')">
                    ➕ Add Master
                </button>
            </div>

            <div class="card-body">

                <div class="table-wrap">

                    <table>

                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Description</th>
                                <th>Status</th>
                                <th width="160">Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($masters as $master)
                                <tr>

                                    <td data-label="#">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td data-label="Name">
                                        <div class="master-name">
                                             {{ $master->name }}
                                        </div>
                                    </td>

                                    <td data-label="Description">
                                        {{ $master->description }}
                                    </td>

                                    <td data-label="Status">
                                        @if($master->status == 'active')
                                            <span class="badge badge-green">Active</span>
                                        @else
                                            <span class="badge badge-red">Inactive</span>
                                        @endif
                                    </td>

                                    <td data-label="Action">

                                        <div class="action-btns">

                                            <button   class="btn btn-outline btn-sm"
                                                onclick="editMaster(
                                            '{{ $master->id }}',
                                            `{{ $master->name }}`,
                                            `{{ $master->description }}`,
                                             '{{ $master->status }}'
                                        )">
                                                Edit
                                            </button>

                                            <button class="btn btn-danger btn-sm" onclick="deleteItem('{{ route('admin.master.delete', $master->id) }}')">
                                                Delete
                                            </button>

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="5" class="empty">
                                        No Data Found
                                    </td>
                                </tr>
                            @endforelse
                            

                        </tbody>

                    </table>

                </div>
{{ $masters->links() }}
            </div>

        </div>

        {{-- CATEGORY SECTION --}}
        <div class="card card-02 section-box" id="category-section" style="display:none;">

            <div class="card-header">
                <h3>Category List</h3>

                <button class="btn btn-yellow" onclick="resetCategoryForm();openModal('categoryModal')">

                    ➕ Add Category

                </button>
            </div>

            <div class="card-body">

                <div class="table-wrap">

                    <table>

                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Master</th>
                                <th>Name</th>
                                <th>Description</th>
                                <th>Status</th>
                                <th width="160">Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($categories as $category)
                                <tr>

                                    <td data-label="#">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td data-label="Master">
                                        {{ $category->masterCategory->name ?? '-' }}
                                    </td>

                                    <td data-label="Name">
                                        {{ $category->name }}
                                    </td>

                                    <td data-label="Description">
                                        {{ $category->description }}
                                    </td>

                                    <td data-label="Status">
                                        @if($category->status == 'active')
                                            <span class="badge badge-green">Active</span>
                                        @else
                                            <span class="badge badge-red">Inactive</span>
                                        @endif
                                    </td>

                                    <td data-label="Action">

                                        <div class="action-btns">

                                            <button  class="btn btn-outline btn-sm"
                                                onclick="editCategory(
                                            '{{ $category->id }}',
                                            '{{ $category->master_category_id }}',
                                            `{{ $category->name }}`,
                                            `{{ $category->description }}`,
                                              '{{ $category->status }}'
                                             
                                        )">
                                                Edit
                                            </button>

                                            <button class="btn btn-danger btn-sm" onclick="deleteItem('{{ route('admin.category.delete', $category->id) }}')">
                                                Delete
                                            </button>

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6" class="empty">
                                        No Data Found
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>
{{ $categories->links() }}
            </div>

        </div>

        {{-- SUB SECTION --}}
        <div class="card card-02 section-box" id="sub-section" style="display:none;">

            <div class="card-header">
                <h3>Sub Category List</h3>

                <button class="btn btn-yellow" onclick="resetSubForm();openModal('subModal')">

                    ➕ Add Sub Category

                </button>
            </div>

            <div class="card-body">

                <div class="table-wrap">

                    <table>

                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Master</th>
                                <th>Category</th>
                                <th>Name</th>
                                <th>Description</th>
                                <th>Status</th>
                                <th width="160">Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($subcategories as $sub)
                                <tr>

                                    <td data-label="#">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td data-label="Master">
                                        {{ $sub->masterCategory->name ?? '-' }}
                                    </td>

                                    <td data-label="Category">
                                        {{ $sub->ticketCategory->name ?? '-' }}
                                    </td>

                                    <td data-label="Name">
                                        {{ $sub->name }}
                                    </td>

                                    <td data-label="Description">
                                        {{ $sub->description }}
                                    </td>

                                    <td data-label="Status">
                                        @if($sub->status == 'active')
                                            <span class="badge badge-green">Active</span>
                                        @else
                                            <span class="badge badge-red">Inactive</span>
                                        @endif
                                    </td>

                                    <td data-label="Action">

                                        <div class="action-btns">

                                            <button  class="btn btn-outline btn-sm"
                                                onclick="editSub(
                                            '{{ $sub->id }}',
                                            '{{ $sub->master_category_id }}',
                                            '{{ $sub->ticket_category_id }}',
                                            `{{ $sub->name }}`,
                                            `{{ $sub->description }}`,
                                                '{{ $sub->status }}'
                                        )">
                                                Edit
                                            </button>

                                            <button class="btn btn-danger btn-sm" onclick="deleteItem('{{ route('admin.sub.delete', $sub->id) }}')">
                                                Delete
                                            </button>

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="7" class="empty">
                                        No Data Found
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>
{{ $subcategories->links() }}

            </div>

        </div>

        {{-- DESCRIPTION SECTION --}}
        <div class="card card-02 section-box" id="desc-section" style="display:none;">

            <div class="card-header">
                <h3>Description List</h3>

                <button class="btn btn-yellow" onclick="resetDescForm();openModal('descModal')">
                    ➕ Add Description
                </button>
            </div>

            <div class="card-body">

                <div class="table-wrap">

                    <table>

                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Master</th>
                                <th>Category</th>
                                <th>Sub Category</th>
                                <th>Description</th>
                                <th>Status</th>
                                <th width="160">Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($descriptions as $desc)
                                <tr>

                                    <td data-label="#">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td data-label="Master">
                                        {{ $desc->masterCategory->name ?? '-' }}
                                    </td>

                                    <td data-label="Category">
                                        {{ $desc->category->name ?? '-' }}
                                    </td>

                                    <td data-label="Sub Category">
                                        {{ $desc->subcategory->name ?? '-' }}
                                    </td>

                                    <td data-label="Description">
                                        {{ $desc->description }}
                                    </td>

                                    <td data-label="Status">
                                        @if($desc->status == 'active')
                                            <span class="badge badge-green">Active</span>
                                        @else
                                            <span class="badge badge-red">Inactive</span>
                                        @endif
                                    </td>

                                    <td data-label="Action">

                                        <div class="action-btns">

                                            <button class="btn btn-outline btn-sm"
                                                onclick="editDesc(
                                            '{{ $desc->id }}',
                                            '{{ $desc->master_category_id }}',
                                            '{{ $desc->ticket_category_id }}',
                                            '{{ $desc->ticket_subcategory_id }}',
                                            `{{ $desc->description }}`,
                                            '{{ $desc->status }}'
                                        )">
                                                Edit
                                            </button>

                                            <button class="btn btn-danger btn-sm" onclick="deleteItem('{{ route('admin.desc.delete', $desc->id) }}')">
                                                Delete
                                            </button>

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="7" class="empty">
                                        No Data Found
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>
{{ $descriptions->links() }}

            </div>

        </div>

        {{-- CALL SECTION --}}
        <div class="card card-02 section-box" id="call-section" style="display:none;">

            <div class="card-header">
                <h3>Call Category List</h3>

                <button class="btn btn-yellow" onclick="resetCallForm();openModal('callModal')">
                    ➕ Add Call Category
                </button>
            </div>

            <div class="card-body">

                <div class="table-wrap">

                    <table>

                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Description</th>
                                <th>Status</th>
                                <th width="160">Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($call_categories as $call)
                                <tr>

                                    <td data-label="#">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td data-label="Name">
                                        {{ $call->name }}
                                    </td>

                                    <td data-label="Description">
                                        {{ $call->description }}
                                    </td>

                                    <td data-label="Status">
                                        @if($call->status == 'active')
                                            <span class="badge badge-green">Active</span>
                                        @else
                                            <span class="badge badge-red">Inactive</span>
                                        @endif
                                    </td>

                                    <td data-label="Action">

                                        <div class="action-btns">

                                            <button class="btn btn-outline btn-sm"
                                                onclick="editCall(
                                            '{{ $call->id }}',
                                            `{{ $call->name }}`,
                                            `{{ $call->description }}`,
                                            '{{ $call->status }}'
                                        )">
                                                Edit
                                            </button>

                                            <button class="btn btn-danger btn-sm" onclick="deleteItem('{{ route('admin.call.delete', $call->id) }}')">
                                                Delete
                                            </button>

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="5" class="empty">
                                        No Data Found
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>
             {{ $call_categories->links() }}
            </div>

        </div>

    </div>


    {{-- MASTER MODAL --}}
    <div class="modal" id="masterModal">

        <div class="modal-box">

            <div class="modal-header">

                <h3 id="masterTitle">
                    Add Master Category
                </h3>

                <button class="modal-close" onclick="closeModal('masterModal')">

                    ×

                </button>

            </div>

            <div class="modal-body">

                <form id="masterForm" action="{{ route('admin.master.store') }}" method="POST" onsubmit="handleFormSubmit(event, this, 'masterModal')">

                    @csrf

                    <div class="form-group">

                        <label>Name</label>

                        <input type="text" name="name" id="master_name" class="form-control" required>

                    </div>

                    <div class="form-group">

                        <label>Description</label>

                        <textarea name="description" id="master_description" class="form-control"></textarea>

                    </div>
                    <div class="form-group" id="master_status_div" style="display:none;">

                        <label>Status</label>

                        <select name="status"
                                id="master_status"
                                class="form-control">

                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>

                        </select>

                    </div>

                    <div class="modal-footer">

                        <button type="button" class="btn btn-outline" onclick="closeModal('masterModal')">

                            Cancel

                        </button>

                        <button class="btn btn-yellow">
                            Save
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>


    {{-- CATEGORY MODAL --}}
    <div class="modal" id="categoryModal">

        <div class="modal-box">

            <div class="modal-header">

                <h3 id="categoryTitle">
                    Add Category
                </h3>

                <button class="modal-close" onclick="closeModal('categoryModal')">

                    ×

                </button>

            </div>

            <div class="modal-body">

                <form id="categoryForm" action="{{ route('admin.category.store') }}" method="POST" onsubmit="handleFormSubmit(event, this, 'categoryModal')">

                    @csrf

                    <div class="form-group">

                        <label>Master Category</label>

                        <select name="master_category_id" id="category_master_id" class="form-control" required>

                            <option value="">
                                Select Master
                            </option>

                            @foreach ($all_masters as $master)
                                <option value="{{ $master->id }}">
                                    {{ $master->name }}
                                </option>
                            @endforeach

                        </select>

                    </div>

                    <div class="form-group">

                        <label>Name</label>

                        <input type="text" name="name" id="category_name" class="form-control" required>

                    </div>

                    <div class="form-group">

                        <label>Description</label>

                        <textarea name="description" id="category_description" class="form-control"></textarea>

                    </div>
                     <div class="form-group" id="category_status_div" style="display:none;">

                        <label>Status</label>

                        <select name="status"
                                id="category_status"
                                class="form-control">

                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>

                        </select>

                    </div>

                    <div class="modal-footer">

                        <button type="button" class="btn btn-outline" onclick="closeModal('categoryModal')">
                            Cancel
                        </button>

                        <button class="btn btn-yellow">
                            Save
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>


    {{-- SUB MODAL --}}
    <div class="modal" id="subModal">

        <div class="modal-box">

            <div class="modal-header">

                <h3 id="subTitle">
                    Add Sub Category
                </h3>

                <button class="modal-close" onclick="closeModal('subModal')">

                    ×

                </button>

            </div>

            <div class="modal-body">

                <form id="subForm" action="{{ route('admin.sub.store') }}" method="POST" onsubmit="handleFormSubmit(event, this, 'subModal')">

                    @csrf

                    <div class="form-group">

                        <label>Master Category</label>

                        <select name="master_category_id" id="sub_master_id" class="form-control" required>

                            <option value="">
                                Select Master
                            </option>

                            @foreach ($all_masters as $master)
                                <option value="{{ $master->id }}">
                                    {{ $master->name }}
                                </option>
                            @endforeach

                        </select>

                    </div>

                    <div class="form-group">

                        <label>Category</label>

                        <select name="ticket_category_id" id="sub_category_id" class="form-control" required>

                            <option value="">
                                Select Category
                            </option>

                            @foreach ($all_categories as $category)
                                <option value="{{ $category->id }}" data-master-id="{{ $category->master_category_id ?? '' }}">
                                    {{ $category->name }}
                                </option>
                            @endforeach

                        </select>

                    </div>

                    <div class="form-group">

                        <label>Name</label>

                        <input type="text" name="name" id="sub_name" class="form-control" required>

                    </div>

                    <div class="form-group">

                        <label>Description</label>

                        <textarea name="description" id="sub_description" class="form-control"></textarea>

                    </div>

                     <div class="form-group" id="sub_status_div" style="display:none;">


                        <label>Status</label>

                        <select name="status"
                                id="sub_status"
                                class="form-control">

                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>

                        </select>

                    </div>

                    <div class="modal-footer">

                        <button type="button" class="btn btn-outline" onclick="closeModal('subModal')">

                            Cancel

                        </button>

                        <button class="btn btn-yellow">
                            Save
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

    {{-- DESC MODAL --}}
    <div class="modal" id="descModal">

        <div class="modal-box">

            <div class="modal-header">

                <h3 id="descTitle">
                    Add Ticket Description
                </h3>

                <button class="modal-close" onclick="closeModal('descModal')">
                    ×
                </button>

            </div>

            <div class="modal-body">

                <form id="descForm" action="{{ route('admin.desc.store') }}" method="POST" onsubmit="handleFormSubmit(event, this, 'descModal')">

                    @csrf

                    <div class="form-group">
                        <label>Master Category</label>
                        <select name="master_category_id" id="desc_master_id" class="form-control" required>
                            <option value="">Select Master</option>
                            @foreach ($all_masters as $master)
                                <option value="{{ $master->id }}">{{ $master->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Category</label>
                        <select name="ticket_category_id" id="desc_category_id" class="form-control" required>
                            <option value="">Select Category</option>
                            @foreach ($all_categories as $category)
                                <option value="{{ $category->id }}" data-master-id="{{ $category->master_category_id ?? '' }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Sub Category</label>
                        <select name="ticket_subcategory_id" id="desc_subcategory_id" class="form-control" required>
                            <option value="">Select Sub Category</option>
                            @foreach ($all_subcategories as $sub)
                                <option value="{{ $sub->id }}" data-category-id="{{ $sub->ticket_category_id ?? '' }}">{{ $sub->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" id="desc_text" class="form-control" required></textarea>
                    </div>

                    <div class="form-group" id="desc_status_div" style="display:none;">
                        <label>Status</label>
                        <select name="status" id="desc_status" class="form-control">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline" onclick="closeModal('descModal')">Cancel</button>
                        <button class="btn btn-yellow">Save</button>
                    </div>

                </form>

            </div>

        </div>

    </div>
    
    {{-- CALL MODAL --}}
    <div class="modal" id="callModal">
        <div class="modal-box">
            <div class="modal-header">
                <h3 id="callTitle">Add Call Category</h3>
                <button class="modal-close" onclick="closeModal('callModal')">×</button>
            </div>
            <div class="modal-body">
                <form id="callForm" action="{{ route('admin.call.store') }}" method="POST" onsubmit="handleFormSubmit(event, this, 'callModal')">
                    @csrf
                    <div class="form-group">
                        <label>Name</label>
                        <input type="text" name="name" id="call_name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" id="call_description" class="form-control"></textarea>
                    </div>
                    <div class="form-group" id="call_status_div" style="display:none;">
                        <label>Status</label>
                        <select name="status" id="call_status" class="form-control">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline" onclick="closeModal('callModal')">Cancel</button>
                        <button class="btn btn-yellow">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function toast(msg, type = 'ok') {
            let toast = document.getElementById('toast');
            if (!toast) {
                toast = document.createElement('div');
                toast.id = 'toast';
                toast.style = 'position:fixed;top:20px;right:20px;padding:12px 24px;border-radius:8px;color:white;font-weight:600;z-index:99999;transition:0.3s;transform:translateY(-100px);opacity:0;';
                document.body.appendChild(toast);
            }
            toast.textContent = msg;
            toast.style.background = type === 'ok' ? 'var(--green)' : 'var(--red)';
            toast.style.transform = 'translateY(0)';
            toast.style.opacity = '1';
            setTimeout(() => {
                toast.style.transform = 'translateY(-100px)';
                toast.style.opacity = '0';
            }, 3000);
        }

        async function handleFormSubmit(e, form, modalId) {
            e.preventDefault();
            const btn = form.querySelector('button[class*="btn-yellow"]');
            const originalText = btn.textContent;
            btn.disabled = true;
            btn.textContent = 'Saving...';

            const formData = new FormData(form);
            const url = form.action;

            try {
                const res = await fetch(url, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                });

                const data = await res.json();

                if (data.success) {
                    toast(data.message || 'Saved successfully');
                    closeModal(modalId);
                    setTimeout(() => location.reload(), 1000);
                } else {
                    toast(data.message || 'Validation error', 'err');
                    if (data.errors) {
                        console.error(data.errors);
                    }
                }
            } catch (err) {
                console.error(err);
                toast('Server error occurred', 'err');
            } finally {
                btn.disabled = false;
                btn.textContent = originalText;
            }
        }

        async function deleteItem(url) {
            const result = await Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!'
            });

            if (!result.isConfirmed) return;

            try {
                const res = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-HTTP-Method-Override': 'DELETE',
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        _method: 'DELETE'
                    })
                });

                if (!res.ok) {
                    const text = await res.text();
                    console.error('Delete failed:', text);
                    toast('Error: ' + res.status, 'err');
                    return;
                }

                const data = await res.json();

                if (data.success) {
                    toast(data.message || 'Deleted successfully');
                    setTimeout(() => location.reload(), 1000);
                } else {
                    toast(data.message || 'Error deleting item', 'err');
                }
            } catch (err) {
                console.error('Delete error:', err);
                toast('Server error occurred', 'err');
            }
        }

        function openModal(id) {
            const modal = document.getElementById(id);
            modal.classList.add('open');
            document.body.style.overflow = 'hidden';
        }

        function closeModal(id) {

            document.getElementById(id).classList.remove('open');

            document.body.style.overflow = 'auto';
        }

        document.querySelectorAll('.modal').forEach(modal => {

            modal.addEventListener('click', function(e) {

                if (e.target === this) {

                    this.classList.remove('open');

                    document.body.style.overflow = 'auto';
                }

            });

        });

        function showSection(type) {

            document.querySelectorAll('.section-box').forEach(box => {

                box.style.display = 'none';

            });

            document.getElementById(type + '-section').style.display = 'block';
            
            localStorage.setItem('activeTicketTab', type);
            
            // Update header styles to show active tab
            document.querySelectorAll('.top-card').forEach(card => {
                card.style.borderBottomColor = 'var(--y)';
                if(card.getAttribute('onclick').includes(`'${type}'`)) {
                    card.style.borderBottomColor = 'var(--blue)';
                }
            });
        }

        // Initialize active tab from localStorage
        window.addEventListener('DOMContentLoaded', () => {
            // Teleport modals to body to escape parent transform/containment
            document.querySelectorAll('.modal').forEach(modal => {
                document.body.appendChild(modal);
            });

            const activeTab = localStorage.getItem('activeTicketTab') || 'master';
            showSection(activeTab);
        });

        /* MASTER */

        function resetMasterForm() {

            let form = document.getElementById('masterForm');

            form.reset();

            form.action = "{{ route('admin.master.store') }}";
           

            document.getElementById('masterTitle').innerText =
                'Add Master Category';

                document.getElementById('master_status_div').style.display = 'none';


            let method = document.getElementById('master_method');

            if (method) {
                method.remove();
            }
        }

        function editMaster(id, name, description,status) {

            openModal('masterModal');

            document.getElementById('masterTitle').innerText =
                'Edit Master Category';

            document.getElementById('master_name').value = name;

            document.getElementById('master_description').value =
                description ?? '';

                 document.getElementById('master_status').value = status;

            document.getElementById('master_status_div').style.display = 'block';

            let form = document.getElementById('masterForm');

            // form.action = '/admin/master/update/' + id;
         form.action = "{{ route('admin.master.update', ':id') }}".replace(':id', id);

            if (!document.getElementById('master_method')) {

                form.insertAdjacentHTML(
                    'beforeend',
                    `<input type="hidden"
                    name="_method"
                    value="PUT"
                    id="master_method">`
                );

            }
        }

        /* CATEGORY */

        function resetCategoryForm() {

            let form = document.getElementById('categoryForm');

            form.reset();

            form.action = "{{ route('admin.category.store') }}";

            document.getElementById('categoryTitle').innerText =
                'Add Category';
                  document.getElementById('category_status_div').style.display = 'none';


            let method = document.getElementById('category_method');

            if (method) {
                method.remove();
            }
        }


        function editCategory(id, master_id, name, description, status){

            openModal('categoryModal');

            document.getElementById('categoryTitle').innerText =
                'Edit Category';

            document.getElementById('category_master_id').value =
                master_id;

            document.getElementById('category_name').value = name;

            document.getElementById('category_description').value =
                description ?? '';

            document.getElementById('category_status').value = status;

            document.getElementById('category_status_div').style.display = 'block';

            let form = document.getElementById('categoryForm');

            form.action = "{{ route('admin.category.update', ':id') }}".replace(':id', id);

            if (!document.getElementById('category_method')) {

                form.insertAdjacentHTML(
                    'beforeend',
                    `<input type="hidden"
                    name="_method"
                    value="PUT"
                    id="category_method">`
                );

            }
        }
        /* SUB */

        function resetSubForm() {
            let form = document.getElementById('subForm');
            form.reset();
            
            let masterSelect = document.getElementById('sub_master_id');
            if (masterSelect) masterSelect.dispatchEvent(new Event('change'));

            form.action = "{{ route('admin.sub.store') }}";
            document.getElementById('subTitle').innerText =
                'Add Sub Category';
                  document.getElementById('sub_status_div').style.display = 'none';

            let method = document.getElementById('sub_method');

            if (method) {
                method.remove();
            }
        }

     
        function editSub(id, master_id, category_id, name, description, status) {

    openModal('subModal');

    document.getElementById('subTitle').innerText =
        'Edit Sub Category';

    document.getElementById('sub_master_id').value =
        master_id;
    document.getElementById('sub_master_id').dispatchEvent(new Event('change'));

    document.getElementById('sub_category_id').value =
        category_id;

    document.getElementById('sub_name').value = name;

    document.getElementById('sub_description').value =
        description ?? '';

    document.getElementById('sub_status').value = status;

    document.getElementById('sub_status_div').style.display = 'block';

    let form = document.getElementById('subForm');

    form.action = "{{ route('admin.sub.update', ':id') }}".replace(':id', id);

    if (!document.getElementById('sub_method')) {

        form.insertAdjacentHTML(
            'beforeend',
            `<input type="hidden"
            name="_method"
            value="PUT"
            id="sub_method">`
        );

    }
}

        /* DESC */

        function resetDescForm() {
            let form = document.getElementById('descForm');
            form.reset();
            
            let masterSelect = document.getElementById('desc_master_id');
            if (masterSelect) masterSelect.dispatchEvent(new Event('change'));
            
            form.action = "{{ route('admin.desc.store') }}";
            document.getElementById('descTitle').innerText = 'Add Ticket Description';
            document.getElementById('desc_status_div').style.display = 'none';

            let method = document.getElementById('desc_method');
            if (method) method.remove();
        }

        function editDesc(id, master_id, category_id, sub_id, description, status) {
            openModal('descModal');
            document.getElementById('descTitle').innerText = 'Edit Ticket Description';
            document.getElementById('desc_master_id').value = master_id;
            document.getElementById('desc_master_id').dispatchEvent(new Event('change'));
            document.getElementById('desc_category_id').value = category_id;
            document.getElementById('desc_category_id').dispatchEvent(new Event('change'));
            document.getElementById('desc_subcategory_id').value = sub_id;
            document.getElementById('desc_text').value = description;
            document.getElementById('desc_status').value = status;
            document.getElementById('desc_status_div').style.display = 'block';

            let form = document.getElementById('descForm');
            form.action = "{{ route('admin.desc.update', ':id') }}".replace(':id', id);

            if (!document.getElementById('desc_method')) {
                form.insertAdjacentHTML(
                    'beforeend',
                    `<input type="hidden" name="_method" value="PUT" id="desc_method">`
                );
            }
        }

        /* CALL */

        function resetCallForm() {
            let form = document.getElementById('callForm');
            form.reset();
            form.action = "{{ route('admin.call.store') }}";
            document.getElementById('callTitle').innerText = 'Add Call Category';
            document.getElementById('call_status_div').style.display = 'none';

            let method = document.getElementById('call_method');
            if (method) method.remove();
        }

        function editCall(id, name, description, status) {
            openModal('callModal');
            document.getElementById('callTitle').innerText = 'Edit Call Category';
            document.getElementById('call_name').value = name;
            document.getElementById('call_description').value = description ?? '';
            document.getElementById('call_status').value = status;
            document.getElementById('call_status_div').style.display = 'block';

            let form = document.getElementById('callForm');
            form.action = "{{ route('admin.call.update', ':id') }}".replace(':id', id);

            if (!document.getElementById('call_method')) {
                form.insertAdjacentHTML(
                    'beforeend',
                    `<input type="hidden" name="_method" value="PUT" id="call_method">`
                );
            }
        }
        document.addEventListener('DOMContentLoaded', function() {
            // Dependent Dropdowns Logic using robust JSON arrays
            const allCategories = @json($all_categories);
            const allSubcategories = @json($all_subcategories);

            // Sub Modal logic
            const subMasterSelect = document.getElementById('sub_master_id');
            const subCategorySelect = document.getElementById('sub_category_id');
            
            if (subMasterSelect && subCategorySelect) {
                subMasterSelect.addEventListener('change', function() {
                    let masterId = this.value;
                    let currentVal = subCategorySelect.value;
                    
                    subCategorySelect.innerHTML = '<option value="">Select Category</option>';
                    
                    if (masterId) {
                        allCategories.forEach(function(cat) {
                            if (cat.master_category_id == masterId) {
                                let opt = document.createElement('option');
                                opt.value = cat.id;
                                opt.textContent = cat.name;
                                subCategorySelect.appendChild(opt);
                            }
                        });
                    }
                    
                    if (Array.from(subCategorySelect.options).some(opt => opt.value === currentVal)) {
                        subCategorySelect.value = currentVal;
                    }
                });
                
                // Initialize
                subMasterSelect.dispatchEvent(new Event('change'));
            }

            // Desc Modal logic
            const descMasterSelect = document.getElementById('desc_master_id');
            const descCategorySelect = document.getElementById('desc_category_id');
            const descSubSelect = document.getElementById('desc_subcategory_id');

            if (descMasterSelect && descCategorySelect) {
                descMasterSelect.addEventListener('change', function() {
                    let masterId = this.value;
                    let currentVal = descCategorySelect.value;
                    
                    descCategorySelect.innerHTML = '<option value="">Select Category</option>';
                    
                    if (masterId) {
                        allCategories.forEach(function(cat) {
                            if (cat.master_category_id == masterId) {
                                let opt = document.createElement('option');
                                opt.value = cat.id;
                                opt.textContent = cat.name;
                                descCategorySelect.appendChild(opt);
                            }
                        });
                    }
                    
                    if (Array.from(descCategorySelect.options).some(opt => opt.value === currentVal)) {
                        descCategorySelect.value = currentVal;
                    }
                    // Trigger change on category to update subcategories
                    descCategorySelect.dispatchEvent(new Event('change'));
                });

                descCategorySelect.addEventListener('change', function() {
                    let categoryId = this.value;
                    let currentVal = descSubSelect.value;
                    
                    descSubSelect.innerHTML = '<option value="">Select Sub Category</option>';
                    
                    if (categoryId) {
                        allSubcategories.forEach(function(sub) {
                            if (sub.ticket_category_id == categoryId) {
                                let opt = document.createElement('option');
                                opt.value = sub.id;
                                opt.textContent = sub.name;
                                descSubSelect.appendChild(opt);
                            }
                        });
                    }
                    
                    if (Array.from(descSubSelect.options).some(opt => opt.value === currentVal)) {
                        descSubSelect.value = currentVal;
                    }
                });
                
                // Initialize
                descMasterSelect.dispatchEvent(new Event('change'));
            }
        });
    </script>

@endpush
