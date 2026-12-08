@extends('layouts.admin')

@section('title', 'Dispute Details')
@section('page-title', 'Dispute Details')
@section('page-sub', $dispute->reference_number . ' - ' . $dispute->subject)

@section('content')

<style>
  .dispute-detail-box{
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 18px;
  }
  @media(max-width:767px){
    .dispute-detail-box{
         grid-template-columns: 1fr;
    }
  }

</style>

<div class="page-hdr">
  <div class="page-hdr-left">
    <h1>Dispute Details</h1>
    <p>{{ $dispute->reference_number }}</p>
  </div>
  <a href="{{ route($panel.'.disputes.index') }}" class="btn btn-outline">← Back to Disputes</a>
</div>

<div class="dispute-detail-box">
  <div class="card">
    <div class="card-hdr">
      <span class="card-hdr-title">Dispute Information</span>
      <span class="badge {{ $dispute->status === 'resolved' ? 'badge-green' : ($dispute->status === 'open' ? 'badge-yellow' : 'badge-orange') }}">
        {{ ucfirst(str_replace('_', ' ', $dispute->status)) }}
      </span>
    </div>
    <div class="card-body">
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:20px;">
        <div>
          <div style="font-size:11px;font-weight:700;text-transform:uppercase;color:var(--muted);margin-bottom:6px;">Reference</div>
          <div style="font-size:14px;font-weight:600;">{{ $dispute->reference_number }}</div>
        </div>
        <div>
          <div style="font-size:11px;font-weight:700;text-transform:uppercase;color:var(--muted);margin-bottom:6px;">Type</div>
          <div><span class="badge badge-blue">{{ ucfirst($dispute->type) }}</span></div>
        </div>
        <div>
          <div style="font-size:11px;font-weight:700;text-transform:uppercase;color:var(--muted);margin-bottom:6px;">Raised Date</div>
          <div>{{ $dispute->raised_at?->format('d M Y, h:i A') ?? 'N/A' }}</div>
        </div>
        <div>
          <div style="font-size:11px;font-weight:700;text-transform:uppercase;color:var(--muted);margin-bottom:6px;">Resolved Date</div>
          <div>{{ $dispute->resolved_at?->format('d M Y, h:i A') ?? 'Not Resolved' }}</div>
        </div>
      </div>

      <div style="margin-bottom:20px;">
        <div style="font-size:11px;font-weight:700;text-transform:uppercase;color:var(--muted);margin-bottom:6px;">Subject</div>
        <div style="font-size:14px;font-weight:600;">{{ $dispute->subject }}</div>
      </div>

      <div style="margin-bottom:20px;">
        <div style="font-size:11px;font-weight:700;text-transform:uppercase;color:var(--muted);margin-bottom:6px;">Description</div>
        <div style="font-size:13px;line-height:1.6;white-space:pre-wrap;">{{ $dispute->description }}</div>
      </div>

      @if($dispute->resolution_notes)
      <div>
        <div style="font-size:11px;font-weight:700;text-transform:uppercase;color:var(--muted);margin-bottom:6px;">Resolution Notes</div>
        <div style="font-size:13px;line-height:1.6;white-space:pre-wrap;background:var(--g1);padding:12px;border-radius:8px;">{{ $dispute->resolution_notes }}</div>
      </div>
      @endif
    </div>
  </div>

  <div>
    <div class="card">
      <div class="card-hdr">
        <span class="card-hdr-title">Employee Details</span>
      </div>
      <div class="card-body">
        <div style="text-align:center;margin-bottom:16px;">
          <div style="width:60px;height:60px;border-radius:50%;background:var(--y);display:inline-flex;align-items:center;justify-content:center;font-weight:800;font-size:22px;font-family:'Syne',sans-serif;">
            {{ $dispute->employee->initials ?? 'U' }}
          </div>
        </div>
        <div style="text-align:center;">
          <div style="font-weight:700;font-size:16px;">{{ $dispute->employee->full_name ?? ''}}</div>
          <div style="font-size:12px;color:var(--muted);margin-top:4px;">{{ $dispute->employee->position ?? '' }}</div>
          <div style="font-size:12px;color:var(--muted);">{{ $dispute->employee->department ?? '' }}</div>
        </div>
      </div>
    </div>

    @if($editPermission === true && $dispute->status !== 'resolved')
    <div class="card" style="margin-top:18px;">
      <div class="card-hdr">
        <span class="card-hdr-title">Update Status</span>
      </div>
      <div class="card-body">
        
        <form method="POST" action="{{ route($panel.'.disputes.update', $dispute) }}">
          @csrf
          @method('PUT')
          <div class="field" style="margin-bottom:12px;">
            <label class="lbl">Status</label>
            <select name="status" required>
              <option value="open" {{ $dispute->status === 'open' ? 'selected' : '' }}>Open</option>
              <option value="under_review" {{ $dispute->status === 'under_review' ? 'selected' : '' }}>Under Review</option>
              <option value="resolved" {{ $dispute->status === 'resolved' ? 'selected' : '' }}>Resolved</option>
              <option value="escalated" {{ $dispute->status === 'escalated' ? 'selected' : '' }}>Escalated</option>
            </select>
          </div>
          <div class="field" style="margin-bottom:12px;">
            <label class="lbl">Resolution Notes</label>
            <textarea name="resolution_notes" rows="3" placeholder="Add resolution notes...">{{ old('resolution_notes', $dispute->resolution_notes) }}</textarea>
          </div>
          <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center;">Update Dispute</button>
        </form>
      </div>
    </div>
    @endif
  </div>
</div>
@endsection
