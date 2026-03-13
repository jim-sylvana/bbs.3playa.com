<?php
// $Header: /hsphere/local/home/tgoesh/cvs/3playa/lib/threads.php,v 1.11 2005/02/13 15:01:20 tgoesh Exp $
?>
<?php

//-----------------------------------------
  // thread creation stuff

  function show_create_thread($err = '')
  {
    ob_end_flush(); // end buffering
    include ("templates/create_thread.tpl");
    exit (0);
  }
  
  function handle_create_thread()
  {
     $new = $_POST['create_thread'];

     if (strlen($new) <1)
     {
       show_create_thread("Missing thread name.");
     }
     if(db_thread_exists($new))
     {
       show_create_thread("Thread exists.");
     }
     $d = $_POST['thread_description'];
     redirect_thread(db_create_thread(get_uid(), $new, $d), 0);
  }

  function loop_thread()
  {
    static $r = NULL;
    if ($r == NULL)
    {
      $r =db_init_threadlist(get_uid(), $_SESSION['days_viewed'],$_SESSION['priority']);
    }
    if ( $a= db_get_next($r))
    {
      if ($a['lastread']==NULL) $a['lastread'] = 0;
      if ($a['priority']==NULL) $a['priority'] = 2;
      $a['unread'] = $a['postcount'] - $a['lastread'];
      $a['name'] = munge_clean($a['name']);
      $a['lastread'] = enc($a['lastread']);
      $a['description'] = munge_clean($a['description']);
    }
    return $a;
  }

  function list_threads()
  {
    ob_end_flush(); // end buffering
    include ("templates/threads.tpl");
    exit (0);
  }

  function handle_priority()
  {
    $_SESSION['priority'] = $_GET['show_priority'];
    list_threads();
  }


  switch (1)
  {
    case (GEThas('create_thread')):  // this displays the form
       show_create_thread();
    break;
    case (POSThas('create_thread')): // this processes the form
       handle_create_thread();
    break;
    case (GEThas('hide_thread')):
      handle_hide_thread();
    break;
    case (GEThas('show_thread')):
      handle_show_thread();
    break;
    case (GEThas('show_priority')):
      handle_priority();
    break;
    default: // display threads, done below.
      list_threads(); 
    break;
  }
?>
