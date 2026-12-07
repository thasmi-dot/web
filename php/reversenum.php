<?php
$num=1234;
$reverse=0;
while($num>0){
$rem=$num%10;
$reverse=($reverse * 10)+$rem;
$num=(int)($num/10);
}
echo "revrese number".$reverse;
?>
