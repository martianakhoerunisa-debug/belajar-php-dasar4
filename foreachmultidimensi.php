<?php
$orang = [
    ["Nama" => "Aries", "Umur" => 17],
    ["Nama" => "Buana", "Umur" => 20],
    ["Nama" => "Chaca", "Umur" => 16]
];

foreach ($orang as $individu) {
    echo $individu["Nama"] . " berumur " . $individu["Umur"] . " tahun.<br>";
}
?>