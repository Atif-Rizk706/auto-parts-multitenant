@extends('car::layouts.master')

@section('content')
    <h1>Hello World</h1>

    <p>Module: {!! config('car.name') !!}</p>
@endsection
