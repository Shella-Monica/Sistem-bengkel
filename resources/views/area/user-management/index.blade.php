@extends('area._base')
@push('head')
@endpush
@section('content')
    <div class="mt-4 mb-3">
        <button class="btn shadow-sm btn-lg text-primary" style="background-color: white;" type="button" data-bs-toggle="modal" data-bs-target="#modal_add"><i class="fas fa-plus me-2"></i> Tambah Data</button>
    </div>
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="row p-0 g-3">
                <div class="col-lg-2 col-sm-6">
                    <input type="text" id="search_filter" class="form-control" placeholder="Cari User..." />
                </div>
            </div>
            <table class="table" id="user_table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th class="no-content">Aksi</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>


    {{-- Modal add --}}
    <div class="modal fade" id="modal_add" tabindex="-1" role="dialog" aria-labelledby="modal_addLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog " role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal_addLabel">Tambah User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                        <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                    </button>
                </div>
                <form id="form_add" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="mb-3 form-group">
                            <label class="form-label">Nama<span class="text-danger">*</span></label>
                            <input type="text" class="form-control" placeholder="ketik nama" name="name" id="name_add">
                            <div id="error_name_add" class="invalid-feedback"></div>
                        </div>
                        <div class="mb-3 form-group">
                            <label class="form-label">Username<span class="text-danger">*</span></label>
                            <input type="text" class="form-control" placeholder="ketik username" name="username" id="username_add">
                            <div id="error_username_add" class="invalid-feedback"></div>
                        </div>
                        <div class="mb-3 form-group">
                            <label class="form-label">password<span class="text-danger">*</span></label>
                            <input type="text" class="form-control" placeholder="ketik password" name="password" id="password_add">
                            <div id="error_password_add" class="invalid-feedback"></div>
                        </div>
                        <div class="mb-3 form-group">
                            <label class="form-label">Role<span class="text-danger">*</span></label>
                            <select class="form-select" id="role_add" name="role">
                                <option value="">Pilih</option>
                                @foreach ($role as $item)
                                    <option value="{{ encryptString($item->id) }}">{{ $item->name }}</option>
                                @endforeach
                            </select>
                            <div id="error_role_add" class="invalid-feedback"></div>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn btn-light-dark" data-bs-dismiss="modal"><i class="flaticon-cancel-12"></i> Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    {{-- modal add --}}

    {{-- Modal edit --}}
    <div class="modal fade" id="modal_edit" tabindex="-1" role="dialog" aria-labelledby="modal_editLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog " role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal_editLabel">Edit Mekanik</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                        <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                    </button>
                </div>
                <form id="form_edit" enctype="multipart/form-data">
                    <input type="hidden" name="id" id="id_edit">
                    <div class="modal-body">
                        <div class="mb-3 form-group">
                            <label class="form-label">Nama<span class="text-danger">*</span></label>
                            <input type="text" class="form-control" placeholder="ketik nama" name="name" id="name_edit">
                            <div id="error_name_edit" class="invalid-feedback"></div>
                        </div>
                        <div class="mb-3 form-group">
                            <label class="form-label">Username<span class="text-danger">*</span></label>
                            <input type="text" class="form-control" placeholder="ketik username" name="username" id="username_edit">
                            <div id="error_username_edit" class="invalid-feedback"></div>
                        </div>
                        <div class="mb-3 form-group">
                            <label class="form-label">password</label>
                            <input type="text" class="form-control" placeholder="ketik password" name="password" id="password_edit">
                            <div id="error_password_edit" class="invalid-feedback"></div>
                            <span class="text-muted" style="font-size: 12px">*Kosongkan bila tidak ingin mengganti password</span>
                        </div>
                        <div class="mb-3 form-group">
                            <label class="form-label">Role<span class="text-danger">*</span></label>
                            <select class="form-select" id="role_edit" name="role">
                                <option value="">Pilih</option>
                                @foreach ($role as $item)
                                    <option value="{{ encryptString($item->id) }}">{{ $item->name }}</option>
                                @endforeach
                            </select>
                            <div id="error_password_edit" class="invalid-feedback"></div>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn btn-light-dark" data-bs-dismiss="modal"><i class="flaticon-cancel-12"></i> Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    {{-- modal edit --}}
