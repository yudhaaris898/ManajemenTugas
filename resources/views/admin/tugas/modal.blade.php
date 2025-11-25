<!-- Modal Show -->
<div class="modal fade" id="modalTugasShow{{ $job->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title" id="exampleModalLabel">Detail {{ $title }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="text-white">&times;</span>
                </button>
            </div>
            <div class="modal-body text-left">
                <div class="row">
                    <div class="col-4">
                        Nama
                    </div>
                    <div class="col-8">
                        : {{ $job->user->nama }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-4">
                        Email
                    </div>
                    <div class="col-8">
                        : {{ $job->user->email }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-4">
                        Jabatan
                    </div>
                    <div class="col-8">
                        : {{ $job->user->jabatan }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-4">
                        Tugas
                    </div>
                    <div class="col-8">
                        : {{ $job->tugas }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-4">
                        Tanggal Mulai
                    </div>
                    <div class="col-8">
                        : {{ $job->tanggal_mulai->translatedFormat('d F Y') }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-4">
                        Tanggal Selesai
                    </div>
                    <div class="col-8">
                        : {{ $job->tanggal_selesai->translatedFormat('d F Y') }}
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    <span class="fas fa-times mr-1"></span>
                    Tutup</button>

            </div>
        </div>
    </div>
</div>

<!-- Modal Delete -->
<div class="modal fade" id="modalTugasDestroy{{ $job->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
                    <div class="col-4">
                        Nama
                    </div>
                    <div class="col-8">
                        : {{ $job->user->nama }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-4">
                        Tugas
                    </div>
                    <div class="col-8">
                        : {{ $job->tugas }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-4">
                        Tanggal Mulai
                    </div>
                    <div class="col-8">
                        : {{ $job->tanggal_mulai->translatedFormat('d F Y') }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-4">
                        Tanggal Selesai
                    </div>
                    <div class="col-8">
                        : {{ $job->tanggal_selesai->translatedFormat('d F Y') }}
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    <span class="fas fa-times mr-1"></span>
                    Tutup</button>
                <form action="{{ route('tugasDestroy', $job->id) }}" method="post">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <span class="fas fa-trash mr-1"></span>
                        Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>