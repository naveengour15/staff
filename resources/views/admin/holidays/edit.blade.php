@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Holiday</h2>

    <form action="{{ route('holidays.update', $holiday) }}" method="POST">
        @csrf
        @method('PUT')

        <input type="text" name="title" value="{{ $holiday->title }}" class="form-control mb-2" required>

        <input type="date" name="date" value="{{ $holiday->date }}" class="form-control mb-2" required>

        <textarea name="description" class="form-control mb-2">{{ $holiday->description }}</textarea>

        <label>
            <input type="checkbox" name="is_optional" {{ $holiday->is_optional ? 'checked' : '' }}>
            Optional Holiday
        </label>

        <br><br>
        <button class="btn btn-primary">Update</button>
    </form>
</div>
@endsection