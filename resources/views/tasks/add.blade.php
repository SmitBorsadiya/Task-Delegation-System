@extends('app')

@section('content')
<form action="{{isset($task) ? route('tasks.update', $task->id) : route('tasks.store') }}" method="POST">
    @csrf
    @if (isset($task))
    @method("PUT")
    @endif
    <div class="mb-3">
        <label for="title" class="form-label">Title</label>
        <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $task->title ?? '') }}">
        @if ($errors->has('title'))
        <span>{{ $errors->first('title') }}</span>
        @endif

    </div>
    <div class="mb-3">
        <label for="description" class="form-label">Description</label>
        <input type="text" class="form-control" id="description" name="description" value="{{ old('description', $task->description ?? '') }}">
        @if ($errors->has('description'))
        <span>{{ $errors->first('description') }}</span>
        @endif
    </div>

    <div class="mb-3">
        <label for="status" class="form-label">Status</label>
        <select id="status" name="status" class="form-select">
            @foreach ($status as $key => $val)
            <option value="{{ $key }}" {{ old('status', $task->status ?? '') == $key ? 'selected' : '' }}>
                {{ $val }}
            </option>
            @endforeach
        </select>
        @if ($errors->has('status'))
        <span>{{ $errors->first('status') }}</span>
        @endif
    </div>

    <div class="mb-3">
        <label for="assigned_to" class="form-label">Assignd To</label>
        <select id="assigned_to" name="assigned_to" class="form-select">
            @foreach ($users as $key => $user)
            <option value="{{ $key }}" {{ old('assigned_to', $task->assigned_to ?? '') == $key ? 'selected' : ''}}>
                {{ $user }}
            </option>
            @endforeach
        </select>
        @if ($errors->has('assigned_to'))
        <span>{{ $errors->first('assigned_to') }}</span>
        @endif
    </div>

    <button type="submit" class="btn btn-primary">{{ isset($task) ? 'Update Task' : 'Create Task'}}</button>
</form>
@endsection