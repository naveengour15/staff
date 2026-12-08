@extends('servicecenter.admin.layouts.app')

@section('title', 'Ticket Details - ' . $ticket->ticket_number)
@section('page-title', 'Ticket Details')
@section('page-sub', $ticket->ticket_number . ' — ' . $ticket->customer_name)

@section('topbar-action')
<a href="{{ route('service-center.admin.tickets') }}" class="btn btn-outline btn-sm">
    <i class="ti ti-arrow-left"></i> Back to List
</a>
@endsection

@section('content')

<style>
    .ticket-detail-tab-box ul li{
        list-style: none;
    }

    .edit-ticket-detail-form-box{
       display: grid; 
       grid-template-columns: repeat(2,1fr); 
       gap: 15px; 
       margin-bottom: 15px;
    }

    .edit-ticket-detail-form-box .input-field-02{
        grid-column: span 2;
    }

    .edit-detail-service-info {
        display: grid;
        grid-template-columns:repeat(2,1fr) ; 
        gap: 20px;
    }

    .edit-detail-form-wrapper{
       grid-column: span 2;
    }

    @media(max-width:575px){
        .edit-ticket-detail-form-box {
            grid-template-columns: repeat(1, 1fr);
        }
        .edit-ticket-detail-form-box .input-field-02{
            grid-column: span 1;
        }
        .edit-detail-service-info {
            grid-template-columns: repeat(1, 1fr);
        }
         .edit-detail-form-wrapper{
           grid-column: span 1;
        }
    }
</style>

