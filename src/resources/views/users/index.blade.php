@extends('layouts.admin')

@section('title', 'Daftar User')
@section('page-title', 'Manajemen User')
@section('breadcrumb-active', 'User')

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
                        <h4 class="card-title">Daftar Pengguna</h4>
                        @can('user-create')
                            <button type="button" class="btn btn-primary" id="createNewUser">
                                <i class="mdi mdi-plus me-1"></i> Tambah User
                            </button>
                        @endcan
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="user-table" class="table table-bordered nowrap w-100" style="width: 100%;">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- User Modal -->
    <div class="modal fade" id="userModal" tabindex="-1" aria-labelledby="userModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="userModalLabel">Form Pengguna</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="userForm">
                    @csrf
                    <input type="hidden" name="user_id" id="user_id">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Alamat Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="mb-3" id="password_div">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password">
                            <small class="text-muted" id="password_help">Kosongkan jika tidak ingin mengubah password</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Role / Peran</label>
                            <div>
                                @foreach($roles as $role)
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input role-checkbox" type="checkbox" name="roles[]" 
                                               id="role_{{ $role->id }}" value="{{ $role->name }}">
                                        <label class="form-check-label" for="role_{{ $role->id }}">{{ $role->name }}</label>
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
            var table = $('#user-table').DataTable({
                processing: true,
                serverSide: true,
                scrollX: true,
                autoWidth: false,
                ajax: "{{ route('users.index') }}",
                language: {
                    url: "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
                },
                columns: [
                    {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
                    {data: 'name', name: 'name'},
                    {data: 'email', name: 'email'},
                    {data: 'roles', name: 'roles'},
                    {data: 'action', name: 'action', orderable: false, searchable: false},
                ]
            });

            $('#createNewUser').click(function() {
                $('#user_id').val('');
                $('#userForm').trigger("reset");
                $('#userModalLabel').html("Tambah User Baru");
                $('#password_help').hide();
                $('#password').attr('required', true);
                $('.role-checkbox').prop('checked', false);
                $('#userModal').modal('show');
            });

            $('body').on('click', '.editUser', function() {
                var user_id = $(this).data('id');
                $.get("{{ route('users.index') }}" + '/' + user_id + '/edit', function(data) {
                    $('#userModalLabel').html("Edit Data User");
                    $('#userModal').modal('show');
                    $('#user_id').val(data.user.id);
                    $('#name').val(data.user.name);
                    $('#email').val(data.user.email);
                    $('#password').val('');
                    $('#password').attr('required', false);
                    $('#password_help').show();
                    
                    $('.role-checkbox').prop('checked', false);
                    data.userRoles.forEach(function(roleName) {
                        $('input[value="' + roleName + '"]').prop('checked', true);
                    });
                })
            });

            $('#userForm').submit(function(e) {
                e.preventDefault();
                var id = $('#user_id').val();
                var url = id ? "{{ url('users') }}/" + id : "{{ route('users.store') }}";
                
                $.ajax({
                    url: url,
                    type: "POST",
                    data: $(this).serialize() + (id ? "&_method=PUT" : ""),
                    dataType: 'json',
                    success: function(data) {
                        $('#userForm').trigger("reset");
                        $('#userModal').modal('hide');
                        table.draw();
                        Swal.fire('Berhasil', data.success, 'success');
                    },
                    error: function(data) {
                        Swal.fire('Error', 'Terjadi kesalahan sistem!', 'error');
                    }
                });
            });

            $('body').on('click', '.deleteUser', function() {
                var user_id = $(this).data("id");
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
                            url: "{{ url('users') }}/" + user_id,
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
