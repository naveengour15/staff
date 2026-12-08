@extends('servicecenter.engineer.layouts.app')

@section('title', $ticket->ticket_number . ' — ' . $ticket->customer_name)
@section('page-title', 'Ticket Details')
@section('page-sub', $ticket->ticket_number . ' — ' . $ticket->customer_name)

@section('topbar-action')
    <a href="{{ route('service-center.engineer.tickets') }}" class="btn btn-outline btn-sm">
        <i class="ti ti-arrow-left"></i> Back to List
    </a>
@endsection

@section('content')

<style>
    /* ═══════════════════════════════════════════════
       HEADER & LAYOUT
    ═══════════════════════════════════════════════ */
    .ticket-header-card {
        background: linear-gradient(135deg, #1f2937 0%, #374151 100%);
        color: white;
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 20px;
    }
    
    .detail-split {
        display: flex;
        background: #fff;
        border-radius: 8px;
        border: 1px solid #e5e7eb;
        overflow: hidden;
        min-height: 600px;
    }
    
    .detail-sidetabs {
        width: 240px;
        background: #fafafa;
        border-right: 1px solid #e5e7eb;
        padding: 20px 0;
        flex-shrink: 0;
    }
    
    .dtab {
        padding: 12px 20px;
        cursor: pointer;
        border-left: 3px solid transparent;
        transition: all 0.2s;
        font-size: 14px;
        color: #6b7280;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .dtab:hover { background: #f3f4f6; color: #111; }
    .dtab.active {
        background: #fff;
        border-left-color: #fbbf24;
        color: #111;
        font-weight: 600;
    }
    
    .detail-content {
        flex: 1;
        padding: 25px;
        overflow-y: auto;
        background: #fff;
    }
    
    /* Timeline Styles */
    .timeline-item {
        position: relative;
        padding-left: 40px;
        margin-bottom: 25px;
    }
    .timeline-dot {
        position: absolute;
        left: 0;
        top: 4px;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: #fbbf24;
        border: 2px solid #fff;
        box-shadow: 0 0 0 2px #fbbf24;
    }
    .timeline-content {
        background: #f9fafb;
        padding: 12px 15px;
        border-radius: 6px;
    }
    .timeline-title { font-weight: 600; color: #111; font-size: 14px; margin-bottom: 3px; }
    .timeline-meta { font-size: 12px; color: #6b7280; margin-bottom: 5px; }
    .timeline-desc { font-size: 13px; color: #374151; }
    
    /* Form Styles */
    .field { margin-bottom: 15px; }
    .lbl {
        display: block;
        font-size: 11px;
        text-transform: uppercase;
        color: #6b7280;
        font-weight: 600;
        margin-bottom: 5px;
        letter-spacing: 0.5px;
    }
    .field input, .field select, .field textarea {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        font-size: 14px;
        background: #f9fafb;
        box-sizing: border-box;
    }
    .field input:focus, .field select:focus, .field textarea:focus {
        outline: none;
        border-color: #fbbf24;
        background: #fff;
    }
    
    .photo-upload {
        border: 2px dashed #d1d5db;
        border-radius: 6px;
        padding: 20px;
        text-align: center;
        cursor: pointer;
        background: #f9fafb;
        transition: all 0.2s;
        color: #6b7280;
    }
    .photo-upload:hover { border-color: #fbbf24; background: #fef3c7; }
    
    .btn {
        padding: 10px 20px;
        border-radius: 6px;
        border: none;
        cursor: pointer;
        font-weight: 600;
        font-size: 14px;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        text-decoration: none;
    }
    .btn-yellow { background: #fbbf24; color: #111; }
    .btn-yellow:hover { background: #f59e0b; }
    .btn-outline { background: transparent; border: 1px solid #d1d5db; color: #374151; }
    .btn-sm { padding: 6px 12px; font-size: 13px; }

    /* Mobile Responsive */
    @media (max-width: 768px) {
        .detail-split { flex-direction: column; }
        .detail-sidetabs { 
            width: 100%; 
            border-right: none; 
            border-bottom: 1px solid #e5e7eb; 
            display: flex; 
            overflow-x: auto; 
            padding: 10px 0; 
        }
        .dtab { white-space: nowrap; border-left: none; border-bottom: 3px solid transparent; }
        .dtab.active { border-left: none; border-bottom-color: #fbbf24; }
    }
</style>

@if(session('status'))
    <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
        <i class="fas fa-check-circle me-2"></i>{{ session('status') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Ticket Header Card -->
<div class="ticket-header-card">
    <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 15px;">
        <div>
            <h2 style="margin: 0; font-size: 24px; font-weight: 700;">{{ $ticket->ticket_number }}</h2>
            <div style="margin-top: 5px; opacity: 0.9; font-size: 14px;">
                Serial: <strong>{{ $ticket->serial_no }}</strong>
            </div>
        </div>
        <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
            @php
                $statusColors = [
                    'open' => '#3b82f6',
                    'in_progress' => '#f59e0b',
                    'resolved' => '#10b981',
                    'closed' => '#6b7280',
                ];
                $statusColor = $statusColors[$ticket->status] ?? '#6b7280';
            @endphp
            <span style="background: {{ $statusColor }}; color: white; padding: 6px 12px; border-radius: 6px; font-size: 13px; font-weight: 600; text-transform: uppercase;">
                {{ str_replace('_', ' ', $ticket->status) }}
            </span>
        </div>
    </div>
    <div style="margin-top: 15px; padding-top: 15px; border-top: 1px solid rgba(255,255,255,0.1); font-size: 13px; opacity: 0.9; display: flex; flex-wrap: wrap; gap: 15px;">
        <span><i class="ti ti-building-store"></i> {{ $ticket->serviceCenter->service_center_name ?? 'Unassigned' }}</span>
        <span style="opacity: 0.5;">|</span>
        <span><i class="ti ti-user"></i> {{ $ticket->engineer->full_name ?? 'Unassigned' }}</span>
        <span style="opacity: 0.5;">|</span>
        <span><i class="ti ti-calendar"></i> Created {{ $ticket->created_at->format('d M Y') }}</span>
    </div>
</div>

<!-- Main Content Split Layout -->
<div class="detail-split">
    <!-- Side Tabs -->
    <div class="detail-sidetabs">
        <div class="dtab active" data-dtab="overview" onclick="switchDetailTabAdmin('overview')">
            <i class="ti ti-file-text"></i> Overview
        </div>
        <div class="dtab" data-dtab="parts" onclick="switchDetailTabAdmin('parts')">
            <i class="ti ti-package"></i> Manufacturer Parts
        </div>
        <div class="dtab" data-dtab="timeline" onclick="switchDetailTabAdmin('timeline')">
            <i class="ti ti-clock"></i> Timeline & History
        </div>
        <div class="dtab" data-dtab="actions" onclick="switchDetailTabAdmin('actions')">
            <i class="ti ti-settings"></i> Actions
        </div>
    </div>
    
    <!-- Content Area -->
    <div class="detail-content">
        
        <!-- OVERVIEW TAB -->
        <div id="content-overview" class="tab-content">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 25px;">
                <!-- Customer Info -->
                <div>
                    <h5 style="margin: 0 0 15px; font-size: 15px; font-weight: 600; color: #111; display: flex; align-items: center; gap: 8px;">
                        <i class="ti ti-user" style="color: #fbbf24;"></i> Customer Information
                    </h5>
                    <div style="background: #f9fafb; border-radius: 6px; padding: 20px;">
                        <div style="margin-bottom: 15px;">
                            <div style="font-size: 11px; color: #6b7280; text-transform: uppercase; font-weight: 600; margin-bottom: 4px;">Name</div>
                            <div style="font-size: 15px; color: #111; font-weight: 500;">{{ $ticket->customer_name }}</div>
                        </div>
                        <div style="margin-bottom: 15px;">
                            <div style="font-size: 11px; color: #6b7280; text-transform: uppercase; font-weight: 600; margin-bottom: 4px;">Mobile</div>
                            <div style="font-size: 15px; color: #111; font-weight: 500;">{{ $ticket->mobile_no }}</div>
                        </div>
                        <div>
                            <div style="font-size: 11px; color: #6b7280; text-transform: uppercase; font-weight: 600; margin-bottom: 4px;">Address</div>
                            <div style="font-size: 14px; color: #374151;">{{ $ticket->customer_address ?? 'N/A' }}</div>
                        </div>
                    </div>
                </div>
                
                <!-- Device Info -->
                <div>
                    <h5 style="margin: 0 0 15px; font-size: 15px; font-weight: 600; color: #111; display: flex; align-items: center; gap: 8px;">
                        <i class="ti ti-device-mobile" style="color: #fbbf24;"></i> Device & Issue
                    </h5>
                    <div style="background: #f9fafb; border-radius: 6px; padding: 20px;">
                        <div style="margin-bottom: 15px;">
                            <div style="font-size: 11px; color: #6b7280; text-transform: uppercase; font-weight: 600; margin-bottom: 4px;">Serial Number</div>
                            <div style="font-size: 15px; color: #111; font-family: 'DM Mono', monospace; font-weight: 500;">{{ $ticket->serial_no }}</div>
                        </div>
                        <div>
                            <div style="font-size: 11px; color: #6b7280; text-transform: uppercase; font-weight: 600; margin-bottom: 4px;">Issue Reported</div>
                            <div style="font-size: 14px; color: #374151; white-space: pre-wrap;">{{ $ticket->issue_detail }}</div>
                        </div>
                    </div>
                </div>
                
                <!-- Bill Photo -->
                <div style="grid-column: span 2;">
                    <h5 style="margin: 0 0 15px; font-size: 15px; font-weight: 600; color: #111; display: flex; align-items: center; gap: 8px;">
                        <i class="ti ti-photo" style="color: #fbbf24;"></i> Bill / Purchase Photo
                    </h5>
                    @if($ticket->bill_photo)
                        <div style="background: #f9fafb; border-radius: 6px; padding: 20px; text-align: center;">
                            <a href="{{ asset('storage/' . $ticket->bill_photo) }}" target="_blank">
                                <img src="{{ asset('storage/' . $ticket->bill_photo) }}" style="max-width: 100%; max-height: 400px; border-radius: 6px; border: 1px solid #e5e7eb; cursor: zoom-in;">
                            </a>
                            <div style="margin-top: 10px; font-size: 12px; color: #6b7280;">
                                <i class="ti ti-click"></i> Click to view full size
                            </div>
                        </div>
                    @else
                        <div style="background: #f9fafb; border: 2px dashed #e5e7eb; border-radius: 6px; padding: 40px; text-align: center; color: #6b7280;">
                            <i class="ti ti-photo-off" style="font-size: 40px; margin-bottom: 10px; display: block; opacity: 0.5;"></i>
                            No bill photo uploaded
                        </div>
                    @endif
                </div>
            </div>
        </div>
        
        <!-- PARTS INFO TAB -->
        <div id="content-parts" class="tab-content" style="display: none;">
            <h5 style="margin: 0 0 20px; font-size: 15px; font-weight: 600; color: #111; display: flex; align-items: center; gap: 8px;">
                <i class="ti ti-package" style="color: #fbbf24;"></i> Manufacturer Parts Information
            </h5>
            
            @php
                $serialRecord = \App\Models\servicecenter\ProductSerialNumber::with(['product'])
                    ->where('serial_no', $ticket->serial_no)
                    ->first();
            @endphp
            
            @if($serialRecord)
                <div style="background: #fef3c7; border: 1px solid #fbbf24; border-radius: 6px; padding: 20px; margin-bottom: 25px;">
                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 15px;">
                        <i class="ti ti-alert-triangle" style="color: #d97706; font-size: 20px;"></i>
                        <strong style="color: #92400e; font-size: 15px;">Product Found in System</strong>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; font-size: 14px; color: #92400e;">
                        <div><strong>Product:</strong> {{ $serialRecord->product->product_name ?? 'N/A' }}</div>
                        <div><strong>Model:</strong> {{ $serialRecord->product->model_name ?? 'N/A' }}</div>
                        <div style="grid-column: span 2;"><strong>Serial:</strong> {{ $serialRecord->serial_no }}</div>
                    </div>
                </div>
                
                @php
                    $rawComponents = $serialRecord->product->components ?? '[]';
                    $components = is_string($rawComponents) ? json_decode($rawComponents, true) : $rawComponents;
                    if(!is_array($components)) $components = [];
                @endphp
                
                @if(count($components) > 0)
                    <h6 style="margin: 0 0 15px; font-size: 14px; font-weight: 600; color: #374151;">Fitted Components / Parts</h6>
                    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 15px;">
                        @foreach($components as $part)
                            @php
                                $partPhoto = $part['photo'] ?? null;
                                $safePhoto = null;
                                if(!empty($partPhoto)) {
                                    try {
                                        $safePhoto = config('filesystems.disks.s3.bucket')
                                            ? \Illuminate\Support\Facades\Storage::disk('s3')->url($partPhoto)
                                            : \Illuminate\Support\Facades\Storage::url($partPhoto);
                                    } catch(\Exception $e) { $safePhoto = null; }
                                }
                            @endphp
                            <div style="background: #fff; border: 1px solid #e5e7eb; border-radius: 8px; padding: 15px; display: flex; gap: 15px; align-items: start;">
                                <div style="width: 65px; height: 65px; background: #f3f4f6; border-radius: 6px; overflow: hidden; flex-shrink: 0; border: 1px solid #e5e7eb;">
                                    @if($safePhoto)
                                        <img src="{{ $safePhoto }}" style="width: 100%; height: 100%; object-fit: cover;">
                                    @else
                                        <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; color: #9ca3af;">
                                            <i class="ti ti-photo" style="font-size: 28px;"></i>
                                        </div>
                                    @endif
                                </div>
                                <div style="flex: 1;">
                                    <div style="font-weight: 600; color: #111; font-size: 14px; margin-bottom: 4px;">{{ $part['name'] ?? 'Unknown Part' }}</div>
                                    <div style="font-size: 12px; color: #6b7280; margin-bottom: 2px;"><strong>Part No:</strong> {{ $part['part_no'] ?? 'N/A' }}</div>
                                    <div style="font-size: 12px; color: #6b7280;"><strong>Qty:</strong> {{ $part['qty'] ?? '1' }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div style="background: #f9fafb; border: 1px dashed #d1d5db; border-radius: 8px; padding: 40px; text-align: center; color: #6b7280;">
                        <i class="ti ti-package" style="font-size: 48px; margin-bottom: 10px; opacity: 0.3; display: block;"></i>
                        <div>No parts information available for this product.</div>
                    </div>
                @endif
            @else
                <div style="background: #f9fafb; border: 1px dashed #d1d5db; border-radius: 8px; padding: 40px; text-align: center; color: #6b7280;">
                    <i class="ti ti-search" style="font-size: 48px; margin-bottom: 10px; opacity: 0.3; display: block;"></i>
                    <div>No product record found for this serial number.</div>
                </div>
            @endif
        </div>
        
        <!-- TIMELINE TAB -->
        <div id="content-timeline" class="tab-content" style="display: none;">
            <h5 style="margin: 0 0 25px; font-size: 15px; font-weight: 600; color: #111; display: flex; align-items: center; gap: 8px;">
                <i class="ti ti-clock" style="color: #fbbf24;"></i> Timeline & History
            </h5>
            
            <div style="position: relative; padding-left: 25px;">
                <div style="position: absolute; left: 5px; top: 0; bottom: 0; width: 2px; background: #e5e7eb;"></div>
                
                <!-- Created -->
                <div class="timeline-item">
                    <div class="timeline-dot" style="background: #3b82f6; box-shadow: 0 0 0 2px #3b82f6;"></div>
                    <div class="timeline-content">
                        <div class="timeline-title">Ticket Created</div>
                        <div class="timeline-meta">{{ $ticket->created_at->format('d M Y, h:i A') }} · by {{ $ticket->createdBy->name ?? 'Admin' }}</div>
                        <div class="timeline-desc">New ticket created and awaiting service center assignment.</div>
                    </div>
                </div>
                
                <!-- Assigned to Service Center -->
                @if($ticket->service_center_assign_date)
                <div class="timeline-item">
                    <div class="timeline-dot" style="background: #f59e0b; box-shadow: 0 0 0 2px #f59e0b;"></div>
                    <div class="timeline-content">
                        <div class="timeline-title">Assigned to Service Center</div>
                        <div class="timeline-meta">{{ $ticket->service_center_assign_date->format('d M Y, h:i A') }}</div>
                        <div class="timeline-desc">Assigned to <strong>{{ $ticket->serviceCenter->service_center_name ?? 'N/A' }}</strong></div>
                    </div>
                </div>
                @endif
                
                <!-- Assigned to Engineer -->
                @if($ticket->engineer_assign_date)
                <div class="timeline-item">
                    <div class="timeline-dot" style="background: #10b981; box-shadow: 0 0 0 2px #10b981;"></div>
                    <div class="timeline-content">
                        <div class="timeline-title">Assigned to Engineer</div>
                        <div class="timeline-meta">{{ $ticket->engineer_assign_date->format('d M Y, h:i A') }}</div>
                        <div class="timeline-desc">Assigned to <strong>{{ $ticket->engineer->full_name ?? 'N/A' }}</strong></div>
                    </div>
                </div>
                @endif
                
                <!-- In Progress -->
                @if($ticket->status == 'in_progress')
                <div class="timeline-item">
                    <div class="timeline-dot" style="background: #8b5cf6; box-shadow: 0 0 0 2px #8b5cf6;"></div>
                    <div class="timeline-content">
                        <div class="timeline-title">Work In Progress</div>
                        <div class="timeline-meta">{{ $ticket->updated_at->format('d M Y, h:i A') }}</div>
                        <div class="timeline-desc">Engineer has started working on this ticket.</div>
                    </div>
                </div>
                @endif
                
                <!-- Engineer Notes / Feedback -->
                @if($ticket->admin_note)
                <div class="timeline-item">
                    <div class="timeline-dot" style="background: #ec4899; box-shadow: 0 0 0 2px #ec4899;"></div>
                    <div class="timeline-content" style="background: #fdf2f8; border: 1px solid #fbcfe8;">
                        <div class="timeline-title" style="color: #be185d;">Engineer Feedback / Note</div>
                        <div class="timeline-meta">{{ $ticket->updated_at->format('d M Y, h:i A') }}</div>
                        <div class="timeline-desc" style="white-space: pre-wrap;">{{ $ticket->admin_note }}</div>
                    </div>
                </div>
                @endif
                
                <!-- Closed -->
                @if($ticket->status == 'closed')
                <div class="timeline-item">
                    <div class="timeline-dot" style="background: #6b7280; box-shadow: 0 0 0 2px #6b7280;"></div>
                    <div class="timeline-content">
                        <div class="timeline-title">Ticket Closed</div>
                        <div class="timeline-meta">{{ $ticket->updated_at->format('d M Y, h:i A') }}</div>
                        @if($ticket->close_note)
                        <div class="timeline-desc"><strong>Closing Note:</strong> {{ $ticket->close_note }}</div>
                        @endif
                    </div>
                </div>
                @endif
            </div>

             @if($ticket->feedbackLogs->count())

                <div class="section-title">💬 Engineer Feedback Log</div>

                <div class="kv-list">
                    @foreach($ticket->feedbackLogs as $log)
                        <div class="kv-row">
                            <div class="kv-key">
                                {{ \Carbon\Carbon::parse($log->date)->format('d M Y') }}
                                <br>
                                <span style="text-transform:none;font-weight:400;">
                                    {{ $log->name }}
                                    ({{ ucfirst($log->by) }})
                                </span>
                            </div>

                            <div class="kv-val">
                                {{ $log->feedback }}
                            </div>
                        </div>
                    @endforeach
                </div>

            @else

                <div class="tbl-empty" style="padding:14px;">
                    No feedback notes added yet
                </div>

            @endif
        </div>
        
        <!-- ACTIONS TAB -->
                <!-- ACTIONS TAB -->
        <div id="content-actions" class="tab-content" style="display: none;">
            <h5 style="margin: 0 0 25px; font-size: 15px; font-weight: 600; color: #111; display: flex; align-items: center; gap: 8px;">
                <i class="ti ti-settings" style="color: #fbbf24;"></i> Ticket Actions
            </h5>
            
            <div style="display: grid; gap: 25px; max-width: 800px;">
                
                {{-- 1. OPEN / IN PROGRESS / ENGINEER ASSIGNED --}}
                @if(in_array($ticket->status, ['open', 'in_progress', 'engineer_assigned']))
                    
                    <!-- Add Feedback -->
                    <div style="background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 8px; padding: 25px;">
                        <h6 style="margin: 0 0 20px; font-size: 14px; font-weight: 600; color: #374151; display: flex; align-items: center; gap: 8px;">
                            <i class="ti ti-message"></i> Add Feedback / Progress Note
                        </h6>
                        <form action="{{ route('service-center.engineer.tickets.update-sc-note', $ticket->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="field" style="margin-bottom: 15px;">
                                <label class="lbl">Feedback / Progress Note</label>
                                <textarea name="admin_note" rows="3" placeholder="e.g. Diagnosed issue, visited site, etc." required></textarea>
                            </div>
                            <button type="submit" class="btn btn-outline btn-sm">
                                <i class="ti ti-plus"></i> Add Feedback
                            </button>
                        </form>
                    </div>

                    <!-- Request Part Replacement -->
                  

                    <div style="background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 8px; padding: 25px;">
                        <h6 style="margin: 0 0 20px; font-size: 14px; font-weight: 600; color: #374151; display: flex; align-items: center; gap: 8px;">
                            <i class="ti ti-wrench"></i> Request Part Replacement
                        </h6>
                        <form action="{{ route('service-center.engineer.tickets.update-sc-note', $ticket->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            
                            @php
                                // Fetch components for dropdown
                                $serialRecordForParts = \App\Models\servicecenter\ProductSerialNumber::with(['product'])
                                    ->where('serial_no', $ticket->serial_no)
                                    ->first();
                                $rawComponents = $serialRecordForParts->product->components ?? '[]';
                                $components = is_string($rawComponents) ? json_decode($rawComponents, true) : $rawComponents;
                                if(!is_array($components)) $components = [];
                            @endphp
                            
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
                                <div class="field">
                                    <label class="lbl">Part Name <span style="color: #6b7280; font-weight: 400;">(Select or Type)</span></label>
                                    @if(count($components) > 0)
                                        <select name="part_name" id="part-name-select" onchange="handlePartSelection(this)" style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px; background: #fff;">
                                            <option value="">-- Select from list or type manually --</option>
                                            @foreach($components as $part)
                                                <option value="{{ $part['name'] }}" data-part-no="{{ $part['part_no'] ?? '' }}" data-qty="{{ $part['qty'] ?? '1' }}">
                                                    {{ $part['name'] }} (Part No: {{ $part['part_no'] ?? 'N/A' }})
                                                </option>
                                            @endforeach
                                            <option value="__custom__">-- Type manually --</option>
                                        </select>
                                        <input type="text" name="part_name_custom" id="part-name-custom" placeholder="Enter part name manually" style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px; margin-top: 8px; display: none;">
                                    @else
                                        <input type="text" name="part_name" placeholder="e.g. Compressor, Drain Pump">
                                        <div style="margin-top: 6px; font-size: 11px; color: #6b7280;">
                                            <i class="ti ti-info-circle"></i> No components found for this product. Please enter manually.
                                        </div>
                                    @endif
                                </div>
                                <div class="field">
                                    <label class="lbl">Warranty Applicable?</label>
                                    <select name="warranty_applicable">
                                        <option value="yes">Yes</option>
                                        <option value="no">No</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="field" style="margin-bottom: 15px;">
                                <label class="lbl">Details</label>
                                <textarea name="details" rows="2" placeholder="Reason for replacement"></textarea>
                            </div>
                            
                            <div class="field" style="margin-bottom: 15px;">
                                <label class="lbl">Part Photo (Optional)</label>
                                <div class="photo-upload" onclick="document.getElementById('part-photo-input').click()">
                                    <i class="ti ti-camera" style="font-size: 24px; display: block; margin-bottom: 5px;"></i>
                                    Click to upload part photo
                                </div>
                                <input type="file" id="part-photo-input" name="part_photo" accept="image/*" style="display: none;" onchange="handlePartPhotoPreview(this)">
                                <div id="part-photo-preview" style="margin-top: 10px;"></div>
                            </div>
                            
                            <button type="submit" class="btn btn-sm" style="background: #ede9fe; color: #6b21a8; border: 1px solid #c4b5fd;">
                                <i class="ti ti-wrench"></i> Request Part Replacement
                            </button>
                        </form>
                    </div>



                    <!-- Close Ticket (No Part Needed) -->
                    <div style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 8px; padding: 25px;">
                        <h6 style="margin: 0 0 20px; font-size: 14px; font-weight: 600; color: #166534; display: flex; align-items: center; gap: 8px;">
                            <i class="ti ti-circle-check"></i> Mark Resolved & Close (No Part Needed)
                        </h6>
                        <form action="{{ route('service-center.engineer.tickets.close', $ticket->id) }}" method="POST">
                            @csrf
                            <div class="field" style="margin-bottom: 15px;">
                                <label class="lbl">Resolution Note</label>
                                <textarea name="closing_note" rows="2" placeholder="Resolution note for closing..." style="background: #fff;"></textarea>
                            </div>
                            <button type="submit" class="btn" style="background: #dcfce7; color: #166534; border: 1px solid #86efac;">
                                <i class="ti ti-check"></i> Mark Resolved & Close
                            </button>
                        </form>
                    </div>

                {{-- 2. PART PENDING --}}
                @elseif($ticket->status === 'part_pending')
                    <div style="background: #eff6ff; border: 1px solid #bfdbfe; color: #1e40af; padding: 15px; border-radius: 8px; display: flex; align-items: center; gap: 10px;">
                        <i class="ti ti-hourglass" style="font-size: 20px;"></i>
                        <span>Part replacement request sent — waiting for company/admin approval.</span>
                    </div>

                {{-- 3. PART APPROVED --}}
                @elseif($ticket->status === 'part_approved')
                    <div style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 8px; padding: 25px;">
                        <div style="color: #166534; font-weight: 600; margin-bottom: 15px; display: flex; align-items: center; gap: 8px;">
                            <i class="ti ti-circle-check"></i> Part approved by admin. Fit the part and confirm below.
                        </div>
                        <form action="{{ route('service-center.engineer.tickets.mark-replaced', $ticket->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="field" style="margin-bottom: 15px;">
                                <label class="lbl">Replacement Notes</label>
                                <textarea name="replacement_note" rows="3" placeholder="e.g. Old part removed, new part fitted & tested" required></textarea>
                            </div>
                            <button type="submit" class="btn" style="background: #dcfce7; color: #166534; border: 1px solid #86efac;">
                                <i class="ti ti-check"></i> Confirm Part Replaced
                            </button>
                        </form>
                    </div>

                {{-- 4. PART REJECTED --}}
                @elseif($ticket->status === 'part_rejected')
                    <div style="background: #fef2f2; border: 1px solid #fecaca; border-radius: 8px; padding: 25px;">
                        <div style="color: #dc2626; font-weight: 600; margin-bottom: 15px; display: flex; align-items: center; gap: 8px;">
                            <i class="ti ti-circle-x"></i> Part replacement was rejected.
                        </div>
                        @if($ticket->admin_note)
                            <div style="background: #fff; padding: 10px; border-radius: 6px; font-size: 13px; color: #374151; margin-bottom: 15px; border-left: 3px solid #dc2626;">
                                <strong>Admin Note:</strong> {{ $ticket->admin_note }}
                            </div>
                        @endif
                        <form action="{{ route('service-center.engineer.tickets.close', $ticket->id) }}" method="POST">
                            @csrf
                            <div class="field" style="margin-bottom: 15px;">
                                <label class="lbl">Closing Note</label>
                                <textarea name="closing_note" rows="2" placeholder="Closing note" style="background: #fff;"></textarea>
                            </div>
                            <button type="submit" class="btn" style="background: #dcfce7; color: #166534; border: 1px solid #86efac;">
                                <i class="ti ti-check"></i> Close Ticket
                            </button>
                        </form>
                    </div>

                {{-- 5. PART REPLACED --}}
                @elseif($ticket->status === 'part_replaced')
                    <div style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 8px; padding: 25px;">
                        <div style="color: #166534; font-weight: 600; margin-bottom: 15px; display: flex; align-items: center; gap: 8px;">
                            <i class="ti ti-circle-check"></i> Part replaced. You can close the ticket from customer side now.
                        </div>
                        <form action="{{ route('service-center.engineer.tickets.close', $ticket->id) }}" method="POST">
                            @csrf
                            <div class="field" style="margin-bottom: 15px;">
                                <label class="lbl">Customer Confirmation Note</label>
                                <textarea name="closing_note" rows="2" placeholder="Customer confirmation note" style="background: #fff;"></textarea>
                            </div>
                            <button type="submit" class="btn" style="background: #dcfce7; color: #166534; border: 1px solid #86efac;">
                                <i class="ti ti-check"></i> Close Ticket (Customer Side)
                            </button>
                        </form>
                    </div>

                    <div style="background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 8px; padding: 25px;">
                        <h6 style="margin: 0 0 20px; font-size: 14px; font-weight: 600; color: #374151; display: flex; align-items: center; gap: 8px;">
                            <i class="ti ti-truck-return"></i> Add Old-Part Return Tracking
                        </h6>
                        <form action="{{ route('service-center.engineer.tickets.add-tracking', $ticket->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
                                <div class="field">
                                    <label class="lbl">Tracking Stage</label>
                                    <select name="track_stage">
                                        <option>Collected by Engineer</option>
                                        <option>Reached Service Center</option>
                                    </select>
                                </div>
                                <div class="field">
                                    <label class="lbl">Note (Optional)</label>
                                    <input type="text" name="track_note" placeholder="e.g. Handed over to store manager">
                                </div>
                            </div>
                            <button type="submit" class="btn btn-outline btn-sm">
                                <i class="ti ti-plus"></i> Add Tracking Entry
                            </button>
                        </form>
                    </div>

                {{-- 6. CLOSED --}}
                @elseif($ticket->status === 'closed')
                    <div style="background: #f0fdf4; border: 1px solid #bbf7d0; color: #166534; padding: 15px; border-radius: 8px; display: flex; align-items: center; gap: 10px;">
                        <i class="ti ti-circle-check" style="font-size: 20px;"></i>
                        <span>This ticket is closed.</span>
                    </div>

                {{-- DEFAULT FALLBACK --}}
                @else
                    <div style="background: #f9fafb; border: 1px dashed #d1d5db; border-radius: 8px; padding: 30px; text-align: center; color: #6b7280;">
                        <i class="ti ti-info-circle" style="font-size: 32px; margin-bottom: 10px; display: block; opacity: 0.5;"></i>
                        View only — no actions available for your role at this stage.
                    </div>
                @endif
                
            </div>
        </div>
        
    </div>
</div>
@endsection

<script>
    // ═══════════════════════════════════════════════
    // CLEAN TAB SWITCHING LOGIC
    // ═══════════════════════════════════════════════
    function switchDetailTabAdmin(tabName) {
        // Hide all tab contents
        document.querySelectorAll('.tab-content').forEach(content => {
            content.style.display = 'none';
        });
        
        // Remove active class from all side tabs
        document.querySelectorAll('.dtab').forEach(tab => {
            tab.classList.remove('active');
        });
        
        // Show selected tab content
        const selectedContent = document.getElementById('content-' + tabName);
        if (selectedContent) {
            selectedContent.style.display = 'block';
        }
        
        // Add active class to selected side tab
        const selectedTab = document.querySelector('.dtab[data-dtab="' + tabName + '"]');
        if (selectedTab) {
            selectedTab.classList.add('active');
        }
    }
    
    // ═══════════════════════════════════════════════
    // PHOTO PREVIEW LOGIC
    // ═══════════════════════════════════════════════
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize with overview tab
        switchDetailTabAdmin('overview');
        
        // Handle Part Photo Preview
        const photoInput = document.getElementById('part-photo-input');
        if (photoInput) {
            photoInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        // Remove existing preview if any
                        const existingPreview = document.querySelector('.part-photo-preview');
                        if (existingPreview) existingPreview.remove();
                        
                        // Create new preview
                        const previewDiv = document.createElement('div');
                        previewDiv.className = 'part-photo-preview';
                        previewDiv.style.marginTop = '10px';
                        previewDiv.innerHTML = `<img src="${e.target.result}" style="max-width: 200px; border-radius: 6px; border: 1px solid #e5e7eb;">`;
                        
                        // Insert after the upload button
                        document.querySelector('.photo-upload').insertAdjacentElement('afterend', previewDiv);
                    };
                    reader.readAsDataURL(file);
                }
            });
        }
    });

        // Part Photo Preview Handler
    function handlePartPhotoPreview(input) {
        const file = input.files[0];
        const previewDiv = document.getElementById('part-photo-preview');
        
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewDiv.innerHTML = `
                    <div style="position: relative; display: inline-block;">
                        <img src="${e.target.result}" style="max-width: 200px; border-radius: 6px; border: 1px solid #e5e7eb;">
                        <button type="button" onclick="document.getElementById('part-photo-input').value=''; document.getElementById('part-photo-preview').innerHTML='';" 
                            style="position: absolute; top: -8px; right: -8px; background: #dc2626; color: #fff; border: none; border-radius: 50%; width: 24px; height: 24px; cursor: pointer; font-weight: bold; line-height: 24px;">×</button>
                    </div>`;
            };
            reader.readAsDataURL(file);
        } else {
            previewDiv.innerHTML = '';
        }
    }
</script>
<script>
function handlePartSelection(selectElement) {
    const customInput = document.getElementById('part-name-custom');
    const selectedValue = selectElement.value;
    
    if (selectedValue === '__custom__') {
        customInput.style.display = 'block';
        customInput.name = 'part_name';
        customInput.required = true;
        selectElement.name = 'part_name_temp'; // Temporarily disable select
    } else {
        customInput.style.display = 'none';
        customInput.name = 'part_name_custom';
        selectElement.name = 'part_name';
    }
}
</script>