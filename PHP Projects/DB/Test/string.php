<?php

$s=" this is itvedant class   ";

echo $s;

echo "<br>Length of String ".strlen($s);

echo "<br>Upper Case:".strtoupper($s);

echo "<br>".ucfirst($s);

echo "<br>".ucwords($s);

echo "<br>".strrev($s);

echo "<br>".chunk_split($s,2,",");

echo "<br>".strlen(trim($s));


?>