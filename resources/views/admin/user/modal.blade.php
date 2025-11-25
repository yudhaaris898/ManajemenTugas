<!-- Modal -->
<div class="modal fade" id="exampleModal{{ $user->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
                    <div class="col-3">
                        Nama
                    </div>
                    <div class="col-9">
                        : {{ $user->nama }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-3">
                        Email
                    </div>
                    <div class="col-9">
                        : {{ $user->email }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-3">
                        Jabatan
                    </div>
                    <div class="col-9">
                        : {{ $user->jabatan }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-3">
                        Status
                    </div>
                    <div class="col-9">
                        :
                        @if ($user->is_tugas == false)
                        <span class="badge badge-danger">
                            Belum Ditugaskan
                        </span>
                        @else
                        <span class="badge badge-info">
                            Sudah Ditugaskan
                        </span>
                        @endif
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    <span class="fas fa-times mr-1"></span>
                    Tutup</button>
                <form action="{{ route('userDestroy', $user->id) }}" method="post">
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