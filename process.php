<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['question'])) {
    echo "Akses tidak sah. Silakan kembali ke <a href='index.php'>halaman utama</a>.";
    exit;
}

$question = $_POST['question'];
$api_url = "http://localhost:5000/nlp";

$payload = json_encode(["text" => $question]);

$ch = curl_init($api_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);

$response = curl_exec($ch);
curl_close($ch);

$result = json_decode($response, true);
$intent = $result['intent'] ?? 'unknown';

// --- HANDLE KHUSUS UNTUK ABSEN DAN REKRUTMEN --- //
$custom_intents = [
    'absen_umum' => 'Untuk pertanyaan tentang absensi, silakan pilih apakah berkaitan dengan keterlambatan atau koreksi.',
    'absen_telat' => 'Jika Anda telat hadir, silakan laporkan via fitur koreksi absensi di HRIS.',
    'absen_koreksi' => 'Form koreksi absensi tersedia di HRIS > Absensi > Koreksi.',
    'rekrutmen_status' => 'Status lamaran Anda bisa dicek melalui email atau sistem rekrutmen internal.',
    'rekrutmen_jadwal' => 'Jika Anda lolos, jadwal interview akan dikirim via email.',
    'umum' => 'kamu cantik.',
    'gaji_umum' => 'Silakan klarifikasi apakah Anda bertanya soal jadwal gaji atau potongan gaji.'
];


// Cek jika intent adalah sisa cuti
if ($intent === 'sisa_cuti') {
    $nik = $_POST['nik'] ?? null; // ambil NIK dari input POST

    if (!$nik) {
        $jawaban = "Mohon sertakan Nomor Induk Karyawan (NIK) Anda.";
    } else {
        $stmt = $conn->prepare("SELECT jatah_cuti, cuti_diambil FROM cuti WHERE nik = ?");
        $stmt->bind_param("s", $nik);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            $jawaban = "Data cuti tidak ditemukan untuk NIK: $nik.";
        } else {
            $data = $result->fetch_assoc();
            $sisa = $data['jatah_cuti'] - $data['cuti_diambil'];
            $jawaban = "Sisa cuti Anda (NIK: $nik) adalah $sisa hari.";
        }

        $stmt->close();
    }
}


if (array_key_exists($intent, $custom_intents)) {
    $jawaban = $custom_intents[$intent];
} else {
    // Ambil jawaban dari DB
    $stmt = $conn->prepare("SELECT response FROM intents WHERE intent = ? AND aktif = 1 LIMIT 1");
    $stmt->bind_param("s", $intent);
    $stmt->execute();
    $stmt->bind_result($jawaban);
    $stmt->fetch();
    $stmt->close();

    if (empty($jawaban)) {
        $jawaban = "Maaf, saya tidak dapat menemukan jawaban yang sesuai saat ini.";
    }
}
?>

<h3>Pertanyaan Anda:</h3>
<p><?= htmlspecialchars($question ?? '') ?></p>

<h3>Jawaban:</h3>
<p><?= htmlspecialchars($jawaban ?? '') ?></p>

<p><a href="index.php">Kembali</a></p>
