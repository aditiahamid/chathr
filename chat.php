<?php
require 'db.php';

// Header agar bisa diakses dari AJAX
header("Content-Type: text/plain; charset=UTF-8");

// Ambil pertanyaan user
$question = trim($_POST['question'] ?? '');

if (empty($question)) {
    echo "Pertanyaan tidak boleh kosong.";
    exit;
}

// Kirim ke API NLP lokal
$api_url = "http://localhost:5000/nlp";
$payload = json_encode(["text" => $question]);

$ch = curl_init($api_url);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => ["Content-Type: application/json"],
    CURLOPT_POSTFIELDS => $payload
]);

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

// Validasi hasil NLP API
if ($http_code != 200 || !$response) {
    echo "Gagal mengakses NLP service.";
    exit;
}

$result = json_decode($response, true);
$intent = $result['intent'] ?? 'unknown';

// Intent khusus langsung dari kode (local hardcoded)
$custom_intents = [
    'absen_umum' => 'Untuk pertanyaan tentang absensi, silakan pilih apakah berkaitan dengan keterlambatan atau koreksi.',
    'absen_telat' => 'Jika Anda telat hadir, silakan laporkan via fitur koreksi absensi di HRIS.',
    'absen_koreksi' => 'Form koreksi absensi tersedia di HRIS > Absensi > Koreksi.',
    'rekrutmen_status' => 'Status lamaran Anda bisa dicek melalui email atau sistem rekrutmen internal.',
    'rekrutmen_jadwal' => 'Jika Anda lolos, jadwal interview akan dikirim via email.',
    'lowongan' => 'Silakan kunjungi portal karir internal untuk lowongan aktif.',
    'gaji_umum' => 'Silakan klarifikasi apakah Anda bertanya soal jadwal gaji atau potongan gaji.'
];

// Cek intent di list lokal
if (array_key_exists($intent, $custom_intents)) {
    $jawaban = $custom_intents[$intent];
} else {
    // Query ke database jika intent tidak ditemukan di list lokal
    $stmt = $conn->prepare("SELECT response FROM intents WHERE intent = ? AND aktif = 1 LIMIT 1");
    $stmt->bind_param("s", $intent);
    $stmt->execute();
    $stmt->bind_result($jawaban);
    $stmt->fetch();
    $stmt->close();

    // Jika tidak ada hasil
    if (empty($jawaban)) {
        $jawaban = "Maaf, saya tidak dapat menemukan jawaban yang sesuai saat ini.";
    }
}

// Kirimkan ke frontend
echo $jawaban;

// Simpan log percakapan ke database
$stmt = $conn->prepare("INSERT INTO chat_log (user_message, bot_response) VALUES (?, ?)");
$stmt->bind_param("ss", $question, $jawaban);
$stmt->execute();
$stmt->close();
