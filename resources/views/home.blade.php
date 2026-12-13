@extends('layouts.app')

@section('content')
    @include('default')

    <div class="container mt-4">
        <div class="row g-4">
            <div class="col-lg-7">
                <div class="card h-100">
                    <div class="card-header">
                        <h5 class="mb-0">Jumlah Karyawan per Posisi</h5>
                    </div>
                    <div class="card-body">
                        <canvas
                            id="employeeChart"
                            data-labels='@json($positionLabels)'
                            data-counts='@json($employeeCounts)'
                            style="max-height: 350px;">
                        </canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="card h-100">
                    <div class="card-header">
                        <h5 class="mb-0">Jumlah Karyawan per Kelompok Umur</h5>
                    </div>
                    <div class="card-body d-flex align-items-center justify-content-center">
                        <canvas
                            id="ageChart"
                            data-labels='@json($ageLabels)'
                            data-counts='@json($ageCounts)'
                            style="max-height: 320px;">
                        </canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
