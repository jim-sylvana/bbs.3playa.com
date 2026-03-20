<?php
// $Header: /hsphere/local/home/tgoesh/cvs/3playa/lib/edit_profile.php,v 1.8 2005/02/12 06:19:55 tgoesh Exp $
?>
<?php //profile management

  function show_profile()
  {
    $uid=get_uid();
    $a = db_get_profile($uid);
    $user= $a['user'];
    $byline= $a['byline'];
    $email = $a['email'];
    $pagesize = $a['pagesize'];
    $days_viewed = $a['days_viewed'];
    $passwdstatus = $_SESSION['passwd_status']; unset($_SESSION['passwd_status']);

    $day_select='';
    for ($i=1; $i<=7; $i++)
    {
      $day_select .= "<option class=\"form\" value=\"$i\"";
      if ($i == $days_viewed) $day_select .= " selected";
      $day_select .= ">$i\n";
    }
    $day_select .= "<option class=\"form\" value=\"-1\"";
    if ($days_viewed==-1) $day_select .= " selected";
    $day_select .= ">&#8734;\n";

    $page_count_select='';
    for ($i=5; $i<=80; $i+= ($i>=40?20:($i>=20?10:5)))
    {
      $page_count_select .= "<option class=\"form\" value=\"$i\"";
      if ($i == $pagesize) $page_count_select .= " selected";
      $page_count_select .= ">$i\n";
    }

    $style_select=list_styles($a['style']);
    $option_style_select=list_option_styles($a['optionstyle']);

    ob_end_flush(); // end buffering
    include ("templates/edit_profile.tpl");
  }

  function handle_set_email()
  {
    db_set_email(get_uid(), $_POST['email']);
    redirect_none();
  }

  function handle_set_byline()
  {
    db_set_byline(get_uid(), $_POST['byline']);
    redirect_none();
  }

  function handle_set_passwd()
  {
    $old = $_POST['oldpass'];
    $new = $_POST['newpass'];
    $ver = $_POST['verpass'];
    if (!cmp_passwd(get_uid(), $old))
    {
      $_SESSION['passwd_status'] = "Failed";
    }elseif ($new != $ver)
    {
      $_SESSION['passwd_status'] = "Failed (verification mismatch)";
    }elseif (strlen($new)<4)
    {
      $_SESSION['passwd_status'] = "Failed (too short)";
    }else{
      db_set_passwd(get_uid(),crypt_passwd($new));
      $_SESSION['passwd_status'] = "Changed";
    }
  }

  function handle_set_days_viewed()
  {

    if ($_POST['days_viewed'] != 0)
    {
      db_set_days_viewed(get_uid(), $_POST['days_viewed']);
      $_SESSION['days_viewed'] = $_POST['days_viewed'];
    }
    redirect_none();
  }

  function handle_set_pagesize()
  {
    if ($_POST['pagesize'] != 0)
    {
      db_set_pagesize(get_uid(), $_POST['pagesize']);
      $_SESSION['display_count'] = $_POST['pagesize'];
    }
    redirect_none();
  }

  function handle_set_option_style()
  {
    if ($_POST['optionstyle'] != '')
    {
      db_set_option_style(get_uid(), $_POST['optionstyle']);
      $_SESSION['optionstyle'] = $_POST['optionstyle'];
    }
    redirect_none();
  }

  function handle_set_style()
  {
    if ($_POST['style'] != '')
    {
      db_set_style(get_uid(), $_POST['style']);
      $_SESSION['style'] = $_POST['style'];
    }
    //redirect_none();
  }
  
  function list_option_styles($style)
  {
    $styles = array('hidden','abbreviated');
    $ret = '';
    foreach($styles as $s)
    {
        $sel = (($s == $style) ? " selected" : '');
        $ret .= "<option class=\"form\" value=\"$s\"$sel>$s\n";
    }
    return $ret;
  }

  function list_styles($style)
  {
    $dir=opendir("./css");
    while (($file=readdir($dir)) != false)
    {
      if (preg_match('/^(\w.*)\.css/', $file, $arr) != 0)
      {
        $files[]=$arr[1];
      }
    }
    sort ($files);
    $ret = '';
    foreach($files as $file)
    {
        $sel = (($file == $style) ? " selected" : '');
        $ret .= "<option class=\"form\" value=\"$file\"$sel>$file\n";
    }
    return $ret;
  }

  function handle_catchup()
  {
    db_catchup(get_uid(),intval($_GET['catchup']));
    redirect_none();
  }

  function handle_unbookmark()
  {
    $t = $_GET['thread'];
    $p = dec($_GET['post']);
    db_unbookmark(get_uid(),$t,$p);
  }

  function get_bookmarks()
  {
    static $r = NULL;
    if ($r == NULL) $r = db_init_get_bookmarks(get_uid());
    if ($a =  db_get_next($r))
    {
      $a['post'] = enc($a['post']);
    }
    return $a;
  }

  switch (1)
  {
    case (array_key_exists('byline',$_POST)):
      handle_set_byline();
    break;
    case (array_key_exists('email',$_POST)):
      handle_set_email();
    break;
    case (array_key_exists('style',$_POST)):
      handle_set_style();
    break;
    case (array_key_exists('optionstyle',$_POST)):
      handle_set_option_style();
    break;
    case (array_key_exists('pagesize',$_POST)):
      handle_set_pagesize();
    break;
    case (array_key_exists('profiling',$_GET)):
      handle_set_profiling();
    break;
    case (array_key_exists('days_viewed',$_POST)):
      handle_set_days_viewed();
    break;
    case (array_key_exists('oldpass',$_POST)):
      handle_set_passwd();
    break;
    case (array_key_exists('catchup',$_GET)):
      handle_catchup();
    break;
    case (array_key_exists('unbookmark',$_GET)):
      handle_unbookmark();
    break;
    case (array_key_exists('edit_profile',$_GET)):
      show_profile();
      exit(0);
  }
  redirect_func('edit_profile');
  exit (0);

?>
