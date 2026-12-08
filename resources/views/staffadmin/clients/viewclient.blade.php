 @extends('layouts.admin')

    @section('title', 'Clients')
    @section('page-title', 'Clients')
    @section('page-sub', 'View and track your clients requests')

    @section('content')
    <style>
        @media(max-width:575px){
        .modal-body {
        padding: 14px;
        }
        .modal-footer {
            padding: 16px 14px;
        }
        .btn {
            padding: 9px 14px;
        }
    }
    </style>

    <link href="{{ asset('assets/staff/css/style.css'      ) }}" rel="stylesheet">

    <div class="page-hdr">
        <div class="page-hdr-left">
            <h1>Clients</h1>
            <p>Detail</p>
        </div>
        {{-- <button class="btn btn-yellow" onclick="openModal('applyLeaveModal')">+ Add Daily Action</button> --}}

        <button class="btn btn-yellow" id="openActionModal">
            + Add Daily Action
        </button>
    </div>


    <div class="card">
        <div class="card-hdr">
            <span class="card-hdr-title">Detail</span>
        </div>
        <div class="card-body">
            <div class="client-view-section">
                <div class="client-view-card">
                    <div class="client-view-card-header">
                        <div class="client-view-card-title">Your
                            90-Day Growth Plan
                        </div>
                        <div class="growth-plan-btn">
                            <button class="btn btn-yellow action-btn active" data-type="daily">daily</button>
                            <button class="btn btn-yellow action-btn" data-type="weekly">weekly</button>
                            <button class="btn btn-yellow action-btn" data-type="monthly">monthly</button>
                        </div>
                    </div>
                    <div class="client-view-card-body ">
                            <div id="action-container">
                          @forelse($actions as $item)
                        <div class="client-view-desc-page">
                            <div class="title-box">
                                {{-- <h2>title name</h2> --}}
                                 <h2>{{ $item->title }}</h2>
                            </div>
                            <div class="desc-box">
                                <p>
                                    {{-- Lorem ipsum dolor sit amet, consectetur adipisicing elit. Explicabo eos ipsa velit
                                    fugit quod consequatur repellendus porro adipisci laudantium nobis. --}}
                                      <p>{{ $item->action ?? '-' }}</p>
                                </p>
                            </div>
                        </div>
                          @empty
                            <p>No actions found</p>
                        @endforelse
                    </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card-body card">
        <div class="client-view-card">
            <div class="progress-card-header">
                <span class="icon">📈</span>
                <h3>Growth Progress</h3>
            </div>

            <div class="metric">
                <div class="metric-top">
                    <span>Revenue Growth</span>
                    <span class="value positive">↑ 0% MoM</span>
                </div>
                <div class="progress-bar">
                    <div class="progress" style="width: 0%;"></div>
                </div>
            </div>

            <div class="metric">
                <div class="metric-top">
                    <span>Customer Retention</span>
                    <span class="value positive">↑ 0%</span>
                </div>
                <div class="progress-bar">
                    <div class="progress" style="width: 0%;"></div>
                </div>
            </div>
        </div>
    </div>
    <div id="actionModal" class="custom-modal">
        <div class="custom-modal-content">
            <div class="modal-hdr">
                <h5 id="modalTitle">Add Daily Action</h5>
                <button type="button" class="close-btn"  style="border:none; background:none; color:#fff; font-size:18px; cursor:pointer">&times;</button>
            </div>

            {{-- <form method="post" action="/admin/bdm/storeAction"> --}}
                <form method="post" action="{{ route('staff.store-action') }}">
                @csrf
               <!-- REMOVE THIS -->
               <input type="hidden" name="type" id="actionType">
                <input type="hidden" name="tenant_id" value="{{ $tenant->id }}">

                <div class="modal-body">

                    <div class="field">
                    <label  class="lbl">Type</label>
                    <select name="type" id="typeDropdown" required>
                        <option value="daily">Daily</option>
                        <option value="weekly">Weekly</option>
                        <option value="monthly">Monthly</option>
                        </select>
                    </div>

                    <div class="field">
                        <label class="lbl">Title *</label>
                        <input type="text" name="title" required>
                    </div>

                    <div id="descriptionWrapper">
                        <div class="field desc-item">
                            <label class="lbl">Description *</label>
                            <textarea name="action[]" required></textarea>
                        </div>
                    </div>

                    <button type="button" id="addMoreDesc">+ Add More</button>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline close-btn">Cancel</button>
                    <button type="submit" class="btn btn-primary ">Save</button>
                </div>

            </form>

        </div>
    </div>

 @endsection
  @push('scripts')

    <script>
        document.addEventListener("DOMContentLoaded", function () {

            let currentType = "daily";
            let modal = document.getElementById("actionModal");

            // Tabs
            document.querySelectorAll(".action-btn").forEach(btn => {
                btn.addEventListener("click", function () {
                    document.querySelectorAll(".action-btn").forEach(b => b.classList.remove("active"));
                    this.classList.add("active");

                    currentType = this.dataset.type;

                    document.getElementById("openActionModal").innerText =
                        "+ Add " + capitalize(currentType) + " Action";
                });
            });

            // ✅ Open modal (FIXED)
            document.getElementById("openActionModal").addEventListener("click", function () {
                document.getElementById("modalTitle").innerText =
                    "Add " + capitalize(currentType) + " Action";

                document.getElementById("actionType").value = currentType;

                modal.classList.add("show");   // ✅ FIX
            });

            // ✅ Close modal (FIXED)
            document.querySelectorAll(".close-btn").forEach(btn => {
                btn.addEventListener("click", function () {
                    modal.classList.remove("show");  // ✅ FIX
                });
            });

            // ✅ Close on outside click (FIXED)
            window.addEventListener("click", function (e) {
                if (e.target === modal) {
                    modal.classList.remove("show"); // ✅ FIX
                }
            });

            // Add More Description
            document.getElementById("addMoreDesc").addEventListener("click", function () {

                let wrapper = document.getElementById("descriptionWrapper");

                let div = document.createElement("div");
                div.classList.add("desc-item");

                div.innerHTML = `
      
        <textarea name="action[]" required></textarea>
        <button type="button" class="remove-desc">Remove</button>
          `;

                wrapper.appendChild(div);
            });

            // Remove description
            document.addEventListener("click", function (e) {
                if (e.target.classList.contains("remove-desc")) {
                    e.target.parentElement.remove();
                }
            });

            // Capitalize helper
            function capitalize(str) {
                return str.charAt(0).toUpperCase() + str.slice(1);
            }

        });

     document.addEventListener("DOMContentLoaded", function () {

    document.querySelectorAll(".action-btn").forEach(btn => {
        btn.addEventListener("click", function () {

            document.querySelectorAll(".action-btn").forEach(b => b.classList.remove("active"));
            this.classList.add("active");

            let type = this.dataset.type;
            let tenantId = "{{ $tenant->id }}";

            fetch(`/staff/clients/actions/${type}?tenant_id=${tenantId}`)
                .then(res => res.json())
                .then(data => {

                    let html = "";

                    if (data.length === 0) {
                        html = "<p>No actions found</p>";
                    } else {
                        data.forEach(item => {
                            html += `
                                <div class="client-view-desc-page mb-3">
                                    <div class="title-box">
                                        <h2>${item.title}</h2>
                                    </div>
                                    <div class="desc-box">
                                        <p>${item.action}</p>
                                    </div>
                                </div>
                            `;
                        });
                    }

                    document.getElementById("action-container").innerHTML = html;
                });
        });
    });

});
    </script>

    @endpush