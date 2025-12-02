<?php

data_default_timezone_set('Europe/Vienna');

$date = date(H);

if($date<12){
    return "Guten Morgen";
}
else {
    return "Guten Tag";
}





