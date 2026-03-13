<?php
// $Header: 
?>
<?php
  function save_user_profile()
  {
    
    db_save_profile(get_uid(),$_POST['profile']);
    edit_user_profile(get_uid());
  }

  function edit_user_profile($uid)
  {
    $a=db_get_profile($uid);
    $user= $a['user'];
    $recent = substr($a['recent'],0,-3);
    $byline= munge_text($a['byline']);
    $email = munge_email($a['email']);
    $munged = munge_text($a['profile']);
    $profile = preg_replace('/&/','&amp;',$a['profile']);
    ob_end_flush(); // end buffering
    include ("templates/edit_profile.tpl");
    exit(0);
  }

  //show user information management
  function show_user_profile($uid)
  {
    if ($uid == get_uid() || $uid == '')
    {
      edit_user_profile(get_uid());
    }
    $a=db_get_profile($uid);
    $user= $a['user'];
    $recent = substr($a['recent'],0,-3);
    $byline= munge_text($a['byline']);
    $email = munge_email($a['email']);
    $munged = munge_text($a['profile']);

    ob_end_flush(); // end buffering
    include ("templates/user_profile.tpl");
    exit(0);
  }

  if (POSThas('profile'))
  {
    save_user_profile();
    exit(0);
  }

  show_user_profile($_GET['profile']);
?>
