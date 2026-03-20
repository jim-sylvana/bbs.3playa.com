<?php
// $Header: /hsphere/local/home/tgoesh/cvs/3playa/lib/arch_threads.php,v 1.2 2005/02/13 15:01:20 tgoesh Exp $
?>
<?php

//-----------------------------------------
  // thread creation stuff

  function loop_arch_thread()
  {
    static $r = NULL;
    if ($r == NULL)
    {
      $r =db_init_arch_threadlist(get_uid());
    }
    if ( $a= db_get_next($r))
    {
      $a['name'] = munge_clean($a['name']);
      $a['postcount'] = enc($a['postcount']);
    }
    return $a;
  }

  function list_threads()
  {
    ob_end_flush(); // end buffering
    include ("templates/arch_threads.tpl");
    exit (0);
  }

  switch (1)
  {
    default: // display threads, done below.
      list_threads(); 
    break;
  }
?>
