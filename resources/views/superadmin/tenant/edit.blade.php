@extends('layouts.super_admin')

@section('title', 'tenant-edit')

@section('page-title', 'Tenant Edit')

@section('page-sub', 'All Records')

<link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">

@section('content')

    <style>
        .edit-member-admin-box {
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .edit-head-content {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .edit-page-title {
            font-size: 18px;
            color: var(--text-01);
            font-weight: 600;
        }

        .back-to {
            text-decoration: none;
        }

        .member-update-list li {
            list-style: none;
        }

        .edit-form-box {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            padding: 20px;
        }

        .edit-upload-img-sec {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            padding: 20px;
        }

        .update-btn-box {
            width: 100%;
            justify-content: end;
            display: flex;
            align-items: flex-end;
            padding: 20px 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        @media(max-width:991px) {
            .edit-form-box {
                grid-template-columns: repeat(2, 1fr);
            }

            .edit-upload-img-sec {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width:575px) {
            .edit-form-box {
                grid-template-columns: repeat(1, 1fr);
            }

            .edit-member-admin-box {
                gap: 10px;
                flex-wrap: wrap;
            }

            .edit-upload-img-sec {
                grid-template-columns: repeat(1, 1fr);
            }
        }
    </style>

    <form action="{{ route('superadmin.tenant.update', ['type' => $type, 'id' => $tenant->id]) }}" method="POST"
        enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="tenant_id" value="{{ $tenant->id }}">

        <input type="hidden" name="type" value="{{ $type }}">
        <input type="hidden" name="current_page"
            value="{{ request('electronic_page') ?? (request('restaurant_page') ?? (request('appointment_page') ?? (request('quiz_page') ?? (request('staff_page') ?? 1)))) }}">

        <div class="components-preview  mx-auto">
            <div class="nk-block-head nk-block-head-lg ">
                <div class="nk-block-between edit-member-admin-box">
                    <div class="nk-block-head-content edit-head-content">
                        <div class="nk-block-head-sub">
                            <a class="back-to" href="{{ route('superadmin.tenant.index') }}"><em
                                    class="icon ni ni-arrow-left "></em><span class="edit-page-title">Members /</span></a>
                        </div>
                        <h5 class="nk-block-title fw-normal edit-page-title">Edit Member</h5>

                    </div>
                    <div class="nk-block-head-content">
                        <div class="toggle-wrap nk-block-tools-toggle">
                            {{-- <a href="#" class="btn btn-icon btn-trigger toggle-expand me-n1"
                                data-target="pageMenu"><em class="icon ni ni-menu-alt-r"></em></a> --}}

                            <div class="toggle-expand-content" data-content="pageMenu">
                                <ul class="nk-block-tools member-update-list g-3">
                                    <li>


                                        @php
                                            $page =
                                                request('staff_page') ??
                                                (request('electronic_page') ??
                                                    (request('restaurant_page') ?? (request('quiz_page')) ?? (request('appointment_page') ?? 1)));
                                        @endphp

                                        <a class="btn btn-outline  bg-white d-none d-sm-inline-flex"
                                            href="{{ route('superadmin.tenant.index', [
                                                'tab' => $type,
                                                $type . '_page' => $page,
                                            ]) }}">
                                            <em class="icon ni ni-arrow-left"></em>
                                            <span>Back</span>
                                        </a>
                                        <button type="submit" class="btn btn-primary"><em
                                                class="icon ni ni-save"></em><span>Update</span></button>
                                    </li>
                                </ul>
                            </div>
                        </div><!-- .toggle-wrap -->
                    </div>
                </div>

            </div><!-- .nk-block-head -->

            <div class="nk-block nk-block-lg">

                <div class="card card-bordered card-preview">
                    <div class="card-inner">
                        <div class="preview-block">
                            <div class="edit-form-box">
                                @php
                                    $user = in_array($type, ['electronic', 'restaurant', 'appointment','quiz'])
                                        ? $tenant->user
                                        : $tenant->users;
                                @endphp
                                <div class="input-field">
                                    <div class="form-group">
                                        <label class="form-label" for="name">Name</label>
                                        <div class="form-control-wrap">


                                            {{-- <input type="text" name="name"
                                                value="{{ old('name', $tenant->users?->name ?? '') }}" class="form-control"
                                                placeholder="Enter name"> --}}

                                            {{-- <input type="text" name="name"
                                                    value="{{ old('name', $type == 'electronic' ? $tenant->user?->name : $tenant->users?->name) }}"
                                                    class="form-control"> --}}

                                            <input type="text" name="name" value="{{ old('name', $user?->name) }}"
                                                class="form-control">

                                        </div>
                                        @error('name')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="input-field">
                                    <div class="form-group">
                                        <label class="form-label" for="email">Email</label>
                                        <div class="form-control-wrap">
                                            {{-- <input type="text" name="email"
                                                    value="{{ old('email', $tenant->users?->email ?? '') }}" class="form-control"
                                                    placeholder="Enter email"> --}}

                                            {{-- <input type="text" name="email"
                                                    value="{{ old('email', $type == 'electronic' ? $tenant->user?->email : $tenant->users?->email) }}"
                                                    class="form-control"> --}}

                                            <input type="text" name="email" value="{{ old('email', $user?->email) }}"
                                                class="form-control">
                                        </div>
                                        @error('email')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="input-field">
                                    <div class="form-group">
                                        <label class="form-label" for="mobile_number">Mobile Number</label>
                                        <div class="form-control-wrap">


                                            {{-- <input type="text" name="mobile_number"
                                                value="{{ old('mobile_number') ??$tenant->users?->mobile }}"
                                                class="form-control @error('email', 'post') is-invalid @enderror"
                                                placeholder="Enter first name"> --}}

                                            {{-- <input type="text" name="mobile_number"
                                                    value="{{ old('mobile_number', $type == 'electronic' ? $tenant->user?->mobile_number : $tenant->users?->mobile) }}"
                                                    class="form-control"> --}}

                                            <input type="text" name="mobile_number"
                                                value="{{ old('mobile_number', $user?->mobile_number ?? $user?->mobile) }}"
                                                class="form-control" minlength="10" pattern="[0-9]{10}"
                                                oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,10)">
                                        </div>
                                        @error('mobile_number')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>


                                <div class="input-field">
                                    <div class="form-group">
                                        <label class="form-label" for="user_password">Password</label>
                                        <div class="form-control-wrap">
                                            <input type="password" name="user_password" value="{{ old('user_password') }}"
                                                class="form-control @error('user_password', 'post') is-invalid @enderror"
                                                placeholder="*********">
                                        </div>
                                        @error('user_password')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="input-field">
                                    <div class="form-group">
                                        <label class="form-label" for="business_name">Business Name</label>
                                        <div class="form-control-wrap">
                                            <input type="text" name="business_name"
                                                value="{{ old('business_name', $tenant->name ?? '') }}"
                                                class="form-control" placeholder="Enter business name" />
                                        </div>
                                        @error('business_name')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="input-field">
                                    <div class="form-group">
                                        <label class="form-label" for="business_email">Business Email</label>
                                        <div class="form-control-wrap">
                                            <input type="email" name="business_email"
                                                value="{{ old('business_email', $tenant->email ?? '') }}"
                                                class="form-control" placeholder="Enter business email" />
                                        </div>
                                        @error('business_email')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="input-field">
                                    <div class="form-group">
                                        <label class="form-label" for="business_phone">Business Phone</label>
                                        <div class="form-control-wrap">
                                            <input type="text" name="business_phone"
                                                value="{{ old('business_phone', $tenant->phone ?? '') }}"
                                                class="form-control" placeholder="Enter business phone" maxlength="10"
                                                minlength="10" pattern="[0-9]{10}"
                                                oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,10)" />
                                        </div>
                                        @error('business_phone')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="input-field">
                                    <div class="form-group">
                                        <label class="form-label" for="sub_domain">Sub Domain</label>
                                        <div class="form-control-wrap">
                                            <input type="text" name="sub_domain"
                                                value="{{ old('sub_domain', $tenant->sub_domain ?? '') }}"
                                                class="form-control" placeholder="Enter sub domain" />
                                        </div>
                                        @error('sub_domain')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="input-field">
                                    <div class="form-group">
                                        <label class="form-label" for="domain">Domain</label>
                                        <div class="form-control-wrap">
                                            <input type="text" name="domain"
                                                value="{{ old('domain', $tenant->domain ?? '') }}" class="form-control"
                                                placeholder="Enter domain" />
                                        </div>
                                        @error('domain')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="input-field">
                                    <div class="form-group">
                                        <label class="form-label" for="pan_number">PAN Number</label>
                                        <div class="form-control-wrap">
                                            <input type="text" name="pan_number"
                                                value="{{ old('pan_number', $tenant->pan_number ?? '') }}"
                                                class="form-control" placeholder="Enter PAN number" />
                                        </div>
                                        @error('pan_number')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="input-field">
                                    <div class="form-group">
                                        <label class="form-label" for="gstin">GSTIN</label>
                                        <div class="form-control-wrap">
                                            <input type="text" name="gstin"
                                                value="{{ old('gstin', $tenant->gstin ?? '') }}" class="form-control"
                                                placeholder="Enter GSTIN" />
                                        </div>
                                        @error('gstin')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="input-field">
                                    <div class="form-group">
                                        <label class="form-label" for="is_gst">Has GST?</label>
                                        <div class="form-control-wrap">
                                            <select name="is_gst" class="form-control">
                                                <option value="1"
                                                    {{ old('is_gst', $tenant->is_gst ?? '') == 1 ? 'selected' : '' }}>Yes
                                                </option>
                                                <option value="0"
                                                    {{ old('is_gst', $tenant->is_gst ?? '') == 0 ? 'selected' : '' }}>No
                                                </option>
                                            </select>
                                        </div>
                                        @error('is_gst')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="input-field">
                                    <div class="form-group">
                                        <label class="form-label" for="address">Address</label>
                                        <div class="form-control-wrap">
                                            <input type="text" name="address"
                                                value="{{ old('address', $tenant->address ?? '') }}" class="form-control"
                                                placeholder="Enter address" />
                                        </div>
                                        @error('address')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="input-field">
                                    <div class="form-group">
                                        <label class="form-label" for="landmark">Landmark</label>
                                        <div class="form-control-wrap">
                                            <input type="text" name="landmark"
                                                value="{{ old('landmark', $tenant->landmark ?? '') }}"
                                                class="form-control" placeholder="Enter landmark" />
                                        </div>
                                        @error('landmark')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="input-field">
                                    <div class="form-group">
                                        <label class="form-label" for="pincode">Pincode</label>
                                        <div class="form-control-wrap">
                                            <input type="text" name="pincode"
                                                value="{{ old('pincode', $tenant->pincode ?? '') }}" class="form-control"
                                                placeholder="Enter pincode" />
                                        </div>
                                        @error('pincode')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="input-field">
                                    <div class="form-group">
                                        <label class="form-label" for="city">City</label>
                                        <div class="form-control-wrap">
                                            <input type="text" name="city"
                                                value="{{ old('city', $tenant->city ?? '') }}" class="form-control"
                                                placeholder="Enter city" />
                                        </div>
                                        @error('city')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="input-field">
                                    <div class="form-group">
                                        <label class="form-label" for="state">State</label>
                                        <div class="form-control-wrap">
                                            <input type="text" name="state"
                                                value="{{ old('state', $tenant->state ?? '') }}" class="form-control"
                                                placeholder="Enter state" />
                                        </div>
                                        @error('state')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="input-field">
                                    <div class="form-group">
                                        <label class="form-label" for="website">Website</label>
                                        <div class="form-control-wrap">
                                            <input type="text" name="website"
                                                value="{{ old('website', $tenant->website ?? '') }}" class="form-control"
                                                placeholder="Enter website URL" />
                                        </div>
                                        @error('website')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="input-field">
                                    <div class="form-group">
                                        <label class="form-label" for="status">Status</label>
                                        <div class="form-control-wrap">
                                            <select name="status" class="form-control">
                                                <option value="active"
                                                    {{ old('status', $tenant->status ?? '') == 'active' ? 'selected' : '' }}>
                                                    Active</option>
                                                <option value="inactive"
                                                    {{ old('status', $tenant->status ?? '') == 'inactive' ? 'selected' : '' }}>
                                                    Inactive</option>
                                            </select>
                                        </div>
                                        @error('status')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="edit-upload-img-sec">
                                <div class="form-group">
                                    <label class="form-label">QRCode Upload</label>

                                    <label for="qrcode-choose-file" id="qrcode-img-preview"
                                        style="cursor:pointer;display:block;">
                                        <img src="{{ !empty($tenant->qr_code) ? Storage::disk('s3')->url($tenant->qr_code) : asset('assets/images/no-image.png') }}"
                                            id="qrcodeimage" style="max-width:200px;border:1px solid #ddd;padding:5px;">
                                    </label>

                                    <input type="file" name="qrcodeimage" id="qrcode-choose-file" class="d-none"
                                        accept="image/*">
                                </div>


                                <div class="form-group">
                                    <label class="form-label" for="images">Business Logo White</label>

                                    <label for="choose-file" id="img-preview" style="cursor:pointer;display:block;">
                                        <img src="{{ $tenant->logo ? Storage::disk('s3')->url($tenant->logo) : asset('assets/images/no-image.png') }}"
                                            id="myimage" style="max-width:200px;border:1px solid #ddd;padding:5px;">
                                    </label>

                                    <input type="file" name="images" id="choose-file" class="d-none"
                                        accept="image/*">
                                </div>


                                <div class="form-group">
                                    <label class="form-label">Business Logo Dark</label>

                                    <label for="darklogo-choose-file" id="darklogo-img-preview"
                                        style="cursor:pointer;display:block;">
                                        <img src="{{ $tenant->dark_logo ? Storage::disk('s3')->url($tenant->dark_logo) : asset('assets/images/no-image.png') }}"
                                            id="darklogo" style="max-width:200px;border:1px solid #ddd;padding:5px;">
                                    </label>

                                    <input type="file" name="dark_logo" id="darklogo-choose-file" class="d-none"
                                        accept="image/*">
                                </div>



                                <div class="form-group">
                                    <label class="form-label">Favicon Upload</label>

                                    <label for="favicon-choose-file" id="favicon-img-preview"
                                        style="cursor:pointer;display:block;">
                                        <img src="{{ $tenant->favicon ? Storage::disk('s3')->url($tenant->favicon) : asset('assets/images/no-image.png') }}"
                                            id="favicon" style="max-width:200px;border:1px solid #ddd;padding:5px;">
                                    </label>

                                    <input type="file" name="favicon" id="favicon-choose-file" class="d-none"
                                        accept="image/*">
                                </div>
                            </div>


                            <div class="edit-info-form-box">
                                <div
                                    style="border-bottom:1px solid var(--border-01); border-top: 1px solid var(--border-01)">
                                    <h2 style="color: var(--text-01); padding:20px; font-weight: bold;    font-size: 16px;"
                                        class="form-label" for="">Website Theme & Color</h2>
                                </div>
                                <div class="edit-form-box">
                                    @if ($type == 'staff')
                                        @php
                                            $theme = $tenant->css_theme;
                                        @endphp

                                        <div class="form-group mb-2">
                                            <label class="form-label">Y</label>
                                            <input type="text" name="css_theme[y]" value="{{ $theme['y'] ?? '' }}"
                                                class="form-control" placeholder="Enter color" />
                                        </div>


                                        <div class="form-group mb-2">
                                            <label class="form-label">yd</label>
                                            <input type="text" name="css_theme[yd]" value="{{ $theme['yd'] ?? '' }}"
                                                class="form-control" placeholder="Enter color" />
                                        </div>

                                        <div class="form-group mb-2">
                                            <label class="form-label">yl</label>
                                            <input type="text" name="css_theme[yl]" value="{{ $theme['yl'] ?? '' }}"
                                                class="form-control" placeholder="Enter color" />
                                        </div>


                                        <div class="form-group mb-2">
                                            <label class="form-label">k</label>
                                            <input type="text" name="css_theme[k]" value="{{ $theme['k'] ?? '' }}"
                                                class="form-control" placeholder="Enter color" />
                                        </div>


                                        <div class="form-group mb-2">
                                            <label class="form-label">k2</label>
                                            <input type="text" name="css_theme[k2]" value="{{ $theme['k2'] ?? '' }}"
                                                class="form-control" placeholder="Enter color" />
                                        </div>


                                        <div class="form-group mb-2">
                                            <label class="form-label">k3</label>
                                            <input type="text" name="css_theme[k3]" value="{{ $theme['k3'] ?? '' }}"
                                                class="form-control" placeholder="Enter color" />
                                        </div>


                                        <div class="form-group mb-2">
                                            <label class="form-label">w</label>
                                            <input type="text" name="css_theme[w]" value="{{ $theme['w'] ?? '' }}"
                                                class="form-control" placeholder="Enter color" />
                                        </div>

                                        <div class="form-group mb-2">
                                            <label class="form-label" for="status">g1</label>
                                            <input type="text" name="css_theme[g1]" value="{{ $theme['g1'] ?? '' }}"
                                                class="form-control" placeholder="Enter color" />
                                        </div>


                                        <div class="form-group mb-2">
                                            <label class="form-label" for="status">g2</label>
                                            <input type="text" name="css_theme[g2]" value="{{ $theme['g2'] ?? '' }}"
                                                class="form-control" placeholder="Enter color" />
                                        </div>


                                        <div class="form-group mb-2">
                                            <label class="form-label" for="status">text</label>
                                            <input type="text" name="css_theme[text]"
                                                value="{{ $theme['text'] ?? '' }}" class="form-control"
                                                placeholder="Enter color" />
                                        </div>


                                        <div class="form-group mb-2">
                                            <label class="form-label" for="status">muted</label>
                                            <input type="text" name="css_theme[muted]"
                                                value="{{ $theme['muted'] ?? '' }}" class="form-control"
                                                placeholder="Enter color" />
                                        </div>

                                        <div class="form-group mb-2">
                                            <label class="form-label" for="status">border</label>
                                            <input type="text" name="css_theme[border]"
                                                value="{{ $theme['border'] ?? '' }}" class="form-control"
                                                placeholder="Enter color" />
                                        </div>



                                        <div class="form-group mb-2">
                                            <label class="form-label" for="status">green</label>
                                            <input type="text" name="css_theme[green]"
                                                value="{{ $theme['green'] ?? '' }}" class="form-control"
                                                placeholder="Enter color" />
                                        </div>

                                        <div class="form-group mb-2">
                                            <label class="form-label" for="status">greenl</label>
                                            <input type="text" name="css_theme[greenl]"
                                                value="{{ $theme['greenl'] ?? '' }}" class="form-control"
                                                placeholder="Enter color" />
                                        </div>


                                        <div class="form-group mb-2">
                                            <label class="form-label" for="status">red</label>
                                            <input type="text" name="css_theme[red]"
                                                value="{{ $theme['red'] ?? '' }}" class="form-control"
                                                placeholder="Enter color" />
                                        </div>

                                        <div class="form-group mb-2">
                                            <label class="form-label" for="status"> redl</label>
                                            <input type="text" name="css_theme[redl]"
                                                value="{{ $theme['redl'] ?? '' }}" class="form-control"
                                                placeholder="Enter color" />
                                        </div>


                                        <div class="form-group mb-2">
                                            <label class="form-label" for="status"> blue</label>
                                            <input type="text" name="css_theme[blue]"
                                                value="{{ $theme['blue'] ?? '' }}" class="form-control"
                                                placeholder="Enter color" />
                                        </div>


                                        <div class="form-group mb-2">
                                            <label class="form-label" for="status">bluel</label>
                                            <input type="text" name="css_theme[bluel]"
                                                value="{{ $theme['bluel'] ?? '' }}" class="form-control"
                                                placeholder="Enter color" />
                                        </div>

                                        <div class="form-group mb-2">
                                            <label class="form-label" for="status"> Orange</label>
                                            <input type="text" name="css_theme[orange]"
                                                value="{{ $theme['orange'] ?? '' }}" class="form-control"
                                                placeholder="Enter color" />
                                        </div>
                                        <div class="form-group mb-2">
                                            <label class="form-label" for="status">orangel</label>
                                            <input type="text" name="css_theme[orangel]"
                                                value="{{ $theme['orangel'] ?? '' }}" class="form-control"
                                                placeholder="Enter color" />
                                        </div>
                                        {{-- <div class="form-group mb-2">
                                                <label class="form-label" for="status">sidebar</label>
                                                <input type="text" name="css_theme[sidebar_w]"
                                                    value="{{ $theme['sidebar_w'] ?? '' }}" class="form-control"
                                                    placeholder="Enter color" />
                                            </div>
                                              <div class="form-group mb-2">
                                                <label class="form-label" for="status">radius</label>
                                                <input type="text" name="css_theme[radius]"
                                                    value="{{ $theme['radius'] ?? '' }}" class="form-control"
                                                    placeholder="Enter color" />
                                            </div>
                                              <div class="form-group mb-2">
                                                <label class="form-label" for="status">shadow</label>
                                                <input type="text" name="css_theme[shadow]"
                                                    value="{{ $theme['shadow'] ?? '' }}" class="form-control"
                                                    placeholder="Enter color" />
                                            </div> --}}

                                        <!-- <div class="col-md-3">
                                                                            <div class="form-group mb-2">
                                                                                <label class="form-label" for="status"> Product Card</label>
                                                                                <input type="text" name="css_theme[ProductCard]" value="{{ $theme['ProductCard'] ?? '' }}" class="form-control" placeholder="Enter color" />
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-3">
                                                                            <div class="form-group mb-2">
                                                                                <label class="form-label" for="status"> Product Card Text</label>
                                                                                <input type="text" name="css_theme[ProductCardText]" value="{{ $theme['ProductCardText'] ?? '' }}" class="form-control" placeholder="Enter color" />
                                                                            </div>
                                                                        </div> -->
                                        {{-- <div class="form-group">
                                            <label class="form-label" for="theme">Theme Selection</label>
                                            <div class="form-control-wrap">
                                                <select name="theme" class="form-control">
                                                    <option value="webapp"
                                                        {{ old('theme', $tenant->theme ?? '') == 'webapp' ? 'selected' : '' }}>
                                                        Theme 1 (Default)</option>
                                                    <option value="webapp2"
                                                        {{ old('theme', $tenant->theme ?? '') == 'webapp2' ? 'selected' : '' }}>
                                                        Theme 2</option>
                                                    <option value="webapp3"
                                                        {{ old('theme', $tenant->theme ?? '') == 'webapp3' ? 'selected' : '' }}>
                                                        Theme 3</option>
                                                    <option value="webapp4"
                                                        {{ old('theme', $tenant->theme ?? '') == 'webapp4' ? 'selected' : '' }}>
                                                        Theme 4</option>
                                                    <option value="webapp5"
                                                        {{ old('theme', $tenant->theme ?? '') == 'webapp5' ? 'selected' : '' }}>
                                                        Theme 5</option>
                                                    <option value="webapp6"
                                                        {{ old('theme', $tenant->theme ?? '') == 'webapp6' ? 'selected' : '' }}>
                                                        Theme 6</option>
                                                </select>
                                            </div>
                                            @error('theme')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div> --}}
                                    @elseif($type == 'electronic')
                                        {{-- Electronic Theme --}}
                                        @php
                                            $theme = $tenant->css_theme;
                                        @endphp

                                        <div class="form-group mb-2">
                                            <label class="form-label">Start Gradient Color</label>
                                            <input type="text" name="css_theme[startGradientColor]"
                                                value="{{ $theme['startGradientColor'] ?? '' }}" class="form-control"
                                                placeholder="Enter color" />
                                        </div>


                                        <div class="form-group mb-2">
                                            <label class="form-label">Center Gradient Color</label>
                                            <input type="text" name="css_theme[centerGradientColor]"
                                                value="{{ $theme['centerGradientColor'] ?? '' }}" class="form-control"
                                                placeholder="Enter color" />
                                        </div>

                                        <div class="form-group mb-2">
                                            <label class="form-label">End Gradient Color</label>
                                            <input type="text" name="css_theme[endGradientColor]"
                                                value="{{ $theme['endGradientColor'] ?? '' }}" class="form-control"
                                                placeholder="Enter color" />
                                        </div>


                                        <div class="form-group mb-2">
                                            <label class="form-label">Button Text Color</label>
                                            <input type="text" name="css_theme[buttonTextColor]"
                                                value="{{ $theme['buttonTextColor'] ?? '' }}" class="form-control"
                                                placeholder="Enter color" />
                                        </div>


                                        <div class="form-group mb-2">
                                            <label class="form-label">White Button Text Color</label>
                                            <input type="text" name="css_theme[whiteButtonTextColor]"
                                                value="{{ $theme['whiteButtonTextColor'] ?? '' }}" class="form-control"
                                                placeholder="Enter color" />
                                        </div>


                                        <div class="form-group mb-2">
                                            <label class="form-label">Brand Background</label>
                                            <input type="text" name="css_theme[brandbg]"
                                                value="{{ $theme['brandbg'] ?? '' }}" class="form-control"
                                                placeholder="Enter color" />
                                        </div>


                                        <div class="form-group mb-2">
                                            <label class="form-label">Categories Background</label>
                                            <input type="text" name="css_theme[catbg]"
                                                value="{{ $theme['catbg'] ?? '' }}" class="form-control"
                                                placeholder="Enter color" />
                                        </div>

                                        <div class="form-group mb-2">
                                            <label class="form-label" for="status">Offer Background</label>
                                            <input type="text" name="css_theme[Offerdbg]"
                                                value="{{ $theme['Offerdbg'] ?? '' }}" class="form-control"
                                                placeholder="Enter color" />
                                        </div>


                                        <div class="form-group mb-2">
                                            <label class="form-label" for="status">Offer Text color</label>
                                            <input type="text" name="css_theme[OfferText]"
                                                value="{{ $theme['OfferText'] ?? '' }}" class="form-control"
                                                placeholder="Enter color" />
                                        </div>


                                        <div class="form-group mb-2">
                                            <label class="form-label" for="status">Out of Stock Background</label>
                                            <input type="text" name="css_theme[OutofStockdbg]"
                                                value="{{ $theme['OutofStockdbg'] ?? '' }}" class="form-control"
                                                placeholder="Enter color" />
                                        </div>


                                        <div class="form-group mb-2">
                                            <label class="form-label" for="status">Out of Stock Text color</label>
                                            <input type="text" name="css_theme[OutofStockText]"
                                                value="{{ $theme['OutofStockText'] ?? '' }}" class="form-control"
                                                placeholder="Enter color" />
                                        </div>

                                        <div class="form-group mb-2">
                                            <label class="form-label" for="status">Limited Stock Background</label>
                                            <input type="text" name="css_theme[LimitedStockdbg]"
                                                value="{{ $theme['LimitedStockdbg'] ?? '' }}" class="form-control"
                                                placeholder="Enter color" />
                                        </div>


                                        <div class="form-group mb-2">
                                            <label class="form-label" for="status">Limited Stock Text color</label>
                                            <input type="text" name="css_theme[LimitedStockText]"
                                                value="{{ $theme['LimitedStockText'] ?? '' }}" class="form-control"
                                                placeholder="Enter color" />
                                        </div>

                                        <div class="form-group mb-2">
                                            <label class="form-label" for="status"> High on Demand
                                                Background</label>
                                            <input type="text" name="css_theme[HighDemandbg]"
                                                value="{{ $theme['HighDemandbg'] ?? '' }}" class="form-control"
                                                placeholder="Enter color" />
                                        </div>


                                        <div class="form-group mb-2">
                                            <label class="form-label" for="status"> High on Demand Text
                                                color</label>
                                            <input type="text" name="css_theme[HighDemandText]"
                                                value="{{ $theme['HighDemandText'] ?? '' }}" class="form-control"
                                                placeholder="Enter color" />
                                        </div>


                                        <div class="form-group mb-2">
                                            <label class="form-label" for="status"> Website Background</label>
                                            <input type="text" name="css_theme[Websitebg]"
                                                value="{{ $theme['Websitebg'] ?? '' }}" class="form-control"
                                                placeholder="Enter color" />
                                        </div>

                                        <div class="form-group">
                                            <label class="form-label" for="theme">Theme Selection</label>
                                            <div class="form-control-wrap">
                                                <select name="theme" class="form-control">
                                                    <option value="webapp"
                                                        {{ old('theme', $tenant->theme ?? '') == 'webapp' ? 'selected' : '' }}>
                                                        Theme 1 (Default)</option>
                                                    <option value="webapp2"
                                                        {{ old('theme', $tenant->theme ?? '') == 'webapp2' ? 'selected' : '' }}>
                                                        Theme 2</option>
                                                    <option value="webapp3"
                                                        {{ old('theme', $tenant->theme ?? '') == 'webapp3' ? 'selected' : '' }}>
                                                        Theme 3</option>
                                                    <option value="webapp4"
                                                        {{ old('theme', $tenant->theme ?? '') == 'webapp4' ? 'selected' : '' }}>
                                                        Theme 4</option>
                                                    <option value="webapp5"
                                                        {{ old('theme', $tenant->theme ?? '') == 'webapp5' ? 'selected' : '' }}>
                                                        Theme 5</option>
                                                    <option value="webapp6"
                                                        {{ old('theme', $tenant->theme ?? '') == 'webapp6' ? 'selected' : '' }}>
                                                        Theme 6</option>
                                                </select>
                                            </div>
                                            @error('theme')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    @elseif($type == 'restaurant')
                                        @php
                                            $theme = $tenant->css_theme ?? [];

                                            $primary = $theme['orange'] ?? '#F97316';
                                            $bg = $theme['bg'] ?? '#1A0A00';
                                        @endphp

                                       
                                            <div class="form-group mb-3">
                                                <label class="form-label">Primary Color</label>
                                                <input type="text" name="primary_color"
                                                    value="{{ $primary }}" class="form-control"
                                                    placeholder="#F97316">
                                            </div>
                                         

                                            <div class="form-group mb-3">
                                                <label class="form-label">Background Color</label>
                                                <input type="text" name="background_color"
                                                value="{{ $bg }}" class="form-control"
                                                placeholder="#1A0A00">
                                            </div>
                                      
                                            <div class="form-group mb-2">
                                                <label class="form-label" for="status"> System Type</label>
                                                    <select name="system_type" class="form-control system_type">
                                                        <option value="POS"
                                                            {{ old('system_type', $tenant->system_type ?? '') == 'POS' ? 'selected' : '' }}>
                                                            POS</option>
                                                        <option value="Menu"
                                                            {{ old('system_type', $tenant->system_type ?? '') == 'Menu' ? 'selected' : '' }}>
                                                            Menu</option>
                                                        <option value="POS-NORMAL"
                                                            {{ old('system_type', $tenant->system_type ?? '') == 'POS-NORMAL' ? 'selected' : '' }}>
                                                            POS Normal
                                                        </option>
                                                </select>
                                            </div>

                                            <div class="col-md-3">
                                                <label class="form-label" for="theme">Theme</label>
                                                <div class="form-control-wrap">
                                                    <select name="theme" class="form-control theme">
                                                        @foreach ($activeThemes as $value => $label)
                                                            <option value="{{ $label }}"
                                                                {{ old('theme', $tenant->theme ?? '') == $label ? 'selected' : '' }}>
                                                                {{ ucfirst($label) }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                @error('theme')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>

                                            <div class="col-md-3 qrtheme">
                                                <div class="form-group">
                                                    <label class="form-label" for="qr_theme">Qr Theme</label>
                                                    <div class="form-control-wrap">
                                                        <select name="qr_theme" class="form-control qr_theme">
                                                            @foreach ($qractiveThemes as $qractive => $labelName)
                                                                <option value="{{ $labelName }}"
                                                                    {{ old('qr_theme', $tenant->qr_theme ?? '') == $labelName ? 'selected' : '' }}>
                                                                    {{ ucfirst($labelName) }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    @error('qr_theme')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label class="form-label" for="menu_theme">Menu Theme</label>
                                                    <div class="form-control-wrap">
                                                        <select name="menu_theme" class="form-control menu_theme">
                                                            @foreach ($menuThemes as $menuTheme => $menuThemelabel)
                                                                <option value="{{ $menuThemelabel }}"
                                                                    {{ old('menu_theme', $tenant->menu_theme ?? '') == $menuThemelabel ? 'selected' : '' }}>
                                                                    {{ ucfirst($menuThemelabel) }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    @error('menu_theme')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            @elseif($type == 'appointment')
                                                @php
                                                    $theme = $tenant->css_theme ?? [];

                                                    $primary = $theme['orange'] ?? '#F97316';
                                                    $bg = $theme['bg'] ?? '#1A0A00';
                                                @endphp

                                      

                                            <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Primary Color</label>
                                                    <input type="text" name="primary_color"
                                                        value="{{ $primary }}" class="form-control"
                                                        placeholder="#F97316">
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Background Color</label>
                                                    <input type="text" name="background_color"
                                                        value="{{ $bg }}" class="form-control"
                                                        placeholder="#1A0A00">
                                                </div>
                                            </div>
                                     

                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label class="form-label" for="theme">Theme</label>
                                                <div class="form-control-wrap">
                                                    <select name="theme" class="form-control theme">
                                                        @foreach ($activeThemes as $value => $label)
                                                            <option value="{{ $label }}"
                                                                {{ old('theme', $tenant->theme ?? '') == $label ? 'selected' : '' }}>
                                                                {{ ucfirst($label) }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                @error('theme')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-3 qrtheme">
                                            <div class="form-group">
                                                <label class="form-label" for="qr_theme">Qr Theme</label>
                                                <div class="form-control-wrap">
                                                    <select name="qr_theme" class="form-control qr_theme">
                                                        @foreach ($qractiveThemes as $qractive => $labelName)
                                                            <option value="{{ $labelName }}"
                                                                {{ old('qr_theme', $tenant->qr_theme ?? '') == $labelName ? 'selected' : '' }}>
                                                                {{ ucfirst($labelName) }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                @error('qr_theme')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label class="form-label" for="menu_theme">Menu Theme</label>
                                                <div class="form-control-wrap">
                                                    <select name="menu_theme" class="form-control menu_theme">
                                                        @foreach ($menuThemes as $menuTheme => $menuThemelabel)
                                                            <option value="{{ $menuThemelabel }}"
                                                                {{ old('menu_theme', $tenant->menu_theme ?? '') == $menuThemelabel ? 'selected' : '' }}>
                                                                {{ ucfirst($menuThemelabel) }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                @error('menu_theme')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>


                                    @endif

                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                <hr>
                <div class="update-btn-box">
                    <button type="submit" class="btn btn-primary"><em class="icon ni ni-save"></em><span>Update</span>
                    </button>
                </div>
            </div>
        </div>
        </div><!-- .card-preview -->
        </div><!-- .nk-block -->
        </div><!-- .components-preview -->
    </form>
@endsection


@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            function setupPreview(inputId, imageId) {

                const input = document.getElementById(inputId);
                const image = document.getElementById(imageId);

                if (!input || !image) return;

                input.addEventListener('change', function() {

                    const file = this.files[0];

                    if (!file) return;

                    const reader = new FileReader();

                    reader.onload = function(e) {
                        image.src = e.target.result;
                    };

                    reader.readAsDataURL(file);
                });
            }

            setupPreview('choose-file', 'myimage');
            setupPreview('qrcode-choose-file', 'qrcodeimage');
            setupPreview('darklogo-choose-file', 'darklogo');
            setupPreview('favicon-choose-file', 'favicon');

        });
    </script>
@endpush
