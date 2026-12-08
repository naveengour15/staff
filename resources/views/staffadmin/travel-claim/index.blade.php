@extends('layouts.admin')

@section('title', 'Travel Claims')
@section('page-title', 'Travel & Conveyance Claims')
@section('page-sub', 'Review and approve TA requests')

@section('content')
<style>
  
    @media (max-width: 768px) {
      .mobileform.form-grid {
        grid-template-columns: 1fr !important;
      }

       .tbl-wrap table,
  .tbl-wrap thead,
  .tbl-wrap tbody,
  .tbl-wrap th,
  .tbl-wrap td,
  .tbl-wrap tr {
    display: block;
    width: 100%;
  }

  .tbl-wrap thead {
    display: none;
  }

  .tbl-wrap tr {
    background: #fff;
    margin-bottom: 12px;
    padding: 10px;
    border-radius: 8px;
    border: 1px solid #ddd;
  }

  .tbl-wrap td {
    display: flex;
    justify-content: space-between;
    padding: 6px 0;
  }

  .tbl-wrap td::before {
    content: attr(data-label);
    font-weight: bold;
  }
    }
</style>
<div class="page-hdr">
  <div class="page-hdr-left">
    <h1>Travel & Conveyance Claims</h1>
    <p>Manage employee travel reimbursement requests</p>
  </div>
   <div>
     {{-- @if(\App\Helpers\PermissionHelper::checkPermission('travel-claims', 'add')) --}}
    <button onclick="openModal()" class="btn btn-primary">
      ➕ Apply Travel Claim
    </button>   
     {{-- @endif --}}

  </div>
</div>

<div class="card">
  <div class="card-hdr">
    <span class="card-hdr-title"></span>
  </div>
  <div class="card-body">
    <div class="tbl-wrap">
      <table>
  <thead>
    <tr>
      <th>Sr No</th>
      <th>Images</th>
      <th>Date</th>
      <th>Mode</th>
      <th>Purpose</th>
      <th>Amount</th>
      <th>Approved Amount</th>
      <th>Note</th>
      <th>Status</th>
    </tr>
  </thead>

  <tbody>
    @foreach($claims as $claim)
    <tr>

      <td data-label="Sr No">{{ $loop->iteration }}</td>

      {{-- ✅ FIXED: data-label added --}}
      {{-- <td data-label="Images">
        <div style="display:flex;gap:6px;flex-wrap:wrap;">

          @foreach($claim->receipt_path as $file)

            @php
              $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
              $isImage = in_array($ext, ['jpg','jpeg','png','gif','webp']);
              $url = null;

              try {
                if (config('filesystems.disks.s3.bucket')) {
                  $url = Storage::disk('s3')->url($file);
                }
              } catch (\Exception $e) {
                $url = null;
              }
            @endphp

            @if($isImage && $url)
              <img 
                src="{{ $url }}"
                onclick="openImage('{{ $url }}')"
                title="Click to view"
                style="width:45px;height:45px;object-fit:cover;border-radius:6px;cursor:pointer;border:1px solid #ddd;"
              >
            @else
              <div style="width:45px;height:45px;display:flex;align-items:center;justify-content:center;background:#eee;border-radius:6px;">
                📄
              </div>
            @endif

          @endforeach

        </div>
      </td> --}}

      <td data-label="Images">

          @php
              $galleryImages = [];
          @endphp

          <div style="display:flex;gap:6px;flex-wrap:wrap;">

              @foreach($claim->receipt_path as $file)

                  @php
                      $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));

                      $isImage = in_array($ext, ['jpg','jpeg','png','gif','webp']);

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

                  @if($isImage && $url)

                      <img
                          src="{{ $url }}"
                          onclick="openClaimGallery({{ $claim->id }})"
                          title="Click to zoom"
                          style="width:45px;height:45px;object-fit:cover;border-radius:6px;cursor:pointer;border:1px solid #ddd;">

                  @else

                      <div style="width:45px;height:45px;display:flex;align-items:center;justify-content:center;background:#eee;border-radius:6px;">
                          📄
                      </div>

                  @endif

              @endforeach

          </div>

          {{-- Hidden Gallery --}}
          <div id="claim-gallery-{{ $claim->id }}" style="display:none;">

              @foreach($galleryImages as $img)

                  <div class="claim-gallery-item"
                      data-url="{{ $img }}"
                      data-name="{{ $claim->purpose ?? '' }}"
                      data-date="{{ $claim->travel_date ? $claim->travel_date->format('d M Y') : '' }}">
                  </div>

              @endforeach

          </div>

      </td>

      <td data-label="Date">
        {{ $claim->travel_date ? $claim->travel_date->format('d M Y') : '-' }}
      </td>

      <td data-label="Mode">
        {{ ucwords(str_replace('_', ' ', $claim->mode)) }}
      </td>

      <td data-label="Purpose">
        {{ $claim->purpose ?? '-' }}
      </td>

      <td data-label="Amount">
        ₹{{ number_format($claim->amount_claimed, 2) }}
      </td>

      <td data-label="Approved Amount">
        ₹{{ number_format($claim->approved_amount, 2) }}
      </td>

      <td data-label="Note">
        {{ $claim->note ?? '-' }}
      </td>

      <td data-label="Status">
        @if($claim->status === 'pending')
          <span class="badge badge-yellow">⏳ Pending</span>
        @elseif($claim->status === 'approved')
          <span class="badge badge-green">✅ Approved</span>
        @else
          <span class="badge badge-red">❌ Rejected</span>
        @endif
      </td>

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

