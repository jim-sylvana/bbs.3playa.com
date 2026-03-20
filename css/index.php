<html><head>
<title>3playa style sheet repository</title>
</head><body>
<h1> 3playa style sheet repository </h1>

list of style sheets:<ul>
<?php
$d = opendir('.');
while ($f = readdir($d)) $a[] = $f;
sort($a);
foreach ($a as $f)
{
  if (preg_match("/.*\.css/",$f))
  {
    echo "<li><a href=\"./$f\">$f</a></li>";
  }
}
?>
</ul>

</body></html>
