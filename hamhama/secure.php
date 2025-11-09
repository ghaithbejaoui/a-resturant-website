<?php
function secure($x){
    $x=trim($x);
    $x=strip_tags($x);
    $x=htmlspecialchars($x);
    return $x;
}
?>