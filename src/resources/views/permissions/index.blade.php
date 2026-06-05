@extends('layouts.admin')

@section('title', 'Izin (Permissions)')
@section('page-title', 'Manajemen Izin Sistem')
@section('breadcrumb-active', 'Izin')

@push('css')
    <link href="{{ asset('assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/libs/sweetalert2/sweetalert2.min.css') }}" rel="stylesheet" type="text/css" />
@endpush

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="card-title">Daftar Izin Akses</h4>
                        @can('permission-create')
                            <button type="button" class="btn btn-primary" id="createNewPermission">
                                <i class="mdi mdi-plus me-1"></i> Tambah Izin
                            </button>
                        @endcan
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive pb-2">
                        <table id="permission-table" class="table table-bordered nowrap w-100">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Izin</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Permission Modal -->
    <div class="modal fade" id="permissionModal" tabindex="-1" aria-labelledby="permissionModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="permissionModalLabel">Form Izin</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="permissionForm">
                    @csrf
                    <input type="hidden" name="permission_id" id="permission_id">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Izin</label>
                            <input type="text" class="form-control" id="name" name="name" required placeholder="Contoh: user-list">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-primary" id="saveBtn">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script src="{{ asset('assets/libs/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>

    <script>
        $(document).ready(function() {
            var table = $('#permission-table').DataTable({
                processing: true,
                serverSide: true,
                scrollX: true,
                ajax: "{{ route('permissions.index') }}",
                language: {
                    url: "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
                },
                columns: [
                    {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
                    {data: 'name', name: 'name'},
                    {data: 'action', name: 'action', orderable: false, searchable: false},
                ]
            });

            $('#createNewPermission').click(function() {
                $('#permission_id').val('');
                $('#permissionForm').trigger("reset");
                $('#permissionModalLabel').html("Tambah Izin Baru");
                $('#permissionModal').modal('show');
            });

            $('body').on('click', '.editPermission', function() {
                var permission_id = $(this).data('id');
                $.get("{{ route('permissions.index') }}" + '/' + permission_id + '/edit', function(data) {
                    $('#permissionModalLabel').html("Edit Data Izin");
                    $('#permissionModal').modal('show');
                    $('#permission_id').val(data.id);
                    $('#name').val(data.name);
                })
            });

            $('#permissionForm').submit(function(e) {
                e.preventDefault();
                var id = $('#permission_id').val();
                var url = id ? "{{ url('permissions') }}/" + id : "{{ route('permissions.store') }}";
                
                $.ajax({
                    url: url,
                    type: "POST",
                    data: $(this).serialize() + (id ? "&_method=PUT" : ""),
                    dataType: 'json',
                    success: function(data) {
                        $('#permissionForm').trigger("reset");
                        $('#permissionModal').modal('hide');
                        table.draw();
                        Swal.fire('Berhasil', data.success, 'success');
                    },
                    error: function(data) {
                        Swal.fire('Error', 'Terjadi kesalahan sistem!', 'error');
                    }
                });
            });

            $('body').on('click', '.deletePermission', function() {
                var permission_id = $(this).data("id");
                Swal.fire({
                    title: 'Apakah anda yakin?',
                    text: "Data yang dihapus tidak dapat dikembalikan!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            type: "DELETE",
                            url: "{{ url('permissions') }}/" + permission_id,
                            data: {
                                _token: "{{ csrf_token() }}"
                            },
                            success: function(data) {
                                table.draw();
                                Swal.fire('Terhapus!', data.success, 'success');
                            },
                            error: function(data) {
                                Swal.fire('Error', 'Gagal menghapus data!', 'error');
                            }
                        });
                    }
                });
            });
        });
    </script>
@endpush
