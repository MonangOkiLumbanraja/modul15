@extends('layouts.app')

@section('content')
<div class="container-sm my-4">
    <h4>My Profile</h4>
    <hr>
    <div class="row mb-2">
        <div class="col-md-3 fw-bold">Nama</div>
        <div class="col-md-9">{{ Auth::user()->name }}</div>
    </div>
    <div class="row mb-2">
        <div class="col-md-3 fw-bold">Email</div>
        <div class="col-md-9">{{ Auth::user()->email }}</div>
    </div>
</div>
@endsection
