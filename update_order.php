<?php 

include 'connection.php';
require_admin();

$i=(int)($_POST['id'] ?? 0);

$q=$pdo->prepare("update booking set status = 'Completed' where book_id=?");
$q->execute([$i]);



?>