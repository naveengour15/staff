@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Add Holiday</h2>

    <form action="{{ route('holidays.store') }}" method="POST">
        @csrf

        <input type="text" name="title" placeholder="Title" class="form-control mb-2" required>

        <input type="date" name="date" class="form-control mb-2" required>

        <textarea name="description" placeholder="Description" class="form-control mb-2"></textarea>

        <label>
            <input type="checkbox" name="is_optional"> Optional Holiday
        </label>

        <br><br>
        <button class="btn btn-success">Save</button>
    </form>
</div>
@endsection