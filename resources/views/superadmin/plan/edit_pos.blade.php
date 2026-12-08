    @extends('layouts.super_admin')
    @section('title', 'Plan')
    @section('page-title', 'Plans list')
    @section('page-sub', 'All Records')
    <link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">
    @section('content')


    <div class="container">
         <div class="add-new-plan-top-box">
            <h2>Edit Plan</h2>
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            {{-- <a href="{{ route('superadmin.plan.index', ['type' => 'electronic']) }}" class="btn btn-outline btn-sm"> ← Back </a> --}}
            <a href="{{ route('superadmin.plan.index', ['type' => $type]) }}" class="btn btn-outline btn-sm"> ← Back </a>
        </div>

        <div class="card">
            <div class="card-body">
                    <form action="{{ route('superadmin.plan.update-pos', $plan->id) }}" method="POST">
                        @csrf @method('PUT')
                        {{-- <input type="hidden" name="type" value="{{ 'electronic' }}"> --}}
                        <input type="hidden" name="type" value="{{ $type }}">
                        <div class="add-form-box">
                            <div class="form-group">
                                <label>Plan Name</label>
                                <input type="text" name="plan_name" class="form-control" value="{{ $plan->plan_name }}" required>
                            </div>

                            <div class="form-group">
                                <label>Velidity Days</label>
                                <input type="number" name="validity_days" class="form-control"
                                    value="{{ $plan->validity_days }}" required>
                              
                            </div>

                            <div class="form-group">
                                <label>Extra days</label>
                                <input type="number" name="extra_days" class="form-control"
                                    value="{{ $plan->extra_days }}" required>
                            </div>
                            

                            <div class="form-group">
                                <label>Plan Price</label>
                                <input type="number" step="0.01" name="price" class="form-control"
                                    value="{{ $plan->price }}" required>
                            </div>


                            <div class="form-group">
                                <label>Offer Price</label>
                                <input type="number" step="0.01" name="offer_price" class="form-control"
                                    value="{{ $plan->offer_price }}" required>
                            </div>

                            <div class="form-group">
                                <label>SMS Limit</label>
                                <input type="number" name="sms" class="form-control" value="{{ $plan->sms }}" min="0">
                            </div>

                            <div class="form-group">
                                <label>Email Limit</label>
                                <input type="number" name="email" class="form-control" value="{{ $plan->email }}" min="0">
                            </div>

                            <div class="form-group">
                                <label>WhatsApp Limit</label>
                                <input type="number" name="whatsapp" class="form-control" value="{{ $plan->whatsapp }}" min="0">
                            </div>

                            <div class="form-group">
                                <label>View For</label>
                                <select name="view_for" class="form-control" >
                                    <option value="retailer" {{ $plan->view_for=='retailer' ? 'selected' : '' }}>Retailer</option>
                                    <option value="superadmin"  {{ $plan->view_for=='superadmin' ? 'selected' : '' }}>Super Admin</option>
                                </select>
                            </div>
                        </div>
                        <div class="plan-save-btn-box">
                              <button type="submit" class="btn btn-primary">Update</button>
                        </div>
                    </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
        function addPlanService() {
            const container = document.getElementById('plan-services-container');
            const div = document.createElement('div');
            div.className = 'input-group my-2';

            const input = document.createElement('input');
            input.type = 'text';
            input.name = 'plan_services[]';
            input.className = 'form-control';

            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'btn btn-outline-danger';
            button.innerText = 'Remove';
            button.onclick = function() {
                removePlanService(button);
            };

            div.appendChild(input);
            div.appendChild(button);
            container.appendChild(div);
        }

        function removePlanService(button) {
            button.parentElement.remove();
        }
    
        // for category and type select
    $(document).ready(function() {
        let initialCategoryId = $('#business_category_id').val();
        
        let initialTypeId = '{{ $plan->business_type_id }}';
        console.log('Business Type ID:', '{{ $plan->business_type_id }}');
        if (initialCategoryId) {
            loadBusinessTypes(initialCategoryId, initialTypeId);
        }
    });

    $(document).on('change', '#business_category_id', function () {
        let categoryId = $(this).val();
        if (!categoryId) {
            $('#business_type_id').html('<option value="">Select Category First</option>').prop('disabled', true);
            return;
        }
        loadBusinessTypes(categoryId);
    });

    function loadBusinessTypes(categoryId, selectedTypeId = null) {
        let $typeSelect = $('#business_type_id');
        $typeSelect.html('<option value="">Loading...</option>').prop('disabled', true);

        $.ajax({
            url: "{{ url('superadmin/plan/business-setup/business-types') }}" + '/' + categoryId,
            type: 'GET',
            success: function (types) {
                if (types.length === 0) {
                    $typeSelect.html('<option value="">No types available</option>');
                } else {
                    let options = '<option value="">Select Type</option>';
                    $.each(types, function (i, type) {
                        let selected = (selectedTypeId && type.id == selectedTypeId) ? 'selected' : '';
                        options += `<option value="${type.id}" ${selected}>${type.name}</option>`;
                    });
                    $typeSelect.html(options);
                }
                $typeSelect.prop('disabled', false);
            },
            error: function () {
                $typeSelect.html('<option value="">Failed to load</option>').prop('disabled', false);
            }
        });
    }
</script>
@endpush
