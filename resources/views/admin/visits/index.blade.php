@extends('layouts.admin')
@section('title', 'Employee Visits')
@section('page-title', 'Employee Visits')
@section('page-sub', 'Manage employee site/shop visits')

@section('content')
@php
    $routePrefix = request()->routeIs('staff.*') ? 'staff' : 'admin';
@endphp

    <style>
        .visit-cards table {
            width: 100%;
            border-collapse: collapse;
        }
        tbody tr{
            border:none;
        }
        .history-table tr:last-child{
            border-bottom: 1px solid #e5e7eb; 
        }

        .visit-cards th,
        .visit-cards td {
            padding: 14px;
            /* border-bottom: 1px solid #e5e7eb; */
            text-align: left;
        }

        .visit-filter-form {
            display: flex;
            gap: 10px;
            align-items: flex-end;
        }

        .visit-filter-box {
                width: 100%;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
        }

        .visit-filter-btn {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .visit-address {
            max-width: 200px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* Month Visits Panel */
        .month-panel-row td {
            padding: 0 !important;
            border-bottom: none !important;
        }
           .history-table td {
            padding: 8px 10px !important;
        }
        .month-panel-inner {
            overflow: hidden;
            max-height: 0;
            transition: max-height 0.4s ease, padding 0.3s ease;
            background: #f8fafc;
            border-bottom: 2px solid #e2e8f0;
        }
        .month-panel-inner.open {
              max-height: 550px;
            padding: 16px;
            overflow-y: scroll;
        }
        .month-panel-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 14px;
            font-weight: 700;
            color: #1e293b;
            font-size: 13px;
        }
        .month-total-badge {
            background: linear-gradient(135deg, #3b82f6, #6366f1);
            color: #fff;
            border-radius: 20px;
            padding: 2px 12px;
            font-size: 12px;
            font-weight: 700;
        }
        .month-date-group {
            margin-bottom: 12px;
        }
        .month-date-label {
            font-size: 11px;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 6px;
            padding-bottom: 4px;
            border-bottom: 1px dashed #cbd5e1;
        }
        .month-visit-item {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            padding: 6px 0;
            font-size: 12px;
            color: #374151;
            border-bottom: 1px solid #f1f5f9;
        }
        .month-visit-item:last-child { border-bottom: none; }
        .month-visit-time {
            background: #eff6ff;
            color: #2563eb;
            border-radius: 6px;
            padding: 2px 8px;
            font-weight: 700;
            white-space: nowrap;
            font-size: 11px;
            min-width: 70px;
            text-align: center;
        }
        .month-visit-addr {
            color: #475569;
            line-height: 1.4;
        }
        .month-panel-loading {
            text-align: center;
            padding: 20px;
            color: #94a3b8;
            font-size: 13px;
        }

        .visits-record-section{
            display: flex; 
            flex-direction: column;
            align-items: start;
        }

       
        .visits-filter-section{
             width: 100%;
        }


        @media(max-width:1199px) {
            .visit-filter-box {
                width: 100%;
            }

            .visit-filter-form {
                flex-wrap: wrap;
                width: 100%;
            }

            .visit-filter-btn {
                width: 100%;
                justify-content: end;
            }
        }

        @media(max-width:991px) {
            .tbl-wrap {
                overflow-x: hidden;
            }

            .visit-filter-box {
                grid-template-columns: repeat(2, 1fr);
            }

            .visit-cards table,
            .visit-cards thead,
            .visit-cards tbody,
            .visit-cards th,
            .visit-cards td,
            .visit-cards tr {
                display: block;
                width: 100%;
            }

            .visit-cards thead {
                display: none;
            }

            .visit-cards tbody {
                display: flex;
                flex-direction: column;
                gap: 16px;
            }

            .visit-cards tr {
                background: #fff;
                border: 1px solid #e5e7eb;
                border-radius: 12px;
                padding: 14px;
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
            }

            .visit-cards td {
                border: none;
                padding: 10px 0;
                display: flex;
                justify-content: space-between;
                gap: 10px;
                align-items: flex-start;
                text-align: right;
            }

            .visit-cards td::before {
                content: attr(data-label);
                font-weight: 600;
                color: #111827;
                text-align: left;
                /* min-width:120px; */
            }

            .visit-cards td strong {
                display: block;
            }

            .visit-cards td .vist-img-box {
                flex-wrap: wrap;
                justify-content: end;
            }

            .visit-cards td:last-child {
                padding-bottom: 0;
            }

            .visit-cards .btn {
                width: auto;
                white-space: wrap;
            }

        }

        @media(max-width:575px) {
            .visit-filter-box {
                grid-template-columns: repeat(1, 1fr);
            }

            .visit-address {
                white-space: wrap;
            }

            .visit-filter-btn .btn {
                width: 50%;
                justify-content: center;
            }
        }
    </style>

    {{-- CUSTOM ERROR / SUCCESS --}}
    @if (session('error'))
        <div style="background:#f8d7da;color:#721c24;padding:10px;border-radius:6px;margin-bottom:10px;">
            {{ session('error') }}
        </div>
    @endif

    <div class="card">
        <div class="card-hdr visits-record-section">
            <span class="card-hdr-title">Visits Records</span>
           @if(auth()->user()->role_id !== 1)
              @include('components.today-visit')
           @endif
            
            <div class="visits-filter-section">
                <form method="GET" action="{{ route($routePrefix.'.visits.index') }}" class="visit-filter-form">
                    <div class="visit-filter-box">
                        <div>
                            <label
                                style="font-size:12px; color:var(--muted); font-weight:600; display:block; margin-bottom:4px;">Search</label>
                            <input type="text" name="search" class="form-control" placeholder="Search employee name..."
                                value="{{ request('search') }}">
                        </div>
                        <div>
                            <label style="font-size:12px; color:var(--muted); font-weight:600; display:block; margin-bottom:4px;">Date Filter</label>
                            <select name="date_filter" class="form-control" id="date_filter_select">
                                <option value="">Custom Date Range</option>
                                <option value="today" {{ (request('date_filter') == 'today' || (!request()->has('date_filter') && !request('from_date'))) ? 'selected' : '' }}>Today</option>
                                <option value="this_month" {{ request('date_filter') == 'this_month' ? 'selected' : '' }}>This Month</option>
                                <option value="last_month" {{ request('date_filter') == 'last_month' ? 'selected' : '' }}>Last Month</option>
                                <option value="last_3_months" {{ request('date_filter') == 'last_3_months' ? 'selected' : '' }}>Last 3 Months</option>
                                <option value="last_6_months" {{ request('date_filter') == 'last_6_months' ? 'selected' : '' }}>Last 6 Months</option>
                                <option value="1_year" {{ request('date_filter') == '1_year' ? 'selected' : '' }}>1 Year</option>
                                <option value="2_years" {{ request('date_filter') == '2_years' ? 'selected' : '' }}>2 Years</option>
                                <option value="all" {{ request('date_filter') == 'all' ? 'selected' : '' }}>All</option>
                            </select>
                        </div>
                        <div>
                            <label
                                style="font-size:12px; color:var(--muted); font-weight:600; display:block; margin-bottom:4px;">From
                                Date</label>
                            <input type="date" name="from_date" id="from_date_input" class="form-control" value="{{ request('from_date') }}">
                        </div>
                        <div>
                            <label
                                style="font-size:12px; color:var(--muted); font-weight:600; display:block; margin-bottom:4px;">To
                                Date</label>
                            <input type="date" name="to_date" id="to_date_input" class="form-control" value="{{ request('to_date') }}">
                        </div>
                    </div>

                    <div class="visit-filter-btn">
                        <button type="submit" class="btn btn-primary" style="white-space:nowrap;">🔍 Filter</button>
                        <a href="{{ route($routePrefix.'.visits.index') }}" class="btn btn-outline" style="white-space:nowrap; text-decoration:none;">🔄
                            Reset</a>
                    </div>
                </form>
             </div>

              {{-- <a href="{{ route($routePrefix.'.visits.export', request()->query()) }}" class="btn btn-primary">
                📥 Export
              </a> --}}
              @if(auth()->user()->isAdmin() || auth()->user()->isSuperAdmin())
               <a href="{{ route('admin.visits.export', request()->query()) }}" class="btn btn-primary">
                📥 Export
              </a> 
              @endif
        </div>

        <div class="card-body">
            <div class="tbl-wrap table-responsive visit-cards">
                <table>
                    <thead>
                        <tr>
                            <th>Employee Name</th>
                            <th>Date Filter</th>
                            <th>No. of Visits</th>
                            <th>Last Visit Details</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($groupedVisits as $visit)
                            @php
                                $dateRangeText = 'Today';
                                if ($dateFilter === 'this_month') $dateRangeText = 'This Month';
                                elseif ($dateFilter === 'last_month') $dateRangeText = 'Last Month';
                                elseif ($dateFilter === 'last_3_months') $dateRangeText = 'Last 3 Months';
                                elseif ($dateFilter === 'last_6_months') $dateRangeText = 'Last 6 Months';
                                elseif ($dateFilter === '1_year') $dateRangeText = '1 Year';
                                elseif ($dateFilter === '2_years') $dateRangeText = '2 Years';
                                elseif ($dateFilter === 'all') $dateRangeText = 'All Time';
                                elseif ($fromDate && $toDate) {
                                    $dateRangeText = \Carbon\Carbon::parse($fromDate)->format('d M Y') . ' - ' . \Carbon\Carbon::parse($toDate)->format('d M Y');
                                }
                            @endphp
                            <tr>
                                <td data-label="Employee Name">
                                    <strong>{{ $visit->staff->full_name ?? 'Unknown' }}</strong>
                                </td>
                                <td data-label="Date Filter">
                                    {{ $dateRangeText }}
                                </td>
                                <td data-label="No. of Visits">
                                    <span class="badge badge-blue">{{ $visit->visit_count }}</span>
                                </td>
                                <td data-label="Last Visit Details">
                                    @if ($visit->last_visit)
                                        <div class="vist-img-box" style="display:flex; align-items:center; gap:10px;">
                                            @if ($visit->last_visit->photo_path)
                                                @php
                                                    try {
                                                        $photoUrl = config('filesystems.disks.s3.bucket')
                                                            ? Storage::disk('s3')->url($visit->last_visit->photo_path)
                                                            : Storage::url($visit->last_visit->photo_path);
                                                    } catch (\Exception $e) {
                                                        $photoUrl = null;
                                                    }
                                                @endphp
                                                <img src="{{ $photoUrl }}"
                                                    onclick="openGroupGallery({{ $visit->staff_id }}, 'preview')"
                                                    title="Click to zoom"
                                                    style="width: 40px; height: 40px; border-radius: 6px; object-fit: cover; border: 1px solid #ddd; cursor: zoom-in;">
                                                
                                                <div id="gallery-group-{{ $visit->staff_id }}-preview" style="display:none;">
                                                    <div class="gallery-item"
                                                         data-url="{{ $photoUrl }}"
                                                         data-name="{{ $visit->staff->full_name ?? '' }}"
                                                         data-time="{{ $visit->last_visit->created_at->format('d M Y, h:i A') }}">
                                                    </div>
                                                </div>
                                            @endif
                                            <div style="font-size:12px;">
                                                <div style="color:var(--muted); font-weight:600;">
                                                    🕐 {{ $visit->last_visit->created_at->format('d M Y, h:i A') }}</div>
                                                <div class="visit-address" title="{{ $visit->last_visit->address }}">
                                                    📍 {{ $visit->last_visit->address ?? 'Location not available' }}
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td data-label="Action">
                                    <button type="button"
                                        class="btn btn-sm btn-primary btn-month-visits"
                                        data-staff="{{ $visit->staff_id }}"
                                        data-staffname="{{ $visit->staff->full_name ?? 'Unknown' }}"
                                        data-datefilter="{{ $dateFilter }}"
                                        data-from="{{ $fromDate }}"
                                        data-to="{{ $toDate }}"
                                        data-panel="visit-panel-{{ $visit->staff_id }}"
                                        style="white-space:nowrap;">
                                        📋 Visit History
                                    </button>
                                </td>
                            </tr>
                            {{-- Visit History Collapsible Panel Row --}}
                            <tr class="month-panel-row" id="visit-panel-{{ $visit->staff_id }}">
                                <td colspan="5">
                                    <div class="month-panel-inner">
                                        <div class="month-panel-loading">⏳ Loading visits...</div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align: center; padding: 20px; color: var(--muted);">No visits
                                    found for the selected criteria.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div style="margin-top: 20px;">
                {{ $groupedVisits->appends(request()->query())->links() }}
            </div>
        </div>
    </div>

    {{-- ── Photo Zoom Modal ──────────────────────────────── --}}
    <div id="photoZoomModal" onclick="closePhotoZoom()"
        style="display:none;position:fixed;inset:0;z-index:99999;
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
        
        .history-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
            margin-top: 10px;
        }
        .history-table th, .history-table td {
            padding: 8px 10px;
            border: 1px solid #e2e8f0;
            text-align: left;
        }
        .history-table th {
            background: #f1f5f9;
            color: #475569;
            font-weight: 600;
        }
        .history-photo {
            width: 40px; height: 40px; border-radius: 6px; object-fit: cover; border: 1px solid #ddd; cursor: pointer;
        }
    </style>

    <script>
        // ── Visit History Panel ──────────────────────────────────
        const monthPanelUrl = '{{ route("admin.visits.month-visits") }}';
        const panelLoaded   = {}; // cache so AJAX runs only once per panel

        document.addEventListener('click', function(e) {
            const btn = e.target.closest('.btn-month-visits');
            if (!btn) return;

            const panelId  = btn.dataset.panel;
            const panelRow = document.getElementById(panelId);
            if (!panelRow) return;

            const inner = panelRow.querySelector('.month-panel-inner');
            const isOpen = inner.classList.contains('open');

            // Close all other open panels
            document.querySelectorAll('.month-panel-inner.open').forEach(p => {
                if (p !== inner) {
                    p.classList.remove('open');
                    const sibBtn = document.querySelector(`[data-panel="${p.closest('tr').id}"]`);
                    if (sibBtn) sibBtn.textContent = '📋 Visit History';
                }
            });

            if (isOpen) {
                inner.classList.remove('open');
                btn.textContent = '📋 Visit History';
                return;
            }

            // Load via AJAX only once
            if (!panelLoaded[panelId]) {
                const staffId = btn.dataset.staff;
                const staffName = btn.dataset.staffname;
                const dateFilter = btn.dataset.datefilter;
                const fromDate = btn.dataset.from;
                const toDate = btn.dataset.to;

                let url = `${monthPanelUrl}?staff_id=${staffId}&date_filter=${dateFilter}`;
                if(fromDate) url += `&from_date=${fromDate}`;
                if(toDate) url += `&to_date=${toDate}`;

                fetch(url, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(r => r.json())
                .then(data => {
                    panelLoaded[panelId] = true;
                    let html = `<div class="month-panel-header">
                        📋 Visit History
                        <span class="month-total-badge">${data.total} Visits</span>
                    </div>`;

                    if (data.visits.length === 0) {
                        html += '<div style="color:#94a3b8;font-size:13px;">No visits found.</div>';
                    } else {
                        // Build hidden gallery elements for all photos in this panel
                        let galleryHtml = `<div id="gallery-group-${panelId}" style="display:none;">`;
                        let photoCount = 0;
                        data.visits.forEach(v => {
                            if (v.photo) {
                                galleryHtml += `<div class="gallery-item" data-url="${v.photo}" data-name="${staffName}" data-time="${v.date}, ${v.time}"></div>`;
                                v.photoIndex = photoCount;
                                photoCount++;
                            }
                        });
                        galleryHtml += `</div>`;
                        html += galleryHtml;

                        html += `<table class="history-table">
                            <thead>
                                <tr>
                                    <th>Photo</th>
                                    <th>Date & Time</th>
                                    <th>Shop / Client Name</th>
                                    <th>Mobile Number</th>
                                    <th>Short Note</th>
                                    <th>Location</th>
                                </tr>
                            </thead>
                            <tbody>`;
                        data.visits.forEach(v => {
                            let photoHtml = v.photo ? `<img src="${v.photo}" class="history-photo" onclick="openAjaxGallery('${panelId}', ${v.photoIndex})" title="Click to zoom">` : '—';
                            
                            let mobileHtml = v.mobile;
                            if (v.mobile !== '—') {
                                let badgeHtml = v.mobile_count > 0 ? `<span class="badge badge-blue" style="margin-left: 5px; font-size: 10px; padding: 2px 6px;">${v.mobile_count}</span>` : '';
                                mobileHtml = `<a href="javascript:void(0);" onclick="openMobileHistory('${v.mobile}', '${staffId}')" style="text-decoration: none; color: #2563eb; font-weight: 600; display: flex; align-items: center;">${v.mobile}${badgeHtml}</a>`;
                            }

                            html += `<tr>
                                <td>${photoHtml}</td>
                                <td><div style="font-weight:600; color:#334155;">${v.date}</div><div style="color:#64748b; font-size:11px;">${v.time}</div></td>
                                <td>${v.shop}</td>
                                <td>${mobileHtml}</td>
                                <td>${v.note}</td>
                                <td>${v.address}</td>
                            </tr>`;
                        });
                        html += `</tbody></table>`;
                    }

                    inner.innerHTML = html;
                    inner.classList.add('open');
                    btn.textContent = '✕ Close';
                })
                .catch(() => {
                    inner.innerHTML = '<div class="month-panel-loading" style="color:#ef4444;">❌ Failed to load. Please try again.</div>';
                    inner.classList.add('open');
                });
            } else {
                inner.classList.add('open');
                btn.textContent = '✕ Close';
            }
        });
        // ────────────────────────────────────────────────────────
    </script>
    <script>
        let galleryImages = [];
        let currentGalleryIndex = 0;

        function openAjaxGallery(panelId, index) {
            const groupDiv = document.getElementById(`gallery-group-${panelId}`);
            if (!groupDiv) return;
            _initGallery(groupDiv, index);
        }

        function openGroupGallery(staffId, date, index = 0) {
            const groupDiv = document.getElementById(`gallery-group-${staffId}-${date}`);
            if (!groupDiv) return;
            _initGallery(groupDiv, index);
        }

        function _initGallery(groupDiv, index) {
            const items = groupDiv.querySelectorAll('.gallery-item');
            galleryImages = [];
            
            items.forEach((item) => {
                galleryImages.push({
                    url: item.dataset.url,
                    name: item.dataset.name,
                    time: item.dataset.time
                });
            });
            
            if (galleryImages.length === 0) return;
            
            currentGalleryIndex = index;
            
            const thumbnailsContainer = document.getElementById('photoZoomThumbnails');
            if (thumbnailsContainer) {
                thumbnailsContainer.innerHTML = '';
                galleryImages.forEach((imgData, i) => {
                    const thumb = document.createElement('img');
                    thumb.src = imgData.url;
                    thumb.className = 'gallery-thumb';
                    thumb.onclick = (e) => {
                        e.stopPropagation();
                        showGalleryImage(i);
                    };
                    thumbnailsContainer.appendChild(thumb);
                });
            }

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
                (imgData.name ? '👤 ' + imgData.name : '') + (imgData.time ? '  •  🕐 ' + imgData.time : '');
                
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

        // Auto-switch to Custom Date Range if user interacts with From/To dates
        // And clear From/To dates if another Date Filter is selected
        document.addEventListener('DOMContentLoaded', () => {
            const fromDateInput = document.getElementById('from_date_input');
            const toDateInput = document.getElementById('to_date_input');
            const dateFilterSelect = document.getElementById('date_filter_select');

            const switchToCustom = () => {
                if(dateFilterSelect) dateFilterSelect.value = '';
            };

            if (fromDateInput) fromDateInput.addEventListener('change', switchToCustom);
            if (toDateInput) toDateInput.addEventListener('change', switchToCustom);

            if (dateFilterSelect) {
                dateFilterSelect.addEventListener('change', (e) => {
                    if (e.target.value !== '') {
                        if (fromDateInput) fromDateInput.value = '';
                        if (toDateInput) toDateInput.value = '';
                    }
                });
            }
        });
    </script>

    {{-- Mobile History Modal --}}
    <div id="mobileHistoryModal" style="display:none;position:fixed;inset:0;z-index:10001;background:rgba(0,0,0,0.5);justify-content:center;align-items:center;">
        <div style="background:#fff;border-radius:12px;width:90%;max-width:800px;max-height:80vh;display:flex;flex-direction:column;box-shadow:0 10px 25px rgba(0,0,0,0.2);">
            <div style="padding:16px 20px;border-bottom:1px solid #e2e8f0;display:flex;justify-content:space-between;align-items:center;">
                <h4 style="margin:0;font-size:16px;color:#1e293b;">Visit History for <span id="mobileHistoryNumber" style="color:#2563eb;"></span></h4>
                <button onclick="closeMobileHistory()" style="background:none;border:none;font-size:20px;cursor:pointer;color:#64748b;">&times;</button>
            </div>
            <div style="padding:20px;overflow-y:auto;flex:1;">
                <table class="history-table" id="mobileHistoryTable">
                    <thead>
                        <tr>
                            <th>Photo</th>
                            <th>Date & Time</th>
                            <th>Shop / Client Name</th>
                            <th>Mobile Number</th>
                            <th>Short Note</th>
                            <th>Location</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td colspan="6" style="text-align:center;">Loading...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        const mobileHistoryUrl = '{{ route("admin.visits.mobile-history") }}';

        function openMobileHistory(mobile, staffId) {
            document.getElementById('mobileHistoryModal').style.display = 'flex';
            document.getElementById('mobileHistoryNumber').innerText = mobile;
            const tbody = document.querySelector('#mobileHistoryTable tbody');
            tbody.innerHTML = '<tr><td colspan="6" style="text-align:center;">Loading...</td></tr>';

            fetch(`${mobileHistoryUrl}?mobile_number=${mobile}&staff_id=${staffId}`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(r => r.json())
            .then(data => {
                let html = '';
                if (data.visits && data.visits.length > 0) {
                    let galleryHtml = `<div id="gallery-group-mobile-history" style="display:none;">`;
                    let photoCount = 0;
                    data.visits.forEach(v => {
                        if (v.photo) {
                            galleryHtml += `<div class="gallery-item" data-url="${v.photo}" data-name="${v.shop}" data-time="${v.date_time}"></div>`;
                            v.photoIndex = photoCount;
                            photoCount++;
                        }
                    });
                    galleryHtml += `</div>`;
                    
                    let galleryContainer = document.getElementById('mobileHistoryGalleryContainer');
                    if (!galleryContainer) {
                        galleryContainer = document.createElement('div');
                        galleryContainer.id = 'mobileHistoryGalleryContainer';
                        document.body.appendChild(galleryContainer);
                    }
                    galleryContainer.innerHTML = galleryHtml;

                    data.visits.forEach(v => {
                        let photoHtml = v.photo ? `<img src="${v.photo}" class="history-photo" onclick="openAjaxGallery('mobile-history', ${v.photoIndex})" title="Click to zoom">` : '—';
                        html += `<tr>
                            <td>${photoHtml}</td>
                            <td>${v.date_time}</td>
                            <td>${v.shop}</td>
                            <td>${v.mobile}</td>
                            <td>${v.note}</td>
                            <td>${v.address}</td>
                        </tr>`;
                    });
                } else {
                    html = '<tr><td colspan="6" style="text-align:center;color:#64748b;">No history found.</td></tr>';
                }
                tbody.innerHTML = html;
            })
            .catch(() => {
                tbody.innerHTML = '<tr><td colspan="6" style="text-align:center;color:#ef4444;">Failed to load data.</td></tr>';
            });
        }

        function closeMobileHistory() {
            document.getElementById('mobileHistoryModal').style.display = 'none';
        }
    </script>

@endsection
