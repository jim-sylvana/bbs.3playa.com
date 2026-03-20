<?php
// $Header: /hsphere/local/home/tgoesh/cvs/3playa/lib/search.php,v 1.9 2005/07/27 06:16:07 tgoesh Exp $
?>
<?php

  if (GEThas('search'))
  {
    $srch= $_GET['search'];
  }else{
    $srch= $_POST['search'];
  }
  function loop_search()
  {
    global $srch;
    static $r=NULL;
    if ($r == NULL)
    {
      $r = db_init_search($srch);
    }
    $len = db_search_len();
    $len = (is_numeric($len)?($len>0?$len:0):(strtolower($len)=="all"?-1:170));

    $a = db_get_next($r);
    if ($a)
    {
       $a['text'] = munge_clean($a['text']);
       if ($len >0)
       {
         $elps = (strlen ($a['text']) > $len ? "..." : "");
         $a['text'] = substr($a['text'],0,$len).$elps;
       }else{
         if ($len == 0) $a['text'] = "";
       }
       $a['post_id'] = enc($a['post_id']);
    }
    return $a;
  }

  $search = htmlspecialchars(stripslashes($srch),ENT_QUOTES); // should be null if was a get...

  ob_end_flush(); // end buffering
  include ("templates/search.tpl");
  exit(0);
?>
