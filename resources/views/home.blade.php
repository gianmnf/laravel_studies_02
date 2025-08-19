@extends('layouts.main_layout')
@section('content')
    @session('name')
        <h3>Session have the value {{ session('name') }} </h3>
    @endsession
@endsection