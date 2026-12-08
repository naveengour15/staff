@if($today_birth_days->count())
<div class="card border-0 shadow-sm mb-3">
    <div class="card-header bg-warning text-dark">
        <h5 class="mb-0">🎉 Today's Birthdays</h5>
    </div>

    <div class="card-body">
        @foreach($today_birth_days as $employee)
            <div class="d-flex align-items-center py-2 @if(!$loop->last) border-bottom @endif">
                <div class="me-3">
                    <h6 class="mb-1" ><span class="fs-3">🎂</span> {{ $employee->full_name }}  - {{ $employee->position }}</h6>                        
                </div>
            </div>
        @endforeach
    </div>
</div>
@endif