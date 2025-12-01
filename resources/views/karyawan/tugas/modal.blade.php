  <!-- Modal Delete-->
  <div class="modal fade" id="modalTugasDestroy{{ $item->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header bg-danger text-white">
          <h5 class="modal-title" id="exampleModalLabel">Hapus {{ $title }} ?</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true" class="text-white">&times;</span>
          </button>
        </div>
        <div class="modal-body text-left">

            <div class="row">
                <div class="col-6">
                    No
                </div>
                <div class="col-6">
                    : {{ $loop->iteration }}
                </div>
            </div>
            <div class="row">
                <div class="col-6">
                    Nama
                </div>
                <div class="col-6">
                    : {{ $item->user->nama }}
                </div>
            </div>
            <div class="row">
                <div class="col-6">
                    Email
                </div>
                <div class="col-6">
                    : 
                    <span class="badge badge-primary">{{ $item->user->email }}</span>
                </div>
            </div>
            <div class="row">
                <div class="col-6">
                    Tugas
                </div>
                <div class="col-6">
                    : 
                    
                      {{ $item->tugas }}
                    
                    
                </div>
            </div>

            <div class="row">
                <div class="col-6">
                    Tanggal Mulai
                </div>
                <div class="col-6">
                    : 
                    <span class="">
                      {{ $item->tanggal_mulai }}
                    </span>
                </div>
            </div>

                        <div class="row">
                <div class="col-6">
                    Tanggal Selesai
                </div>
                <div class="col-6">
                    : 
                    <span class="">
                      {{ $item->tanggal_selesai}}
                    </span>
                </div>
            </div>

        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary btn-sm " data-dismiss="modal">
            <i class="fas fa-times"></i>
            Close
          </button>
          <form action="{{ route('tugasDestroy', $item->id) }}" method="post">
            @csrf
            @method('delete')
            <button type="submit" class="btn btn-danger btn-sm">
              <i class="fas fa-trash"></i>
              Hapus
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>

    <!-- Modal Show Tugas-->
  <div class="modal fade" id="modalShowTugas{{ $item->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header bg-info text-white">
          <h5 class="modal-title" id="exampleModalLabel">Detail {{ $title }} </h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true" class="text-white">&times;</span>
          </button>
        </div>
        <div class="modal-body text-left">

            <div class="row">
                <div class="col-6">
                    Nama
                </div>
                <div class="col-6">
                    : {{ $item->user->nama }}
                </div>
            </div>
            <div class="row">
                <div class="col-6">
                    Email
                </div>
                <div class="col-6">
                    : 
                    <span class="badge badge-primary">
                      {{ $item->user->email }}
                    </span>
                    
                </div>
            </div>
            <div class="row">
                <div class="col-6">
                    Jabatan
                </div>
                <div class="col-6">
                    :
                    @if ($item->user->jabatan == 'Admin')
                      <span class="badge badge-dark">
                      {{ $item->jabatan }}
                      </span>
                    @else
                      <span class="badge badge-info">
                      {{ $item->user->jabatan }}
                      </span>      
                    @endif
                    
                </div>
            </div>
            <div class="row">
                <div class="col-6">
                    Status
                </div>
                <div class="col-6">
                    :
                    @if ($item->user->is_tugas == false)
                      <span class="badge badge-danger">
                      Belum Ditugaskan
                      </span>    
                    @else
                      <span class="badge badge-success">
                      Sudah Ditugaskan
                      </span>  
                    @endif
                </div>
            </div>

            <div class="row">
                <div class="col-6">
                    Tugas
                </div>
                <div class="col-6">
                    : 
                    <span class="">
                      {{ $item->tugas }}
                    </span>
                    
                </div>
            </div>

            <div class="row">
                <div class="col-6">
                    Tanggal Mulai
                </div>
                <div class="col-6">
                    : 
                    <span class="">
                      {{ $item->tanggal_mulai }}
                    </span>
                </div>
            </div>

            <div class="row">
                <div class="col-6">
                    Tanggal Selesai
                </div>
                <div class="col-6">
                    : 
                    <span class="">
                      {{ $item->tanggal_selesai }}
                    </span>
                    
                </div>
            </div>

        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary btn-sm " data-dismiss="modal">
            <i class="fas fa-times"></i>
            Close
          </button>

          </form>
        </div>
      </div>
    </div>
  </div>