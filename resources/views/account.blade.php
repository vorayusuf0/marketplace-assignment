@extends('layout')
@section('title',$mode==='login'?'Log in':'Create an account')
@section('content')
<section class="panel small"><h1>@yield('title')</h1>@include('errors-list')
<form action="{{ route($mode) }}" method="post">@csrf
@if($mode==='register')<label>Name<input class="field" name="name" required value="{{ old('name') }}" autocomplete="name"></label>@endif
<label>Email<input class="field" name="email" type="email" required value="{{ old('email') }}" autocomplete="email"></label>
<label>Password<input class="field" name="password" type="password" required autocomplete="{{ $mode==='login'?'current-password':'new-password' }}"></label>
@if($mode==='register')<label>Confirm password<input class="field" name="password_confirmation" required type="password" autocomplete="new-password"></label>@endif
<button class="button">@yield('title')</button></form>
@if($mode==='login')New to Nearby? <a class="under" href="{{ route('register') }}">Create an account</a>@else Already registered? <a class="under" href="{{ route('login') }}">Log in</a>@endif</section>@endsection
