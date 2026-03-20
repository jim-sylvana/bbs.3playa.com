<?php
// $Header: /hsphere/local/home/tgoesh/cvs/3playa/lib/edit_thread.php,v 1.3 2005/01/07 04:52:15 tgoesh Exp $
?>
<?php

//-----------------------------------------
  // thread creation stuff

  function verify_thread($thread)
  {
    return (get_uid() == db_get_creator($thread));
  }

  function show_edit_thread()
  {
    $thread = $_GET['edit_thread'];
    if (!verify_thread($thread))
    {
      redirect_func(); //exits
    }
    $a = db_get_thread_info($thread);

    ob_end_flush(); // end buffering
    include ("templates/edit_thread.tpl");
    exit (0);
  }
  
  function handle_change_thread_description()
  {
     $thread = $_POST['edit_thread'];
     if (verify_thread($thread))
     {
       $new = $_POST['set_description'];
       db_set_thread_description($thread, $new);
     }
     
     redirect_func("edit_thread=$thread");
  }

  function handle_archive_thread()
  {
     $thread = $_POST['edit_thread'];
     if (verify_thread($thread))
     {
       db_archive_thread($thread, $_POST['archive']);
     }
     redirect_func("edit_thread=$thread");
  }

  function handle_unarchive_thread()
  {
    $thread = $_GET['edit_thread'];
    if (verify_thread($thread))
    {
      db_unarchive_thread($thread);
    }
    redirect_func("edit_thread=$thread");
  }

  function handle_new_owner()
  {
    $thread = $_POST['edit_thread'];
    if (verify_thread($thread))
    {
      $a = db_get_thread_info($thread);
      $no = $_POST['new_owner'];
      ob_end_flush(); // end buffering
      include ("templates/edit_thread.tpl");
      exit (0);
    }
    redirect_func("edit_thread=$thread");
  }

  function get_new_owners($no)
  {
    static $r = null;
    if ($r == null)
    {
      $r = db_get_users_like($no);
    }
    return db_get_next($r);
  }

  function handle_set_owner()
  {
    $thread = $_GET['edit_thread'];
    if (verify_thread($thread))
    {
      db_set_thread_owner($thread, $_GET['change_owner']);
    }
    redirect_thread($thread);
  }


  switch (1)
  {
    case (array_key_exists('set_description',$_POST)):  
       handle_change_thread_description();
    break;
    case (array_key_exists('archive',$_POST)): 
       handle_archive_thread();
    break;
    case (array_key_exists('unarchive',$_GET)):
       handle_unarchive_thread();
    break;
    case (array_key_exists('new_owner',$_POST)):
       handle_new_owner();
    break;
    case (array_key_exists('change_owner',$_GET)):
       handle_set_owner();
    break;
    default: // display threads, done below.
      show_edit_thread(); 
    break;
  }
?>