<div class="modal-overlay"  id="claimModal" >
  <div class="modal">
    <div class="modal-hdr">
      <h3>Apply Travel Claim</h3>
      <span class="modal-close" onclick="closeModal()">&times;</span>
    </div>
    <form method="POST" action="{{ route('staffadmin.travel-claim.store') }}" enctype="multipart/form-data">
      @csrf
      <div class="modal-body">
        <div class="form-grid mobileform">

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

{{-- <div id="imagePreviewModal" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;
background:rgba(0,0,0,0.85);z-index:2000;align-items:center;justify-content:center;">

  <span onclick="closeImage()" 
        style="position:absolute;top:20px;right:30px;font-size:32px;color:#fff;cursor:pointer;">
        &times;
  </span>

  <img id="previewImg" style="max-width:90%;max-height:90%;border-radius:10px;">
</div> --}}

{{-- ── Gallery Modal ───────────────────────── --}}
<div id="claimPhotoZoomModal" onclick="closeClaimPhotoZoom()"
    style="display:none;position:fixed;inset:0;z-index:10000;
    background:rgba(0,0,0,0.88);backdrop-filter:blur(6px);
    justify-content:center;align-items:center;flex-direction:column;">

    <div style="position:relative;width:100%;display:flex;
    align-items:center;justify-content:center;flex:1;"
    onclick="event.stopPropagation()">

        {{-- Left --}}
        <button onclick="prevClaimImage(event)"
            class="claim-nav-btn"
            style="position:absolute;left:20px;width:42px;height:42px;
            border:none;border-radius:50%;
            background:rgba(255,255,255,.2);
            color:#fff;font-size:20px;cursor:pointer;">
            ❮
        </button>

        <div style="display:flex;flex-direction:column;align-items:center;">

            <img id="claimZoomImg"
                style="max-width:min(850px,85vw);
                max-height:65vh;border-radius:14px;
                object-fit:contain;">

            <div id="claimZoomMeta"
                style="margin-top:12px;color:#fff;font-size:13px;">
            </div>

        </div>

        {{-- Right --}}
        <button onclick="nextClaimImage(event)"
            class="claim-nav-btn"
            style="position:absolute;right:20px;width:42px;height:42px;
            border:none;border-radius:50%;
            background:rgba(255,255,255,.2);
            color:#fff;font-size:20px;cursor:pointer;">
            ❯
        </button>

    </div>

    {{-- Thumbnails --}}
    <div id="claimThumbs"
        style="display:flex;gap:10px;overflow-x:auto;
        padding:14px;width:100%;max-width:850px;justify-content:center;">
    </div>

    {{-- Close --}}
    <button onclick="closeClaimPhotoZoom()"
        style="position:absolute;top:20px;right:20px;
        padding:8px 14px;background:rgba(255,255,255,.2);
        border:none;border-radius:8px;color:#fff;cursor:pointer;">
        ✕ Close
    </button>
</div>

<style>

.claim-thumb{
    width:55px;
    height:55px;
    object-fit:cover;
    border-radius:6px;
    cursor:pointer;
    opacity:.5;
    border:2px solid transparent;
    transition:.2s;
    flex-shrink:0;
}

.claim-thumb.active{
    opacity:1;
    border-color:#fff;
    transform:scale(1.08);
}

.claim-nav-btn:hover{
    background:rgba(255,255,255,.35)!important;
}

</style>
@endsection

@push('scripts')
{{-- <script>
function openModal() {
  document.getElementById('claimModal').style.display = 'flex';
}

function closeModal() {
  document.getElementById('claimModal').style.display = 'none';
}

function openImage(src) {
  document.getElementById('imagePreviewModal').style.display = 'flex';
  document.getElementById('previewImg').src = src;
}

function closeImage() {
  document.getElementById('imagePreviewModal').style.display = 'none';
}
</script> --}}

<script>

function openModal() {
  document.getElementById('claimModal').style.display = 'flex';
}

function closeModal() {
  document.getElementById('claimModal').style.display = 'none';
}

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

    const thumbs = document.getElementById('claimThumbs');

    thumbs.innerHTML = '';

    claimGalleryImages.forEach((img, index) => {

        const thumb = document.createElement('img');

        thumb.src = img.url;

        thumb.className = 'claim-thumb';

        thumb.onclick = (e) => {

            e.stopPropagation();

            showClaimImage(index);
        };

        thumbs.appendChild(thumb);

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

    document.getElementById('claimZoomImg').src = data.url;

    document.getElementById('claimZoomMeta').innerHTML =
        `📌 ${data.name} ${data.date ? ' • 🗓️ ' + data.date : ''}`;

    document.querySelectorAll('.claim-thumb')
        .forEach(el => el.classList.remove('active'));

    const active = document.querySelectorAll('.claim-thumb')[index];

    if (active) {

        active.classList.add('active');

        active.scrollIntoView({
            behavior:'smooth',
            inline:'center'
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

    document.getElementById('claimZoomImg').src = '';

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

</script>
@endpush