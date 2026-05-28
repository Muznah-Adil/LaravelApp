@extends('master')

@section('body')
<h1>Contact Page</h1>
@if ($email)
    {{ $email }}
@else
    No email address given
@endif
@endsection
