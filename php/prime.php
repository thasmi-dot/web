<?php
$arr=array(10,50,30,80,20);
$max=$arr[0];

foreach($arr as $value){
if($value>$max){
$max=$value;

}
}
echo "largest number".$max;
?>
