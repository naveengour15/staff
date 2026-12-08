    @extends('layouts.super_admin')
    @section('title', 'Plan')
    @section('page-title', 'Plans list')
    @section('page-sub', 'All Records')
    <link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">
    @section('content')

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

        {{-- <a href="{{ route('superadmin.plan.index') }}" class="btn btn-outline btn-sm"> ← Back </a> --}}
        <a href="{{ route('superadmin.plan.index', ['type' => request('type', 'staff')]) }}" class="btn btn-outline btn-sm"> ← Back </a>
         </div>
        <div class="card">
            <div class="card-body">
                <form action="{{ route('superadmin.plan.store-pos') }}" method="POST">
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

                 
                        <div class="form-group">
                            <label class="label-text">Velidity Days</label>
                            <input type="number" name="validity_days" class="form-control"
                                value="{{ old('validity_days') }}" required>
                            @error('validity_days')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Extra days</label>
                             <input type="number" name="extra_days" class="form-control"
                                value="{{ old('extra_days') }}" required>
                            @error('extra_days')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Plan Price</label>
                            <input type="number" step="0.01" name="price" class="form-control"
                                value="{{ old('price') }}" required>
                            @error('price')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>


                        <div class="form-group">
                            <label>Offer Price</label>
                            <input type="number" step="0.01" name="offer_price" class="form-control"
                                value="{{ old('offer_price') }}" required>
                            @error('offer_price')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>SMS Limit</label>
                            <input type="number" name="sms" class="form-control" value="{{ old('sms', 0) }}" min="0">
                        </div>

                        <div class="form-group">
                            <label>Email Limit</label>
                            <input type="number" name="email" class="form-control" value="{{ old('email', 0) }}" min="0">
                        </div>

                        <div class="form-group">
                            <label>WhatsApp Limit</label>
                            <input type="number" name="whatsapp" class="form-control" value="{{ old('whatsapp', 0) }}" min="0">
                        </div>

                         <div class="form-group">
                            <label>View For</label>
                            <select name="view_for" class="form-control" >
                                <option value="retailer">Retailer</option>
                                <option value="superadmin">Super Admin</option>
                            </select>
                        </div>
                    </div>

                    <div class="plan-save-btn-box">
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </form>
        </div>
@endsection


