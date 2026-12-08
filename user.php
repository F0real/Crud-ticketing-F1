<?php include 'partials/header.php'; ?>

<div class="main-content">
    <div class="container-fluid mt-4 page-shell">
        <div class="row">
            <div class="col-lg-12">

                <header class="page-header-box py-2 d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <h1 class="mb-0 fw-bold">Data User</h1>

                    <div class="text-end">
                        <button class="btn btn-primary" id="btnAdd">
                            Tambah Data
                        </button>
                    </div>
                </header>

                <div class="panel-card">
                <table class="table table-bordered w-100" id="tabel_user">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Username</th>
                            <th>Password</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
                </div>

            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="userModal" tabindex="-1" role="dialog" aria-labelledby="userModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">

            <form id="userForm">
                <div class="modal-header">
                    <h5 class="modal-title" id="userModalLabel">Modal title</h5>
                    <button type="button" class="close btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <input type="hidden" id="user_id" name="user_id">

                    <div class="form-group mb-3">
                        <label for="username">Username</label>
                        <input type="text" class="form-control" id="username" name="username" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="password">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">
                        Close
                    </button>
                    <button type="button" class="btn btn-primary" id="btnSimpan">
                        Save
                    </button>
                    <button type="button" class="btn btn-success" id="btnUpdate">
                        Update
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    tampilData();

    function tampilData() {
        $.ajax({
            url: "user/read.php",
            method: "GET",
            success: function(data) {
                if ($.fn.DataTable.isDataTable('#tabel_user')) {
                    $('#tabel_user').DataTable().destroy();
                }

                $('#tabel_user tbody').html(data);
                $('#tabel_user').DataTable();
            }
        });
    }

    $('#btnAdd').click(function() {
        $('#userModalLabel').text('Tambah User');
        $('#userForm')[0].reset();
        $('#user_id').val('');
        $('#btnSimpan').show();
        $('#btnUpdate').hide();
        $('#userModal').modal('show');
    });

    $('#btnSimpan').click(function() {
        var formData = $('#userForm').serialize();

        $.ajax({
            url: "user/create.php",
            method: "POST",
            data: formData,
            success: function() {
                $('#userModal').modal('hide');
                tampilData();
                if (typeof toastr !== 'undefined') toastr.success('Data berhasil disimpan');
            },
            error: function() {
                if (typeof toastr !== 'undefined') toastr.error('Data gagal disimpan');
            }
        });
    });

    $(document).on('click', '.btnEdit', function() {
        var user_id = $(this).data('id');

        $.ajax({
            url: "user/get.php",
            method: "GET",
            data: { user_id: user_id },
            success: function(data) {
                var user = JSON.parse(data);

                $('#user_id').val(user.id);
                $('#username').val(user.username);
                $('#password').val(user.password);

                $('#userModalLabel').text('Edit User');
                $('#btnSimpan').hide();
                $('#btnUpdate').show();
                $('#userModal').modal('show');
            }
        });
    });

    $('#btnUpdate').click(function() {
        var formData = $('#userForm').serialize();

        $.ajax({
            url: "user/update.php",
            method: "POST",
            data: formData,
            success: function() {
                $('#userModal').modal('hide');
                tampilData();
                if (typeof toastr !== 'undefined') toastr.success('Data berhasil diupdate');
            },
            error: function() {
                if (typeof toastr !== 'undefined') toastr.error('Data gagal diupdate');
            }
        });
    });

    $(document).on('click', '.btnHapus', function() {
        var user_id = $(this).data('id');

        $.ajax({
            url: "user/delete.php",
            method: "POST",
            data: { user_id: user_id },
            success: function() {
                tampilData();
                if (typeof toastr !== 'undefined') toastr.success('Data berhasil dihapus');
            },
            error: function() {
                if (typeof toastr !== 'undefined') toastr.error('Data gagal dihapus');
            }
        });
    });
});
</script>

<?php include 'partials/footer.php'; ?>