<?php
// $Header: /hsphere/local/home/tgoesh/cvs/3playa/stats.php,v 1.9 2004/05/24 01:46:40 tgoesh Exp $
?>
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
require 'lib/phpHtmlChart.php';

  function display_table($n,$r)
  {
    echo "<table border=\"1\">\n";
    while ($a = db_get_next($r))
    {
      echo "<tr>";
      for ($i = 0; $i < $n; $i ++)
        echo "<td>".$a[$i]."</td>";
      echo "</tr>\n";
    }
    echo "</table>\n";
  }

  function chart_table($r, $name)
  {
    while ($a = db_get_next($r))
    {
      $data[]=array($a[0],$a[1],'');
    }
    echo phpHtmlChart($data,'H',$name, '', '12pt', 500, 'px', 20);
  }

  function chart_rollup($r, $name)
  {
    while ($a = db_get_next($r))
    {
      $s += $a[1];
      $data[]=array($a[0],$s,'');
    }
    echo phpHtmlChart($data,'H',$name, '', '12pt', 500, 'px', 20);
  }


  function display_rollup($n,$r)
  {
    echo '<table border="1">\n';
    while ($a = db_get_next($r))
    {
      echo "<tr>";
      for ($i = 0; $i < $n; $i ++)
      {
        if ($i == 0)
	{
          echo "<td>".$a[$i]."</td>";
	}else{
	  $s[$i] += $a[$i];
          echo "<td>".$s[$i]."</td>";
	}
      }
      echo "</tr>\n";
    }
    echo '</table>\n';
  }
//-----------------------------------------
  // status stuff
  function db_init_status_usage()
  {
    $q = "SELECT DATE_FORMAT( time, '%b %d %Y') AS date, ".
         "COUNT(*) AS count, TO_DAYS(time) AS days ".
	 "FROM posts GROUP BY days DESC LIMIT 28";
    return do_query($q, __FUNCTION__);
  }

  function  db_get_status_postcount()
  {
    $q = "SELECT COUNT(*) AS count FROM posts";
    $r = do_query($q, __FUNCTION__);
    return $r->fetch_row()[0];
  }

  function  db_get_status_users()
  {
    $q = "SELECT COUNT(*) AS count FROM userdata";
    $r = do_query($q, __FUNCTION__);
    return $r->fetch_row()[0];
  }

  function db_init_status_usercount()
  {
    $q = "SELECT DATE_FORMAT( time, '%b %d %Y') AS date, ".
         "COUNT(DISTINCT uid) AS count, TO_DAYS(time) AS days ".
	 "FROM posts GROUP BY days DESC LIMIT 28";
    return do_query($q, __FUNCTION__);
  }

  function db_init_status_visitorcount()
  {
    $q = "SELECT DATE_FORMAT( recent, '%b %d %Y') AS date, ".
         "COUNT(DISTINCT id) AS count, TO_DAYS(recent) AS days ".
	 "FROM userdata WHERE recent != 0 GROUP BY days DESC LIMIT 28";
    return do_query($q, __FUNCTION__);
  }

  function db_get_version()
  {
    $q = "SHOW VARIABLES LIKE 'version'";
    $r = do_query($q,__FUNCTION__);
    return $r->fetch_row()[1];
  }

  function db_get_thread_count()
  {
    $q = "SELECT COUNT(*) AS count FROM threads";
    $r = do_query($q, __FUNCTION__);
    return $r->fetch_row()[0];
  }
  function db_get_post_mem()
  {
    $q = "SHOW TABLE STATUS LIKE 'posts'";
    $r = do_query($q, __FUNCTION__);
    $a = $r->fetch_array();
    return round($a['Data_length']/1024)." KB";
  }
  function db_get_subs_mem()
  {
    $q = "SHOW TABLE STATUS LIKE 'subs'";
    $r = do_query($q, __FUNCTION__);
    $a = $r->fetch_array();
    return round($a['Data_length']/1024)." KB";
  }
  function db_get_all_mem()
  {
    $q = "SHOW TABLE STATUS";
    $r = do_query($q, __FUNCTION__);
    $size = 0;
    while ($a = $r->fetch_array())
    {
       $size += $a['Data_length'];
    }
    return round($size/1024)." KB";
  }

?>
<html><head>
<title>3Playa Statistics</title>
</head><body style="margin:0 15%">
<h2> 3playa Statistics</h2>
&lt;<a href=".">Home</a>&gt;
&lt;<a href="javascript:history.go(-1)">Back</a>&gt;
<br /><br />
Using PHP <?=phpversion()?> &amp; MySQL <?=db_get_version()?>.
<br /><br />
<table>
<tr><td>
Registered Users: </td><td> <?= db_get_status_users(); ?>
</td></tr> <tr><td>
Total posts:</td><td> <?= db_get_status_postcount(); ?>
</td></tr> <tr><td>
Number of Threads:</td><td> <?= db_get_thread_count() ?>
</td></tr> <tr><td>
Posting Memory: </td><td> <?= db_get_post_mem() ?>
</td></tr> <tr><td>
Subscription Memory: </td><td> <?= db_get_subs_mem() ?>
</td></tr> <tr><td>
Total Memory: </td><td> <?= db_get_all_mem() ?>
</td></tr>
</table>

<br /> <br />
<?php chart_table(db_init_status_usage(), 'Daily posts for the past couple fortnights'); ?>
<br /> <br />
<?php chart_table (db_init_status_usercount(), "Number of people posting each day for the past couple fortnights"); ?>
<br /> <br />

<?php chart_rollup(db_init_status_visitorcount(), "Number of visitors since:"); ?>
<br /> <br />

Go to the <a href="./index.php">3Playa</a>
<br /><br />

<small>This page uses <a href="http://tech.hostforadollar.com/index.php?op=articulos&task=verart&aid=15">phpHtmlGraph</a>.</small>
</body></html>

