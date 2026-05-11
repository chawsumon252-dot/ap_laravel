@extends('layout')
@section('content')
    <h3>About Page</h3>
    @foreach($data as $value)
        {{ $value}}
    @endforeach
@endsection
