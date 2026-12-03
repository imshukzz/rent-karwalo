<?php
include 'connection.php';
ob_clean();
session_start();

$bid=(int)($_POST['data'] ?? 0);
$dob=$_POST['dob'] ?? '';
$dor=$_POST['dor'] ?? '';

$isDate = function ($d) {
	$dt = DateTime::createFromFormat('Y-m-d', $d);
	return $dt && $dt->format('Y-m-d') === $d;
};
if (!$isDate($dob) || !$isDate($dor) || $dor <= $dob)
{
	echo "d";
	exit;
}
$_POST['data'] = $bid;

	$n=$pdo->prepare("select * from car where car_id=?");
	$n->execute([$bid]);
	$na=$n->fetch(PDO::FETCH_ASSOC);
$aq=$na['quantity'];
//echo $aq;

$pq=$pdo->prepare("Select count(*) as c from booking where car_id=? and d_o_b <= ? and d_o_r >= ? and status <> 'Cancelled'");
$pq->execute([$bid, $dor, $dob]);
$pfetch=$pq->fetch(PDO::FETCH_ASSOC);

if($aq > $pfetch['c'])
{



if(empty($_SESSION['id']))
{

$_SESSION['id']=array();
$_SESSION['dob']=array();
$_SESSION['dor']=array();
//$_SESSION['quantity']=array();

if(!empty($_POST['data']))
{array_push($_SESSION['id'],$_POST['data']);
//array_push($_SESSION['quantity'],$_POST['quantity']);
array_push($_SESSION['dob'],$_POST['dob']);
array_push($_SESSION['dor'],$_POST['dor']);

}


}



else
{

if(!empty($_POST['data']))
{
$flag=0;$index=0;
$foundindex=0;

foreach($_SESSION['id'] as $r)
{
if($r==$_POST['data'])
{
$flag=1;
$foundindex=$index;
}
$index++;
}


if($flag==1)
{
$_SESSION['dob'][$index-1]=$_POST['dob'];
$_SESSION['dor'][$index-1]=$_POST['dor'];

}

else
{
array_push($_SESSION['id'],$_POST['data']);
array_push($_SESSION['dor'],$_POST['dor']);
array_push($_SESSION['dob'],$_POST['dob']);

}

}

}
}

else
{
echo "n";
}

?>