@extends('layouts.main_layout')
@section('content')

{{-- empty --}}
@empty($value)
    <p>NOT FOUND</p>
@else
    <p>EXISTS</p>
@endempty

{{-- isset --}}
@isset($values)
    <p>THE VARIABLE EXISTS</p>
@else
    <p>THE VARIABLE DOESN'T EXIST</p>
@endisset

{{-- unless --}}
@unless($value != 100)
    <p>OK!!!</p>
@endunless

@endsection