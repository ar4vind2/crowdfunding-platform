<html>
<head>
<title>Nesting</title>
</head>
<body>
<form method="post" action="">
<label>Enter a number:</label>
<input type="text" name="fnum"><br>
<label>Enter a number:</label>
<input type="text" name="snum"><br>
<input type="submit" name="sub" value="Submit"><br>
</form>
</body>
</html>
<?php
if(($_SERVER["REQUEST_METHOD"]=="POST") && isset($_POST['sub'])){
$num1 = $_POST['fnum'];
$num2 = $_POST['snum'];

function find($a,$b){
	function compare($x,$y){
	return $x>$y?$x:$y;
	}
return compare($a,$b);
}
echo "Larger number is " . find($num1,$num2);
}
?>


