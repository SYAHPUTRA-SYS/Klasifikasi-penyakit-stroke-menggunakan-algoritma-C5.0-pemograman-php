<?php

require_once "./session_helper.php";

// Cek apakah user adalah admin
if ($_SESSION['role'] !== 'admin') {
    echo "<script>
        Swal.fire({
            icon: 'error',
            title: 'Akses Ditolak',
            text: 'Hanya admin yang dapat mengakses halaman ini!',
        }).then(() => {
            window.location.href = 'index.php?mknn=home';
        });
    </script>"; 
    exit(); 
}

$message = '';
$message_type = '';

// Handle tambah user
if (isset($_POST['add_user'])) {
    $username = htmlspecialchars(trim($_POST['username']));
    $password = hash('sha256', $_POST['password']);
    $nama = htmlspecialchars(trim($_POST['nama']));
    $email = htmlspecialchars(trim($_POST['email']));
    $role = $_POST['role'];
    
    // Validasi username unik
    $check_query = "SELECT id FROM users WHERE username = ?";
    $check_stmt = $koneksi->prepare($check_query);
    $check_stmt->bind_param("s", $username);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    
    if ($check_result->num_rows > 0) {
        $message = "Username sudah digunakan!";
        $message_type = "error";
    } else {
        $query = "INSERT INTO users (username, password, nama, email, role) 
                  VALUES (?, ?, ?, ?, ?)";
        $stmt = $koneksi->prepare($query);
        $stmt->bind_param("sssss", $username, $password, $nama, $email, $role);
        
        if ($stmt->execute()) {
            $message = "User berhasil ditambahkan!";
            $message_type = "success";
        } else {
            $message = "Gagal menambahkan user: " . $koneksi->error;
            $message_type = "error";
        }
    }
}

// Handle edit user
if (isset($_POST['edit_user'])) {
    $id = $_POST['id'];
    $nama = htmlspecialchars(trim($_POST['nama']));
    $email = htmlspecialchars(trim($_POST['email']));
    $role = $_POST['role'];
    
    // Jika password diisi, update password juga
    if (!empty($_POST['password'])) {
        $password = hash('sha256', $_POST['password']);
        $query = "UPDATE users SET nama = ?, email = ?, role = ?, password = ? WHERE id = ?";
        $stmt = $koneksi->prepare($query);
        $stmt->bind_param("ssssi", $nama, $email, $role, $password, $id);
    } else {
        $query = "UPDATE users SET nama = ?, email = ?, role = ? WHERE id = ?";
        $stmt = $koneksi->prepare($query);
        $stmt->bind_param("sssi", $nama, $email, $role, $id);
    }
    
    if ($stmt->execute()) {
        $message = "User berhasil diupdate!";
        $message_type = "success";
    } else {
        $message = "Gagal mengupdate user: " . $koneksi->error;
        $message_type = "error";
    }
}

// Handle delete user
// if (isset($_GET['delete'])) {
//     $id = intval($_GET['delete']);
    
//     // Jangan hapus admin utama (id = 1) dan user yang sedang login
//     if ($id != 1 && $id != $_SESSION['user_id']) {
//         $query = "DELETE FROM users WHERE id = ?";
//         $stmt = $koneksi->prepare($query);
//         $stmt->bind_param("i", $id);
        
//         if ($stmt->execute()) {
//             $message = "User berhasil dihapus!";
//             $message_type = "success";
//         } else { 
//             $message = "Gagal menghapus user: " . $koneksi->error;
//             $message_type = "error";
//         }
//     } else {
//         $message = ($id == 1) ? "Tidak dapat menghapus admin utama!" : "Tidak dapat menghapus akun sendiri!";
//         $message_type = "error";
//     }
// }

// Ambil semua users
$query = "SELECT * FROM users ORDER BY 
          CASE role 
            WHEN 'admin' THEN 1 
            ELSE 2 
          END, 
          nama ASC";
