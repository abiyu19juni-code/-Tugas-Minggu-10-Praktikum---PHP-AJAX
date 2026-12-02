<?php
header('Content-Type: text/plain; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method tidak diizinkan, gunakan POST.');
}

$nama = trim($_POST['nama'] ?? '');

if ($nama === '') {
    http_response_code(400);
    exit('Nama tidak boleh kosong!');
}

// Response berupa text/plain dan ditampilkan via textContent, jadi aman dari XSS tanpa escaping
echo 'Halo, ' . $nama . '! Selamat datang di AJAX!';
