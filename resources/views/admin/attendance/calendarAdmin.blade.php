{{-- *********calander  code start ************** --}}
      @if($isMonthView)

          @php
              $viewMonth = \Carbon\Carbon::parse($fromDate)->startOfMonth();
              $currentMonth = \Carbon\Carbon::now()->startOfMonth();
              $isCurrentOrFutureMonth = $viewMonth->gte($currentMonth);
          @endphp

        {{-- 🗓️ Month Navigation --}}
      
        <div class="calendar-show" style="display:flex;justify-content:space-between;align-items:center;margin-bottom:15px;padding:8px 12px;background:#f8f9fa;border-radius:6px;">
            {{-- Previous --}}
            <a href="?{{ http_build_query(array_merge(request()->query(), ['from_date'=>$prevMonth, 'to_date'=>$prevToDate])) }}" 
              style="text-decoration:none;color:#007bff;font-size:13px;font-weight:500;">&larr; Previous</a>
            
            {{-- Month Label --}}
            <strong style="font-size:14px;">{{ $monthLabel }}</strong>
            
            {{-- Next (Disabled if current/future) --}}
            @if($isCurrentOrFutureMonth)
                <span style="color:#ccc;font-size:13px;font-weight:500;cursor:not-allowed;" title="Future months not available">
                    Next &rarr;
                </span>
            @else
                <a href="?{{ http_build_query(array_merge(request()->query(), ['from_date'=>$nextMonth, 'to_date'=>$nextToDate])) }}" 
                  style="text-decoration:none;color:#007bff;font-size:13px;font-weight:500;">Next &rarr;</a>
            @endif
        </div>


        <style>
  
            .cal-grid-compact {
                display: grid;
                grid-template-columns: repeat(3, 1fr);
                gap: 12px;
            }
            @media (max-width: 1100px) { .cal-grid-compact { grid-template-columns: repeat(2, 1fr); } }
            @media (max-width: 640px) { .cal-grid-compact { grid-template-columns: 1fr; } }
            
            /* 🃏 Card Styling */
            .cal-card-compact {
                padding: 10px;
                border-radius: 8px;
                background: #fff;
                box-shadow: 0 1px 4px rgba(0,0,0,0.06);
                border: 1px solid #eee;
            }

            /* 📅 Mini Calendar Grid */
            .cal-mini-grid {
                display: grid;
                grid-template-columns: repeat(7, 1fr);
                gap: 2px;
                margin-top: 8px;
            }

            /* 🔤 Header Days */
            .cal-header-day {
                text-align: center;
                font-size: 9px;
                color: #999;
                font-weight: 600;
                padding: 3px 0;
            }

            /* 🟦 Calendar Cells */
            .cal-mini-cell {
                aspect-ratio: 1;
                border-radius: 3px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 10px;
                font-weight: 500;
                cursor: pointer;
                position: relative; /* ✅ Tooltip positioning ke liye zaroori */
                -webkit-tap-highlight-color: transparent;
                transition: transform 0.1s;
            }
            .cal-mini-cell:hover {
                transform: scale(1.15);
                z-index: 2;
                box-shadow: 0 2px 6px rgba(0,0,0,0.12);
            }
            .cal-mini-cell.today {
                box-shadow: 0 0 0 2px #007bff inset;
            }

            /* 💬 Tooltip Box */
            .cal-mini-cell::after {
                content: attr(data-tooltip);
                position: absolute;
                bottom: 105%;
                left: 50%;
                transform: translateX(-50%) translateY(5px);
                background: #1e293b;
                color: #fff;
                padding: 6px 10px;
                border-radius: 6px;
                font-size: 11px;
                font-weight: 500;
                white-space: nowrap;
                opacity: 0;
                pointer-events: none;
                transition: opacity 0.2s, transform 0.2s;
                z-index: 50;
                box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            }

            /* 🔺 Tooltip Arrow */
            .cal-mini-cell::before {
                content: "";
                position: absolute;
                bottom: calc(100% - 2px);
                left: 50%;
                transform: translateX(-50%) translateY(5px);
                border: 5px solid transparent;
                border-top-color: #1e293b;
                opacity: 0;
                transition: opacity 0.2s, transform 0.2s;
                pointer-events: none;
                z-index: 50;
            }

            /* ✨ Show Tooltip (Hover + Tap/Active) */
            .cal-mini-cell:hover::after,
            .cal-mini-cell:hover::before,
            .cal-mini-cell.active-tooltip::after,
            .cal-mini-cell.active-tooltip::before {
                opacity: 1;
                transform: translateX(-50%) translateY(0);
            }

            /* 🏷️ Stats Chips */
            .mini-chip {
                display: inline-flex;
                align-items: center;
                gap: 4px;
                padding: 3px 8px;
                border-radius: 12px;
                font-size: 11px;
                font-weight: 500;
                background: #f8f9fa;
            }
            .mini-dot {
                width: 10px;
                height: 10px;
                border-radius: 3px;
                flex-shrink: 0;
            }
            .cal-mini-cell.late-border {
                border: 2px solid #dc2626 !important;
                box-sizing: border-box;
            }
        </style>

        @php
            // 1. Current view ke sabhi staff IDs nikalo
            $staffIds = $employees->pluck('id')->toArray();
            
            // 2. Current period ki start aur end date nikalo
            $startDate = $period->first()->toDateString();
            $endDate = $period->last()->toDateString();
            
            // 3. Ek hi query me sabka visit count group by staff_id aur date nikalo
            $visitData = \DB::table('today_visits')
                ->select('staff_id', \DB::raw('DATE(created_at) as visit_date'), \DB::raw('COUNT(*) as visit_count'))
                ->whereIn('staff_id', $staffIds)
                ->whereBetween(\DB::raw('DATE(created_at)'), [$startDate, $endDate])
                ->groupBy('staff_id', 'visit_date')
                ->get();
                
            // 4. Data ko fast lookup ke liye 2D array me convert karo: $visitCounts[staff_id][date] = count
            $visitCounts = [];
            foreach ($visitData as $row) {
                if (!isset($visitCounts[$row->staff_id])) {
                    $visitCounts[$row->staff_id] = [];
                }
                $visitCounts[$row->staff_id][$row->visit_date] = $row->visit_count;
            }
        @endphp

        {{-- 📅 Calendar Grid --}}
        <div class="cal-grid-compact">
            @foreach($employees as $emp)
                @php
                    // 📊 Calculate counts
                    $present = $absent = $leave = $half = $holiday = $weekoff = $comp = 0;
                    foreach($period as $date) {
                        $dateStr = $date->toDateString();
                        $att = $emp->attendances->first(fn($a) => \Carbon\Carbon::parse($a->date)->toDateString() === $dateStr);
                        if ($att) {
                            $s = $att->status;
                            if($s==='present') $present++; 
                            elseif($s==='absent') $absent++; 
                            elseif($s==='leave') $leave++;
                            elseif($s==='half_day') $half++; 
                            elseif($s==='holiday') $holiday++; 
                            elseif($s==='week_off') $weekoff++;
                            elseif($s==='compensate') $comp++;
                        } else {
                            $isHol = $holidays->contains(fn($h) => $date->between($h->from_date, $h->to_date));
                            if($isHol) $holiday++; 
                            elseif($date->isSunday()) $weekoff++; 
                            elseif($date->lte(now())) $absent++;
                        }
                    }

                    // 🎨 DISTINCT Color mapping (Background + Text)
                    $colors = [
                        'present'     => ['#7edf81', '#1b5e20'], // Green
                        'absent'      => ['#ffcdd2', '#b71c1c'], // Red
                        'leave'       => ['#fff9c4', '#f57f17'], // Yellow
                        'half_day'    => ['#b6f5af', '#0d47a1'], // Blue
                        'holiday'     => ['#b39aa3', '#880e4f'], // Pink
                        'week_off'    => ['#d7ccc8', '#3e2723'], // Brown
                        'compensate'  => ['#e1bee7', '#4a148c'], // Purple
                        'future'      => ['#f5f5f5', '#9e9e9e']  // Gray
                    ];
                @endphp

                {{-- 🎴 Calendar Card --}}
                <div class="cal-card-compact">
                    
                    {{-- Header --}}
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;">
                        <div>
                            <strong style="font-size:13px;">{{ $emp->full_name }}</strong>
                            <span style="font-size:10px;color:#888;margin-left:4px;">{{ $emp->employee_code }}</span>
                        </div>
                    </div>

                    {{-- 🔤 Counts Chips (ALL shown, even 0) --}}
                    <div style="display:flex;flex-wrap:wrap;gap:4px;margin-bottom:8px;">
                        @php
                            $chips = [
                                ['label'=>'Pres', 'count'=>$present, 'color'=>$colors['present'][0]],
                                ['label'=>'Abs', 'count'=>$absent, 'color'=>$colors['absent'][0]],
                                ['label'=>'Leave', 'count'=>$leave, 'color'=>$colors['leave'][0]],
                                ['label'=>'Half', 'count'=>$half, 'color'=>$colors['half_day'][0]],
                                ['label'=>'Holiday ', 'count'=>$holiday, 'color'=>$colors['holiday'][0]],
                                ['label'=>'WeekOff', 'count'=>$weekoff, 'color'=>$colors['week_off'][0]],
                                ['label'=>'Comp', 'count'=>$comp, 'color'=>$colors['compensate'][0]],
                            ];
                        @endphp
                        @foreach($chips as $chip)
                            <span class="mini-chip">
                                <span class="mini-dot" style="background:{{ $chip['color'] }}"></span>
                                {{ $chip['label'] }}:{{ $chip['count'] }}
                            </span>
                        @endforeach
                    </div>

                    {{-- 📅 Mini Calendar Grid --}}
                    <div class="cal-mini-grid">
                        @foreach(['S','M','T','W','T','F','S'] as $d)
                            <div class="cal-header-day">{{ $d }}</div>
                        @endforeach
                        
                        @php $pad = \Carbon\Carbon::parse($fromDate)->startOfMonth()->dayOfWeek; @endphp
                        @for($i=0; $i<$pad; $i++) <div></div> @endfor
                        
                        @foreach($period as $date)
                            @php
                           
                                $ds = $date->toDateString();
                                $att = $emp->attendances->first(fn($a) => \Carbon\Carbon::parse($a->date)->toDateString() === $ds);

                                // ✅ Optimized Visit Count Fetch (O(1) time complexity)
                                $visit_count = $visitCounts[$emp->id][$ds] ?? 0;
                                
                                // Determine status
                                if ($att) {
                                    $status = $att->status;
                                } else {
                                    $isHol = $holidays->contains(fn($h) => $date->between($h->from_date, $h->to_date));
                                    if($isHol) $status = 'holiday';
                                    elseif($date->isSunday()) $status = 'week_off';
                                    elseif($date->lte(now())) $status = 'absent';
                                    else $status = 'future';
                                }
                                
                                
                                $bg = $colors[$status][0] ?? '#f5f5f5'; 
                                $txt = $colors[$status][1] ?? '#333';
                                $isToday = $ds === date('Y-m-d');

                                 // Tooltip me visit count add karna
                                $tooltipText = $date->format('d M Y') . ': ' . ucfirst(str_replace('_',' ',$status));
                                if ($visit_count > 0) {
                                    $tooltipText .= " | 📍 Visits: " . $visit_count;
                                }
                            @endphp

                            {{-- // *********is late statrt********** --}}

                                @php 
                                $isLate = false;
                                if (
                                        !empty($att) &&
                                        !empty($att->day_in) &&
                                        !empty($att->shift_time_id) &&
                                        optional($att->shiftTime)->start_time
                                    ) {

                                        $loginTime = $att->day_in->format('H:i');
                                        $shiftTime = \Carbon\Carbon::parse(
                                            optional($att->shiftTime)->start_time
                                        )->format('H:i');

                                        if ($att->status == 'half_day' && $loginTime >= '12:30') {
                                            $isLate = $loginTime > '14:30';
                                        } else {
                                            $isLate = $loginTime > $shiftTime;
                                        }
                                    }
                                    
                                @endphp
                            {{-- // ****************is late end************** --}}

                            @php
                                    
                                    // $isLate = false;

                                    // if (
                                    //     !empty($att) &&
                                    //     !empty($att->day_in) &&
                                    //     !empty($att->shift_time_id) &&
                                    //     optional($att->shiftTime)->start_time
                                    // ) {
                                    //     $isLate = $att->day_in->format('H:i') >
                                    //             \Carbon\Carbon::parse(optional($att->shiftTime)->start_time)->format('H:i');
                                    // }
                                    //  ****************
                                    
                                
                                    $isHolidayOrSunday = false;

                                    if (!empty($att) && !empty($att->day_in)) {

                                        $attendanceDate = \Carbon\Carbon::parse($att->date); // Use date only

                                        $isHoliday = $holidays->contains(function($holiday) use ($attendanceDate) {
                                            return $attendanceDate->between(
                                                \Carbon\Carbon::parse($holiday->from_date)->startOfDay(),
                                                \Carbon\Carbon::parse($holiday->to_date)->endOfDay()
                                            );
                                        });

                                        $isHolidayOrSunday =
                                            $attendanceDate->isSunday() || $isHoliday;
                                    }

                                    
                                    $lateClass = ($isLate && !$isHolidayOrSunday && $att->status !== 'holiday' && $att->status !== 'week_off')
                                        ? 'late-border'
                                        : '';
                            @endphp
                            {{-- //*********late end********** --}}
                         
                            {{-- <div class="cal-mini-cell {{ $isToday ? 'today' : '' }}" 
                                style="background:{{ $bg }}; color:{{ $txt }};"
                                data-tooltip="{{ $date->format('d M Y') }}: {{ ucfirst(str_replace('_',' ',$status)) }}">
                                {{ $date->format('d') }}
                            </div> --}}

                            @php 
                            $statusText = ucfirst(str_replace('_', ' ', $status));
                                if ($visit_count > 0) {
                                    $tooltipText = $date->format('d M Y') . ': ' . $statusText . ' | 📍 Visits: ' . $visit_count;
                                } else {
                                    $tooltipText = $date->format('d M Y') . ': ' . $statusText ;
                                }
                            @endphp

                            {{-- 🗓️ Mini Calendar Cell with Click Handler --}}
                            <div class="cal-mini-cell {{ $isToday ? 'today' : '' }} {{ $lateClass }} attendance-trigger" 
                                style="background:{{ $bg }}; color:{{ $txt }}; cursor: pointer;"
                                data-employee-id="{{ $emp->id }}"
                                data-date="{{ $date->toDateString() }}"
                                data-date-display="{{ $date->format('d M Y') }}"
                                data-status="{{ $status }}"
                                data-attendance-id="{{ $att?->id ?? '' }}" {{-- ✅ Null-safe here too --}}
                                data-attendance-route="{{ $att?->id ? route($routePrefix . '.attendance.update-status', $att->id) : route($routePrefix . '.attendance.add-status') }}"
                                {{-- data-tooltip="{{ $date->format('d M Y') }}: {{ ucfirst(str_replace('_',' ',$status)) }} " --}}
                                data-tooltip="{{ $tooltipText }}">
                                
                                {{ $date->format('d') }}
                                {{-- ✅ Chhota sa Visit Indicator (Agar visit count > 0 hai toh niche ek dot/text dikhayega) --}}
                                @if($visit_count > 0)
                                    <span style="position: absolute; bottom: 1px; right: 2px; font-size: 10px; background: #0a0a0a; color: #fff; padding: 1px 3px; border-radius: 4px;">
                                        {{ $visit_count }}
                                    </span>
                                @endif
                            </div>
                           
                        @endforeach
                    </div>
                    
                </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div style="margin-top:15px;">{{ $employees->appends(request()->query())->links() }}</div>

      @endif



       {{-- 🎯 Attendance Update Modal start --}}

       {{-- 🎯 Attendance Update Modal --}}
           @if ( auth()->user()->isSuperAdmin() || \App\Helpers\PermissionHelper::checkPermission('attendance', 'edit'))
        <div id="attendanceModal" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);z-index:1000;align-items:center;justify-content:center;">
            <div style="background:#fff;border-radius:10px;padding:20px;width:90%;max-width:400px;box-shadow:0 4px 20px rgba(0,0,0,0.15);position:relative;">
                <button id="modalClose" style="position:absolute;top:10px;right:15px;background:none;border:none;font-size:20px;cursor:pointer;color:#666;">&times;</button>
                <h4 style="margin:0 0 8px 0;font-size:16px;font-weight:600;color:#1e293b;">Update Attendance
                <spam id="modalDateDisplay" style="margin:0 0 15px 0;font-size:14px;font-weight:500;color:#007bff;background:#f0f7ff;padding:4px 10px;border-radius:6px;display:inline-block;">
                    📅 --
                </spam>
                </h4>
                
                <form id="attendanceForm">
                    @csrf
                    <input type="hidden" name="_method" value="PUT">
                    <input type="hidden" name="employee_id" id="modalEmployeeId">
                    <input type="hidden" name="date" id="modalDate">
                    
                    <div style="margin-bottom:15px;">
                        <label style="display:block;font-size:13px;color:#475569;margin-bottom:6px;">Select Status:</label>
                        <select name="status" id="modalStatus" style="width:100%;padding:10px;border:1px solid #cbd5e1;border-radius:6px;font-size:14px;">
                            <option value="present">Present</option>
                            <option value="absent">Absent</option>
                            <option value="leave">On Leave</option>
                            <option value="half_day">Half Day</option>
                            <option value="week_off">Week Off</option>
                            <option value="holiday">Holiday</option>
                            <option value="compensate">Compensate</option>
                        </select>
                    </div>
                    
                    <div id="modalMessage" style="margin-bottom:12px;font-size:13px;display:none;padding:8px 12px;border-radius:4px;"></div>
                    
                    <div style="display:flex;gap:10px;justify-content:flex-end;">
                        <button type="button" id="modalCancel" style="padding:8px 16px;background:#f1f5f9;border:none;border-radius:6px;font-size:13px;cursor:pointer;color:#475569;">Cancel</button>
                        <button type="submit" id="modalSubmit" style="padding:8px 20px;background:#007bff;border:none;border-radius:6px;font-size:13px;cursor:pointer;color:#fff;font-weight:500;">
                            <span id="submitText">Update</span>
                            <span id="submitLoader" style="display:none;">Updating...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
        @endif

        {{-- 🎯 Attendance Update Modal end --}}

        {{-- *********calander  code end ************** --}}

        
        <script>
            document.addEventListener('click', function(e) {
                const cell = e.target.closest('.cal-mini-cell[data-tooltip]');
                
                if (cell) {
                    e.stopPropagation();
                    document.querySelectorAll('.cal-mini-cell.active-tooltip').forEach(c => c.classList.remove('active-tooltip'));
                    cell.classList.toggle('active-tooltip');
                } else {
                    document.querySelectorAll('.cal-mini-cell.active-tooltip').forEach(c => c.classList.remove('active-tooltip'));
                }
            });


            document.querySelectorAll('.cal-mini-cell[data-tooltip]').forEach(cell => {
                cell.addEventListener('touchend', function(e) {
                    e.preventDefault(); // Double-tap zoom prevent
                    this.click();
                });
            });
        </script>

        {{-- *******script status update modal start********* --}}
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const modal = document.getElementById('attendanceModal');
                const form = document.getElementById('attendanceForm');
                const closeBtn = document.getElementById('modalClose');
                const cancelBtn = document.getElementById('modalCancel');
                const messageDiv = document.getElementById('modalMessage');
                const submitBtn = document.getElementById('modalSubmit');
                const submitText = document.getElementById('submitText');
                const submitLoader = document.getElementById('submitLoader');
                
                const statusColors = {
                    'present': ['#7edf81', '#1b5e20'],
                    'absent': ['#ffcdd2', '#b71c1c'],
                    'leave': ['#fff9c4', '#f57f17'],
                    'half_day': ['#b6f5af', '#0d47a1'],
                    'holiday': ['#b39aa3', '#880e4f'],
                    'week_off': ['#d7ccc8', '#3e2723'],
                    'compensate': ['#e1bee7', '#4a148c'],
                    'future': ['#f5f5f5', '#9e9e9e']
                };

                // 🎯 Open Modal
                // 🎯 Open Modal on Date Click
                document.querySelectorAll('.attendance-trigger').forEach(cell => {
                    cell.addEventListener('click', function(e) {
                        e.stopPropagation();
                        
                        document.getElementById('modalEmployeeId').value = this.dataset.employeeId;
                        document.getElementById('modalDate').value = this.dataset.date;
                        document.getElementById('modalStatus').value = this.dataset.status;
                        document.getElementById('modalDateDisplay').textContent = '📅 ' + this.dataset.dateDisplay;
                        
                        // ✅ Route set karein
                        form.dataset.action = this.dataset.attendanceRoute;
                        
                        // 🔄 HTTP Method dynamic karein (PUT for update, POST for add)
                        const methodInput = document.querySelector('input[name="_method"]');
                        if(methodInput) {
                            methodInput.value = this.dataset.attendanceId ? 'PUT' : 'POST';
                        }
                        
                        modal.style.display = 'flex';
                        messageDiv.style.display = 'none';
                    });
                });

                // ❌ Close Modal
                function closeModal() {
                    modal.style.display = 'none';
                    messageDiv.style.display = 'none';
                    submitText.style.display = 'inline';
                    submitLoader.style.display = 'none';
                    submitBtn.disabled = false;
                }
                closeBtn.onclick = closeModal;
                cancelBtn.onclick = closeModal;
                modal.onclick = (e) => { if(e.target === modal) closeModal(); };

                // 🚀 AJAX Submit
                form.onsubmit = function(e) {
                    e.preventDefault();
                    submitText.style.display = 'none';
                    submitLoader.style.display = 'inline';
                    submitBtn.disabled = true;
                    messageDiv.style.display = 'none';
                    
                    const formData = new FormData(form);
                    const url = form.dataset.action;
                    
                    fetch(url, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    })
                    .then(async res => {
                        const contentType = res.headers.get('content-type');
                        if (contentType && contentType.includes('application/json')) {
                            return res.json();
                        } else {
                            // Fallback: agar HTML aaya toh bhi success maan lein (redirect case)
                            return { success: true, message: 'Status updated!' };
                        }
                    })
                    .then(data => {
                        if(data.success) {
                            messageDiv.textContent = data.message || 'Updated!';
                            messageDiv.style.background = '#dcfce7';
                            messageDiv.style.color = '#166534';
                            messageDiv.style.display = 'block';
                            
                            // 🎨 Cell update karein
                            const empId = document.getElementById('modalEmployeeId').value;
                            const date = document.getElementById('modalDate').value;
                            const newStatus = document.getElementById('modalStatus').value;
                            const cell = document.querySelector(`.attendance-trigger[data-employee-id="${empId}"][data-date="${date}"]`);
                            
                            if(cell) {
                                const colors = statusColors[newStatus] || ['#f5f5f5', '#333'];
                                cell.style.background = colors[0];
                                cell.style.color = colors[1];
                                cell.dataset.status = newStatus;
                                cell.setAttribute('data-tooltip', `${date}: ${newStatus.replace('_', ' ').toUpperCase()}`);
                            }
                            
                            setTimeout(closeModal, 1200);
                        } else {
                            showMessage(data.message || 'Error occurred', 'error');
                            resetSubmit();
                        }
                    })
                    .catch(err => {
                        console.error('Fetch error:', err);
                        // Network error par bhi optimistic update (optional)
                        showMessage('Updated locally. Please verify.', 'success');
                        setTimeout(closeModal, 1000);
                    });
                };
                
                function showMessage(text, type) {
                    messageDiv.textContent = text;
                    messageDiv.style.background = type === 'error' ? '#fee2e2' : '#dcfce7';
                    messageDiv.style.color = type === 'error' ? '#b91c1c' : '#166534';
                    messageDiv.style.display = 'block';
                }
                
                function resetSubmit() {
                    submitText.style.display = 'inline';
                    submitLoader.style.display = 'none';
                    submitBtn.disabled = false;
                }
            });
        </script>
        {{-- *******script code modal end********* --}}