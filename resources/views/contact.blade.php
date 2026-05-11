@extends('layout')
@section('content')
    <h3>Contact Page</h3>
    @foreach($data as $value)
        {{ $value}}
    @endforeach
@endsection
