@extends('layouts.admin')

@section('title', 'Setting')
@section('page-title', 'Setting')
@section('page-sub', 'Setting')

@section('content')

<style>
    .bg-body-tertiary{
        padding: 20px 20px 0px 20px;
    }

    .setting-text-title{
        font-size: 16px;
        font-weight: 600;
    
    }

    .basic-info-form{
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 10px;
    }

    .basic-info-form .input-field{
       display: flex;
       flex-direction: column;
       gap: 5px;
    }
    .setting-edit-btn{
        display: flex;
        gap: 10px;
    }

    .setting-edit-img-upload{
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 10px;
    }

    .image-upload-box{
        margin-bottom: 0px;
    }

    .upload-label{
        margin-bottom: 10px;
        display: block;
    }


    @media(max-width:991px){
        .setting-edit-img-upload {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media(max-width:575px){
        .basic-info-form {
           grid-template-columns: repeat(1, 1fr);
        }

         .setting-edit-img-upload {
            grid-template-columns: repeat(1, 1fr);
        }
    }
</style>

@if ($errors->any())
<ul>
    @foreach ($errors->all() as $error)
    <li class="text-danger">{{ $error }}</li>
    @endforeach
</ul>
@endif

<form action="{{ route('admin.setting.profile.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
   
    <div class="mobHed_one  mb-3 mt-3">
        <div class="card">
            <div class="card-hdr" style="flex-wrap: wrap; gap:10px;">
                <span class="card-hdr-title">Edit a Profile</span>

                <div class="setting-edit-btn">
                    <button type="submit" class="btn btn-primary BlueBtn" role="button">Save</button>
                    {{-- <a href="{{ route('admin.setting.index') }}" class="btn btn-outline"> ← Back </a> --}}
                    <a href="{{ route('admin.setting.index', ['tab' => 'general']) }}" class="btn btn-outline"> ← Back </a>
                </div>
            
            </div>
        </div>
    </div>

    <div class="setting-edit-info-box">
        <div class="setting-edit-inner-box">
            <div class="card mb-3">
                <div class="card-header bg-body-tertiary">
                    <h6 class="setting-text-title">Basic information</h6>
                </div>
                <div class="card-body">
                    <div class="basic-info-form">
                        <div class="input-field">
                            <label class="form-label" for="name">Business Name</label>
                            <input class="form-control" name="name" value="{{ old('name', $tenant->name) }}" id="name" type="text" disabled/>
                            @error('name') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>
                        {{-- <div class="input-field">
                            <label class="form-label" for="prefix">Business Prefix </label>
                            <input class="form-control" name="prefix" value="{{ old('prefix', $tenant->prefix) }}" id="prefix" type="text" />
                            @error('prefix') <div class="text-danger">{{ $message }}</div> @enderror
                        </div> --}}
                        {{-- <div class="input-field">
                            <label class="form-label" for="paid">Paid Leave</label>
                            <input class="form-control" name="paid" id="paid" type="number" step="0.01" min="0" value="{{ old('paid', $tenant->paid) }}" placeholder="Enter Paid Leave" />
                            @error('paid')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div> --}}
                        <div class="input-field">
                            <label class="form-label" for="email">Contact Email</label>
                            <input class="form-control" name="email" value="{{ old('email', $tenant->email) }}" id="email" type="text" disabled/>
                            @error('email') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>
                        <div class="input-field">
                            <label class="form-label" for="phone">Contact Number</label>
                            <input class="form-control" name="phone" value="{{ old('phone', $tenant->phone) }}" id="phone" type="text" disabled/>
                            @error('phone') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>
                    </div>

                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header bg-body-tertiary">
                    <h6 class="setting-text-title">Tax Information</h6>
                </div>
                <div class="card-body">
                    <div class="basic-info-form">
                        <div class="input-field">
                            <label class="form-label" for="gstin">GST Number</label>
                            <input class="form-control" name="gstin" value="{{ old('name', $tenant->gstin) }}" id="gstin" type="text" />
                            @error('gstin') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>
                        <div class="input-field">
                            <label class="form-label" for="pan_number">Pan Number</label>
                            <input class="form-control" name="pan_number" value="{{ old('pan_number', $tenant->pan_number) }}" id="pan_number" type="text" />
                            @error('pan_number') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>
            </div>


            <div class="card mb-3">
                <div class="card-header bg-body-tertiary">
                    <h6 class="setting-text-title">Address</h6>
                </div>
                <div class="card-body">
                    <div class="basic-info-form">

                        <div class="input-field">
                            <label class="form-label" for="title">Address</label>
                            <textarea class="form-control" name="address" rows="4">{{ old('address', $tenant->address) }}</textarea>
                            @error('address') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>
                        <div class="input-field">
                            <label class="form-label" for="landmark">Landmark</label>
                            <input class="form-control" name="landmark" value="{{ old('landmark', $tenant->landmark) }}" id="landmark" type="text" />
                            @error('landmark') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        <div class="input-field">
                            <label class="form-label" for="title">Pin Code</label>
                            <input class="form-control" name="pincode" value="{{ old('pincode', $tenant->pincode) }}" id="pincode" type="text" />
                            @error('pincode') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        <div class="input-field">
                            <label class="form-label" for="title">City</label>
                            <input class="form-control" name="city" value="{{ old('city', $tenant->city) }}" id="city" type="text" />
                            @error('city') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>
                        <div class="input-field">
                            <label class="form-label" for="title">State</label>
                            <input class="form-control" name="state" value="{{ old('state', $tenant->state) }}" id="state" type="text" />
                            @error('state') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                    </div>
                </div>
            </div>

        </div>
        <div class="setting-edit-inner-box">
            <div class="sticky-sidebar setting-edit-img-upload">
                <div class="card image-upload-box">
                    <div class="card-header bg-body-tertiary">
                        <h6 class="setting-text-title">Business Logo White</h6>
                    </div>
                    <div class="card-body">
                        <label class="form-label upload-label" for="images">Logo Uploads</label>
                        {{-- <div id="img-preview" style="margin-top: 5px;">
                            <input type="file" name="images" id="choose-file" class="form-control" style="opacity: 0;height:100%;">
                            <img src="{{ imageUrl($tenant->logo , 'upload_image') }}" id="myimage" style="max-width: 200px;;">
                        </div> --}}

                           <label for="choose-file" id="img-preview" style="cursor:pointer;display:block;">
                                <img
                                    src="{{ $tenant->logo ? Storage::disk('s3')->url($tenant->logo) : asset('assets/images/no-image.png') }}"
                                    id="myimage"
                                    style="max-width:200px;border:1px solid #ddd;padding:5px;">
                            </label>

                            <input type="file" name="images" id="choose-file" class="d-none" accept="image/*">

                    </div>
                </div>
                      <div class="card image-upload-box">
                    <div class="card-header bg-body-tertiary">
                        <h6 class="setting-text-title">Business Logo Dark</h6>
                    </div>
                    <div class="card-body">

                        <label class="form-label upload-label" for="images">Logo Uploads</label>
                        {{-- <div id="darklogo-img-preview" style="margin-top: 5px;">
                            <input type="file" name="dark_logo" id="darklogo-choose-file" class="form-control" style="opacity: 0;height:100%;">
                            <img src="{{ imageUrl($tenant->dark_logo , 'upload_image') }}" id="darklogo" style="max-width: 200px;;">
                        </div> --}}

                          <label for="darklogo-choose-file" id="darklogo-img-preview" style="cursor:pointer;display:block;">
                                <img src="{{ $tenant->dark_logo ? Storage::disk('s3')->url($tenant->dark_logo) : asset('assets/images/no-image.png') }}" id="darklogo" style="max-width:200px;border:1px solid #ddd;padding:5px;">
                          </label>
                         <input type="file" name="dark_logo" id="darklogo-choose-file" class="d-none" accept="image/*">
                    </div>
                </div>

                <div class="card image-upload-box">
                    <div class="card-header bg-body-tertiary">
                        <h6 class="setting-text-title">Favicon Upload</h6>
                    </div>
                    <div class="card-body">

                        <label class="form-label upload-label" for="faviconimage">Favicon Upload</label>
                        {{-- <div id="favicon-img-preview" style="margin-top: 5px;">
                            <input type="file" name="favicon" id="favicon-choose-file" class="form-control" style="opacity: 0;height:100%;">
                            <img src="{{ imageUrl($tenant->favicon , 'upload_image') }}" id="favicon" style="max-width: 200px;;">
                        </div> --}}


                        <label for="favicon-choose-file" id="favicon-img-preview" style="cursor:pointer;display:block;">
                            <img  src="{{ $tenant->favicon ? Storage::disk('s3')->url($tenant->favicon) : asset('assets/images/no-image.png') }}" id="favicon" style="max-width:200px;border:1px solid #ddd;padding:5px;">
                        </label>

                        <input type="file" name="favicon" id="favicon-choose-file" class="d-none" accept="image/*">

                    </div>
                </div>
                
                {{-- <div class="card mb-3">
                    <div class="card-header bg-body-tertiary">
                        <h6 class="mb-0">Payment Receive</h6>
                    </div>
                    <div class="card-body">

                        <label class="form-label" for="qrcodeimage">QRCode Upload</label>
                        <div id="qrcode-img-preview" style="margin-top: 5px;">
                            <input type="file" name="qrcodeimage" id="qrcode-choose-file" class="form-control" style="opacity: 0;height:100%;">
                            <img src="{{ imageUrl($tenant->qr_code , 'upload_image') }}" id="qrcodeimage" style="max-width: 200px;;">
                        </div>

                          <label for="qrcode-choose-file" id="qrcode-img-preview" style="cursor:pointer;display:block;">
                            <img
                                src="{{ $tenant->qr_code ? Storage::disk('s3')->url($tenant->qr_code) : asset('assets/images/no-image.png') }}"
                                id="qrcodeimage"
                                style="max-width:200px;border:1px solid #ddd;padding:5px;">
                        </label>

                        <input
                            type="file"
                            name="qrcodeimage"
                            id="qrcode-choose-file"
                            class="d-none"
                            accept="image/*">

                    </div>
                </div> --}}

            </div>
        </div>
    </div>
  
</form>




@endsection

@push('scripts')
<script>
    const chooseFile = document.getElementById("choose-file");
    const imgPreview = document.getElementById("img-preview");
    const myimage = document.getElementById("myimage");
    chooseFile.addEventListener("change", function() {
        getImgData();
    });

    function getImgData() {
        const files = chooseFile.files[0];
        if (files) {
            const fileReader = new FileReader();
            fileReader.readAsDataURL(files);
            fileReader.addEventListener("load", function() {
                myimage.src = this.result;
            });
        }
    }
    imgPreview.addEventListener("click", function() {
        chooseFile.click();
    });


    const qrcodechooseFile = document.getElementById("qrcode-choose-file");
    const qrcodeimgPreview = document.getElementById("qrcode-img-preview");
    const qrcodeimage = document.getElementById("qrcodeimage");
    qrcodechooseFile.addEventListener("change", function() {
        getqrcodeImgData();
    });

    function getqrcodeImgData() {
        const files = qrcodechooseFile.files[0];
        if (files) {
            const fileReader = new FileReader();
            fileReader.readAsDataURL(files);
            fileReader.addEventListener("load", function() {
                qrcodeimage.src = this.result;
            });
        }
    }
    qrcodeimgPreview.addEventListener("click", function() {
        qrcodechooseFile.click();
    });



    const darklogochooseFile = document.getElementById("darklogo-choose-file");
    const darklogoimgPreview = document.getElementById("darklogo-img-preview");
    const darklogoimage = document.getElementById("darklogo");
    darklogochooseFile.addEventListener("change", function() {
        getdarkImgData();
    });

    function getdarkImgData() {
        const files = darklogochooseFile.files[0];
        if (files) {
            const fileReader = new FileReader();
            fileReader.readAsDataURL(files);
            fileReader.addEventListener("load", function() {
                darklogoimage.src = this.result;
            });
        }
    }
    darklogoimgPreview.addEventListener("click", function() {
        darklogochooseFile.click();
    });


     const faviconchooseFile = document.getElementById("favicon-choose-file");
    const faviconimgPreview = document.getElementById("favicon-img-preview");
    const faviconimage = document.getElementById("favicon");
    faviconchooseFile.addEventListener("change", function() {
        getFaviconImgData();
    });

    function getFaviconImgData() {
        const files = faviconchooseFile.files[0];
        if (files) {
            const fileReader = new FileReader();
            fileReader.readAsDataURL(files);
            fileReader.addEventListener("load", function() {
                faviconimage.src = this.result;
            });
        }
    }
    faviconimgPreview.addEventListener("click", function() {
        faviconchooseFile.click();
    });
</script>
@endpush