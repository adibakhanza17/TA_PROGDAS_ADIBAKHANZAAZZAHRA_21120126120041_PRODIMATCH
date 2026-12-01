<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$folder = __DIR__ . '/storage';
$historyFolder = $folder . '/history';

if (!is_dir($folder)) {
    mkdir($folder, 0775, true);
}
if (!is_dir($historyFolder)) {
    mkdir($historyFolder, 0775, true);
}

$userFile = $folder . '/users.txt';
if (!file_exists($userFile)) {
    file_put_contents($userFile, '');
}

function semuaAkun(): array {
    global $userFile;
    $akun = [];
    $baris = file($userFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
    foreach ($baris as $data) {
        $decoded = json_decode($data, true);
        if (is_array($decoded) && isset($decoded['username'], $decoded['password'])) {
            $akun[] = $decoded;
        }
    }
    return $akun;
}

function cariAkun(string $username) {
    foreach (semuaAkun() as $akun) {
        if (strtolower($akun['username']) === strtolower($username)) {
            return $akun;
        }
    }
    return false;
}

function cekLogin(): void {
    if (empty($_SESSION['username'])) {
        header('Location: login.php');
        exit;
    }
}

function aman($teks): string {
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

if (!function_exists('e')) {
    function e($teks): string {
        return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
    }
}

function fileRiwayat(): string {
    global $historyFolder;
    return $historyFolder . '/' . hash('sha256', strtolower($_SESSION['username'])) . '.txt';
}
