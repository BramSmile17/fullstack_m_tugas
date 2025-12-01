@extends('layouts/app')

@section('content')

<!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">
        <i class="fas fa-tachometer-alt mr-2"></i>
        {{ $title }}
    </h1>

    <div class="row">

        @if (auth()->user()->jabatan=='Admin')

        <!-- Total User -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                TOTAL USER
                            </div>
                            <hr class="border-2 border-dark">
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalUser }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Admin -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-dark shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-dark text-uppercase mb-1">
                                TOTAL ADMIN
                            </div>
                            <hr class="border-2 border-dark">
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalAdmin }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Karyawan -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                TOTAL KARYAWAN
                            </div>
                            <hr class="border-2 border-dark">
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalKaryawan }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Karyawan yang Ditugaskan -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                TOTAL KARYAWAN YANG DITUGASKAN
                            </div>
                            <hr class="border-2 border-dark">
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalDitugaskan }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- <!-- Kuota dan Sisa Kuota Pelatihan Etos Kerja Sesi 1 -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-dark shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div><h5><i class="fas fa-tasks fa-2x text-gray-250"></i>&nbsp; ETOS KERJA - SESI 1</h5></div>
                            <hr class="border-2 border-dark">
                            <div class="font-weight-bold text-dark text-uppercase mb-1"><small>KUOTA = {{ $kuota_Etos_Sesi1 }}</small></div>
                            <div class="font-weight-bold text-dark text-uppercase mb-1"><small>TOTAL PESERTA = {{ $peserta_Etos_Sesi1 }}</small></div>
                            <div class="font-weight-bold text-dark text-uppercase mb-1"><small>SISA KUOTA = {{ $sisaKuota_Etos_Sesi1 }}</small></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kuota dan Sisa Kuota Pelatihan Etos Kerja Sesi 2 -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-dark shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div><h5><i class="fas fa-tasks fa-2x text-gray-250"></i>&nbsp; Professional Design Presentation Workshop - SESI 2</h5></div>
                            <hr class="border-2 border-dark">
                            <div class="font-weight-bold text-dark text-uppercase mb-1"><small>KUOTA = {{ $kuota_Etos_Sesi1 }}</small></div>
                            <div class="font-weight-bold text-dark text-uppercase mb-1"><small>TOTAL PESERTA = {{ $peserta_Etos_Sesi1 }}</small></div>
                            <div class="font-weight-bold text-dark text-uppercase mb-1"><small>SISA KUOTA = {{ $sisaKuota_Etos_Sesi1 }}</small></div>
                        </div>
                    </div>
                </div>
            </div>
        </div> --}}

        <!-- Total Karyawan Belum Ditugaskan -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">TOTAL KARYAWAN YANG BELUM DITUGASKAN
                            </div>
                            <hr class="border-2 border-dark">
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalBelumDitugaskan }}</div>
                            </div>
                        <div class="col-auto">
                            <i class="fas fa-user fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif
        
        @if (auth()->user()->jabatan == 'Karyawan' && auth()->user()->is_tugas == True)
            <!-- Total Karyawan Sudah Ditugaskan -->
            <div class="col-xl-6 col-md-6 mb-4">
                <div class="card border-left-success shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">STATUS</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    <span class="badge badge-success">SUDAH DITUGASKAN</span>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-times fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if (auth()->user()->jabatan == 'Karyawan' && auth()->user()->is_tugas == false)
            <!-- Total Karyawan Belum Ditugaskan -->
            <div class="col-xl-6 col-md-6 mb-4">
                <div class="card border-left-danger shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">STATUS</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    <span class="badge badge-danger">BELUM DITUGASKAN</span>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-times fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection

