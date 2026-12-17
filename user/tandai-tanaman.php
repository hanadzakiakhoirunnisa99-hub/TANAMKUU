<?php

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$idUser = (int) $_SESSION['id_user'];

if ($id > 0) {

    // Hanya bisa menandai tanaman milik sendiri
    $d = $db->get("datatanaman", [
        'id_tanaman' => $id,
        'id_user'    => $idUser
    ]);

    if ($d) {

        $hariIni = date('Y-m-d');

        // Jeda perawatan = selisih tanggal terakhir dan jadwal berikutnya
        $tglTerakhir = new DateTime($d['tanggal_terakhir']);
        $tglJadwal   = new DateTime($d['jadwal_berikutnya']);
        $jeda = (int) $tglTerakhir->diff($tglJadwal)->days;

        if ($jeda < 1) {
            $jeda = 3;
        }

        $jadwalBaru = (new DateTime($hariIni))
            ->modify("+$jeda days")
            ->format('Y-m-d');

        $db->save(
            "datatanaman",
            [
                'tanggal_terakhir'  => $hariIni,
                'jadwal_berikutnya' => $jadwalBaru,
                'status'            => 'Sudah Dirawat'
            ],
            ['id_tanaman' => $id, 'id_user' => $idUser]
        );

        echo "<script>
            window.location.href = './?page=tanaman&pesan=dirawat';
        </script>";
        exit;
    }
}

echo "<script>
    alert('Data tanaman tidak ditemukan');
    window.location.href = './?page=tanaman';
</script>";
exit;

?>