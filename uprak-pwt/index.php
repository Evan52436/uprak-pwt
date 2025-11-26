<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pengolahan Nilai Siswa - SMK RPL</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>📊 Sistem Pengolahan Nilai Siswa SMK RPL</h1>

<?php
$data_siswa = [
    ['Nama' => 'Andi Pramono', 'PWT' => 85, 'PBO' => 70, 'K3LH' => 90, 'PPLG' => 88, 'KKA' => 82],
    ['Nama' => 'Budi Antoso', 'PWT' => 70, 'PBO' => 72, 'K3LH' => 75, 'PPLG' => 80, 'KKA' => 85],
    ['Nama' => 'Citra Dewi', 'PWT' => 92, 'PBO' => 88, 'K3LH' => 95, 'PPLG' => 90, 'KKA' => 93],
    ['Nama' => 'Dory Setiawan', 'PWT' => 65, 'PBO' => 60, 'K3LH' => 70, 'PPLG' => 68, 'KKA' => 72],
    ['Nama' => 'Yuni Putri', 'PWT' => 88, 'PBO' => 85, 'K3LH' => 80, 'PPLG' => 87, 'KKA' => 84]
];

foreach ($data_siswa as $key => $siswa) {
    $rata_rata = ($siswa['PWT'] + $siswa['PBO'] + $siswa['K3LH'] + $siswa['PPLG'] + $siswa['KKA']) / 5;
    $data_siswa[$key]['Rata_Rata_Temp'] = $rata_rata;
}

usort($data_siswa, function($a, $b) {
    return $b['Rata_Rata_Temp'] <=> $a['Rata_Rata_Temp'];
});
?>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Siswa</th>
                <th>PWT</th>
                <th>PBO</th>
                <th>K3LH</th>
                <th>PPLG</th>
                <th>KKA</th>
                <th>Rata-rata</th>
                <th>Status Kelulusan</th>
                <th>Predikat</th>
            </tr>
        </thead>
        <tbody>
<?php
$nomor = 1;

foreach ($data_siswa as $siswa) {
    
    $rata_rata = ($siswa['PWT'] + $siswa['PBO'] + $siswa['K3LH'] + $siswa['PPLG'] + $siswa['KKA']) / 5;
    $rata_rata_format = number_format($rata_rata, 2);
    
    if ($rata_rata >= 75) {
        $status = "LULUS";
        $class_status = "lulus";
    } else {
        $status = "TIDAK LULUS";
        $class_status = "tidak-lulus";
    }
    
    if ($rata_rata >= 90) {
        $predikat = "A";
        $class_predikat = "predikat-a";
    } elseif ($rata_rata >= 80) {
        $predikat = "B";
        $class_predikat = "predikat-b";
    } elseif ($rata_rata >= 70) {
        $predikat = "C";
        $class_predikat = "predikat-c";
    } else {
        $predikat = "D";
        $class_predikat = "predikat-d";
    }
    
    echo "<tr>";
    echo "<td>" . $nomor . "</td>";
    echo "<td style='text-align: center;'>" . $siswa['Nama'] . "</td>";
    echo "<td>" . $siswa['PWT'] . "</td>";
    echo "<td>" . $siswa['PBO'] . "</td>";
    echo "<td>" . $siswa['K3LH'] . "</td>";
    echo "<td>" . $siswa['PPLG'] . "</td>";
    echo "<td>" . $siswa['KKA'] . "</td>";
    echo "<td><i><b>" . $rata_rata_format . "</i></b></td>";
    echo "<td class='" . $class_status . "'>" . $status . "</td>";
    echo "<td><span class='predikat " . $class_predikat . "'>" . $predikat . "</span></td>";
    echo "</tr>";
    
    $nomor++;
}
?>
        </tbody>
    </table>

    <div style="margin-top: 20px; padding: 15px; background-color: white; border-radius: 5px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
        <h3>Keterangan:</h3>
        <ul>
            <li><strong>Status Kelulusan:</strong> LULUS jika rata-rata ≥ 75, TIDAK LULUS jika rata-rata &lt; 75</li>
            <li><strong>Predikat:</strong> A (≥90), B (≥80), C (≥70), D (&lt;70)</li>
            <li><strong>Data diurutkan:</strong> Berdasarkan rata-rata nilai dari tertinggi ke terendah</li>
        </ul>
    </div>

</body>
</html>