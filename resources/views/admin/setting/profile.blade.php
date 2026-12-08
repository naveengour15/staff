@extends('layouts.admin')

@section('title', 'Setting')
@section('page-title', 'Setting')
@section('page-sub', 'Setting')

@section('content')
    <div class="card mb-3">
        <!-- Success & Error Messages -->
       

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card-header">
            <div class="row align-items-center">
             

                <div class="col">
                    <h5 class="mb-0">Profile</h5>
                </div>

                <div class="col-auto">
                    <button class="btn btn-falcon-default btn-sm BlueBtn" data-bs-toggle="modal"
                        data-bs-target="#changePasswordModal">
                        <span class="fas fa-key fs-11 me-1"></span>Change Password
                    </button>

                </div>
                <div class="col-auto">
                    <a class="btn btn-falcon-default btn-sm BlueBtn" href="{{ route('admin.setting.profile.edit') }}">
                        <span class="fas fa-pencil-alt fs-11 me-1"></span>Update details</a>
                </div>


            </div>
        </div>
        <div class="card-body bg-body-tertiary border-top">
            <div class="row">
                <div class="col-lg col-xxl-5">
                    <h6 class="fw-semi-bold ls mb-3 text-uppercase">Account Information</h6>
                    <div class="row">
                        <div class="col-5 col-sm-4">
                            <p class="fw-semi-bold mb-1">Business Name</p>
                        </div>
                        <div class="col"></div>
                    </div>
                    <div class="row">
                        <div class="col-5 col-sm-4">
                            <p class="fw-semi-bold mb-1">Prefix</p>
                        </div>
                        <div class="col"></div>
                    </div>
                    <div class="row">
                        <div class="col-5 col-sm-4">
                            <p class="fw-semi-bold mb-1">Contact Email</p>
                        </div>
                        <div class="col"></div>
                    </div>
                    <div class="row">
                        <div class="col-5 col-sm-4">
                            <p class="fw-semi-bold mb-1">Contact Number</p>
                        </div>
                        <div class="col"><a href="#"></a></div>
                    </div>
                    <div class="row">
                        <div class="col-5 col-sm-4">
                            <p class="fw-semi-bold mb-0">Pan number</p>
                        </div>
                        <div class="col">
                            <p class="fst-italic text-400 mb-0"></p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-5 col-sm-4">
                            <p class="fw-semi-bold mb-0">GST number</p>
                        </div>
                        <div class="col">
                            <p class="fst-italic text-400 mb-0"></p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-5 col-sm-4">
                            <p class="fw-semi-bold mb-1">Domain</p>
                        </div>
                        <div class="col">
                            <p class="fst-italic text-400 mb-1"></p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-5 col-sm-4">
                            <p class="fw-semi-bold mb-1">Sub Domain</p>
                        </div>
                        <div class="col">
                            <p class="fst-italic text-400 mb-1"></p>
                        </div>
                    </div>
                </div>
                <div class="col-lg col-xxl-5 mt-4 mt-lg-0 offset-xxl-1">
                    <h6 class="fw-semi-bold ls mb-3 text-uppercase">Billing Information</h6>
                    <div class="row">
                        <div class="col-5 col-sm-4">
                            <p class="fw-semi-bold mb-1">Address</p>
                        </div>
                        <div class="col"><a href="mailto:tony@gmail.com"></a></div>
                    </div>
                    <div class="row">
                        <div class="col-5 col-sm-4">
                            <p class="fw-semi-bold mb-1">Landmark</p>
                        </div>
                        <div class="col">
                            <p class="mb-1">
                                
                            </p>
                        </div>
                    </div>
                  
                    
                </div>
            </div>
        </div>


        <!-- Change Password Modal -->
        <div class="modal fade" id="changePasswordModal" tabindex="-1" aria-labelledby="changePasswordModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <form action="{{ route('admin.setting.change-password') }}" method="POST">
                    @csrf
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="changePasswordModalLabel">Change Password</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <div class="mb-3">
                                <label for="old_password" class="form-label">Old Password</label>
                                <input type="password" class="form-control" id="old_password" name="old_password"
                                    required>
                            </div>
                            <div class="mb-3">
                                <label for="new_password" class="form-label">New Password</label>
                                <input type="password" class="form-control" id="new_password" name="new_password"
                                    required>
                            </div>
                            <div class="mb-3">
                                <label for="new_password_confirmation" class="form-label">Confirm New Password</label>
                                <input type="password" class="form-control" id="new_password_confirmation"
                                    name="new_password_confirmation" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary btn-sm"
                                data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary btn-sm">Update Password</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <!-- <div class="card-footer border-top text-end">
                <a class="btn btn-falcon-default btn-sm" href="#!"><span class="fas fa-dollar-sign fs-11 me-1"></span>Refund</a><a class="btn btn-falcon-default btn-sm ms-2" href="#!"><span class="fas fa-check fs-11 me-1"></span>Save changes</a>
            </div> -->
    </div>
@endsection
