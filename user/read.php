<?php
include '../koneksi.php';
$query = "SELECT * FROM tb_user ORDER BY id ASC";
$result = mysqli_query($koneksi, $query);
$no = 1;

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td>" . $no++ . "</td>";
    echo "<td>" . htmlspecialchars($row['username']) . "</td>";
    echo "<td>" . htmlspecialchars($row['password']) . "</td>";
    echo "<td>
            <button type='button' class='btn btn-sm btn-warning btnEdit' data-id='" . $row['id'] . "'>Edit</button>
            <button type='button' class='btn btn-sm btn-danger btnHapus' data-id='" . $row['id'] . "'>Hapus</button>
          </td>";
    echo "</tr>";
}
?>