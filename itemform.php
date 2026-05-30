<?php
include("menu.php");
?>

<div class="main-content">
	<p>Item insertion</p>
	<hr>
	<br>
	<fieldset>
<form action="insertitems.php" method="post">
	ItemName : <input type="text" name="itemname">
	price    : <input type="number" name="price">
	photo    : <input type="file" name="photo">
	remarks  : <input type="text" name="remarks">
	<input type="submit" name="btn" class="button" style="background-color: green;">
	<input type="reset" name="btn" class="button" style="background-color: blue">
	<input type="button" name="btn" class="button" value="delete" style="background-color: red;">
</form>
