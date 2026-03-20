<?php
// $Header: /hsphere/local/home/tgoesh/cvs/3playa/lib/admin.php,v 1.3 2005/01/07 04:52:15 tgoesh Exp $
?>

<?php
  function show_admin($msg)
  {
    $user = db_get_user(get_uid());
    ob_end_flush(); // end buffering
    include ("templates/admin.tpl");
    reset_admin();
  }

  function get_bans()
  {
    static $r = NULL;
    if ($r == NULL) $r = db_init_get_bans(get_uid());
    return db_get_next($r);
  }

  function get_threads()
  {
    static $r=NULL;
    if ($r == NULL) $r = db_init_get_userthreads(get_uid());
    return db_get_next($r);
  }

  function verify_thread($thread)
  {
    return (get_uid() == db_get_creator($thread));
  }

  function handle_delete_thread()
  {
    $th = $_GET['delete_thread'];
    if (verify_thread($th) && db_thread_deleteable($th))
    //if (verify_thread($th))
    {

      $i = db_get_thread_info($th);
      db_delete_thread($th);
      $msg = "Deleted '".$i['name']."'.<br />\n";
    }
    show_admin($msg);
  }

  switch (1)
  {
    case (GEThas("delete_thread")):
      handle_delete_thread();
    break;
    default: // display page
      show_admin("");
    break;
  }

?>
