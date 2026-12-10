
<?php

$berjaya = false;

$data = [
    'nama' => '',
    'no_pendaftaran' => '',
    'kelas' => '',
    'tarikh_cuti' => '',
    'sebab' => ''
];

function papar($teks)
{
    return htmlspecialchars($teks ?? '', ENT_QUOTES, 'UTF-8');
}

require 'borang.view.php';

?>
