@extends('layouts.main_layout')
@section('content')
    @production
        <p>I'm on a Production Environment</p>
    @else
        <p>I'm not on a Production Environment</p>
    @endproduction

    @env(['local', 'development'])
        <p>I'm on the {{ env('APP_ENV') }} environment</p>
    @endenv

    {{-- form with validation errors --}}
    <form action="{{ route('submit') }}" method="post">
        @csrf

        <div>
            <input type="text" name="name">
            @error('name')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
        <div>
            <input type="text" name="country">
            @error('country')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit">Submit</button>

    </form>
@endsection
