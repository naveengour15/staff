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
                            @endphp

                            {{-- // *********late statrt********** --}}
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
                                title="{{ $date->format('d M Y') }}: {{ ucfirst(str_replace('_',' ',$status)) }}">
                                {{ $date->format('d') }}
                            </div> --}}
                            <div class="cal-mini-cell {{ $isToday ? 'today' : '' }}{{ $lateClass }}" 
                                style="background:{{ $bg }}; color:{{ $txt }};"
                                data-tooltip="{{ $date->format('d M Y') }}: {{ ucfirst(str_replace('_',' ',$status)) }}">
                                {{ $date->format('d') }}
                            </div>
                           
                        @endforeach
                    </div>
                    
                </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div style="margin-top:15px;">{{ $employees->appends(request()->query())->links() }}</div>

      @endif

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