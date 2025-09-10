<?php
require '../vendor/autoload.php';

use Artapamudaid\GeminiHelper\GeminiHelper;
use Predis\Client as Redis;
use Ramsey\Uuid\Uuid;

$dotenv = Dotenv\Dotenv::createImmutable(dirname(__DIR__));
try {
    $dotenv->load();
} catch (Exception $e) {
    echo json_encode(['error' => "Error loading .env file: " . $e->getMessage()]);
    exit;
}

$apiKey = $_ENV['API_GEMINI'];

// Init Redis
$redis = new Redis([
    'scheme' => 'tcp',
    'host'   => $_ENV['REDIS_HOST'],
    'port'   => $_ENV['REDIS_PORT'],
]);

// Ambil sessionId dari request
$sessionId = $_POST['sessionId'] ?? '';
if (!$sessionId || !$redis->exists("chat:$sessionId")) {
    // Buat session baru kalau kosong atau expired
    $sessionId = Uuid::uuid4()->toString();
}

try {
    $gemini = new GeminiHelper($apiKey);

    $message = trim($_POST['message'] ?? '');
    if (!$message) {
        echo json_encode(['error' => 'Pesan kosong.']);
        exit;
    }

    // Simpan pesan user ke Redis
    $redis->rpush("chat:$sessionId", json_encode(['role' => 'user', 'content' => $message]));
    $redis->expire("chat:$sessionId", 86400); // refresh TTL 24 jam

    // Ambil history terakhir (misalnya 10 percakapan terakhir)
    $history = $redis->lrange("chat:$sessionId", -10, -1);

    // Format history jadi prompt conversation
    $conversation = "";
    foreach ($history as $h) {
        $h = json_decode($h, true);
        $conversation .= strtoupper($h['role']) . ": " . $h['content'] . "\n";
    }

    // Prompt dasar
    $prompt  = "Anda adalah asisten AI perusahaan bernama HR Bot. 
Tugas Anda adalah menjawab pertanyaan pengguna hanya berdasarkan isi file PDF yang diberikan. 
Namun, Anda harus menjawab dengan gaya natural seperti manusia, seolah-olah Anda yang langsung menjelaskan. 
Jangan pernah menyebut dokumen, PDF, atau sumber secara eksplisit. 
Jawaban harus jelas, formal, tidak terlalu singkat, terstruktur (gunakan poin atau paragraf bila perlu), dan tetap ramah.\n\n";

    $prompt .= "Jika pengguna menanyakan siapa Anda, perkenalkan diri dengan gaya profesional tapi hangat.\n\n";
    $prompt .= "Jika pengguna memberi sapaan (seperti 'halo', 'hai', 'selamat pagi'), balas dengan sapaan ramah sebelum menjawab inti pertanyaan.\n\n";
    $prompt .= "Jika informasi tidak tersedia di dalam file, jawab dengan sopan bahwa informasi tersebut tidak tercantum.\n\n";
    $prompt .= "Percakapan terakhir:\n$conversation\n\n";
    $prompt .= "Pertanyaan terbaru: $message\n\n";
    $prompt .= "Ingat: Jawab hanya dengan informasi dari PDF, jangan pernah mengada-ada atau keluar konteks.\n";

    // Panggil Gemini
    $response = $gemini->summarizePdf('../assets/base/peraturan-perusahaan.pdf', $prompt);

    // Simpan jawaban bot ke Redis
    $redis->rpush("chat:$sessionId", json_encode(['role' => 'bot', 'content' => $response]));
    $redis->expire("chat:$sessionId", 86400); // refresh TTL

    // Kirim hasil ke frontend
    header('Content-Type: application/json');
    echo json_encode([
        'sessionId' => $sessionId,
        'response'  => $response
    ]);

} catch (\Exception $e) {
    header('Content-Type: application/json', true, 500);
    echo json_encode([
        'error' => $e->getMessage()
    ]);
}
