<?php
include 'connection.php';
require_admin();
ob_clean();

$id = (int)($_POST['i'] ?? 0);
$p = $pdo->prepare("DELETE FROM car WHERE car_id = ?");
$p->execute([$id]);
echo $p->rowCount() > 0 ? "ok" : "n";
