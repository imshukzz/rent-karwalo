<?php
include 'connection.php';

 $cartqua=$_POST['cartqua'];

		$n=$pdo->prepare($name);
		$n->execute();
		$na=$n->fetch(PDO::FETCH_ASSOC);

$qua = $na['quantity'];
$rate = $na['rental_rate'];
	
	if($qua<=$cartqua)
	{	$bill=$cartqua*$rate;
		echo $bill;
	}
	else
		echo "QUANTITY UNAVAILABLE";
}
?>