<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
<!-- Copyright Friedrich Knauss 2003
This program is free software: you can redistribute it and/or modify
it under the terms of the GNU General Public License version 3
as published by the Free Software Foundation.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
GNU General Public License for more details.

You should have received a copy of the GNU General Public License
along with this program.  If not, see <http://www.gnu.org/licenses/>.
-->
<?php
require 'lib/db.php';
require 'lib/std.php';

$articles = 1500;
$k = 2;
$length = 800;
$data = array();
$size = array();

if (array_key_exists('l', $_GET))
{
  $length = $_GET['l'];
}
if (array_key_exists('k', $_GET))
{
  $k = $_GET['k'];
}
if (array_key_exists('posts', $_GET))
{
  $articles = $_GET['posts'];
}

function add($key, $w)
{
  global $data;
  global $size;
  $data[$key][$w] += 1;;
  $size[$key] += 1;

}

function nextword($key)
{
  global $data;
  global $size;
  $r = rand(1,$size[$key]);
  foreach ($data[$key] as $word => $count)
  {
    $r -= $count;
    if ($r <=0)
      return $word;
  }
  return "";
}

function get_post()
{
  global $articles;
  static $row = NULL;
  if ($row == NULL)
  {
    $q ="SELECT text, time FROM posts ORDER BY time DESC LIMIT $articles";
    $row = do_query($q, __FUNCTION__);
  }
  if ($a = db_get_next($row))
    return ($a['text']);
  return NULL;
}

function &get_data()
{
  global $k;
  static $data = "";
  while (($t = get_post()) != NULL)
  {
    $data .= "$t <br/>";
  }
  $data = preg_replace("/\s*?\n/", "<br/>", trim($data));
  $data = preg_replace("/\s+/", " ", trim($data));
  $data = preg_replace("#<br/>#", "\n", trim($data));
  $key[0] = strtok($data, ' ');
  for ($i = 1; $i < $k; $i++)
  {
    $key[] = strtok(' ');
  }
  ksort($key);
  $start = join($key, ' ');
  $save = $key;

  while ($w = strtok(' '))
  {
    add(join($key, ' '), $w);
    array_push($key, $w);
    array_shift($key);
  }
  while ($w = array_shift($save))
  {
    add(join($key, ' '), $w);
    array_push($key, $w);
    array_shift($key);
  }

  return $start;
}

function create($length)
{
  $out = get_data();
  $key = explode(' ',$out);
  for ($i = 0; $i < $length; $i++)
  {
    $w =& nextword(join($key, ' '));
    $out .= " $w";
    array_push($key, $w);
    array_shift($key);
  }
  return munge_text($out);
}
?>
<html><head>
<title>3playa digest for <?= date("M j Y") ?></title>
</head><body style="margin:0 15%">
<h2><a href=".">3playa</a> digest for <?= date("M j Y") ?></h2><hr />

<?= create($length) ?>
</body></html>
