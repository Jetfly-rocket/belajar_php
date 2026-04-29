<?php
function hari ($namahari)

{
    echo "Hari Lahir Anda: ";
    $hari = array("Minggu", "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu");
    echo "<select name='namahari'>";
    for ($i=0; $i<7; $i++){
        echo "<option value='$hari[$i]'>$hari[$i]</option>";
    }
    echo "</select>";

    
}
hari ("namahari");
?>

<br>

<?php
function bulan ($namabulan)

{
    echo "Bulan Lahir Anda: ";
    $bulan = array("Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember",);
    echo "<select name='namabulan'>";
    for ($i=0; $i<12; $i++){
        echo "<option value='$bulan[$i]'>$bulan[$i]</option>";
    }
    echo "</select>";

    
}
bulan ("namabulan");
?>