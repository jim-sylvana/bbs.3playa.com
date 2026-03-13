<?php
// $Header: /hsphere/local/home/tgoesh/cvs/3playa/lib/posts.php,v 1.36 2005/08/10 21:05:01 tgoesh Exp $
?>
<?php
//-----------------------------------------
  // ban stuff
  
  function confirm_ban()
  {
    $thread=$_GET['thread'];
    $a = db_get_thread_info($thread);
    $threadname = $a['name'];
    $post = dec($_GET['post']);
    $a_uid = db_get_post_author($thread, $post);
    $author = db_get_user($a_uid);
    $post = enc($post);
   
    // check for ownership
    if (db_get_creator($thread) == get_uid())
    {
      if (db_banned($a_uid, $thread) > 0)
      {
        db_inc_ban($thread, dec($post), $reason);
      }else{
        include "templates/ban.tpl";
        exit(0);
      }
    }
    redirect_thread($thread,$post);
  }

  function handle_ban()
  {
    $thread=$_POST['thread'];
    $post=dec($_POST['post']);
    $reason=$_POST['reason'];
    $time=$_POST['time'];
    if (db_get_creator($thread) == get_uid())
    {
      db_inc_ban($thread, $post, $reason, $time);
    }
    redirect_thread($thread,enc($post));
  }

  function handle_unban()
  {
    if (GEThas('uid')) // unban by uid
    {
      $thread=$_GET['thread'];
      $uid = $_GET['uid'];
      if (db_get_creator($thread) == get_uid())
      {
        db_unban_by_uid($thread, $uid);
      }
      // kludgy - this is so far the only place that calls unban by uid
      include "lib/admin.php";
    }elseif (GEThas('thread')) // unban by post
    {
      $thread=$_GET['thread'];
      $post = dec($_GET['post']);
      if (db_get_creator($thread) == get_uid())
      {
        db_unban_by_post($thread, $post);
      }
      show_posts($thread,$post);
    }
  }

//-----------------------------------------
// plonk

  function handle_plonk()
  {
    $thread=$_GET['thread'];
    $post=dec($_GET['post']);
    db_plonk(get_uid(), db_get_post_author($thread, $post));
    redirect_thread($thread, enc($post));
  }

  function handle_unplonk()
  {
    $thread=$_GET['thread'];
    $post=dec($_GET['post']);
    db_unplonk(get_uid(), db_get_post_author($thread, $post));
    redirect_thread($thread, enc($post));
  }


//-----------------------------------------
// bookmark

  function handle_bookmark()
  {
    $thread = $_GET['thread'];
    $post = dec($_GET['post']);
    db_addbookmark(get_uid(),$thread, $post);
    redirect_thread($thread,enc($post));
  }
