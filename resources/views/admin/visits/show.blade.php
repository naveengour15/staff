@extends('layouts.admin')
@section('title', 'Visit Details')
@section('page-title', 'Visit Details')
@section('page-sub', 'Employee visits for ' . $visitDate)

@section('content')
<style>

/* 991px se upar → horizontal scroll rahega */
@media (min-width:992px){

    .tbl-wrap{
        overflow-x:auto;
    }

    .tbl-wrap table{
        min-width:1000px;
        width:100%;
        border-collapse:collapse;
    }
}

/* 991px se niche → card responsive */
@media (max-width:991px){

    .tbl-wrap{
        overflow:visible !important;
    }

    .tbl-wrap table,
    .tbl-wrap thead,
    .tbl-wrap tbody,
    .tbl-wrap th,
    .tbl-wrap td,
    .tbl-wrap tr{
        display:block;
        width:100%;
    }

    .tbl-wrap thead{
        display:none;
    }

    .tbl-wrap tbody{
        display:flex;
        flex-direction:column;
        gap:16px;
    }

    .tbl-wrap tr{
        background:#fff;
        border:1px solid #e5e7eb;
        border-radius:14px;
        padding:14px;
        box-shadow:0 2px 10px rgba(0,0,0,0.06);
    }

    .tbl-wrap td{
        border:none;
        padding:10px 0;
        display:flex;
        justify-content:space-between;
        align-items:flex-start;
        gap:14px;
        text-align:right;
        font-size:14px;
    }

    .tbl-wrap td::before{
        content:attr(data-label);
        font-weight:600;
        color:#111827;
        text-align:left;
        /* min-width:120px; */
    }

    .tbl-wrap td img{
        width:55px !important;
        height:55px !important;
    }

    .tbl-wrap td:last-child{
        padding-bottom:0;
    }
    
}

</style>

<div class="card" style="margin-bottom: 20px;">
    <div class="card-hdr" style="display: flex; justify-content: space-between; align-items: center;">
        <p>
            <span class="card-hdr-title">Visits by <strong>{{ $staff->full_name ?? 'Unknown' }}</strong> on {{ $visitDate }}</span>
        </p>
        
        <a href="{{ route('admin.visits.index') }}" class="btn btn-outline">⬅ Back to Visits</a>
    </div>

    <div class="card-body">
        <div class="tbl-wrap table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Time</th>
                        <th>Shop / Client Name</th>
                        <th>Mobile Number</th>
                        <th>Short Note</th>
                        <th>Location</th>
                        <th>Photo</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($visits as $visit)
                    <tr>
                        <td data-label="Time">
                            <strong>{{ $visit->created_at->format('h:i A') }}</strong>
                        </td>
                        <td data-label="Shop / Client Name">
                            {{ $visit->shopname }}
                        </td>
                        <td data-label="Mobile Number">
                            {{ $visit->mobile_number }}
                        </td>
                        <td data-label="Short Note">
                            {{ $visit->short_note ?? '—' }}
                        </td>
                        <td data-label="Location">
                            <div style="font-size:12px; line-height:1.4;">
                                📍 {{ $visit->address ?? 'Location not available' }}<br>
                                <!-- <a href="https://maps.google.com/?q={{ $visit->latitude }},{{ $visit->longitude }}" target="_blank" style="color:var(--blue); font-size:11px; text-decoration:underline;">View on Map</a> -->
                            </div>
                        </td>
                        <td data-label="Photo">
                            @if($visit->photo_path)
                                @php
                                    try {
                                        $photoUrl = config('filesystems.disks.s3.bucket')
                                            ? Storage::disk('s3')->url($visit->photo_path)
                                            : Storage::url($visit->photo_path);
                                    } catch(\Exception $e) {
                                        $photoUrl = null;
                                    }
                                @endphp
                                <img src="{{ $photoUrl }}"
                                    class="gallery-image"
                                    data-url="{{ $photoUrl }}"
                                    data-name="{{ $visit->shopname ?? '' }}"
                                    data-time="{{ $visit->created_at->format('d M Y, h:i A') }}"
                                    onclick="openGallery(this)"
                                    title="Click to zoom" style="width: 50px; height: 50px; border-radius: 6px; object-fit: cover; border: 1px solid #ddd; cursor: zoom-in;">
                            @else
                                —
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- ── Photo Zoom Modal ──────────────────────────────── --}}
<div id="photoZoomModal" onclick="closePhotoZoom()"
    style="display:none;position:fixed;inset:0;z-index:10000;
     background:rgba(0,0,0,0.88);backdrop-filter:blur(6px);
     justify-content:center;align-items:center;flex-direction:column;cursor:zoom-out;">

    <div style="position:relative; text-align:center; display:flex; align-items:center; justify-content:center; width:100%; flex:1;" onclick="event.stopPropagation()">
        <!-- Left Arrow -->
        <button onclick="prevGalleryImage(event)" class="gallery-nav-btn" style="position:absolute; left:20px; background:rgba(255,255,255,0.2); color:#fff; border:none; border-radius:50%; width:40px; height:40px; font-size:20px; cursor:pointer; z-index:10; display:flex; align-items:center; justify-content:center;">❮</button>

        <div style="display:flex; flex-direction:column; align-items:center;">
            <img id="photoZoomImg"
                style="max-width:min(800px,80vw);max-height:60vh;border-radius:16px;
             box-shadow:0 20px 60px rgba(0,0,0,.6);object-fit:contain;
             animation:photoZoomIn .25s ease;">
            <div id="photoZoomMeta" style="margin-top:12px;color:#fff;font-size:13px;opacity:.85;"></div>
        </div>

        <!-- Right Arrow -->
        <button onclick="nextGalleryImage(event)" class="gallery-nav-btn" style="position:absolute; right:20px; background:rgba(255,255,255,0.2); color:#fff; border:none; border-radius:50%; width:40px; height:40px; font-size:20px; cursor:pointer; z-index:10; display:flex; align-items:center; justify-content:center;">❯</button>
    </div>

    <!-- Thumbnails -->
    <div id="photoZoomThumbnails" onclick="event.stopPropagation()" style="display:flex; gap:10px; overflow-x:auto; padding:15px; width:100%; max-width:800px; justify-content:center; align-items:center; min-height:80px; scroll-behavior: smooth;">
    </div>

    <button onclick="closePhotoZoom()"
        style="position:absolute; top:20px; right:20px; padding:8px 16px; background:rgba(255,255,255,0.2); color:#fff;
     border:none;border-radius:8px;cursor:pointer;font-size:14px;font-weight:600; z-index:100;">
        ✕ Close
    </button>
