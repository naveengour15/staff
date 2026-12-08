@extends('layouts.admin')

@section('title', 'Attrition Report')
@section('page-title', 'Attrition Report')
@section('page-sub', 'Employee turnover analytics')
<link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">
@section('content')
    @php
        $routePrefix = request()->routeIs('staff.*') ? 'staff' : 'admin';
    @endphp
    <style>
        .metric-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 12px;
            padding: 20px;
            color: white;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s;
        }

        .metric-card:hover {
            transform: translateY(-2px);
        }

        .metric-card.success {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        }

        .metric-card.info {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }

        .metric-card.danger {
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        }

        .metric-card.warning {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }

        .metric-label {
            font-size: 0.85rem;
            opacity: 0.9;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .metric-value {
            font-size: 2rem;
            font-weight: 700;
            line-height: 1;
        }

        .filter-box {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            border: 1px solid #e9ecef;
        }

        .form-control,
        .form-select {
            border-radius: 8px;
            border: 1px solid #dee2e6;
            padding: 10px 15px;
            font-size: 0.9rem;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .btn-filter {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 8px;
            padding: 10px 30px;
            color: white;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-filter:hover {
            transform: translateY(-1px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
            color: white;
        }

        .btn-reset {
            border-radius: 8px;
            padding: 10px 30px;
            font-weight: 600;
        }

        .table-custom {
            border-radius: 10px;
            overflow: hidden;
        }

        .table-custom thead {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
    </style>

    <div class="container-fluid py-4">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center row g-3 mb-4">
            <div>
                <h3 class="fw-bold mb-1">📊 Attrition Report</h3>
                <p class="text-muted mb-0">Employee turnover analytics & insights</p>
            </div>
            <a href="{{ route($routePrefix . '.reports.index') }}" class="btn btn-outline-secondary btn-sm">
                ← Back to Reports
            </a>
        </div>

        <!-- 🔍 Advanced Filter Section -->
        <div class="filter-box mb-4">
            <h6 class="fw-bold mb-3 text-primary">
                <i class="bi bi-funnel me-2"></i>Filters
            </h6>
            <form id="filterForm" class="employee-filter-box">
                <div class="row g-3 mb-3">
                    <!-- Row 1 -->
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-muted">Department</label>
                        <select name="department_id" id="department_id" class="form-select">
                            <option value="">All Departments</option>
                            @foreach ($data['departments'] as $id => $name)
                                <option value="{{ $id }}" {{ $data['department_id'] == $id ? 'selected' : '' }}>
                                    {{ $name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-muted">Year</label>
                        <select name="year" id="year" class="form-select">
                            @foreach ($data['years'] as $y)
                                <option value="{{ $y }}" {{ $data['year'] == $y ? 'selected' : '' }}>
                                    {{ $y }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-muted">Month</label>
                        <select name="month" id="month" class="form-select">
                            <option value="">All Months</option>
                            @for ($m = 1; $m <= 12; $m++)
                                <option value="{{ str_pad($m, 2, '0', STR_PAD_LEFT) }}"
                                    {{ $data['month'] == str_pad($m, 2, '0', STR_PAD_LEFT) ? 'selected' : '' }}>
                                    {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                                </option>
                            @endfor
                        </select>
                    </div>

                    <!-- Row 2 -->
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-muted">From Date</label>
                        <input type="date" name="from_date" id="from_date" class="form-control"
                            value="{{ $data['from_date'] }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-muted">To Date</label>
                        <input type="date" name="to_date" id="to_date" class="form-control"
                            value="{{ $data['to_date'] }}">
                    </div>

                    <div class="col-md-4 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-filter flex-fill">
                            <i class="bi bi-search me-1"></i> Apply Filter
                        </button>
                        <button type="button" id="resetBtn" class="btn btn-reset btn-outline-secondary">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </button>
                    </div>
                </div>

            </form>
        </div>

        <!-- 📊 Metrics - 3 Per Row -->
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="metric-card">
                    <div class="metric-label">Opening HC</div>
                    <div class="metric-value" id="opening_hc">{{ $data['opening_hc'] }}</div>
                    <small class="opacity-75">Start of period</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="metric-card success">
                    <div class="metric-label">Closing HC</div>
                    <div class="metric-value" id="closing_hc">{{ $data['closing_hc'] }}</div>
                    <small class="opacity-75">End of period</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="metric-card info">
                    <div class="metric-label">Average HC</div>
                    <div class="metric-value" id="average_hc">{{ $data['average_hc'] }}</div>
                    <small class="opacity-75">Monthly average</small>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="metric-card danger">
                    <div class="metric-label">Total Exited</div>
                    <div class="metric-value" id="exited">{{ $data['exited'] }}</div>
                    <small class="opacity-75">Employees left</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="metric-card warning">
                    <div class="metric-label">Attrition Rate</div>
                    <div class="metric-value" id="attrition_rate">{{ $data['attrition_rate'] }}%</div>
                    <small class="opacity-75">Turnover percentage</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="metric-card" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
                    <div class="metric-label">Period</div>
                    <div class="metric-value" style="font-size: 1.5rem;">{{ $data['year'] }}</div>
                    <small
                        class="opacity-75">{{ $data['month'] ? date('F', mktime(0, 0, 0, $data['month'], 1)) : 'Full Year' }}</small>
                </div>
            </div>
        </div>

        <!-- 📅 Monthly Breakdown Table -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold text-primary">
                    <i class="bi bi-calendar3 me-2"></i>Monthly Breakdown - {{ $data['year'] }}
                </h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 table-custom">
                        <thead>
                            <tr>
                                <th class="ps-4">Month</th>
                                <th class="text-center">Exits</th>
                                <th class="text-center">Trend</th>
                                <th class="text-end pe-4">Rate</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $maxExits = max(array_column($data['monthly_breakdown'], 'exits')) ?: 1; @endphp
                            @foreach ($data['monthly_breakdown'] as $item)
                                <tr class="{{ $item['month'] == (int) $data['month'] ? 'table-primary' : '' }}">
                                    <td class="ps-4">
                                        <div class="fw-semibold">{{ $item['month_name'] }}</div>
                                    </td>
                                    <td class="text-center">
                                        @if ($item['exits'] > 0)
                                            <span class="badge bg-danger rounded-pill px-3">{{ $item['exits'] }}</span>
                                        @else
                                            <span class="badge bg-success rounded-pill px-3">✓</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if ($item['exits'] > 0)
                                            <div class="progress" style="height: 6px; width: 100px; margin: 0 auto;">
                                                <div class="progress-bar bg-danger"
                                                    style="width: {{ ($item['exits'] / $maxExits) * 100 }}%"></div>
                                            </div>
                                        @else
                                            <span class="text-muted small">No exits</span>
                                        @endif
                                    </td>
                                    <td class="text-end pe-4">
                                        @if ($item['exits'] > 0)
                                            <span class="text-danger fw-bold">
                                                {{ round(($item['exits'] / $data['average_hc']) * 100, 1) }}%
                                            </span>
                                        @else
                                            <span class="text-success">0%</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-light">
                            <tr class="fw-bold">
                                <td class="ps-4">Total ({{ $data['year'] }})</td>
                                <td class="text-center">{{ $data['exited'] }}</td>
                                <td></td>
                                <td class="text-end pe-4">{{ $data['attrition_rate'] }}%</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('filterForm');
            const resetBtn = document.getElementById('resetBtn');
            const monthSelect = document.getElementById('month');
            const fromDate = document.getElementById('from_date');
            const toDate = document.getElementById('to_date');

            const metrics = {
                opening_hc: document.getElementById('opening_hc'),
                closing_hc: document.getElementById('closing_hc'),
                average_hc: document.getElementById('average_hc'),
                exited: document.getElementById('exited'),
                attrition_rate: document.getElementById('attrition_rate')
            };

            Object.values(metrics).forEach(el => el.dataset.original = el.textContent);

            monthSelect.addEventListener('change', function() {
                if (this.value) {
                    fromDate.value = '';
                    toDate.value = '';
                }
            });

            [fromDate, toDate].forEach(input => {
                input.addEventListener('change', function() {
                    if (fromDate.value && toDate.value) monthSelect.value = '';
                });
            });

            resetBtn.addEventListener('click', function() {
                form.reset();
                document.getElementById('year').value = new Date().getFullYear();
                form.submit();
            });

            form.addEventListener('submit', function(e) {
                e.preventDefault();

                const btn = form.querySelector('button[type="submit"]');
                const originalText = btn.innerHTML;
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Loading...';

                Object.values(metrics).forEach(el => {
                    el.style.opacity = '0.5';
                    el.textContent = '⋯';
                });

                const formData = new FormData(form);
                const params = new URLSearchParams(formData).toString();

                fetch(`{{ route('admin.reports.attrition') }}?${params}`, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    })
                    .then(res => res.json())
                    .then(data => {
                        metrics.opening_hc.textContent = data.opening_hc;
                        metrics.closing_hc.textContent = data.closing_hc;
                        metrics.average_hc.textContent = data.average_hc;
                        metrics.exited.textContent = data.exited;
                        metrics.attrition_rate.textContent = data.attrition_rate + '%';

                        Object.values(metrics).forEach(el => {
                            el.style.opacity = '1';
                            el.closest('.metric-card').style.transform = 'scale(1.05)';
                            setTimeout(() => el.closest('.metric-card').style.transform = '',
                                300);
                        });

                        setTimeout(() => window.location.href =
                            `{{ route('admin.reports.attrition') }}?${params}`, 300);
                    })
                    .catch(err => {
                        console.error('Error:', err);
                        alert('Failed to load data');
                        Object.values(metrics).forEach(el => {
                            el.textContent = el.dataset.original;
                            el.style.opacity = '1';
                        });
                    })
                    .finally(() => {
                        btn.disabled = false;
                        btn.innerHTML = originalText;
                    });
            });
        });
    </script>
@endpush
