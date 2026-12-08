    @extends('layouts.super_admin')
    @section('title', 'Plan')
    @section('page-title', 'Plans list')
    @section('page-sub', 'All Records')
    <link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">
    @section('content')
    <style>
        .add-form-box .label-text{
            font-size: 14px;
        }
    </style>

    <div class="container">
         <div class="add-new-plan-top-box">
        <h2>Add New Plan</h2>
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

        <a href="{{ route('superadmin.plan.index') }}" class="btn btn-outline btn-sm">
        ← Back
        </a>
         </div>
        <div class="card">
            <div class="card-body">
                <form action="{{ route('superadmin.plan.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="type" value="{{ $type }}">
                    <div class="add-form-box">
                        <div class="form-group">
                            <label class="label-text">Plan Name</label>
                            <input type="text" name="plan_name" class="form-control" value="{{ old('plan_name') }}" required>
                            @error('plan_name')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                    @if($type == 'appointment')
                          <div class="mb-3">
                            <label class="onboarding-lable">Business Category</label>
                            <select id="business_category_id" name="business_category_id"
                                class="form-select" required>
                                <option value="">Select Category</option>
                                @foreach ($businessCategories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="onboarding-lable">Business Type</label>
                            <select id="business_type_id" name="business_type_id" class="form-select"
                                required>
                                <option value="">Select Category First</option>
                            </select>
                        </div>

                    @endif
                        <div class="form-group">
                            <label class="label-text">Monthly Plan Price</label>
                            <input type="number" step="0.01" name="monthly_plan_price" class="form-control"
                                value="{{ old('monthly_plan_price') }}" required>
                            @error('monthly_plan_price')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="label-text">Monthly Offer Price</label>
                            <input type="number" step="0.01" name="monthly_offer_price" class="form-control"
                                value="{{ old('monthly_offer_price') }}" required>
                            @error('monthly_offer_price')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="label-text">Quarterly Plan Price</label>
                            <input type="number" step="0.01" name="quarterly_plan_price" class="form-control"
                                value="{{ old('quarterly_plan_price') }}" required>
                            @error('quarterly_plan_price')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>


                        <div class="form-group">
                            <label class="label-text">Quarterly Offer Price</label>
                            <input type="number" step="0.01" name="quarterly_offer_price" class="form-control"
                                value="{{ old('quarterly_offer_price') }}" required>
                            @error('quarterly_offer_price')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="label-text">Annually Plan Price</label>
                            <input type="number" step="0.01" name="annually_plan_price" class="form-control"
                                value="{{ old('annually_plan_price') }}" required>
                            @error('annually_plan_price')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="label-text">Annually Offer Price</label>
                            <input type="number" step="0.01" name="annually_offer_price" class="form-control"
                                value="{{ old('annually_offer_price') }}" required>
                            @error('annually_offer_price')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        @if($type != 'staff')
                            <div class="form-group">
                                <label class="label-text">Plan For</label>

                                <select name="plan_for" class="form-control" required>

                                    @if($type == 'electronic')

                                        <option value="website"
                                            {{ old('plan_for') == 'website' ? 'selected' : '' }}>
                                            Website
                                        </option>

                                        <option value="video"
                                            {{ old('plan_for') == 'video' ? 'selected' : '' }}>
                                            Video
                                        </option>

                                    @elseif($type == 'resturant')

                                        <option value="menu"
                                            {{ old('plan_for') == 'menu' ? 'selected' : '' }}>
                                            Menu
                                        </option>

                                        <option value="pos-normal"
                                            {{ old('plan_for') == 'pos-normal' ? 'selected' : '' }}>
                                            POS Normal
                                        </option>

                                        <option value="pos"
                                            {{ old('plan_for') == 'pos' ? 'selected' : '' }}>
                                            POS
                                        </option>

                                        <option value="website"
                                            {{ old('plan_for') == 'website' ? 'selected' : '' }}>
                                            Website
                                        </option>

                                    @elseif($type == 'appointment')

                                        <option value="pos"
                                            {{ old('plan_for') == 'pos' ? 'selected' : '' }}>
                                            POS
                                        </option>

                                    @endif

                                </select>
                            </div>
                        @endif
                    

                        <div class="form-group">
                            <label class="label-text">SMS Limit</label>
                            <input type="number" name="sms" class="form-control" value="{{ old('sms', 0) }}" min="0">
                        </div>

                        <div class="form-group">
                            <label class="label-text">Email Limit</label>
                            <input type="number" name="email" class="form-control" value="{{ old('email', 0) }}" min="0">
                        </div>

                        <div class="form-group">
                            <label class="label-text">WhatsApp Limit</label>
                            <input type="number" name="whatsapp" class="form-control" value="{{ old('whatsapp', 0) }}" min="0">
                        </div>
                    </div>

                        <div class="plan-save-btn-box">
                            <button type="submit" class="btn btn-primary">Save</button>
                        </div>
                </form>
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
