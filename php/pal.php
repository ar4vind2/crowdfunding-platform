<html>
<head>
<title>palindrome</title>
</head>
<body>
 <form method="post" action="">
	<label>Enter the number</label>
	<input type="text" id="number" name="num"><br>
        <input type="submit" name="sub" value="check">
 </form>
 </body>
</html>

<?php
if(($_SERVER("REQUEST_METHOD")=="POST") && isset($_POST['sub']){
$number=$_POST['num'];
$rev=0;
while($number>0){
 $d=$number%10;
 $rev=$rev*10+$d;
 $number=int()($number/10);
}
if($number==$rev){
  echo "$number is palindrome";
}
else{
  echo "$number is not palindrome";
}
}
?>
