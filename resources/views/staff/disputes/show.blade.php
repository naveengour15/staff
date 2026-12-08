@extends('layouts.admin')

@section('title', 'Dispute Details - ' . $dispute->reference)
@section('page-title', 'Dispute Details')
@section('page-sub', $dispute->reference)

@section('content')
<div class="page-hdr">
  <div class="page-hdr-left">
    <h1>Dispute Details</h1>
    <p>{{ $dispute->reference }}</p>
  </div>
  <a href="{{ route('staff.disputes.index') }}" class="btn btn-outline">← Back to Disputes</a>
</div>

<div class="card">
  <div class="card-hdr">
    <span class="card-hdr-title">Dispute Information</span>
  </div>
  <div class="card-body">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:24px;">
      <div>
        <div style="font-size:12px;color:var(--muted);text-transform:uppercase;margin-bottom:4px;">Reference Number</div>
        <div style="font-weight:600;font-size:16px;"><code>{{ $dispute->reference }}</code></div>
      </div>
      <div>
        <div style="font-size:12px;color:var(--muted);text-transform:uppercase;margin-bottom:4px;">Status</div>
        <div>
          @if($dispute->status === 'open')
            <span class="badge badge-yellow">📂 Open</span>
          @elseif($dispute->status === 'under_review')
            <span class="badge badge-blue">🔍 Under Review</span>
          @elseif($dispute->status === 'resolved')
            <span class="badge badge-green">✅ Resolved</span>
          @elseif($dispute->status === 'escalated')
            <span class="badge badge-red">⬆️ Escalated</span>
          @endif
        </div>
      </div>
      <div>
        <div style="font-size:12px;color:var(--muted);text-transform:uppercase;margin-bottom:4px;">Type</div>
        <div><span class="badge badge-blue">{{ ucfirst(str_replace('_', ' ', $dispute->type)) }}</span></div>
      </div>
      <div>
        <div style="font-size:12px;color:var(--muted);text-transform:uppercase;margin-bottom:4px;">Raised On</div>
        <div style="font-weight:600;">{{ $dispute->raised_at->format('d M Y, h:i A') }}</div>
      </div>
      <div>
        <div style="font-size:12px;color:var(--muted);text-transform:uppercase;margin-bottom:4px;">Assigned To</div>
        <div style="font-weight:600;">{{ $dispute->assignee->name ?? 'Not Assigned Yet' }}</div>
      </div>
      @if($dispute->resolved_at)
      <div>
        <div style="font-size:12px;color:var(--muted);text-transform:uppercase;margin-bottom:4px;">Resolved On</div>
        <div style="font-weight:600;">{{ $dispute->resolved_at->format('d M Y, h:i A') }}</div>
      </div>
      @endif
    </div>

    <div style="margin-bottom:24px;">
      <div style="font-size:12px;color:var(--muted);text-transform:uppercase;margin-bottom:8px;">Subject</div>
      <div style="font-weight:600;font-size:18px;">{{ $dispute->subject }}</div>
    </div>

    <div style="margin-bottom:24px;">
      <div style="font-size:12px;color:var(--muted);text-transform:uppercase;margin-bottom:8px;">Description</div>
      <div style="padding:16px;background:var(--bg);border-radius:8px;line-height:1.6;">
        {{ $dispute->description }}
      </div>
    </div>

    @if($dispute->resolution_notes)
    <div style="padding:16px;border:2px solid var(--green);border-radius:8px;background:rgba(16,185,129,0.05);">
      <div style="font-size:12px;color:var(--muted);text-transform:uppercase;margin-bottom:8px;">Resolution Notes</div>
      <div style="line-height:1.6;">
        {{ $dispute->resolution_notes }}
      </div>
    </div>
    @endif
  </div>
</div>
@endsection
