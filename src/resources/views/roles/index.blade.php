@extends('layouts.admin')

@section('title', 'Role & Hak Akses')
@section('page-title', 'Manajemen Hak Akses')
@section('breadcrumb-active', 'Role')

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
                        <h4 class="card-title">Daftar Role</h4>
                        @can('role-create')
                            <button type="button" class="btn btn-primary" id="createNewRole">
                                <i class="mdi mdi-plus me-1"></i> Tambah Role
                            </button>
                        @endcan
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="role-table" class="table table-bordered nowrap w-100">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Role</th>
                                    <th>Izin (Permissions)</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Role Modal -->
    <div class="modal fade" id="roleModal" tabindex="-1" aria-labelledby="roleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="roleModalLabel">Form Role</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="roleForm">
                    @csrf
                    <input type="hidden" name="role_id" id="role_id">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Role</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Daftar Izin (Permissions)</label>
                            <div class="row">
                                @foreach($permissions as $permission)
                                    <div class="col-md-3">
                                        <div class="form-check">
                                            <input class="form-check-input perm-checkbox" type="checkbox" name="permissions[]" 
                                                   id="perm_{{ $permission->id }}" value="{{ $permission->name }}">
                                            <label class="form-check-label" for="perm_{{ $permission->id }}">{{ $permission->name }}</label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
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
            var table = $('#role-table').DataTable({
                processing: true,
                serverSide: true,
                scrollX: true,
                ajax: "{{ route('roles.index') }}",
                language: {
                    url: "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
                },
                columns: [
                    {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
                    {data: 'name', name: 'name'},
                    {data: 'permissions', name: 'permissions'},
                    {data: 'action', name: 'action', orderable: false, searchable: false},
                ]
            });

            $('#createNewRole').click(function() {
                $('#role_id').val('');
                $('#roleForm').trigger("reset");
                $('#roleModalLabel').html("Tambah Role Baru");
                $('.perm-checkbox').prop('checked', false);
                $('#roleModal').modal('show');
            });

            $('body').on('click', '.editRole', function() {
                var role_id = $(this).data('id');
                $.get("{{ route('roles.index') }}" + '/' + role_id + '/edit', function(data) {
                    $('#roleModalLabel').html("Edit Data Role");
                    $('#roleModal').modal('show');
                    $('#role_id').val(data.role.id);
                    $('#name').val(data.role.name);
                    
                    $('.perm-checkbox').prop('checked', false);
                    data.rolePermissions.forEach(function(permName) {
                        $('input[value="' + permName + '"]').prop('checked', true);
                    });
                })
            });

            $('#roleForm').submit(function(e) {
                e.preventDefault();
                var id = $('#role_id').val();
                var url = id ? "{{ url('roles') }}/" + id : "{{ route('roles.store') }}";
                
                $.ajax({
                    url: url,
                    type: "POST",
                    data: $(this).serialize() + (id ? "&_method=PUT" : ""),
                    dataType: 'json',
                    success: function(data) {
                        $('#roleForm').trigger("reset");
                        $('#roleModal').modal('hide');
                        table.draw();
                        Swal.fire('Berhasil', data.success, 'success');
                    },
                    error: function(data) {
                        Swal.fire('Error', 'Terjadi kesalahan sistem!', 'error');
                    }
                });
            });

            $('body').on('click', '.deleteRole', function() {
                var role_id = $(this).data("id");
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
                            url: "{{ url('roles') }}/" + role_id,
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