//-----------------------------------------
  // thread viewing stuff
  
  function has_unread($l, $u)
  {
    $r= db_has_unread($l, $u);
    return $r;
  }

  function next_unread($u,$p)
  {
    $r= db_next_unread($u,$_SESSION['priority']);
    return $r;
  }

  function handle_view_unread()
  {
    $uid=get_uid();
    $thread = 0;
    $thread=$_GET['thread'];
    if ($_SESSION['priority'] == 0) $_SESSION['priority'] = 2;


    // see if any left in current thread
    if ($thread > 0 && has_unread($thread, $uid))
    {
      redirect_thread($thread, enc(db_get_lastread($thread, get_uid())));
    } elseif ($thread = next_unread($uid))
    {
      redirect_thread($thread, enc(db_get_lastread($thread, get_uid())));
    }else{
      $_SESSION['priority'] = 2;
      redirect_func();
    }
  }

  
  function init_posts($t, $s)
  {
    global $thread, $start, $creator;
    $thread = $t;
    $start = $s;
    $a = db_get_subs($thread, get_uid());	// lastread, priority
    $a += db_get_thread_info($thread);		// name, creator, postcount, uid, email
    $a['start']=$s;
    $a['is_creator'] = $creator = ($a['uid'] == get_uid());
    $a['id'] = $t;
    // set up nav links.
    $e = $a['postcount'];
    $d = $_SESSION['display_count'];
    $a['next'] = enc(($s+$d <= $e)?$s+$d:0);
    $a['prev'] = enc(($s > 1)?$s-1:0);
    $a['first'] = enc(($s > 1)?1:0);
    $a['last'] = enc($e);
    $a['new_lastread'] = max($a['lastread'],min($s+$d-1,$e));
    $a['at_end'] = ($s+$d>$e);
    $a['is_banned'] = db_banned(get_uid(), $thread);
    if ($a['is_banned']>0)
    {
      $a['ban_reason']=db_get_ban_reason(get_uid(),$thread);
    }
    $a['info'] = email_info($a['email']);
    $a['email'] = munge_email($a['email']);
    return $a;
  }

  function loop_posts()
  {
    global $thread, $start, $creator;
    static $r = NULL;
    if ($r == NULL)
      $r = db_init_get_post($thread,$start,$_SESSION['display_count'],$creator);
    if ($a = db_get_next($r))
    {
      $a['is_author'] = ($a['uid'] == get_uid());
      $a['text'] = munge_text($a['text']);
      $a['byline'] = munge_text($a['byline']);
      $a['info'] = email_info($a['email']);
      $a['email'] = munge_email($a['email']);
      $a['plonked'] = db_plonked(get_uid(),$a['uid']);
      $a['post_id'] = enc($a['post_id']);
    }
    
    return $a;
  }

  function show_posts($th,$p=0)
  {
    if ($p > 0)					// specified by call
    {
      $s = $p;
    }
    elseif (GEThas('start'))	// specified by html
    {
      $s = dec($_GET['start']);
    }
    elseif (GEThas('end'))	// specified by html
    {
      $s = 1+dec($_GET['end'])-$_SESSION['display_count'];
      if ($s <1)
      {
        $s = 1;
      }
    }else{					// get last post force reload to allow back navigation.
      // force page to load at particular that post.
      redirect_thread($th, enc(db_get_lastread($th, get_uid())));
    }

    $t=init_posts($th, $s);
    $t['nameclean'] = munge_clean($t['name']);
    $t['name'] = munge_text($t['name']);
    if ($t['description'])
    {
      $t['description'] = munge_text($t['description']);
    }

    ob_end_flush(); // end buffering
    include ("templates/posts.tpl");
    db_set_subs($t['id'], get_uid(), $t['new_lastread'], $t['priority']);
  }

  function handle_post()
  {
    $thread= $_POST['thread'];
    $text = $_POST["post_text"];
    $uid = $_POST["uid"]; 
    if (POSThas("preview"))
    {
      ob_end_flush(); // end buffering
      include ("templates/preview.tpl");
      exit(0);
    }
    // do a little bit of security stuff
    if ($uid == get_uid() && db_banned($uid, $thread)<2 && $text != '')
    {
      // $a = db_get_thread_info($thread);
      // if (!($a['postcount']%100==99 && preg_match("/whee/i", $text)))
      db_add_post($thread,get_uid(),$text);
    }
    redirect_thread($thread, enc(db_get_lastread($thread, get_uid())));
  }

  function handle_priority()
  {
    $t = $_GET['thread'];
    $s = db_get_subs($t,get_uid());
    if ($_GET['thread_priority'] == "up") $s['priority'] += 1;
    if ($_GET['thread_priority'] == "down") $s['priority'] -= 1;
    if ($s['priority'] < 0) $s['priority'] = 0;
    if ($s['priority'] > 3) $s['priority'] = 3;
    db_set_subs($t,get_uid(),$s['lastread'],$s['priority']);
    if ($s['priority'] > 0)
    {
      redirect_thread($t,$_GET['start']);
    }else{
      redirect_func();
    }
  }

  function handle_adopt()
  {
    $t = $_GET['adopt'];
    if (db_thread_adoptable($t))
    {
      db_set_thread_owner($t, get_uid());
    }
    redirect_thread($t,$_GET['start']);
  }

  function handle_archive()
  {
    $t = $_GET['archthread'];
    if (db_thread_adoptable($t))
    {
      $p = db_get_prefs(get_uid());
      db_archive_thread($t, 'Archived by '.$p['user'].'.');
    }
    redirect_func();
  }


  switch (1)
  {
    case (POSThas('post_text')):
       handle_post();
    break;
    case (GEThas('view_thread')):
       show_posts($_GET['view_thread']);
    break;
    case (GEThas('view_unread')):
       handle_view_unread($_GET['view_unread']);
    break;
    case (GEThas('plonk')):
      handle_plonk();
    break;
    case (GEThas('unplonk')):
      handle_unplonk();
    break;
    case (GEThas('ban')):
      confirm_ban();
    break;
    case (POSThas('ban')):
      handle_ban();
    break;
    case (GEThas('unban')):
      handle_unban();
    break;
    case (GEThas('bookmark')):
      handle_bookmark();
    case (GEThas('thread_priority')):
      handle_priority();
    break;
    case (GEThas('adopt')):
      handle_adopt();
    break;
    case (GEThas('archthread')):
      handle_archive();
    break;

  }
  exit (0);

?>
