<?php

data_default_timezone_set('Europe/Vienna');

$time = date(H);

if($time<12){
    return "Guten Morgen";
}
else {
    return "Guten Tag";
}





