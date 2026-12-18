/**
 * Program Inventory Pergudangan Berbahasa Indonesia
 * Copyright (C) 2026 https://github.com/fr44-pixel
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program.  If not, see <https://gnu.org>.
 */

<?php
/* Membuat Log Activity */

// Sesuaikan zona waktu Anda (contoh: Asia/Jakarta)
date_default_timezone_set('Asia/Jakarta');

$browser = $_SERVER['HTTP_USER_AGENT'] ?? '';
$url     = $_SERVER['REQUEST_URI'] ?? '';
$ip      = $_SERVER['REMOTE_ADDR'] ?? '';
$tanggal = date('d-m-Y H:i:s');

// Urutan penting: Chrome dan Edge juga mengirim kata "Safari"
if (strpos($browser, 'Edg') !== false) {
	$browser = 'Microsoft Edge';
} elseif (strpos($browser, 'OPR') !== false || strpos($browser, 'Opera') !== false) {
	$browser = 'Opera';
} elseif (strpos($browser, 'Firefox') !== false) {
	$browser = 'Mozilla Firefox';
} elseif (strpos($browser, 'MSIE') !== false || strpos($browser, 'Trident') !== false) {
	$browser = 'Internet Explorer';
} elseif (strpos($browser, 'Chrome') !== false) {
	$browser = 'Google Chrome';
} elseif (strpos($browser, 'Safari') !== false) {
	$browser = 'Safari';
} else {
	$browser = 'Lainnya';
}

// Cegah baris palsu di log: buang enter dari data kiriman pengunjung
$url = str_replace(["\r", "\n"], ' ', $url);

$konten = "Waktu : $tanggal | IP : $ip | Browser : $browser | Alamat : $url";

// Tulis log. Jika gagal, halaman tetap jalan.
file_put_contents('/var/www/uidgid/monitorix/log.txt', $konten . "\n", FILE_APPEND | LOCK_EX);
?>