</div>

<style>
    @keyframes photoZoomIn {
        from { transform: scale(.7); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }
    .gallery-thumb {
        width: 50px;
        height: 50px;
        object-fit: cover;
        border-radius: 6px;
        cursor: pointer;
        opacity: 0.5;
        transition: all 0.2s;
        border: 2px solid transparent;
        flex-shrink: 0;
    }
    .gallery-thumb:hover {
        opacity: 0.8;
    }
    .gallery-thumb.active {
        opacity: 1;
        border-color: #fff;
        transform: scale(1.1);
    }
    .gallery-nav-btn:hover {
        background: rgba(255,255,255,0.4) !important;
    }
    /* Custom scrollbar for thumbnails */
    #photoZoomThumbnails::-webkit-scrollbar {
        height: 6px;
    }
    #photoZoomThumbnails::-webkit-scrollbar-track {
        background: rgba(255,255,255,0.1);
        border-radius: 4px;
    }
    #photoZoomThumbnails::-webkit-scrollbar-thumb {
        background: rgba(255,255,255,0.3);
        border-radius: 4px;
    }
</style>

<script>
    let galleryImages = [];
    let currentGalleryIndex = 0;

    document.addEventListener('DOMContentLoaded', () => {
        const images = document.querySelectorAll('.gallery-image');
        const thumbnailsContainer = document.getElementById('photoZoomThumbnails');
        
        images.forEach((img, index) => {
            img.dataset.index = index;
            galleryImages.push({
                url: img.dataset.url,
                name: img.dataset.name,
                time: img.dataset.time
            });

            if (thumbnailsContainer) {
                const thumb = document.createElement('img');
                thumb.src = img.dataset.url;
                thumb.className = 'gallery-thumb';
                thumb.dataset.index = index;
                thumb.onclick = (e) => {
                    e.stopPropagation();
                    showGalleryImage(index);
                };
                thumbnailsContainer.appendChild(thumb);
            }
        });
    });

    function openGallery(element) {
        currentGalleryIndex = parseInt(element.dataset.index);
        showGalleryImage(currentGalleryIndex);
        const modal = document.getElementById('photoZoomModal');
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }

    function showGalleryImage(index) {
        if (galleryImages.length === 0) return;
        if (index < 0) index = galleryImages.length - 1;
        if (index >= galleryImages.length) index = 0;
        currentGalleryIndex = index;
        
        const imgData = galleryImages[currentGalleryIndex];
        document.getElementById('photoZoomImg').src = imgData.url;
        document.getElementById('photoZoomMeta').textContent =
            (imgData.name ? '📍 ' + imgData.name : '') + (imgData.time ? '  •  🕐 ' + imgData.time : '');
            
        // Update active thumbnail
        const thumbs = document.querySelectorAll('.gallery-thumb');
        thumbs.forEach(t => t.classList.remove('active'));
        if (thumbs[currentGalleryIndex]) {
            thumbs[currentGalleryIndex].classList.add('active');
            thumbs[currentGalleryIndex].scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
        }
    }

    function nextGalleryImage(e) {
        if(e) e.stopPropagation();
        showGalleryImage(currentGalleryIndex + 1);
    }

    function prevGalleryImage(e) {
        if(e) e.stopPropagation();
        showGalleryImage(currentGalleryIndex - 1);
    }

    function closePhotoZoom() {
        document.getElementById('photoZoomModal').style.display = 'none';
        document.getElementById('photoZoomImg').src = '';
        document.body.style.overflow = '';
    }

    // Keyboard navigation
    document.addEventListener('keydown', e => {
        if (document.getElementById('photoZoomModal').style.display === 'flex') {
            if (e.key === 'Escape') closePhotoZoom();
            if (e.key === 'ArrowRight') nextGalleryImage();
            if (e.key === 'ArrowLeft') prevGalleryImage();
        }
    });
</script>

@endsection
