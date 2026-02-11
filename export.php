<?php
include 'koneksi.php';
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Data_Banjir.xls");
?>
<table border="1">
    <thead><tr><th>Waktu</th><th>Lokasi</th><th>Tinggi</th><th>Status</th></tr></thead>
    <tbody>
        <?php
        $d = mysqli_query($conn, "SELECT * FROM monitoring ORDER BY id DESC");
        while($r = mysqli_fetch_assoc($d)){
            echo "<tr><td>{$r['waktu']}</td><td>{$r['lokasi']}</td><td>{$r['ketinggian']}</td><td>{$r['status']}</td></tr>";
        }
        ?>
    </tbody>
</table>