@if(session('status'))
    <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
        <i class="fas fa-check-circle me-2"></i>{{ session('status') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Ticket Header -->
<div class="card mb-3" style="background: linear-gradient(135deg, #1f2937 0%, #374151 100%); color: white;">
    <div class="card-body">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
            <div>
                <h2 style="margin: 0; font-size: 24px; font-weight: 700;">{{ $ticket->ticket_number }}</h2>
                <div style="margin-top: 5px; opacity: 0.9;">
                    Serial: <strong>{{ $ticket->serial_no }}</strong>
                </div>
            </div>
            <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                @php
                    $statusColors = [
                        'open' => ['bg' => '#3b82f6', 'label' => 'Open'],
                        'in_progress' => ['bg' => '#f59e0b', 'label' => 'In Progress'],
                        'resolved' => ['bg' => '#10b981', 'label' => 'Resolved'],
                        'closed' => ['bg' => '#6b7280', 'label' => 'Closed'],
                    ];
                    $priorityColors = [
                        'Urgent' => '#ef4444',
                        'High' => '#f97316',
                        'Medium' => '#eab308',
                        'Low' => '#6b7280',
                    ];
                    $status = $statusColors[$ticket->status] ?? ['bg' => '#6b7280', 'label' => ucfirst($ticket->status)];
                @endphp
                <span style="background: {{ $status['bg'] }}; padding: 6px 12px; border-radius: 6px; font-size: 13px; font-weight: 600;">
                    {{ $status['label'] }}
                </span>
                <span style="background: {{ $priorityColors[$ticket->priority] ?? '#6b7280' }}; padding: 6px 12px; border-radius: 6px; font-size: 13px; font-weight: 600;">
                    ⚡ {{ $ticket->priority }}
                </span>
            </div>
        </div>
        <div style="margin-top: 15px; padding-top: 15px; border-top: 1px solid rgba(255,255,255,0.1); font-size: 13px; opacity: 0.9;">
            <i class="ti ti-building-store"></i> {{ $ticket->serviceCenter->service_center_name ?? 'Unassigned' }}
            <span style="margin: 0 10px;">·</span>
            <i class="ti ti-user"></i> {{ $ticket->engineer->full_name ?? 'Unassigned' }}
            <span style="margin: 0 10px;">·</span>
            <i class="ti ti-calendar"></i> Created {{ $ticket->created_at->format('d M Y') }}
        </div>
    </div>
</div>

<!-- Tabs Container -->
<div class="card">
    <div class="ticket-detail-tab-box" style="border-bottom: 2px solid #e5e7eb;">
        <ul class="nav nav-tabs" style="border: none; display: flex; flex-wrap: wrap; gap: 0; margin: 0; padding: 0 10px;">
            <li class="nav-item" style="margin: 0;">
                <button class="nav-link active" onclick="switchTab('overview')" id="tab-overview" style="border: none; background: transparent; padding: 15px 25px; font-weight: 600; color: #6b7280; border-bottom: 3px solid transparent; margin-bottom: -2px; cursor: pointer;">
                     Overview
                </button>
            </li>
            <li class="nav-item" style="margin: 0;">
                <button class="nav-link" onclick="switchTab('parts')" id="tab-parts" style="border: none; background: transparent; padding: 15px 25px; font-weight: 600; color: #6b7280; border-bottom: 3px solid transparent; margin-bottom: -2px; cursor: pointer;">
                    📦 Manufacturer Parts Info
                </button>
            </li>
            <li class="nav-item" style="margin: 0;">
                <button class="nav-link" onclick="switchTab('timeline')" id="tab-timeline" style="border: none; background: transparent; padding: 15px 25px; font-weight: 600; color: #6b7280; border-bottom: 3px solid transparent; margin-bottom: -2px; cursor: pointer;">
                    ⏱ Timeline & Feedback
                </button>
            </li>
            <li class="nav-item" style="margin: 0;">
                <button class="nav-link" onclick="switchTab('actions')" id="tab-actions" style="border: none; background: transparent; padding: 15px 25px; font-weight: 600; color: #6b7280; border-bottom: 3px solid transparent; margin-bottom: -2px; cursor: pointer;">
                    ⚙️ Actions
                </button>
            </li>
        </ul>
    </div>

    <div class="card-body" style="padding: 25px;">
        <!-- OVERVIEW TAB -->
        <div id="content-overview" class="tab-content">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 25px;">
                <!-- Customer Info -->
                <div>
                    <h5 style="margin-top: 0; margin-bottom: 20px; font-size: 16px; font-weight: 600; color: #111827; display: flex; align-items: center;">
                        <i class="ti ti-user" style="color: #fbbf24;"></i> Customer Information
                    </h5>
                    <div style="background: #f9fafb; border-radius: 8px;">
                        <div style="margin-bottom: 15px;">
                            <div style="font-size: 11px; text-transform: uppercase; color: #6b7280; font-weight: 600; margin-bottom: 5px;">Customer Name</div>
                            <div style="font-size: 15px; font-weight: 500; color: #111827;">{{ $ticket->customer_name }}</div>
                        </div>
                        <div style="margin-bottom: 15px;">
                            <div style="font-size: 11px; text-transform: uppercase; color: #6b7280; font-weight: 600; margin-bottom: 5px;">Mobile Number</div>
                            <div style="font-size: 15px; font-weight: 500; color: #111827;">{{ $ticket->mobile_no }}</div>
                        </div>
                        <div style="margin-bottom: 15px;">
                            <div style="font-size: 11px; text-transform: uppercase; color: #6b7280; font-weight: 600; margin-bottom: 5px;">Address</div>
                            <div style="font-size: 15px; font-weight: 500; color: #111827;">{{ $ticket->customer_address ?? 'N/A' }}</div>
                        </div>
                        <div>
                            <div style="font-size: 11px; text-transform: uppercase; color: #6b7280; font-weight: 600; margin-bottom: 5px;">Created By</div>
                            <div style="font-size: 15px; font-weight: 500; color: #111827;">
                                {{ $ticket->createdBy->name ?? 'System' }}
                                <span style="font-size: 12px; color: #6b7280;">on {{ $ticket->created_at->format('d M Y, h:i A') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Device & Issue Info -->
                <div>
                    <h5 style="margin-top: 0; margin-bottom: 20px; font-size: 16px; font-weight: 600; color: #111827; display: flex; align-items: center; gap: 8px;">
                        <i class="ti ti-device-mobile" style="color: #fbbf24;"></i> Device & Issue Details
                    </h5>
                    <div style="background: #f9fafb; border-radius: 8px; padding: 20px;">
                        <div style="margin-bottom: 15px;">
                            <div style="font-size: 11px; text-transform: uppercase; color: #6b7280; font-weight: 600; margin-bottom: 5px;">Serial Number</div>
                            <div style="font-size: 15px; font-weight: 500; color: #111827; font-family: 'DM Mono', monospace;">{{ $ticket->serial_no }}</div>
                        </div>
                        <div style="margin-bottom: 15px;">
                            <div style="font-size: 11px; text-transform: uppercase; color: #6b7280; font-weight: 600; margin-bottom: 5px;">Issue Reported</div>
                            <div style="font-size: 15px; font-weight: 500; color: #111827; white-space: pre-wrap;">{{ $ticket->issue_detail }}</div>
                        </div>
                        <div>
                            <div style="font-size: 11px; text-transform: uppercase; color: #6b7280; font-weight: 600; margin-bottom: 5px;">Priority Level</div>
                            <div style="font-size: 15px; font-weight: 500;">
                                <span style="background: {{ $priorityColors[$ticket->priority] ?? '#6b7280' }}; color: white; padding: 4px 10px; border-radius: 4px; font-size: 13px; font-weight: 600;">
                                    {{ $ticket->priority }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bill Photo -->
                <div style="grid-column: span 2;">
                    <h5 style="margin-top: 0; margin-bottom: 15px; font-size: 16px; font-weight: 600; color: #111827; display: flex; align-items: center;">
                        <i class="ti ti-photo" style="color: #fbbf24;"></i> Bill / Purchase Photo
                    </h5>
                    @if($ticket->bill_photo)
                        <div style="background: #f9fafb; border-radius: 8px; padding: 20px; text-align: center;">
                            <a href="{{ asset('storage/' . $ticket->bill_photo) }}" target="_blank">
                                <img src="{{ asset('storage/' . $ticket->bill_photo) }}" alt="Bill Photo" style="max-width: 400px; max-height: 400px; border-radius: 8px; border: 2px solid #e5e7eb; cursor: zoom-in;">
                            </a>
                            <div style="margin-top: 10px; font-size: 12px; color: #6b7280;">
                                <i class="ti ti-click"></i> Click to view full size
                            </div>
                        </div>
                    @else
                        <div style="background: #f9fafb; border-radius: 8px; padding: 40px; text-align: center; border: 2px dashed #e5e7eb;">
                            <i class="ti ti-photo-off" style="font-size: 48px; color: #d1d5db; margin-bottom: 10px;"></i>
                            <div style="color: #6b7280; font-size: 14px;">No bill photo uploaded</div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- PARTS INFO TAB -->
        <div id="content-parts" class="tab-content" style="display: none;">
            <h5 style="margin-top: 0; margin-bottom: 20px; font-size: 16px; font-weight: 600; color: #111827; display: flex; align-items: center;">
                <i class="ti ti-package" style="color: #fbbf24;"></i> Manufacturer Parts Information
            </h5>
            
            @php
                $serialRecord = \App\Models\servicecenter\ProductSerialNumber::with(['product'])->where('serial_no', $ticket->serial_no)->first();
            @endphp

           @if($serialRecord)
            <!-- Product Info Box -->
            <div style="background: #fef3c7; border: 1px solid #fbbf24; border-radius: 8px; padding: 20px; margin-bottom: 20px;">
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 15px;">
                    <i class="ti ti-alert-triangle" style="color: #d97706; font-size: 20px;"></i>
                    <strong style="color: #92400e;">Product Found</strong>
                </div>
                <div style="margin-bottom: 10px;">
                    <strong style="color: #92400e;">Product:</strong> {{ $serialRecord->product->product_name ?? 'N/A' }}
                </div>
                <div style="margin-bottom: 10px;">
                    <strong style="color: #92400e;">Model:</strong> {{ $serialRecord->product->model_name ?? 'N/A' }}
                </div>
                <div>
                    <strong style="color: #92400e;">Serial:</strong> {{ $serialRecord->serial_no }}
                </div>
            </div>

            @php
                // IMPORTANT: 'components' ko apne actual database column name se replace karein 
                // (jaise: 'parts', 'components_data', 'json_parts' jo bhi aapke table mein hai)
                $rawComponents = $serialRecord->product->components  ?? '[]';
                
                // JSON ko safely array mein convert karna
                $components = is_string($rawComponents) ? json_decode($rawComponents, true) : $rawComponents;
                if (!is_array($components)) {
                    $components = [];
                }
            @endphp

            @if(count($components) > 0)
                <h6 style="margin: 25px 0 15px; font-size: 14px; font-weight: 600; color: #374151;">Fitted Components / Parts</h6>
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 15px;">
                    @foreach($components as $part)
                        @php
                            $partPhoto = $part['photo'] ?? null;
                            $safePhoto = null;

                            if (!empty($partPhoto)) {
                                try {
                                    $safePhoto = config('filesystems.disks.s3.bucket')
                                        ? \Illuminate\Support\Facades\Storage::disk('s3')->url($partPhoto)
                                        : \Illuminate\Support\Facades\Storage::url($partPhoto);
                                } catch (\Exception $e) {
                                    $safePhoto = null;
                                }
                            }
                        @endphp
                        
                        <div style="background: #ffffff; border: 1px solid #e5e7eb; border-radius: 8px; padding: 15px; display: flex; gap: 15px; align-items: start; transition: box-shadow 0.2s;">
                            
                            <!-- Image Section with Fallback -->
                            <!-- Image Section with Fallback -->
                            <div style="flex-shrink: 0; width: 65px; height: 65px; background: #f3f4f6; border-radius: 6px; overflow: hidden; display: flex; align-items: center; justify-content: center; border: 1px solid #e5e7eb;">
                                @if($safePhoto)
                                    <img src="{{ $safePhoto }}" 
                                        alt="{{ $part['name'] ?? 'Part' }}" 
                                        style="width: 100%; height: 100%; object-fit: cover;"
                                        onerror="this.onerror=null; this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                    <i class="ti ti-photo" style="font-size: 28px; color: #9ca3af; display: none;"></i>
                                @else
                                    <i class="ti ti-photo" style="font-size: 28px; color: #9ca3af;"></i>
                                @endif
                            </div>

                            <!-- Details Section -->
                            <div style="flex: 1; min-width: 0;">
                                <div style="font-weight: 600; color: #111827; margin-bottom: 6px; font-size: 14px; line-height: 1.3;">
                                    {{ $part['name'] ?? 'Unknown Part' }}
                                </div>
                                <div style="font-size: 12px; color: #6b7280; margin-bottom: 3px;">
                                    <strong>Part No:</strong> {{ $part['part_no'] ?? 'N/A' }}
                                </div>
                                <div style="font-size: 12px; color: #6b7280; margin-bottom: 3px;">
                                    <strong>Qty:</strong> {{ $part['qty'] ?? '1' }}
                                </div>
                                @if(!empty($part['details']))
                                    <div style="font-size: 11px; color: #9ca3af; margin-top: 6px; font-style: italic; line-height: 1.3;">
                                        "{{ Str::limit($part['details'], 40) }}"
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div style="background: #f9fafb; border-radius: 8px; padding: 30px; text-align: center; color: #6b7280; border: 1px dashed #d1d5db; margin-top: 20px;">
                    <i class="ti ti-package" style="font-size: 48px; margin-bottom: 10px; opacity: 0.3;"></i>
                    <div style="font-size: 14px;">No components/parts information available for this product.</div>
                </div>
            @endif
        @endif
        </div>

        <!-- TIMELINE TAB -->
        <div id="content-timeline" class="tab-content" style="display: none;">
            <h5 style="margin-top: 0; margin-bottom: 25px; font-size: 16px; font-weight: 600; color: #111827; display: flex; align-items: center;">
                <i class="ti ti-clock" style="color: #fbbf24;"></i> Ticket Timeline & History
            </h5>

            <div style="position: relative; padding-left: 30px;">
                <div style="position: absolute; left: 12px; top: 0; bottom: 0; width: 2px; background: #e5e7eb;"></div>
                
                <!-- Timeline Item: Created -->
                <div style="position: relative; margin-bottom: 25px;">
                    <div style="position: absolute; left: -26px; width: 18px; height: 18px; background: #3b82f6; border-radius: 50%; border: 3px solid white; box-shadow: 0 0 0 2px #3b82f6;"></div>
                    <div style="background: #f9fafb; border-radius: 8px; padding: 15px;">
                        <div style="font-weight: 600; color: #111827; margin-bottom: 5px;">New Ticket Created</div>
                        <div style="font-size: 12px; color: #6b7280; margin-bottom: 8px;">
                            {{ $ticket->created_at->format('d M Y, h:i A') }} by {{ $ticket->createdBy->name ?? 'System' }}
                        </div>
                        <div style="font-size: 13px; color: #374151;">Ticket created by Admin</div>
                    </div>
                </div>

                <!-- Timeline Item: Assigned to Service Center -->
                @if($ticket->service_center_assign_date)
                <div style="position: relative; margin-bottom: 25px;">
                    <div style="position: absolute; left: -26px; width: 18px; height: 18px; background: #f59e0b; border-radius: 50%; border: 3px solid white; box-shadow: 0 0 0 2px #f59e0b;"></div>
                    <div style="background: #f9fafb; border-radius: 8px; padding: 15px;">
                        <div style="font-weight: 600; color: #111827; margin-bottom: 5px;">Assigned to Service Center</div>
                        <div style="font-size: 12px; color: #6b7280; margin-bottom: 8px;">
                            {{ $ticket->service_center_assign_date->format('d M Y, h:i A') }}
                        </div>
                        <div style="font-size: 13px; color: #374151;">
                            Assigned to <strong>{{ $ticket->serviceCenter->service_center_name ?? 'N/A' }}</strong>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Timeline Item: Assigned to Engineer -->
                @if($ticket->engineer_assign_date)
                <div style="position: relative; margin-bottom: 25px;">
                    <div style="position: absolute; left: -26px; width: 18px; height: 18px; background: #10b981; border-radius: 50%; border: 3px solid white; box-shadow: 0 0 0 2px #10b981;"></div>
                    <div style="background: #f9fafb; border-radius: 8px; padding: 15px;">
                        <div style="font-weight: 600; color: #111827; margin-bottom: 5px;">Assigned to Engineer</div>
                        <div style="font-size: 12px; color: #6b7280; margin-bottom: 8px;">
                            {{ $ticket->engineer_assign_date->format('d M Y, h:i A') }}
                        </div>
                        <div style="font-size: 13px; color: #374151;">
                            Assigned to <strong>{{ $ticket->engineer->full_name ?? 'N/A' }}</strong>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Timeline Item: In Progress -->
                @if($ticket->status == 'in_progress')
                <div style="position: relative; margin-bottom: 25px;">
                    <div style="position: absolute; left: -26px; width: 18px; height: 18px; background: #8b5cf6; border-radius: 50%; border: 3px solid white; box-shadow: 0 0 0 2px #8b5cf6;"></div>
                    <div style="background: #f9fafb; border-radius: 8px; padding: 15px;">
                        <div style="font-weight: 600; color: #111827; margin-bottom: 5px;">In Progress</div>
                        <div style="font-size: 12px; color: #6b7280; margin-bottom: 8px;">
                            Work started on ticket
                        </div>
                        <div style="font-size: 13px; color: #374151;">Engineer started work</div>
                    </div>
                </div>
                @endif

                <!-- Timeline Item: Closed -->
                @if($ticket->status == 'closed')
                <div style="position: relative; margin-bottom: 25px;">
                    <div style="position: absolute; left: -26px; width: 18px; height: 18px; background: #6b7280; border-radius: 50%; border: 3px solid white; box-shadow: 0 0 0 2px #6b7280;"></div>
                    <div style="background: #f9fafb; border-radius: 8px; padding: 15px;">
                        <div style="font-weight: 600; color: #111827; margin-bottom: 5px;">Ticket Closed</div>
                        <div style="font-size: 12px; color: #6b7280; margin-bottom: 8px;">
                            {{ $ticket->updated_at->format('d M Y, h:i A') }}
                        </div>
                        @if($ticket->close_note)
                        <div style="font-size: 13px; color: #374151;">
                            <strong>Closing Note:</strong> {{ $ticket->close_note }}
                        </div>
                        @endif
                    </div>
                </div>
                @endif

                <!-- Admin Notes -->
                @if($ticket->admin_note)
                <div style="position: relative; margin-bottom: 25px;">
                    <div style="position: absolute; left: -26px; width: 18px; height: 18px; background: #ec4899; border-radius: 50%; border: 3px solid white; box-shadow: 0 0 0 2px #ec4899;"></div>
                    <div style="background: #fdf2f8; border: 1px solid #fbcfe8; border-radius: 8px; padding: 15px;">
                        <div style="font-weight: 600; color: #be185d; margin-bottom: 5px;">Admin Note</div>
                        <div style="font-size: 13px; color: #374151; white-space: pre-wrap;">{{ $ticket->admin_note }}</div>
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- ACTIONS TAB -->
        <div id="content-actions" class="tab-content" style="display: none;">
            <h5 style="margin-top: 0; margin-bottom: 25px; font-size: 16px; font-weight: 600; color: #111827; display: flex; align-items: center;">
                <i class="ti ti-settings" style="color: #fbbf24;"></i> Ticket Actions & Management
            </h5>

            <div class="edit-detail-service-info">
                <!-- Edit Ticket Details -->
                <div class="edit-detail-form-wrapper">
                    <div style="background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 8px; padding: 20px;">
                        <h6 style="margin: 0 0 20px; font-size: 14px; font-weight: 600; color: #374151; display: flex; align-items: center;">
                            <i class="ti ti-edit"></i> Edit Ticket Details
                        </h6>
                        <form action="{{ route('service-center.admin.tickets.update', $ticket->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="edit-ticket-detail-form-box">
                                <div class="input-field">
                                    <label style="display: block; font-size: 12px; font-weight: 600; color: #374151; margin-bottom: 5px;">Customer Name *</label>
                                    <input type="text" name="customer_name" value="{{ old('customer_name', $ticket->customer_name) }}" required style="width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px;">
                                </div>
                                 <div class="input-field">
                                    <label style="display: block; font-size: 12px; font-weight: 600; color: #374151; margin-bottom: 5px;">Mobile No *</label>
                                    <input type="text" name="mobile_no" value="{{ old('mobile_no', $ticket->mobile_no) }}" required style="width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px;">
                                </div>
                                <div class="input-field input-field-02">
                                    <label style="display: block; font-size: 12px; font-weight: 600; color: #374151; margin-bottom: 5px;">Customer Address *</label>
                                    <textarea name="customer_address" rows="2" required style="width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px;">{{ old('customer_address', $ticket->customer_address) }}</textarea>
                                </div>
                                <div class="input-field input-field-02">
                                    <label style="display: block; font-size: 12px; font-weight: 600; color: #374151; margin-bottom: 5px;">Issue Detail *</label>
                                    <textarea name="issue_detail" rows="3" required style="width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px;">{{ old('issue_detail', $ticket->issue_detail) }}</textarea>
                                </div>
                                <div class="input-field">
                                    <label style="display: block; font-size: 12px; font-weight: 600; color: #374151; margin-bottom: 5px;">Priority</label>
                                    <select name="priority" required style="width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px; background: white;">
                                        <option value="Low" {{ $ticket->priority == 'Low' ? 'selected' : '' }}>Low</option>
                                        <option value="Medium" {{ $ticket->priority == 'Medium' ? 'selected' : '' }}>Medium</option>
                                        <option value="High" {{ $ticket->priority == 'High' ? 'selected' : '' }}>High</option>
                                        <option value="Urgent" {{ $ticket->priority == 'Urgent' ? 'selected' : '' }}>Urgent</option>
                                    </select>
                                </div>
                                <div class="input-field">
                                    <label style="display: block; font-size: 12px; font-weight: 600; color: #374151; margin-bottom: 5px;">Status</label>
                                    <select name="status" required style="width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px; background: white;">
                                        <option value="open" {{ $ticket->status == 'open' ? 'selected' : '' }}>Open</option>
                                        <option value="in_progress" {{ $ticket->status == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                        <option value="resolved" {{ $ticket->status == 'resolved' ? 'selected' : '' }}>Resolved</option>
                                        <option value="closed" {{ $ticket->status == 'closed' ? 'selected' : '' }}>Closed</option>
                                    </select>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-yellow">
                                <i class="ti ti-check"></i> Save Changes
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Reassign Service Center -->
                <div>
                    <div style="background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 8px; padding: 20px;">
                        <h6 style="margin: 0 0 15px; font-size: 14px; font-weight: 600; color: #374151; display: flex; align-items: center; gap: 8px;">
                            <i class="ti ti-building-store"></i> Reassign Service Center
                        </h6>
                        <form action="{{ route('service-center.admin.tickets.reassign-center', $ticket->id) }}" method="POST">
                            @csrf
                            <select name="service_center_id" required style="width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px; margin-bottom: 10px; background: white;">
                                <option value="">Select Service Center</option>
                                @foreach($serviceCenters as $sc)
                                    <option value="{{ $sc->id }}" {{ $ticket->service_center_id == $sc->id ? 'selected' : '' }}>
                                        {{ $sc->service_center_name }}
                                    </option>
                                @endforeach
                            </select>
                            <button type="submit" class="btn btn-yellow btn-sm" style="width: 100%;">
                                <i class="ti ti-refresh"></i> Reassign Service Center
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Reassign Engineer -->
                <div>
                    <div style="background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 8px; padding: 20px;">
                        <h6 style="margin: 0 0 15px; font-size: 14px; font-weight: 600; color: #374151; display: flex; align-items: center; gap: 8px;">
                            <i class="ti ti-user"></i> Reassign Engineer
                        </h6>
                        <form action="{{ route('service-center.admin.tickets.reassign-engineer', $ticket->id) }}" method="POST">
                            @csrf
                            <select name="engineer_id" required style="width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px; margin-bottom: 10px; background: white;">
                                <option value="">Select Engineer</option>
                                @foreach($engineers as $eng)
                                    <option value="{{ $eng->id }}" {{ $ticket->engineer_id == $eng->id ? 'selected' : '' }}>
                                        {{ $eng->full_name }} {{ $eng->specialization ? '(' . $eng->specialization . ')' : '' }}
                                    </option>
                                @endforeach
                            </select>
                            <button type="submit" class="btn btn-yellow btn-sm" style="width: 100%;">
                                <i class="ti ti-refresh"></i> Reassign Engineer
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Add Admin Note -->
                <div>
                    <div style="background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 8px; padding: 20px;">
                        <h6 style="margin: 0 0 15px; font-size: 14px; font-weight: 600; color: #374151; display: flex; align-items: center; gap: 8px;">
                            <i class="ti ti-note"></i> Add Admin Note
                        </h6>
                        <form action="{{ route('service-center.admin.tickets.update-admin-note', $ticket->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                             <!-- ✅ Hidden Inputs: Existing data ko preserve karne ke liye -->
             
                            <textarea name="admin_note" rows="3" placeholder="Internal note, customer call log, etc." style="width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px; margin-bottom: 10px;">{{$ticket->admin_note }}</textarea>
                            <button type="submit" name="update_note" value="1" class="btn btn-outline btn-sm" style="width: 100%;">
                                <i class="ti ti-plus"></i> Add Note
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Close Ticket -->
                @if($ticket->status != 'closed')
                <div>
                    <div style="background: #fef2f2; border: 1px solid #fecaca; border-radius: 8px; padding: 20px;">
                        <h6 style="margin: 0 0 15px; font-size: 14px; font-weight: 600; color: #dc2626; display: flex; align-items: center; gap: 8px;">
                            <i class="ti ti-circle-check"></i> Close Ticket
                        </h6>
                        <form action="{{ route('service-center.admin.tickets.close', $ticket->id) }}" method="POST">
                            @csrf
                            <textarea name="closing_note" rows="2" placeholder="Closing note (optional)" style="width: 100%; padding: 10px; border: 1px solid #fecaca; border-radius: 6px; font-size: 14px; margin-bottom: 10px;"></textarea>
                            <button type="submit" class="btn" style="width: 100%; background: #dcfce7; color: #166534; border: 1px solid #86efac; border-radius: 6px; padding: 10px; font-weight: 600; cursor: pointer;">
                                <i class="ti ti-check"></i> Force Close Ticket
                            </button>
                        </form>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection


<script>
    function switchTab(tabName) {
        // Hide all tab contents
        document.querySelectorAll('.tab-content').forEach(content => {
            content.style.display = 'none';
        });
        
        // Remove active class from all tabs
        document.querySelectorAll('.nav-link').forEach(tab => {
            tab.classList.remove('active');
            tab.style.borderBottomColor = 'transparent';
            tab.style.color = '#6b7280';
        });
        
        // Show selected tab content
        document.getElementById('content-' + tabName).style.display = 'block';
        
        // Add active class to selected tab
        const activeTab = document.getElementById('tab-' + tabName);
        activeTab.classList.add('active');
        activeTab.style.borderBottomColor = '#fbbf24';
        activeTab.style.color = '#111827';
    }

    // Initialize first tab
    document.addEventListener('DOMContentLoaded', function() {
        switchTab('overview');
    });
</script>
