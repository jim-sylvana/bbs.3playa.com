<?php

  define ("SESSION_TIMEOUT", 45*60); // 45 minutes
  define ("THREAD_LIFECLOCK", 4*30); // how many days old a thread must be before it can be deleted
  define ("THREAD_ORPHANAGE", 6*30); // how many days old a thread must be before it's put up for adoption
  define ("USER_LIFECLOCK", 6*30); // how many days a user must be gone before his threads are put up for adoption

  require "lib/std.php";
  require "lib/db.php";


  $thread=$_GET['dump_thread'];
  $a = db_get_thread_info($thread);
  $end = $a['postcount'];

  $r = db_init_get_post($thread,1,$end,0);
  while ($a = db_get_next($r))
  { ?>
    <b><?= $a['user'] ?> - <?= $a['time']?></b><br />
    <?= munge_text($a['text']) ?>
    <br /><br />
  <?  }


?>
