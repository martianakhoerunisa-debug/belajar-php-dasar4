<?php
$orang = [
    ["Nama" => "tiara", "Umur" => 17],
    ["Nama" => "tiana", "Umur" => 20],
    ["Nama" => "fitri", "Umur" => 16]
];

foreach ($orang as $individu) {
    echo $individu["Nama"] . " berumur " . $individu["Umur"] . " tahun.<br>";
}
?>