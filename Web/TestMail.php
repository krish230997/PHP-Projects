<?php
$to = "khelojikrish@gmail.com";
$subject = "My subject";
$txt = "Hello world!";
$headers = "From: krishsecured@gmail.com" . "\r\n";

if(mail($to,$subject,$txt,$headers))
{
echo "Done";
}
?>