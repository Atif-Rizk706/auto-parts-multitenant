@extends('tenent::layouts.master')

@section('content')
    <h1>Hello World</h1>

    <p>Module: {!! config('tenent.name') !!}</p>
@endsection
