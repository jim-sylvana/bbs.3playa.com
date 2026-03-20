<?php
// $Header: /hsphere/local/home/tgoesh/cvs/3playa/lib/edit.php,v 1.4 2004/05/24 06:12:53 tgoesh Exp $
?>
<?php

  function handle_edit_post()
  {
    $thread=$_POST['thread'];
    $post=dec($_POST['edit_post']);
    if (get_uid() == db_get_post_author($thread, $post))
    {
      db_set_post_text($thread, $post, $_POST['edit_text'],get_uid());
    }
    redirect_thread($thread, enc($post));
  }

  if (array_key_exists('edit_post',$_POST))
     handle_edit_post();

  $thread = $_GET['thread'];
  $post = dec($_GET['edit_post']);
  if (get_uid() != db_get_post_author($thread, $post))
  {
    redirect_thread($thread, enc($post));
  }
  $text = db_get_post_text($thread, $post);
  $text = preg_replace('/&/','&amp;',$text);
  $post = enc($post);
  ob_end_flush(); // end buffering
  include ("templates/edit.tpl");
  exit (0);

?>
