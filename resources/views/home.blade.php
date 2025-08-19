@extends('layouts.main_layout')
@section('content')

{{-- simple if instruction --}}
@if($value == 100)
    <h1>First Code Block</h1>
@endif

{{-- if else instruction --}}
@if($value != 100)
    <h1>First Code Block</h1>
@else
    <h1>Second Code Block</h1>
@endif

{{-- if elseif else endif instruction --}}
@if($value < 10)
    <p>First<p>
@elseif($value < 20)
    <p>Second<p>
@elseif($value > 50)
    <p>Third<p>
@elseif($value == 100)
    <p>Fourth<p>
@else
    <p>Another Value<p>
@endif

@endsection