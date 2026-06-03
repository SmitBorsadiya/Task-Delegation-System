@extends('app')

@section('content')
<form action="{{ route('auth.login') }}" method="POST">
    @csrf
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
    <button type="submit" class="btn btn-primary">Login</button>
</form>
@endsection