$users_result = $koneksi->query($query);

// Hitung jumlah user per role
$stats_query = "SELECT role, COUNT(*) as jumlah FROM users GROUP BY role";
$stats_result = $koneksi->query($stats_query);
$stats = [];
while ($row = $stats_result->fetch_assoc()) {
    $stats[$row['role']] = $row['jumlah'];
}
?>

<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0"><i class="fas fa-users-cog"></i> User Management</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="index.php?mknn=home">Home</a></li>
                        <li class="breadcrumb-item active">User Management</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <?php if ($message): ?>
            <div class="row">
                <div class="col-12">
                    <div class="alert alert-<?= $message_type == 'success' ? 'success' : 'danger' ?> alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                        <h5><i class="icon fas fa-<?= $message_type == 'success' ? 'check' : 'ban' ?>"></i>
                            <?= $message_type == 'success' ? 'Berhasil!' : 'Error!' ?>
                        </h5>
                        <?= $message ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Info boxes -->
            <div class="row mb-3">
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3><?= $users_result->num_rows ?></h3>
                            <p>Total Users</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-danger">
                        <div class="inner">
                            <h3><?= $stats['admin'] ?? 0 ?></h3>
                            <p>Admin Users</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-user-shield"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3><?= $stats['user'] ?? 0 ?></h3>
                            <p>Pasien Users</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-user"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-warning">
                        <div class="inner">
                            <h3><?= date('H:i') ?></h3>
                            <p>Waktu Saat Ini</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-clock"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <!-- Form Tambah User -->
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-user-plus"></i> Tambah User Baru</h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                    <i class="fas fa-minus"></i>
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="" id="addUserForm">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Username <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="username"
                                                placeholder="Username" required maxlength="50">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Password <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <input type="password" class="form-control" name="password"
                                                    id="newPassword" placeholder="Password" required>
                                                <div class="input-group-append">
                                                    <button class="btn btn-outline-secondary" type="button"
                                                        onclick="togglePassword('newPassword')">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Nama Lengkap <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="nama"
                                                placeholder="Nama Lengkap" required maxlength="100">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Role <span class="text-danger">*</span></label>
                                            <select class="form-control select2" name="role" required
                                                style="width: 100%;">
                                                <option value="user">User</option>
                                                <option value="admin">Admin</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-1">
                                        <div class="form-group">
                                            <label>&nbsp;</label>
                                            <button type="submit" name="add_user" class="btn btn-success btn-block">
                                                <i class="fas fa-plus"></i> Add
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Email</label>
                                            <input type="email" class="form-control" name="email"
                                                placeholder="Email (opsional)" maxlength="100">
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Daftar Users -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-list"></i> Daftar Users</h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                    <i class="fas fa-minus"></i>
                                </button>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <table class="table table-striped projects">
                                <thead>
                                    <tr>
                                        <th style="width: 1%">#</th>
                                        <th style="width: 25%">User</th>
                                        <th>Info</th>
                                        <th>Role</th>
                                        <th style="width: 20%">Aktivitas</th>
                                        <th style="width: 15%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $no = 1;
                                    while ($user = $users_result->fetch_assoc()): 
                                        $is_current_user = ($user['id'] == $_SESSION['user_id']);
                                        $is_main_admin = ($user['id'] == 1);
                                    ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td>
                                            <a>
                                                <img src="assets/dist/img/user2-160x160.jpg" class="img-circle img-sm"
                                                    alt="User Image">
                                                <?= htmlspecialchars($user['nama']) ?>
                                            </a>
                                            <br>
                                            <small>
                                                <i class="fas fa-user"></i> <?= htmlspecialchars($user['username']) ?>
                                                <?php if ($is_current_user): ?>
                                                <span class="badge badge-info ml-1">Saya</span>
                                                <?php endif; ?>
                                            </small>
                                        </td>
                                        <td>
                                            <?php if ($user['email']): ?>
                                            <i class="fas fa-envelope mr-1"></i>
                                            <?= htmlspecialchars($user['email']) ?><br>
                                            <?php endif; ?>
                                            <small class="text-muted">
                                                <i class="fas fa-calendar mr-1"></i>
                                                Bergabung: <?= date('d M Y', strtotime($user['created_at'])) ?>
                                            </small>
                                        </td>
                                        <td>
                                            <span
                                                class="badge badge-<?= $user['role'] == 'admin' ? 'danger' : 'success' ?>">
                                                <i
                                                    class="fas fa-<?= $user['role'] == 'admin' ? 'user-shield' : 'user' ?>"></i>
                                                <?= ucfirst($user['role']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($user['last_login']): ?>
                                            <small class="text-muted">
                                                <i class="fas fa-sign-in-alt mr-1"></i>
                                                Login: <?= date('d M Y H:i', strtotime($user['last_login'])) ?>
                                            </small>
                                            <?php else: ?>
                                            <small class="text-muted">
                                                <i class="fas fa-times-circle mr-1"></i>
                                                Belum pernah login
                                            </small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-info btn-sm" onclick="editUser(<?= $user['id'] ?>, '<?= htmlspecialchars($user['username'], ENT_QUOTES) ?>', 
                                                    '<?= htmlspecialchars($user['nama'], ENT_QUOTES) ?>', 
                                                    '<?= htmlspecialchars($user['email'], ENT_QUOTES) ?>', 
                                                    '<?= $user['role'] ?>')">
                                                <i class="fas fa-pencil-alt"></i>
                                            </button>

                                            <?php if (!$is_main_admin && !$is_current_user): ?>
                                            <a href="index.php?mknn=hapus_user&id=<?= $user['id'] ?>"
                                                class="btn btn-danger btn-sm">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                            <?php else: ?>
                                            <button class="btn btn-danger btn-sm" disabled
                                                title="<?= $is_main_admin ? 'Tidak bisa hapus admin utama' : 'Tidak bisa hapus akun sendiri' ?>">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Modal Edit User -->
<div class="modal fade" id="editUserModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="">
                <div class="modal-header">
                    <h4 class="modal-title"><i class="fas fa-edit"></i> Edit User</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="editUserId">
                    <input type="hidden" name="edit_user" value="1">

                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" class="form-control" id="editUsername" disabled>
                        <small class="text-muted">Username tidak bisa diubah</small>
                    </div>

                    <div class="form-group">
                        <label>Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="nama" id="editNama" required>
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" class="form-control" name="email" id="editEmail">
                    </div>

                    <div class="form-group">
                        <label>Role <span class="text-danger">*</span></label>
                        <select class="form-control" name="role" id="editRole" required>
                            <option value="user">User</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Password Baru (Opsional)</label>
                        <div class="input-group">
                            <input type="password" class="form-control" name="password" id="editPassword"
                                placeholder="Kosongkan jika tidak ingin mengubah">
                            <div class="input-group-append">
                                <button class="btn btn-outline-secondary" type="button"
                                    onclick="togglePassword('editPassword')">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        <small class="text-muted">Minimal 6 karakter</small>
                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Function untuk toggle password visibility
function togglePassword(inputId) {
    const input = document.getElementById(inputId);
    const icon = input.nextElementSibling.querySelector('i');

    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

// Function untuk edit user
function editUser(id, username, nama, email, role) {
    document.getElementById('editUserId').value = id;
    document.getElementById('editUsername').value = username;
    document.getElementById('editNama').value = nama;
    document.getElementById('editEmail').value = email || '';
    document.getElementById('editRole').value = role;

    // Show modal
    $('#editUserModal').modal('show');
}


// Inisialisasi Select2
$(function() {
    $('.select2').select2({
        theme: 'bootstrap4'
    });

    // Auto focus pada form tambah user
    $('#addUserForm input[name="username"]').focus();
});
</script>