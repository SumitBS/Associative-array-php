<?php
$cap=array("Maharastra"=>"Mumbai","U.P"=>"Lucknow","Telengana"=>"Hyderabad","Tamilnadu"=>"Chennai");
foreach($cap as $key=>$name){
echo" Capital of $key  is $name <br>";
echo'<hr>';
}
?>

<?php
$cap=array("Sumit"=>"25000000","Uday"=>"250000000","Nitin"=>"15000","Sushil"=>"10000");
//sort($cap);
foreach($cap as $key=>$name){
echo" Capital of Name : $key  is Salary :$name <br>";
echo'<hr>';
}
?>


<?php
function saY(){
echo"kaisan Ba! ";
}

saY();
?>



