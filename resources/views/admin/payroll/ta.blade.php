@extends('layouts.admin')

@section('title', 'Travel Claims')
@section('page-title', 'Travel & Conveyance Claims')
@section('page-sub', 'Review and approve TA requests')

@section('content')
@php
    $routePrefix = request()->routeIs('staff.*') ? 'staff' : 'admin';
@endphp
    <style>

        .card-02{
            background: transparent;
            box-shadow: none;
        }

        .card-02 .card-body{
           padding: 0;
        }

        .card-02 .card-hdr{
            padding: 0px 0px;
            border-bottom: none;
        }

        .modal-overlay {
            z-index: 99999;
        }

        .ta-filter-form{
           width:100%;
        }

        .ta-filter-grid{
           display: grid;
           grid-template-columns: repeat(2, 1fr);
           gap: 16px;
           width: 100%;
        }

        .ta-field{
            width:100%;
        }
        .ta-filter-form {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .ta-filter-actions{
            display:flex;
            justify-content:flex-end;
            gap:10px;
            margin-top:18px;
        }

        .apply-travel-form{
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }

        @media (max-width:991px){

            .travel-claim-table,
            .travel-claim-table thead,
            .travel-claim-table tbody,
            .travel-claim-table tr,
            .travel-claim-table td,
            .travel-claim-table th{
                display:block;
                width:100%;
            }

            .travel-claim-table thead{
                display:none;
            }

            .travel-claim-table tbody tr{
                background:#fff;
                border:1px solid #e5e7eb;
                border-radius:12px;
                margin-bottom:15px;
                padding:12px;
                box-shadow:0 2px 8px rgba(0,0,0,.05);
            }

            .travel-claim-table tbody td{
                display:flex;
                justify-content:space-between;
                align-items:flex-start;
                gap:12px;
                padding:8px 0;
                border:none;
                text-align:right;
            }

            .travel-claim-table tbody td::before{
                content:attr(data-label);
                font-weight:600;
                color:#555;
                text-align:left;
                min-width:90px;
            }

            /* Employee section */
            .travel-claim-table tbody td:first-child{
                display:block;
                text-align:left;
                border-bottom:1px solid #eee;
                margin-bottom:8px;
                padding-bottom:10px;
            }

            .travel-claim-table tbody td:first-child::before{
                display:none;
            }
        }

            /* mobile */
        @media(max-width:576px){
            .apply-travel-form {
                grid-template-columns: repeat(1, 1fr);
            }
            .ta-filter-actions {
                width: 100%;
            }
            .ta-filter-actions .btn{
                width: 50%;
                justify-content: center;
            }
            .ta-filter-grid{
                grid-template-columns: repeat(1, 1fr);
            }
            .ta-filter-form {
                flex-wrap: wrap;
            }
        }
    </style>
    <div class="page-hdr">
        <div class="page-hdr-left">
            <h1>Travel & Conveyance Claims</h1>
            <p>Manage employee travel reimbursement requests</p>
        </div>
        <div style="display:flex; gap:10px;flex-wrap:wrap; margin-bottom:10px;">
        @if(\App\Helpers\PermissionHelper::checkPermission('travel-claims', 'view'))
        <a href="{{ route( $routePrefix.'.payroll.taview') }}" class="btn btn-outline">← Back to List</a>
        @endif

        @php
            $employee = \App\Models\Employee::where('employee_code', auth()->user()->employee_code)
                ->orWhere('email', auth()->user()->email)
                ->orWhere('phone', auth()->user()->mobile)
                ->first();
        @endphp

        @if ($employee)
            <button onclick="openModal()" class="btn btn-primary">
                ➕ Apply Travel Claim
            </button>
        @endif
    </div>
    </div>
    

    <div class="card" style="margin-bottom: 20px;">

        <div class="card-body">
            <form method="GET" action="" class="ta-filter-form">

                <!-- IMPORTANT: employee_id preserve -->
                <input type="hidden" name="employee_id" value="{{ request('employee_id') }}">

                <!-- Month -->
                <div class="ta-filter-grid"> 
                <div class="field">
                    <label class="lbl">Month</label>
                    <select name="month" class="form-control">
                        <option value="">All</option>
                        @foreach (range(1, 12) as $m)
                            <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::create()->month($m)->format('F') }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Year -->
                <div class="field">
                    <label class="lbl">Year</label>
                
                    <select name="year" class="form-control">
                        <option value="">All</option>
                        @foreach ($years as $y)
                            <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>
                                {{ $y }}
                            </option>
                        @endforeach
                    </select>
                </div>
                </div>

                <div class="ta-filter-actions">
                    <button type="submit" class="btn btn-primary" style="padding: 8px 16px;">Filter</button>
                    {{-- <a href="{{ route('admin.payroll.ta') }}" class="btn btn-outline" style="padding: 8px 16px;">Clear</a> --}}
                    <a href="{{ route( $routePrefix.'.payroll.ta', ['employee_id' => request('employee_id')]) }}"
                        class="btn btn-outline" style="padding: 8px 16px;">Clear</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card card-02">
        <div class="card-hdr">

        </div>
        <div class="card-body">
            <div class="tbl-wrap">
                <table class="travel-claim-table">
                    <thead>
                        <tr>
                            <th>Employee</th>
                            <th> Images</th>
                            <th>Mode</th>
                            <th>Purpose</th>
                            <th>Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($claims as $claim)
                            <tr>
                                <td data-label="Employee">
                                    <div style="display:flex;align-items:center;gap:10px;">
                                        <span class="av">{{ $claim->employee->initials ?? 'U' }}</span>
                                        <div>
                                            <div style="font-weight:600;">{{ $claim->employee->full_name ?? 'Unknown' }}
                                            </div>
                                        </div>
                                    </div>
                                </td>

                             

                                <td data-label="Images">
                                    <div style="display:flex;gap:6px;flex-wrap:wrap;">

                                        @php $galleryImages = []; @endphp

                                        @foreach ($claim->receipt_path as $file)

                                            @php
                                                $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                                                $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                                                $url = null;

                                                try {
                                                    if (config('filesystems.disks.s3.bucket')) {
                                                        $url = Storage::disk('s3')->url($file);
                                                    } else {
                                                        $url = Storage::url($file);
                                                    }
                                                } catch (\Exception $e) {
                                                    $url = null;
                                                }

                                                if ($isImage && $url) {
                                                    $galleryImages[] = $url;
                                                }
                                            @endphp

                                            @if ($isImage && $url)

                                                <img src="{{ $url }}"
                                                    onclick="openClaimGallery({{ $claim->id }})"
                                                    title="Click to zoom"
                                                    style="width:45px;height:45px;object-fit:cover;border-radius:6px;cursor:pointer;border:1px solid #ddd;">

                                            @else
                                                <div
                                                    style="width:45px;height:45px;display:flex;align-items:center;justify-content:center;background:#eee;border-radius:6px;cursor:pointer;">
                                                    📄
                                                </div>
                                            @endif

                                        @endforeach

                                        {{-- Hidden Gallery Data --}}
                                        <div id="claim-gallery-{{ $claim->id }}" style="display:none;">
                                            @foreach ($galleryImages as $img)
                                                <div class="claim-gallery-item"
                                                    data-url="{{ $img }}"
                                                    data-name="{{ $claim->employee->full_name ?? '' }}"
                                                    data-date="{{ $claim->travel_date ? $claim->travel_date->format('d M Y') : '' }}">
                                                </div>
                                            @endforeach
                                        </div>

                                    </div>
                                </td>

                                <td data-label="Mode">{{ ucfirst($claim->mode) }} <br>
                                    {{ $claim->travel_date ? $claim->travel_date->format('d M Y') : '-' }}
                                </td>

                                <td data-label="Purpose">{{ $claim->purpose ?? '-' }}</td>
                                <td data-label="Amount" style="font-weight:700;">₹{{ number_format($claim->amount_claimed, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div style="margin-top:18px;">
                {{ $claims->links() }}
            </div>
        </div>
    </div>


    {{-- ── Photo Zoom Modal ───────────────────────────── --}}
<div id="claimPhotoZoomModal" onclick="closeClaimPhotoZoom()"
    style="display:none;position:fixed;inset:0;z-index:10000;
    background:rgba(0,0,0,0.88);backdrop-filter:blur(6px);
    justify-content:center;align-items:center;flex-direction:column;cursor:zoom-out;">

    <div style="position:relative; text-align:center; display:flex; align-items:center; justify-content:center; width:100%; flex:1;"
        onclick="event.stopPropagation()">

        <!-- Left -->
        <button onclick="prevClaimImage(event)" class="claim-gallery-nav-btn"
            style="position:absolute; left:20px; background:rgba(255,255,255,0.2);
            color:#fff; border:none; border-radius:50%; width:40px; height:40px;
            font-size:20px; cursor:pointer; z-index:10;">
            ❮
        </button>

        <div style="display:flex; flex-direction:column; align-items:center;">
            <img id="claimPhotoZoomImg"
                style="max-width:min(850px,85vw);max-height:65vh;border-radius:16px;
                box-shadow:0 20px 60px rgba(0,0,0,.6);object-fit:contain;">

            <div id="claimPhotoMeta"
                style="margin-top:12px;color:#fff;font-size:13px;opacity:.85;">
            </div>
        </div>

        <!-- Right -->
        <button onclick="nextClaimImage(event)" class="claim-gallery-nav-btn"
            style="position:absolute; right:20px; background:rgba(255,255,255,0.2);
            color:#fff; border:none; border-radius:50%; width:40px; height:40px;
            font-size:20px; cursor:pointer; z-index:10;">
            ❯
        </button>
    </div>

    {{-- Thumbnails --}}
    <div id="claimPhotoThumbs"
        style="display:flex;gap:10px;overflow-x:auto;padding:15px;
        width:100%;max-width:850px;justify-content:center;">
    </div>

    <button onclick="closeClaimPhotoZoom()"
        style="position:absolute; top:20px; right:20px; padding:8px 16px;
        background:rgba(255,255,255,0.2); color:#fff;
        border:none;border-radius:8px;cursor:pointer;font-size:14px;">
        ✕ Close
    </button>
</div>



<div class="modal-overlay"  id="claimModal" >
  <div class="modal">
    <div class="modal-hdr">
      <h3>Apply Travel Claim</h3>
      <span class="modal-close" onclick="closeModal()">&times;</span>
    </div>
    <form method="POST" action="{{ route('staffadmin.travel-claim.store') }}" enctype="multipart/form-data">
      @csrf
      <div class="modal-body">
        <div class="mobileform apply-travel-form">
          <div class="field">
            <label  class="lbl">Travel Date</label>
            <input type="date" name="travel_date" required class="form-control">
              @error('travel_date')
                <small style="color:red;">{{ $message }}</small>
              @enderror
          </div>

           <div class="field">
            <label class="lbl">Purpose</label>
            <input type="text" name="purpose" required class="form-control">
             @error('purpose')
                <small style="color:red;">{{ $message }}</small>
              @enderror
          </div>

          <div class="field">
            <label class="lbl">Mode</label>
            <select name="mode" required class="form-control">
              <option value="">Select</option>
              <option value="two_wheeler">Two Wheeler</option>
              <option value="four_wheeler">Four Wheeler</option>
              <option value="auto_taxi">Auto/Taxi</option>
              <option value="bus">Bus</option>
              <option value="train">Train</option>
            </select>
            @error('mode')
              <small style="color:red;">{{ $message }}</small>
            @enderror
          </div>

          <div class="field">
            <label class="lbl">Amount Claimed</label>
            <input type="number" step="0.01" name="amount_claimed" required class="form-control">
              @error('amount_claimed')
                <small style="color:red;">{{ $message }}</small>
              @enderror
          </div>

            <div class="field">
                <label class="lbl">Upload Receipt </label>
                <input type="file" name="receipt[]" multiple class="form-control" accept=".jpg,.jpeg,.png,.pdf">
                <small style="color:#888;">You can upload multiple files , Allowed: JPG, PNG, PDF (Max: 2MB)</small>
                @error('receipt.*')
                    <small style="color:red;">{{ $message }}</small>
                @enderror
            </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline" onclick="closeModal()">Cancel</button>
        <button type="submit" class="btn btn-primary">Submit</button>
      </div>
    </form>
  </div>
</div>



<style>
    .claim-gallery-thumb {
        width: 55px;
        height: 55px;
        object-fit: cover;
        border-radius: 6px;
        cursor: pointer;
        opacity: .5;
        transition: .2s;
        border: 2px solid transparent;
        flex-shrink: 0;
    }

    .claim-gallery-thumb.active {
        opacity: 1;
        border-color: #fff;
        transform: scale(1.08);
    }

    .claim-gallery-nav-btn:hover {
        background: rgba(255,255,255,0.35) !important;
    }
</style>
@endsection

@push('scripts')
<script>
    let claimGalleryImages = [];
    let currentClaimIndex = 0;

    function openClaimGallery(claimId)
    {
        const gallery = document.getElementById(`claim-gallery-${claimId}`);

        if (!gallery) return;

        claimGalleryImages = [];

        gallery.querySelectorAll('.claim-gallery-item').forEach(item => {

            claimGalleryImages.push({
                url: item.dataset.url,
                name: item.dataset.name,
                date: item.dataset.date
            });

        });

        if (claimGalleryImages.length === 0) return;

        currentClaimIndex = 0;

        const thumbContainer = document.getElementById('claimPhotoThumbs');

        thumbContainer.innerHTML = '';

        claimGalleryImages.forEach((img, index) => {

            const thumb = document.createElement('img');

            thumb.src = img.url;

            thumb.className = 'claim-gallery-thumb';

            thumb.onclick = (e) => {
                e.stopPropagation();
                showClaimImage(index);
            };

            thumbContainer.appendChild(thumb);

        });

        showClaimImage(currentClaimIndex);

        document.getElementById('claimPhotoZoomModal').style.display = 'flex';

        document.body.style.overflow = 'hidden';
    }

    function showClaimImage(index)
    {
        if (index < 0) {
            index = claimGalleryImages.length - 1;
        }

        if (index >= claimGalleryImages.length) {
            index = 0;
        }

        currentClaimIndex = index;

        const data = claimGalleryImages[index];

        document.getElementById('claimPhotoZoomImg').src = data.url;

        document.getElementById('claimPhotoMeta').innerHTML =
            `👤 ${data.name} ${data.date ? ' • 🗓️ ' + data.date : ''}`;

        document.querySelectorAll('.claim-gallery-thumb')
            .forEach(el => el.classList.remove('active'));

        const activeThumb = document.querySelectorAll('.claim-gallery-thumb')[index];

        if (activeThumb) {
            activeThumb.classList.add('active');

            activeThumb.scrollIntoView({
                behavior: 'smooth',
                inline: 'center'
            });
        }
    }

    function nextClaimImage(e)
    {
        if(e) e.stopPropagation();

        showClaimImage(currentClaimIndex + 1);
    }

    function prevClaimImage(e)
    {
        if(e) e.stopPropagation();

        showClaimImage(currentClaimIndex - 1);
    }

    function closeClaimPhotoZoom()
    {
        document.getElementById('claimPhotoZoomModal').style.display = 'none';

        document.getElementById('claimPhotoZoomImg').src = '';

        document.body.style.overflow = '';
    }

    document.addEventListener('keydown', function(e){

        const modal = document.getElementById('claimPhotoZoomModal');

        if(modal.style.display === 'flex') {

            if(e.key === 'Escape') {
                closeClaimPhotoZoom();
            }

            if(e.key === 'ArrowRight') {
                nextClaimImage();
            }

            if(e.key === 'ArrowLeft') {
                prevClaimImage();
            }
        }

    });



function openModal() {
  document.getElementById('claimModal').style.display = 'flex';
}

function closeModal() {
  document.getElementById('claimModal').style.display = 'none';
}


</script>
@endpush
