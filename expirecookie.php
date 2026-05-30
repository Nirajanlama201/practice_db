<?php
 
 //wap or single line code to expire a cookie

setcookie("user","",time()-1);
echo "expire";

?>