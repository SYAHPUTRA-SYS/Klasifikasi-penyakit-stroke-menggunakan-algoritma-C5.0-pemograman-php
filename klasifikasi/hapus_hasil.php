<?php

$id = $_GET['id'];

$sql = mysqli_query($koneksi, "SELECT * FROM pasien WHERE id = $id");
$r = mysqli_fetch_array($sql);

mysqli_query($koneksi, "DELETE FROM pasien WHERE id = '$id'");

?>

<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
Swal.fire({
    icon: 'success',
    title: 'Berhasil',
    text: 'Data Berhasil Dihapus',
    confirmButtonText: 'OK'
}).then((result) => {
    if (result.isConfirmed) {
        window.location = 'index.php?mknn=hasil';
    }
});
</script>