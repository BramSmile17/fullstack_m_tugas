@extends('layouts/app')

@section('content')

<!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">
        <i class="fas fa-tasks mr-2"></i>
        {{ $title }}
    </h1>

    <div class="card">
        <div class="card-header justify-content-center justify-content-xl-between">
            <div class="mb-1 mr-1">
                
            </div>
            <div>
                @if (auth()->user()->is_tugas == true)
                    <a href="{{ route('tugasPdf') }}" class="btn btn-sm btn-danger" target="__blank">
                        <i class="fas fa-file-pdf mr-2"></i>
                        PDF
                    </a>
                @else
                    <div class="row">

                        <div class="col-12">
                            Status :
                            <span class="badge badge-danger">
                                Belum Ditugaskan
                            </span>
                        </div>
                    </div>
                    
                @endif
                
            </div>
        </div>
        
            
        @foreach ($tugas as $item)
        <div class="card-body">
            
            @if (auth()->user()->is_tugas == true)
                
                <div class="row">
                    <div class="col-2">
                        No
                    </div>
                    <div class="col-10">
                        : &nbsp; {{ $loop->iteration }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-2">
                        Nama
                    </div>
                    <div class="col-10">
                        : &nbsp; {{  $item->user->nama }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-2">
                        Email
                    </div>
                    <div class="col-10">
                        : &nbsp;
                        <span class="badge badge-primary">{{ $item->user->email }}</span>
                    </div>
                </div>
                <div class="row">
                    <div class="col-2">
                        Tugas
                    </div>
                    <div class="col-10">
                        : &nbsp;
                        <span class="">{{  $item->tugas }}</span>
                    </div>
                </div>
                <div class="row">
                    <div class="col-2">
                        Tanggal Mulai
                    </div>
                    <div class="col-10">
                        : &nbsp;
                        <span class="badge badge-info">{{  $item->tanggal_mulai }}</span>
                    </div>
                </div>
                <div class="row">
                    <div class="col-2">
                        Tanggal Selesai
                    </div>
                    <div class="col-10 mb-2">
                        : &nbsp;
                        <span class="badge badge-info">{{  $item->tanggal_selesai }}</span>
                    </div>
                </div>
                <div class="row">
                    <button class="btn btn-xl btn-danger" data-toggle="modal" data-target="#modalTugasDestroy{{ $item->id }}">
                        <i class="fas fa-trash">&nbsp; Selesai</i>
                    </button>
                    @include('karyawan/tugas/modal')
                </div>
                

            @else
                <div class="row">
                    <div class="col-6">
                        Status
                    </div>
                    <div class="col-6">
                        : 
                        <span class="badge badge-danger">
                            Belum Ditugaskan
                        </span>
                    </div>
                </div>
            @endif
              
        </div>
        @endforeach     
    </div>
 
@endsection