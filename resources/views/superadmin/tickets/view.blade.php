@extends('layouts.super_admin')
@section('title', 'ticket')
@section('page-title', 'Ticket')
@section('page-sub', 'View Ticket')
@section('content')
    <style>
        html,
        body,
        .nk-app-root,
        .nk-main,
        .nk-wrap,
        .nk-content {
            height: auto !important;
            min-height: 100% !important;
            overflow-y: auto !important;
            overflow-x: hidden !important;
        }

        .topbar {
            padding: 10px 28px;
        }

        .info-card {
            border: 1px solid #e5e9f2;
            border-radius: 12px;
            padding: 18px;
            background: var(--white);
            height: 100%;
            transition: all .3s;
        }

        .info-card:hover {
            box-shadow: 0 4px 20px rgba(0, 0, 0, .08);
        }

        .section-title {
            border-left: 4px solid #6576ff;
            padding-left: 12px;
            margin-bottom: 20px;
        }

        .profile-ud-list {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
        }

        .profile-ud-item {
            margin-bottom: 0 !important;
        }

        .profile-ud {
            height: 100%;
            border: 1px solid #edf2f9;
            border-radius: 10px;
            padding: 12px 15px;
            background: var(--gray-01);
        }

        .profile-ud-label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: #8094ae;
            margin-bottom: 6px;
            text-transform: uppercase;
        }

        .profile-ud-value {
            font-size: 14px;
            font-weight: 600;
            color: #364a63;
            word-break: break-word;
        }

        .doc-card {
            border: 1px solid #e5e9f2;
            border-radius: 12px;
            padding: 15px;
            text-align: center;
            background: var(--white);
        }

        .doc-card img {
            width: 100%;
            height: 140px;
            object-fit: contain;
            border-radius: 8px;
        }

        .badge-custom {
            background: #e9efff;
            color: #6576ff;
            padding: 5px 12px;
            border-radius: 30px;
            font-size: 12px;
        }

        .tenant-header {
            background: linear-gradient(135deg, #6576ff, #854fff);
            color: var(--white);
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 25px;
        }

        .tenant-header h3,
        .tenant-header p {
            color: var(--white);
            margin-bottom: 0;
        }

        .member-admin-box {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .card-inner {
            padding: 20px 20px 20px 20px;
        }

        .member-admin-card-box .nk-block-head h5 {
            font-size: 14px;
            background: var(--black);
            padding: 10px 14px;
            border-radius: 6px;
            color: var(--yellow);
            font-weight: 600;
        }

        .main-wrap {
          overflow: inherit;
        }

        .ticket-information-info-box{
            display: flex;
            gap: 20px;
        }

        .ticket-information-left-box{
            width: 70%;
        }

        .ticket-information-right-box{
            width: 30%;
        }

        .ticket-info-left-wrapper{
            background: var(--white);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            overflow: hidden;
            padding: 20px;
        }

         .desription-box{
            margin-bottom: 30px;
         }

        .desription-box h6{
             display:flex;
             gap:5px; 
             align-items:center; 
             font-size:13px; 
             font-weight:600; 
             color:var(--black); 
             margin-bottom:10px;
        }

        .desription-box .desc-text-box{
            background: var(--gray-01);
            color: var(--text-01);
            padding: 16px;
            border-radius: 6px;
            font-size: 12px;
        }

        .attachments-box h6{
             display:flex;
             gap:5px; 
             align-items:center; 
             font-size:13px; 
             font-weight:600; 
             color:var(--black); 
             margin-bottom:10px;
        }

        .detail-card-box{
            padding: 20px;
        }

        .detail-card-box h6{
             display:flex;
             gap:5px; 
             align-items:center; 
             font-size:13px; 
             font-weight:600; 
             background-color: var(--black);
             padding: 10px;
             border-radius: 8px;
             color:var(--yellow); 
             margin-bottom:10px;
        }

        .detail-list-unstyled{
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .detail-list-unstyled li{
            list-style: none;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }

        .detail-list-unstyled li .list-left-text{
            font-size: 14px;
            font-weight: 400;
            color: var(--black)
        }

        .detail-list-unstyled li .list-right-text{
            font-size: 14px;
            font-weight: 400;
            color: #94a3b8; 
            display: flex;
            text-align: end;
        }



        /* --- Chat Interface Styles (Enhanced Clarity) --- */
        .chat-box {
            background-color: #fcfcfc;
            border-radius: 6px;
            border: 1px solid #e2e8f0;
            display: flex;
            flex-direction: column;
        }

        .chat-header {
            /* background-color: var(--white); */
            padding: 20px 24px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .chat-messages {
            max-height: 460px;
            min-height: 160px;
            overflow-y: auto;
            overflow-x: hidden;
            padding: 24px;
            display: flex;
            flex-direction: column;
            gap: 20px;
            /* background-image: radial-gradient(#cbd5e1 1px, transparent 0); */
            background-size: 24px 24px;
             background: var(--gray-01);
            -webkit-overflow-scrolling: touch;
        }

        .chat-msg {
            display: flex;
            gap: 14px;
            max-width: 85%;
        }

        .chat-msg.outgoing {
            align-self: flex-end;
            flex-direction: row-reverse;
        }

        .chat-msg.incoming {
            align-self: flex-start;
        }

        .chat-avatar {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            flex-shrink: 0;
            font-size: 16px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.06);
            background: #f3f4f6;
            color: #111827;
            border: 1px solid #d1d5db;
        }

        .outgoing .chat-avatar {
          background: #f3f4f6;
          color: #111827;
          border: 1px solid #d1d5db;
        }

        .chat-bubble {
            padding: 10px 20px;
            border-radius: 16px;
            font-size: 15px;
            line-height: 1.6;
            position: relative;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
            word-break: break-word;
            letter-spacing: 0.2px;
        }

        .incoming .chat-bubble {
            background-color: var(--white);
            color: #1e293b;
            border: 1px solid #e2e8f0;
            border-top-left-radius: 0px;
        }

        .outgoing .chat-bubble {
            background-color: var(--black);
            color: var(--white);
            border-top-right-radius: 4px;
        }

        .chat-meta {
            font-size: 12px;
            margin-top: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 500;
        }

        .incoming .chat-meta {
            color: #64748b;
            justify-content: flex-start;
            padding-left: 6px;
        }

        .outgoing .chat-meta {
            color: #94a3b8;
            justify-content: flex-end;
            padding-right: 6px;
        }

        .chat-input-area {
            /* background-color: var(--white); */
            padding: 10px;
            border-top: 1px solid #e2e8f0;
        }

        .chat-input-wrapper {
            display: flex;
            align-items: flex-end;
            gap: 14px;
            background: var(--gray-01);
            border-radius: 8px;
            padding: 10px 18px;
            border: 1px solid #e2e8f0;
            transition: all 0.2s;
        }

        .chat-input-wrapper:focus-within {
            background-color: var(--white);
            border-color: #3b82f6;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
        }

        .chat-textarea {
            flex: 1;
            border: none;
            background: transparent;
            resize: none;
            max-height: 150px;
            padding: 10px 0;
            font-size: 15px;
            line-height: 1.5;
            outline: none !important;
            box-shadow: none !important;
            color: #0f172a;
        }

        .chat-textarea::placeholder {
            color: #94a3b8;
        }

        .chat-textarea::-webkit-scrollbar {
            width: 6px;
        }

        .chat-textarea::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 6px;
        }

        .chat-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            padding-bottom: 6px;
        }

        .chat-btn {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
            font-size: 16px;
        }

        .chat-btn-attach {
           background: #f3f4f6;
           color: #111827;
           border: 1px solid #d1d5db;
        }

        .chat-btn-attach:hover {
            background-color: #cbd5e1;
            color: #1e293b;
        }

        .chat-btn-send {
            background-color: var(--black);
            color: var(--white);
            box-shadow: 0 2px 6px rgba(37, 99, 235, 0.3);
        }

        .chat-btn-send:hover {
            background-color: var(--yellow);
            transform: scale(1.05);
            box-shadow: 0 4px 10px rgba(37, 99, 235, 0.4);
        }

        .chat-btn-send:active {
            transform: scale(0.95);
        }

        .chat-image-preview {
            max-width: 250px;
            border-radius: 12px;
            margin-top: 12px;
            cursor: pointer;
            border: 2px solid rgba(255, 255, 255, 0.25);
            transition: transform 0.2s;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .incoming .chat-image-preview {
            border-color: #e2e8f0;
        }

        .chat-image-preview:hover {
            transform: scale(1.03);
        }
        
        .page-title{
            display: flex;
            flex-direction: column;
            gap: 5px;
            font-size: 16px;
            font-weight: 400;
        }

         /* responsive css start  */

        @media(max-width:1199px){
            .ticket-information-info-box {
               flex-wrap: wrap;
            }

            .ticket-information-left-box{
                width: 100%;
            }

            .ticket-information-right-box{
                width: 100%;
            }
            .chat-bubble {
                padding: 8px 20px;
                font-size: 12px;
            }
            .chat-avatar {
                width: 35px;
                height: 35px;
                font-size: 12px;
            }
        }

        @media (max-width: 992px) {
            .chat-msg {
                max-width: 95%;
            }
        }

        @media(max-width:991px) {
            .profile-ud-list {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
             .card-body-02{
                 padding: 10px;
            }
            .detail-list-unstyled li .list-right-text {
                font-size: 14px;
            }
            .detail-list-unstyled li .list-left-text {
                font-size: 14px;
            }
            .ticket-info-left-wrapper {
                background: transparent;
                border-radius: 0;
                box-shadow: none;
                padding: 0px;
            }
            .chat-msg {
                max-width: 100%;
            }

            .chat-messages {
                max-height: 350px;
                min-height: 140px;
                padding: 14px;
                gap: 14px;
            }

            .chat-bubble {
                font-size: 14px;
                padding: 12px 14px;
            }

            .chat-header {
                padding: 14px 16px;
            }

            .chat-input-area {
                padding: 14px;
            }

            .chat-avatar {
                width: 34px;
                height: 34px;
                font-size: 13px;
            }

            .chat-btn {
                width: 36px;
                height: 36px;
                font-size: 14px;
            }
        }

        @media (max-width: 576px) {
            .chat-messages {
                max-height: 300px;
                padding: 12px;
            }

            .chat-bubble {
                font-size: 13px;
                padding: 10px 12px;
            }

            .profile-ud-list {
                grid-template-columns: repeat(1, 1fr) !important;
            }

            .profile-ud-list {
                grid-template-columns: repeat(1, 1fr);
            }
        }
    </style>
    <div class="nk-block-head nk-block-head-sm">
        <div class="card">
            <div class="card-body">
                <div class="nk-block-between member-admin-box g-3">
                    <div class="nk-block-head-content">
                        <h3 class="nk-block-title page-title">Ticket / <strong
                            class="text-primary small">{{ $ticket->subject }}</strong>
                            <small class="text-muted" style="font-size: 14px;">
                                <i class="fa fa-calendar me-1"></i>
                                Created 
                                <span style="font-size: 14px;">{{ $ticket->created_at->format('M d, Y') }}</span>
                            </small>
                        </h3>
                    </div>
                     <div class="nk-block-head-content">
                @php
                    $page =
                        request('staff_page') ??
                        (request('electronic_page') ??
                            (request('restaurant_page') ?? (request('appointment_page') ?? 1)));
                @endphp
                <a class="btn btn-sm btn-outline  bg-white d-none d-sm-inline-flex"
                    href="{{ route('superadmin.tickets.index') }}">
                    <em class="icon ni ni-arrow-left"></em>
                    <span>Back</span>
                </a>
                {{-- <a href="" class="btn btn-icon btn-outline-light bg-white d-inline-flex d-sm-none"><em
                        class="icon ni ni-arrow-left"></em></a> --}}
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- .nk-block-head -->
 <div class="nk-block">
        <div class="ticket-card-box">
            <div class="ticket-information-info-box">
                <div class="ticket-information-left-box">
                    <div class="ticket-info-left-wrapper">
                        <div class="nk-block member-admin-card-box">
                            <div class="nk-block-head">
                                <h5 class="title">Ticket Information</h5>
                            </div>
                            <!-- .nk-block-head -->
                            <div class="profile-ud-list" style="margin-bottom: 20px;">
                                @php
                                $status = $ticket->status ?? 'pending';
                                $statusClass = match ($status) {
                                'open' => 'warning',
                                'in_progress' => 'primary',
                                'resolved' => 'success',
                                'closed' => 'dark',
                                'cancelled' => 'danger',
                                default => 'secondary',
                                };
                                @endphp
                            </div>
                            <!-- .profile-ud-list -->
                        </div>

                        <div class="card">
                            <div class="card-body card-body-02">
                                <div class="desription-box">
                                    <h6>
                                        <i class="fa fa-file-text me-2"></i>Description
                                    </h6>
                                    <div class="desc-text-box">
                                        {!! $ticket->request_details !!}
                                    </div>
                                </div>

                                {{-- ATTACHMENTS --}}
                                <div class="attachments-box">
                                    <h6>
                                        <i class="fa fa-paperclip me-2"></i>Attachments
                                    </h6>

                                    <div class="row g-3">
                                        @foreach ($ticket->filesArray as $file)
                                        @if ($file)
                                        {{-- only if file is truthy --}}
                                        @php
                                        $exists = Storage::disk('s3')->exists($file);
                                        $url = $exists ? Storage::disk('s3')->url($file) : '#';
                                        $fileName = basename($file);
                                        $fileSize = $exists
                                        ? round(Storage::disk('s3')->size($file) / 1024) . ' KB'
                                        : '--';
                                        $extension = strtolower(
                                        pathinfo($file, PATHINFO_EXTENSION),
                                        );
                                        $isImage =
                                        $exists &&
                                        in_array($extension, [
                                        'jpg',
                                        'jpeg',
                                        'png',
                                        'webp',
                                        'gif',
                                        ]);
                                        @endphp

                                        <div class="col-md-6">
                                            <div
                                                class="border rounded p-3 d-flex justify-content-between align-items-center flex-column">
                                                @if ($isImage)
                                                <a href="{{ $url }}" target="_blank">
                                                    <img src="{{ $url }}" alt="{{ $fileName }}"
                                                        style="max-width:100px; max-height:80px; border-radius:6px; margin-bottom:6px;">
                                                </a>
                                                @else
                                                <i class="fa fa-file fa-2x text-secondary mb-2"></i>
                                                @endif

                                                <div class="text-center w-100">
                                                    <div class="fw-semibold">{{ $fileName }}</div>
                                                    <small class="text-muted">{{ $fileSize }}</small>
                                                    @if ($exists)
                                                    <div>
                                                        <a href="{{ $url }}" download="{{ $fileName }}">
                                                            <i class="fa fa-download text-muted"></i>
                                                        </a>
                                                    </div>
                                                    @endif
                                                </div>

                                            </div>
                                        </div>
                                        @endif
                                        @endforeach
                                    </div>
                                </div>
                                {{-- ACTIVITY LOG --}}
                                {{-- CHAT INTERFACE --}}
                                <div class="chat-box">
                                    <div class="chat-header">
                                        <div class="chat-avatar" style="background-color: var(--black); color: var(--yellow);">
                                            <i class="fa fa-comments"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-0 fw-bold">Live Conversation</h6>
                                            <small class="text-muted">Direct line with the user</small>
                                        </div>
                                    </div>

                                    {{-- Messages Container --}}
                                    <div id="message-container" class="chat-messages">
                                        {{-- Messages will load here via AJAX --}}
                                        <div class="text-center text-muted py-4">
                                            <div class="spinner-border spinner-border-sm me-2" role="status"></div>
                                            Loading messages...
                                        </div>
                                    </div>

                                    {{-- Send Message Form --}}
                                    <div class="chat-input-area">
                                        <form id="messageForm"
                                            action="{{ route('superadmin.tickets.send-message', ['id' => $ticket->id, 'type' => $type]) }}"
                                            method="POST" enctype="multipart/form-data">
                                            @csrf
                                            <input type="hidden" id="ticket_id" value="{{ $ticket->id }}">
                                            <input type="file" id="file" name="file" accept="image/*,.pdf,.doc,.docx"
                                                hidden>

                                            <div class="chat-input-wrapper">
                                                <textarea id="message" name="message" rows="1"
                                                    class="form-control chat-textarea"
                                                    placeholder="Type your message here..."
                                                    oninput="this.style.height = ''; this.style.height = Math.min(this.scrollHeight, 120) + 'px'"></textarea>

                                                <div class="chat-actions">
                                                    <button type="button" class="chat-btn chat-btn-attach"
                                                        onclick="document.getElementById('file').click()"
                                                        title="Attach File">
                                                        <i class="fa fa-paperclip"></i>
                                                    </button>
                                                    <button type="submit" class="chat-btn chat-btn-send"
                                                        title="Send Message">
                                                        <i class="fa fa-paper-plane"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            <div id="file-name-display" class="mt-2 small text-muted px-3"
                                                style="display: none;"></div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="ticket-information-right-box">
                    <div class="ticket-info-wrapper">
                        <div class="ticket-detail-box">
                            <div class="card">
                                <div class="detail-card-box">
                                    <h6 class="fw-semibold mb-3" style="font-size: 14px;">Details</h6>

                                    <ul class="detail-list-unstyled">
                                        <li>
                                            <span class="list-left-text">Assigned to</span>
                                            <span class="list-right-text">{{
                                                $ticket->assignedEmployee->full_name ?? 'Unassigned' }}</span>
                                        </li>
                                        <li>
                                            <span class="list-left-text">Category</span>
                                            <span class="list-right-text">{{ $ticket->category_id ??
                                                '----' }}</span>
                                        </li>
                                        <li>
                                            <span class="list-left-text">Type</span>
                                            <span class="list-right-text">{{ $ticket->type }}</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="ticket-detail-box">
                            <div class="card">
                                <div class="detail-card-box">
                                    <h6 class="fw-semibold mb-3" style="font-size: 14px;">Custom Fields</h6>
                                      <ul class="detail-list-unstyled">
                                        <li class="mb-3">
                                            <span class="list-left-text">Business
                                                Impact</span>
                                            <span class="list-right-text">{{
                                                ucwords($ticket->bussiness_impact) ?: '----' }}</span>
                                        </li>
                                        <li class="mb-3">
                                            <span class="list-left-text">Expected
                                                Resol.</span>
                                            <span class="list-right-text">{{
                                                $ticket->expected_resolution_time ?: '----' }}</span>
                                        </li>
                                        <li class="mb-0">
                                            <span class="list-left-text">Notes</span>
                                            <span class="list-right-text">{{ $ticket->additional_note
                                                ?: '----' }}</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                         <div class="ticket-detail-box">
                             <div class="card">
                                <div class="detail-card-box">
                                    <h6 class="fw-semibold mb-3">Timeline</h6>
                                    <div class="d-flex justify-content-between">
                                        <span class="text-muted" style="font-size: 14px;">Created</span>
                                        <span style="font-size: 14px;">{{ $ticket->created_at->format('d M Y, g:i A') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endsection

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {

            let ticketId = $('#ticket_id').val();

            loadMessages();

            // console.log(loadMessages());

            function loadMessages() {
                $.get("{{ route('superadmin.tickets.get-messages', ['id' => $ticket->id, 'type' => $type]) }}",
                    function(data) {

                        $('#message-container').html('');

                        data.forEach(function(msg) {
                            let date = new Date(msg.created_at);
                            let formattedTime = date.toLocaleString('en-IN', {
                                hour: '2-digit',
                                minute: '2-digit'
                            });
                            let formattedDate = date.toLocaleString('en-IN', {
                                day: '2-digit',
                                month: 'short'
                            });

                            // Super Admin is 'super_admin'. If sender is super_admin, it's outgoing.
                            let isOutgoing = msg.sender_type === 'super_admin';
                            let msgClass = isOutgoing ? 'outgoing' : 'incoming';
                            let avatarText = isOutgoing ? 'SA' : 'U';

                            let imageHtml = '';
                            if (msg.fileUrls && msg.fileUrls.length > 0) {
                                msg.fileUrls.forEach(function(url) {
                                    imageHtml += `
                                    <div class="mt-2">
                                        <a href="${url}" target="_blank">
                                            <img src="${url}" class="chat-image-preview" alt="Attachment" onerror="this.style.display='none'">
                                        </a>
                                        <div class="mt-1"><a href="${url}" target="_blank" class="text-white text-decoration-underline" style="font-size: 11px;">View File</a></div>
                                    </div>
                                `;
                                });
                            }

                            let messageText = msg.message ? msg.message.replace(/\n/g, '<br>') : '';

                            $('#message-container').append(`
                            <div class="chat-msg ${msgClass}">
                                <div class="chat-avatar">${avatarText}</div>
                                <div class="d-flex flex-column">
                                    <div class="chat-bubble">
                                        ${messageText}
                                        ${imageHtml}
                                    </div>
                                    <div class="chat-meta">
                                        <span>${formattedDate}, ${formattedTime}</span>
                                        ${isOutgoing ? '<i class="fa fa-check-double ms-1"></i>' : ''}
                                    </div>
                                </div>
                            </div>
                        `);
                        });

                        $('#message-container').scrollTop(
                            $('#message-container')[0].scrollHeight
                        );
                    });
            }

            $('#messageForm').submit(function(e) {
                e.preventDefault();

                let formData = new FormData(this);

                $.ajax({
                    url: "{{ route('superadmin.tickets.send-message', ['id' => $ticket->id, 'type' => $type]) }}",
                    method: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,

                    success: function() {
                        $('#message').val('');
                        $('#message').css('height', 'auto');
                        $('#file').val('');
                        $('#file-name-display').hide().text('');
                        loadMessages();
                    },
                    error: function(xhr) {
                        console.log(xhr.responseText);
                        alert('Error: ' + xhr.status);
                    }
                });
            });
            // File attachment display
            $('#file').change(function() {
                if (this.files && this.files.length > 0) {
                    $('#file-name-display').show().html('<i class="fa fa-paperclip me-1"></i> ' + this
                        .files[0].name);
                } else {
                    $('#file-name-display').hide();
                }
            });

            // Enter to submit (Shift+Enter for new line)
            $('#message').keypress(function(e) {
                if (e.which === 13 && !e.shiftKey) {
                    e.preventDefault();
                    if ($('#message').val().trim() !== '' || $('#file').val() !== '') {
                        $('#messageForm').submit();
                    }
                }
            });

        });
    </script>
