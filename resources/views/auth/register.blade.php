@extends('app')

@section('content')
<form action="{{ route('auth.register') }}" method="POST">
    @csrf
    <div>
        <label for="name" class="form-label">Name</label>
        <input type="email" class="form-control" id="name" name="name">
        @if ($errors->has('name'))
        <span>{{ $errors->first('name') }}</span>
        @endif
    </div>
    <div class="mb-3">
        <label for="email" class="form-label">Email address</label>
        <input type="email" class="form-control" id="email" name="email" aria-describedby="emailHelp">
        @if ($errors->has('email'))
        <span>{{ $errors->first('email') }}</span>
        @endif
    </div>
    <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" class="form-control" id="password" name="password">
        @if ($errors->has('password'))
        <span>{{ $errors->first('password') }}</span>
        @endif
    </div>
    <button type="submit" class="btn btn-primary">Sign up</button>
</form>
@endsection