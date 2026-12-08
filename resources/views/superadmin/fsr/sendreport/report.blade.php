@extends('superadmin.fsr.layouts.template')

@section('content')

<style>
    /* #sidebar{
        width: 240px;
        min-width: 240px;
        flex-shrink: 0;
    } */

    .customer-field input, select {
        border: 1.5px solid var(--border);
        border-radius: 7px;
        padding: 9px 12px;
        font-family: var(--font);
        font-size: 13px;
        background: var(--w);
        transition: all 0.15s;
        outline: none;
        width: 100%;
    }

    .customer-field label {
        font-size: 10.5px;
        font-weight: 700;
        color: var(--muted);
        text-transform: uppercase;
        letter-spacing: 0.4px;
    }
    /* Stats Cards */
    .report-stats-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 24px;
    }

    .report-stat-card {
        background: #fff;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        border-left: 4px solid #3b82f6;
    }

    .report-stat-card.green { border-left-color: #10b981; }
    .report-stat-card.red { border-left-color: #ef4444; }
    .report-stat-card.blue { border-left-color: #3b82f6; }
    .report-stat-card.orange { border-left-color: #f97316; }
    .report-stat-card.purple { border-left-color: #8b5cf6; }
    .report-stat-card.yellow { border-left-color: #f59e0b; }

    .report-stat-label {
        font-size: 11px;
        color: #6b7280;
        font-weight: 600;
        text-transform: uppercase;
        margin-bottom: 8px;
    }

    .report-stat-value {
        font-size: 26px;
        font-weight: 700;
        color: #111827;
    }

    /* Auto-refresh indicator */
    .refresh-indicator {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        border-radius: 20px;
        font-size: 11px;
        color: #166534;
        font-weight: 600;
    }

    .refresh-dot {
        width: 8px;
        height: 8px;
        background: #10b981;
        border-radius: 50%;
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.3; }
    }

    /* Loading overlay */
    .loading-overlay {
        position: absolute;
        inset: 0;
        background: rgba(255, 255, 255, 0.8);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 10;
        border-radius: 12px;
    }

    .loading-spinner {
        width: 40px;
        height: 40px;
        border: 4px solid #f3f4f6;
        border-top-color: #3b82f6;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        to { transform: rotate(360deg); }
    }

    /* Table */
    .report-table {
        width: 100%;
        border-collapse: collapse;
    }

    .report-table thead {
        background: #f9fafb;
    }

    .report-table th {
        padding: 12px;
        text-align: left;
        font-size: 11px;
        font-weight: 700;
        color: #374151;
        text-transform: uppercase;
        border-bottom: 2px solid #e5e7eb;
    }

    .report-table td {
        padding: 12px;
        border-bottom: 1px solid #f3f4f6;
        font-size: 13px;
    }

    .report-table tbody tr:hover {
        background: #f9fafb;
    }

    /* Status badges */
    .status-badge {
        display: inline-block;
        padding: 3px 8px;
        border-radius: 10px;
        font-size: 10px;
        font-weight: 600;
    }

    .status-active {
        background: #d1fae5;
        color: #065f46;
    }

    .status-inactive {
        background: #fee2e2;
        color: #991b1b;
    }

    .fsr-sendReport-search-filter-box{
        display: flex;
        gap: 10px;
        align-items: flex-end;
    }

    .fsr-sendReport-search-box{
        width: 100%;
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 10px;
    }

     .fsr-sendReport-search-box .customer-field{
         display: flex;
         flex-direction: column;
         gap: 5px;
    }

    .fsr-sendReport-filter-btn{
        display: flex;
        gap: 10px;
    }

    .repeat-message-box{
        padding:20px;
        overflow-y:auto;
        flex:1;
    }

    /* Responsive */
    @media (max-width: 1199px) {
        .report-stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        .fsr-sendReport-search-filter-box {
            flex-direction: column;
        }
    }

    @media (max-width:991px){
        .card-02{
           background: transparent;
           box-shadow: none;
           border: none;
        }

        .report-table,
        .report-table thead,
        .report-table tbody,
        .report-table th,
        .report-table td,
        .report-table tr{
            display:block;
        }

        .report-table thead{
            display:none;
        }

        .report-table tr{
            background:#fff;
            border:1px solid #ddd;
            border-radius:12px;
            margin-bottom:15px;
            padding:10px;
        }

        .report-table td{
            display:flex;
            justify-content:space-between;
            align-items:center;
            padding:10px;
            border:none;
            border-bottom:1px solid #eee;
            font-size: 12px;
        }

        .report-table td:last-child{
            border-bottom:none;
        }

        .report-table td::before{
            content:attr(data-label);
            font-weight:700;
            color:#666;
        }
    }

    @media (max-width: 768px) {
        .report-stats-grid {
            grid-template-columns: 1fr;
        }
    }
    @media (max-width: 767px) {
        .fsr-sendReport-search-box {
            grid-template-columns: repeat(2, 1fr);
        }
          .add-text-box{
            display: none;
        }
    }

    @media (max-width: 575px) {
        .fsr-sendReport-search-box {
            grid-template-columns: repeat(1, 1fr);
        }

        .fsr-sendReport-filter-btn{
            width: 100%;
        }

        .fsr-sendReport-filter-btn .btn{
            width: 50%;
            justify-content: center;
        }

        .repeat-message-box{
            padding:10px;
        }
    }
</style>

<div class="topbar">
    <!-- Mobile Hamburger -->
    <button class="btn btn-icon menu-toggle" onclick="openSidebar()">
        ☰
    </button>
    <span class="topbar-title">
        FSR Day Message Report
        <span class="refresh-indicator">
            <span class="refresh-dot"></span>
            Auto-refresh: <span id="lastUpdateTime">--:--:--</span>
        </span>
    </span>
    <div class="topbar-actions">
        {{-- 🆕 Generate Report Button --}}
        <a href="{{ route('superadmin.fsr.sendReport.generate') }}" 
        class="btn btn-primary btn-sm"
        onclick="return confirm('Are you sure you want to generate today\'s report?');">
            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
            <span class="add-text-box">Generate Report</span>
        </a>
        
        {{-- Back Button --}}
        <button class="btn btn-sm wa-btn" onclick="window.location='{{ url('/superadmin') }}'">
            <svg width="14" height="14" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                <path d="M22 11H4.414l5.293-5.293a1 1 0 1 0-1.414-1.414l-7 7a1 1 0 0 0 0 1.414l7 7a1 1 0 0 0 1.414-1.414L4.414 13H22a1 1 0 0 0 0-2z" fill="#ffffff"></path>
            </svg>
            <span class="add-text-box">Back to Chaloonline</span>
        </button>
    </div>
</div>


<div class="content">
    
    {{-- ===== Filter Section ===== --}}
    <div class="performance-card" style="margin-bottom: 25px; border-radius:12px; padding: 20px; background: #fff;">
        <form id="reportFilterForm">
            <div class="fsr-sendReport-search-filter-box">
                <div class="fsr-sendReport-search-box">
                    
                    <div class="customer-field">
                        <label class="lbl">Date From</label>
                        <input type="date" name="date_from" value="{{ request('date_from') }}">
                    </div>

                    <div class="customer-field">
                        <label class="lbl">Date To</label>
                        <input type="date" name="date_to" value="{{ request('date_to') }}">
                    </div>

                    <div class="customer-field">
                        <label class="lbl">Month</label>
                        <select name="month" class="form-control">
                            <option value="">All Months</option>
                            @php
                                $months = [
                                    '01' => 'January', '02' => 'February', '03' => 'March',
                                    '04' => 'April', '05' => 'May', '06' => 'June',
                                    '07' => 'July', '08' => 'August', '09' => 'September',
                                    '10' => 'October', '11' => 'November', '12' => 'December'
                                ];
                            @endphp
                            @foreach($months as $num => $name)
                                <option value="{{ $num }}" {{ request('month') == $num ? 'selected' : '' }}>{{ $name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="customer-field">
                        <label class="lbl">Year</label>
                        <select name="year" class="form-control">
                            <option value="">All Years</option>
                            @php
                                $currentYear = date('Y');
                                $startYear = 2025;
                                $endYear = $currentYear + 1;
                            @endphp
                            @for($year = $startYear; $year <= $endYear; $year++)
                                <option value="{{ $year }}" {{ request('year') == $year ? 'selected' : '' }}>{{ $year }}</option>
                            @endfor
                        </select>
                    </div>

                </div>
                <div class="fsr-sendReport-filter-btn">
                    <button type="submit" class="btn btn-primary" style="height: 38px; white-space:nowrap;">🔍 Filter</button>
                    <a href="{{ route('superadmin.fsr.sendReport') }}" class="btn btn-outline" style="height: 38px; text-decoration: none; white-space:nowrap;">🧹 Reset</a>
                </div>
            </div>
        </form>
    </div>

    {{-- ===== Stats Cards ===== --}}
    <div class="report-stats-grid">
        <div class="report-stat-card blue">
            <div class="report-stat-label">Total Messages</div>
            <div class="report-stat-value" id="statTotalMessages">0</div>
        </div>

        <div class="report-stat-card green">
            <div class="report-stat-label">Sent Messages</div>
            <div class="report-stat-value" id="statSentMessages">0</div>
        </div>

        <div class="report-stat-card red">
            <div class="report-stat-label">Failed Messages</div>
            <div class="report-stat-value" id="statFailedMessages">0</div>
        </div>

         {{-- ✅ NEW: Repeat Message Count Card --}}
        <div class="report-stat-card" style="border-left-color: #dc2626; cursor: pointer;" onclick="openRepeatModal()">
            <div class="report-stat-label">Repeat Messages</div>
            <div class="report-stat-value" id="statRepeatMessages" style="color: #dc2626;">0</div>
            <div style="font-size:10px;color:#6b7280;margin-top:4px;">Click to view list</div>
        </div>

        <div class="report-stat-card orange">
            <div class="report-stat-label">Before Due (3 Days)</div>
            <div class="report-stat-value" id="statBeforeMessages">0</div>
        </div>

        <div class="report-stat-card purple">
            <div class="report-stat-label">Due Today</div>
            <div class="report-stat-value" id="statTodayMessages">0</div>
        </div>

        <div class="report-stat-card yellow">
            <div class="report-stat-label">After Due (5 Days)</div>
            <div class="report-stat-value" id="statAfterMessages">0</div>
        </div>
    </div>

    {{-- ===== Report Table ===== --}}
    <div class="card card-02" style="padding:0;overflow:hidden;position:relative;">
        
        {{-- Loading Overlay --}}
        <div id="tableLoading" class="loading-overlay" style="display:none;">
            <div class="loading-spinner"></div>
        </div>

        <div class="tbl-wrap fsr-report-table-box">
            <table class="report-table fsr-report-table-wrapper">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Total Messages</th>
                        <th>Before (3 Days)</th>
                        <th>Today</th>
                        <th>After (5 Days)</th>
                        <th>Sent</th>
                        <th>Failed</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody id="reportTableBody">
                    {{-- AJAX will load data here --}}
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pagination --}}
    <div id="paginationContainer" style="margin-top:18px;">
        {{-- AJAX will load pagination here --}}
    </div>

</div>






{{-- ✅ NEW: Repeat Messages Modal --}}
<div id="repeatModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.6);z-index:99999;justify-content:center;align-items:center;padding:20px;">
    <div style="background:#fff;border-radius:12px;width:100%;max-width:900px;max-height:90vh;overflow:hidden;display:flex;flex-direction:column;">
        
        <div style="padding:20px;border-bottom:1px solid #e5e7eb;display:flex;justify-content:space-between;align-items:center;background:#f9fafb;">
            <div>
                <h3 style="margin:0;font-size:16px;font-weight:700;">🔁 Repeat Messages List</h3>
                <p id="repeatModalSubtitle" style="margin:4px 0 0 0;font-size:12px;color:#666;">Customers who received same notification multiple times</p>
            </div>
            <button onclick="closeRepeatModal()" style="background:none;border:none;font-size:24px;cursor:pointer;color:#666;">&times;</button>
        </div>

        <div class="repeat-message-box">
            <div id="repeatLoading" style="text-align:center;padding:30px;color:#666;">
                <div class="loading-spinner" style="margin:0 auto;"></div>
            </div>

            <div id="repeatContent" style="display:none;">
                <div id="repeatEmpty" style="display:none;text-align:center;padding:40px;color:#666;">
                    <div style="font-size:40px;margin-bottom:10px;">✅</div>
                    <div style="font-size:14px;">No repeat messages found!</div>
                </div>
                <div class="repeat-message-list-table">
                    <table class="report-table repeat-message-list-table-wrapper" id="repeatTable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Customer Name</th>
                                <th>Customer ID</th>
                                <th>Mobile</th>
                                <th>Notification Type</th>
                                <th>Count</th>
                                <th>First Sent</th>
                                <th>Last Sent</th>
                            </tr>
                        </thead>
                        <tbody id="repeatTableBody">
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div style="padding:16px 20px;border-top:1px solid #e5e7eb;display:flex;justify-content:flex-end;background:#f9fafb;">
            <button onclick="closeRepeatModal()" class="btn btn-outline">Close</button>
        </div>
    </div>
</div>

<style>
.repeat-badge {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 4px 10px;
    background: #fee2e2;
    color: #991b1b;
    border-radius: 12px;
    font-size: 11px;
    font-weight: 700;
    transition: all 0.2s;
}

.repeat-badge:hover {
    background: #fecaca;
    transform: scale(1.05);
}
</style>


<script>
let autoRefreshInterval;
let currentPage = 1;

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    loadReportData();
    startAutoRefresh();
    
    // Form submit handler
    document.getElementById('reportFilterForm').addEventListener('submit', function(e) {
        e.preventDefault();
        currentPage = 1;
        loadReportData();
    });
});

// Start auto-refresh every 3 seconds
function startAutoRefresh() {
    autoRefreshInterval = setInterval(() => {
        loadReportData(false);
    }, 3000);
}

// Stop auto-refresh
function stopAutoRefresh() {
    if (autoRefreshInterval) {
        clearInterval(autoRefreshInterval);
    }
}

// Load report data via AJAX
function loadReportData(showLoading = true) {
    if (showLoading) {
        document.getElementById('tableLoading').style.display = 'flex';
    }

    const formData = new FormData(document.getElementById('reportFilterForm'));
    const params = new URLSearchParams(formData);
    params.append('page', currentPage);

    fetch(`{{ route('superadmin.fsr.sendReport.load-data') }}?${params.toString()}`, {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        document.getElementById('tableLoading').style.display = 'none';
        
        if (data.success) {
            updateStatsCards(data.totals);
            updateTable(data.reports, data.pagination);
            updateLastUpdateTime(data.timestamp);
        }
    })
    .catch(error => {
        console.error('Error loading data:', error);
        document.getElementById('tableLoading').style.display = 'none';
    });
}

// Update stats cards
function updateStatsCards(totals) {
    document.getElementById('statTotalMessages').textContent = formatNumber(totals.messages);
    document.getElementById('statSentMessages').textContent = formatNumber(totals.sent);
    document.getElementById('statFailedMessages').textContent = formatNumber(totals.failed);
    document.getElementById('statBeforeMessages').textContent = formatNumber(totals.before);
    document.getElementById('statTodayMessages').textContent = formatNumber(totals.today);
    document.getElementById('statAfterMessages').textContent = formatNumber(totals.after);
    // ✅ NEW: Update repeat count
    document.getElementById('statRepeatMessages').textContent = formatNumber(totals.repeat || 0);
}

// Update table
function updateTable(reports, pagination) {
    const tbody = document.getElementById('reportTableBody');
    
    if (reports.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="8" style="text-align:center;padding:40px;color:#666;">
                    No reports found.
                </td>
            </tr>
        `;
        return;
    }

    let html = '';

    reports.forEach((report) => {
        const statusBadge = report.status === 'active' 
            ? '<span class="status-badge status-active">Active</span>'
            : '<span class="status-badge status-inactive">Inactive</span>';
           
        // ✅ NEW: Calculate repeat count for this specific date
        const repeatBadge = getRepeatBadgeForDate(report.date);    

        html += `
            <tr>
                <td data-label="Date" style="font-weight:600;">${formatDate(report.date)}</td>
                <td data-label="Total Messages"><strong>${formatNumber(report.total_message)}</strong></td>
                <td data-label="Before (3 Days)">${formatNumber(report.before_message)}</td>
                <td data-label="Today">${formatNumber(report.today_message)}</td>
                <td data-label="After (5 Days)">${formatNumber(report.after_message)}</td>
                <td data-label="Sent" style="color:#059669;font-weight:600;">${formatNumber(report.sent_message)}</td>
                <td data-label="Failed" style="color:#dc2626;font-weight:600;">${formatNumber(report.failed_message)}</td>
                <td data-label="Status">${statusBadge}</td>
            </tr>
        `;
    });

    tbody.innerHTML = html;

    // Update pagination
    updatePagination(pagination);
}

// ✅ NEW: Get repeat badge for a specific date
function getRepeatBadgeForDate(date) {
    // Check if we have repeat data for this date
    if (repeatDataByDate && repeatDataByDate[date] && repeatDataByDate[date] > 0) {
        return `
            <span class="repeat-badge" onclick="openRepeatModalForDate('${date}')" style="cursor:pointer;">
                🔁 ${repeatDataByDate[date]}
            </span>
        `;
    }
    return '<span style="color:#9ca3af;">0</span>';
}

// Update pagination
function updatePagination(pagination) {
    const container = document.getElementById('paginationContainer');
    
    if (pagination.last_page <= 1) {
        container.innerHTML = '';
        return;
    }

    let html = '<div style="display:flex;gap:8px;justify-content:center;align-items:center;">';
    
    // Previous button
    if (pagination.current_page > 1) {
        html += `<button class="btn btn-outline btn-sm" onclick="goToPage(${pagination.current_page - 1})">← Previous</button>`;
    }

    // Page info
    html += `<span style="font-size:13px;color:#666;">Page ${pagination.current_page} of ${pagination.last_page}</span>`;

    // Next button
    if (pagination.current_page < pagination.last_page) {
        html += `<button class="btn btn-outline btn-sm" onclick="goToPage(${pagination.current_page + 1})">Next →</button>`;
    }

    html += '</div>';
    container.innerHTML = html;
}

// Go to specific page
function goToPage(page) {
    currentPage = page;
    loadReportData();
}

// Update last update time
function updateLastUpdateTime(timestamp) {
    document.getElementById('lastUpdateTime').textContent = timestamp;
}

// Format number
function formatNumber(num) {
    if (!num) return '0';
    return Number(num).toLocaleString('en-IN');
}

// Format date
function formatDate(dateString) {
    if (!dateString) return '—';
    const date = new Date(dateString);
    return date.toLocaleDateString('en-IN', { day: '2-digit', month: 'short', year: 'numeric' });
}
</script>


<script>
    let repeatDataByDate = {}; // Store repeat data by date

// ✅ NEW: Open repeat modal
function openRepeatModal() {
    const modal = document.getElementById('repeatModal');
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
    
    document.getElementById('repeatModalSubtitle').textContent = 
        'Customers who received same notification multiple times (All Time)';
    
    loadRepeatList();
}

// ✅ NEW: Open repeat modal for specific date
function openRepeatModalForDate(date) {
    const modal = document.getElementById('repeatModal');
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
    
    document.getElementById('repeatModalSubtitle').textContent = 
        `Repeat messages on ${formatDate(date)}`;
    
    loadRepeatList(date);
}

// ✅ NEW: Load repeat list via AJAX
function loadRepeatList(date = null) {
    document.getElementById('repeatLoading').style.display = 'block';
    document.getElementById('repeatContent').style.display = 'none';
    document.getElementById('repeatTable').style.display = 'none';
    document.getElementById('repeatEmpty').style.display = 'none';

    const formData = new FormData(document.getElementById('reportFilterForm'));
    const params = new URLSearchParams(formData);
    
    if (date) {
        params.set('date_from', date);
        params.set('date_to', date);
    }

    fetch(`{{ route('superadmin.fsr.sendReport.repeat-list') }}?${params.toString()}`, {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        document.getElementById('repeatLoading').style.display = 'none';
        document.getElementById('repeatContent').style.display = 'block';

        if (data.success && data.data.length > 0) {
            document.getElementById('repeatTable').style.display = 'table';
            populateRepeatTable(data.data);
        } else {
            document.getElementById('repeatEmpty').style.display = 'block';
        }
    })
    .catch(error => {
        console.error('Error:', error);
        document.getElementById('repeatLoading').innerHTML = 'Error loading data';
    });
}

// ✅ NEW: Populate repeat table
function populateRepeatTable(list) {
    const tbody = document.getElementById('repeatTableBody');
    let html = '';

    list.forEach((item, index) => {
        html += `
            <tr>
                <td data-label="#">${index + 1}</td>
                <td data-label="Customer Name">${item.customer_name}</td>
                <td data-label="Customer ID">${item.customer_id}</td>
                <td data-label="Mobile">${item.mobile}</td>
                <td data-label="Notification Type"><span class="status-badge status-inactive">${item.notification_type}</span></td>
                <td data-label="Count">
                    <span style="background:#fee2e2;color:#991b1b;padding:3px 8px;border-radius:10px;font-weight:700;font-size:11px; white-space: nowrap;">
                        🔁 ${item.message_count}x
                    </span>
                </td>
                <td data-label="First Sent">${formatDateTime(item.first_sent)}</td>
                <td data-label="Last Sent">${formatDateTime(item.last_sent)}</td>
            </tr>
        `;
    });

    tbody.innerHTML = html;
}

// ✅ NEW: Close repeat modal
function closeRepeatModal() {
    document.getElementById('repeatModal').style.display = 'none';
    document.body.style.overflow = 'auto';
}

// ✅ NEW: Format datetime
function formatDateTime(dateString) {
    if (!dateString) return '—';
    const date = new Date(dateString);
    return date.toLocaleDateString('en-IN', { 
        day: '2-digit', month: 'short', year: 'numeric',
        hour: '2-digit', minute: '2-digit'
    });
}

// Close modal on outside click
window.addEventListener('click', function(event) {
    const modal = document.getElementById('repeatModal');
    if (event.target === modal) {
        closeRepeatModal();
    }
});
</script>
@endsection