@endsection
@push('js')
    <script>
        var datatable = $('#user_table').DataTable({
            "dom": "<'dt--top-section'>" +
                "<''tr>" +
                "<'dt--bottom-section d-sm-flex justify-content-sm-between text-center'<'dt--length-info d-flex justify-content-center align-items-center 'l<'dt--pages-count ms-1'i>><'dt--pagination mt-sm-0 mt-3'p>>",
            "oLanguage": {
                "oPaginate": {
                    "sPrevious": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-left"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>',
                    "sNext": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-right"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>'
                },
                "sLengthMenu": "_MENU_",
            },
            "stripeClasses": [],
            "lengthMenu": [7, 10, 20, 50],
            "pageLength": 10,
            "searching": true,
            "order": [],
            responsive: true,
            processing: true,
            serverSide: true,
            ajax: {
                url: '{{ url('user-management/datatable') }}'
            },
            columns: [{
                "data": "DT_RowIndex",
                "name": "DT_RowIndex",
                "orderable": false,
                "searchable": false
            }, {
                data: 'name',
                name: 'name',
                className: 'text-wrap'
            }, {
                data: 'username',
                name: 'username',
                className: 'text-wrap'
            }, {
                data: 'role_name',
                name: 'role_name',
                "orderable": false,
                "searchable": false
            },{
                "orderable": false,
					"searchable": false,
					"data": null,
					"render": function(data, type, row, meta) {
						return `
							<a href="javascript:void(0);" onclick="editData('${row.id}')" title="Edit">
								<i class="fas fa-edit text-primary me-2"></i>
							</a>
							<a href="javascript:void(0);" onclick="deleteData('${row.id}')" title="Hapus">
								<i class="fas fa-trash-alt text-danger"></i>
							</a>
						`;
					},
					className: 'text-center'
            }],
            "initComplete": function(settings, json) {
                $('[data-kt-menu]').each(function() {
                    var menu = new KTMenu(this);
                });
            },
            columnDefs: [{
                responsivePriority: 1,
                targets: [0, -1]
            }],
        });

        $("#search_filter").on("keyup", function() {
            datatable.search($(this).val()).draw();
        });

        function reloadDataTable() {
            datatable.ajax.reload();
            $('[data-kt-menu]').each(function() {
                var menu = new KTMenu(this);
            });
        }

        $("#form_add").submit(function(e) {
            BlockUI();
            $("#name_add").removeClass('is-invalid');
            $("#username_add").removeClass('is-invalid');
            $("#password_add").removeClass('is-invalid');
            $("#role_add").removeClass('is-invalid');
            var formdata = new FormData(this);
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                cache: false,
                contentType: false,
                processData: false,
                method: 'POST',
                url: "{{ url('user-management/create') }}",
                data: formdata,
                dataType: 'json',
                success: function(response) {
                    UnBlockUI();
                    if (response.status == 1) {
                        swal.fire({
                            icon: "success",
                            title: 'Berhasil',
                            text: response.msg,
                            showConfirmButton: true,
                            timer: 900
                        }).then((result) => {
                            if (result.isConfirmed) {
                                Swal.close();
                                $('#modal_add').modal('hide');
                                $('#form_add')[0].reset();
                                reloadDataTable();
                            }
                        });
                        setTimeout(function() {
                            Swal.close();
                            $('#modal_add').modal('hide');
                            $('#form_add')[0].reset();
                            reloadDataTable();
                        }, 900);
                    } else {
                        swal.fire({
                            icon: "error",
                            title: 'Gagal !',
                            text: response.msg,
                            showConfirmButton: true,
                            timer: 900
                        });
                    }
                },
                error: function(response) {
                    UnBlockUI();
                    if (response.status == 422) {
                        let errorResponse = JSON.parse(response.responseText);

                        if (errorResponse.errors && errorResponse.errors.name) {
                            let errors = errorResponse.errors;
                            $("#name_add").addClass('is-invalid');
                            $("#error_name_add").html(errors.name[0]);
                        }
                        if (errorResponse.errors && errorResponse.errors.username) {
                            let errors = errorResponse.errors;
                            $("#username_add").addClass('is-invalid');
                            $("#error_username_add").html(errors.username[0]);
                        }
                        if (errorResponse.errors && errorResponse.errors.password) {
                            let errors = errorResponse.errors;
                            $("#password_add").addClass('is-invalid');
                            $("#error_password_add").html(errors.password[0]);
                        }
                        if (errorResponse.errors && errorResponse.errors.role) {
                            let errors = errorResponse.errors;
                            $("#role_add").addClass('is-invalid');
                            $("#error_role_add").html(errors.role[0]);
                        }
                    } else {
                        errorAjaxResponse(response);
                    }
                }
            });
            e.preventDefault();
        });

        function editData(id) {
            BlockUI();
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                type: "GET",
                url: "{{ url('user-management/detail') }}/" + id,
                dataType: 'json',
                success: function(response) {
                    UnBlockUI();
                    if (response.status == 1) {
                        var data = response.user;
                        $("#id_edit").val(id);
                        $("#name_edit").val(data.name);
                        $("#username_edit").val(data.username);
                        $("#role_edit").val(data.role).change();
                        $("#modal_edit").modal("show");
                    } else {
                        swal.fire({
                            icon: "error",
                            title: 'Gagal !',
                            text: response.msg,
                            showConfirmButton: true,
                            timer: 900
                        });
                    }
                },
                error: function(response) {
                    UnBlockUI();
                    errorAjaxResponse(response);
                }
            });
        }

        $("#form_edit").submit(function(e) {
            BlockUI();
            var id = $("#id_edit").val();
            $("#name_edit").removeClass('is-invalid');
            $("#username_edit").removeClass('is-invalid');
            $("#password_edit").removeClass('is-invalid');
            $("#role_edit").removeClass('is-invalid');
            var formdata = new FormData(this);
            formdata.append('_method', 'PUT');
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                cache: false,
                contentType: false,
                processData: false,
                method: 'POST',
                url: "{{ url('user-management/update') }}/" + id,
                data: formdata,
                dataType: 'json',
                success: function(response) {
                    UnBlockUI();
                    if (response.status == 1) {
                        swal.fire({
                            icon: "success",
                            title: 'Berhasil',
                            text: response.msg,
                            showConfirmButton: true,
                            timer: 900
                        }).then((result) => {
                            if (result.isConfirmed) {
                                Swal.close();
                                $('#modal_edit').modal('hide');
                                $('#form_edit')[0].reset();
                                reloadDataTable();
                            }
                        });
                        setTimeout(function() {
                            Swal.close();
                            $('#modal_edit').modal('hide');
                            $('#form_edit')[0].reset();
                            reloadDataTable();
                        }, 900);
                    } else {
                        swal.fire({
                            icon: "error",
                            title: 'Gagal !',
                            text: response.msg,
                            showConfirmButton: true,
                            timer: 900
                        });
                    }
                },
                error: function(response) {
                    UnBlockUI();
                    if (response.status == 422) {
                        let errorResponse = JSON.parse(response.responseText);

                        if (errorResponse.errors && errorResponse.errors.name) {
                            let errors = errorResponse.errors;
                            $("#name_edit").addClass('is-invalid');
                            $("#error_name_edit").html(errors.name[0]);
                        }
                        if (errorResponse.errors && errorResponse.errors.username) {
                            let errors = errorResponse.errors;
                            $("#username_edit").addClass('is-invalid');
                            $("#error_username_edit").html(errors.username[0]);
                        }
                        if (errorResponse.errors && errorResponse.errors.password) {
                            let errors = errorResponse.errors;
                            $("#password_edit").addClass('is-invalid');
                            $("#error_password_edit").html(errors.password[0]);
                        }
                        if (errorResponse.errors && errorResponse.errors.role) {
                            let errors = errorResponse.errors;
                            $("#role_edit").addClass('is-invalid');
                            $("#error_role_edit").html(errors.role[0]);
                        }
                    } else {
                        errorAjaxResponse(response);
                    }
                }
            });
            e.preventDefault();
        });

        function deleteData(id) {
            swal.fire({
                title: 'Apakah anda yakin??',
                text: "Anda tidak dapat mengembalikan ini !!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: 'Hapus!',
                cancelButtonText: 'Batal',
                confirmButtonClass: 'btn btn-danger me-3',
                cancelButtonClass: 'btn btn-secondary',
                buttonsStyling: false
            }).then(function(result) {
                if (result.value) {
                    BlockUI();
                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        type: "POST",
                        url: "{{ url('user-management/delete') }}/" + id,
                        data: {
                            _method: 'DELETE'
                        },
                        success: function(response) {
                            UnBlockUI();
                            if (response.status == "1") {
                                swal.fire({
                                    icon: "success",
                                    title: 'Berhasil',
                                    text: response.msg,
                                    showConfirmButton: true,
                                    timer: 900
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        Swal.close();
                                        reloadDataTable();
                                    }
                                });
                                setTimeout(function() {
                                    Swal.close();
                                    reloadDataTable();
                                }, 900);
                            } else {
                                swal.fire("Error!", response.msg, "error");
                            }
                        },
                        error: function(response) {
                            UnBlockUI();
                            errorAjaxResponse(response);
                        }
                    });
                }
            });
        }
    </script>
@endpush
