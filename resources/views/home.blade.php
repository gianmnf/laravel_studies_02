@extends('layouts.main_layout')
@section('content')

{{-- switch --}}
@switch($value)
    @case(100)
        <h1>Value 100</h1>
        @break
    @case(200)
        <h1>Value 200</h1>
        @break
    @case(300)
        <h1>Value 300</h1>
        @break
    @default
        <h1>Other</h1>
        @break
@endswitch

@endsection