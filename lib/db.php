<?php
// $Header: /hsphere/local/home/tgoesh/cvs/3playa/lib/db.php,v 1.60 2005/07/27 06:16:07 tgoesh Exp $
?>
<?php
/*

function returned array index reference:

db_get_prefs: user, email, byline, pagesize, days_viewed, style
db_init_threadlist: id, name, lastmod, postcount, lastread, priority, description
db_get_thread_info: name, creator, postcount, uid, email
db_init_get_post: banned, user, uid, time, text, post_id, email, byline
db_get_subs: lastread, priority
db_init_search: thread_id, post_id, user, time, text
db_init_get_userposts time, text, thread, thread_id, post_id

*/

//-----------------------------------------
  // database stuff

  function do_query($q, $f)
  {
    $db = get_db();
    if (!($r = $db->query($q)))
    {
      echo "query: $q<br />\n";
      die("$f: ".$db->error);
    }
    return $r;
  }

  function get_db()
  {
    require('lib/passwds.php');
    static $db = NULL;
    if ($db == NULL)
    {
      //echo "$database_host - $database_user - $database_passwd";
  //    $db = mysql_connect($database_host, $database_user, $database_passwd)
  //       or die ('couldn\'t connect to database, try <a  href="javascript: window.location.reload()">reload</a>.');
  //    mysql_select_db($database_name, $db)
   //      or die("couldn't open database. what a screwed up world.");
      $db = new mysqli($database_host, $database_user, $database_passwd, $database_name );

      /*
       * This is the "official" OO way to do it,
       * BUT $connect_error was broken until PHP 5.2.9 and 5.3.0.
       */
      if ($db->connect_error) {
        die("couldn't open database. what a screwed up world.");
      }
    }
    return $db;
  }

  function db_get_next($r)
  {
    return $r->fetch_array();
  }

//-----------------------------------------
  // prefs stuff

  function db_get_email($uid)
  {
    $q = "SELECT email FROM userdata WHERE id=$uid LIMIT 1";
    $a = do_query($q, __FUNCTION__)->fetch_array();
    return $a['email'];
  }

  function db_set_email($uid,$email)
  {
    $q = "UPDATE LOW_PRIORITY userdata SET email='$email' WHERE id=$uid LIMIT 1";
    do_query($q,__FUNCTION__);
  }

  function db_set_registered($uid)
  {
    $q = "UPDATE LOW_PRIORITY userdata SET regemail=email WHERE id=$uid LIMIT 1";
    do_query($q,__FUNCTION__);
    
  }

  function db_is_registered($uid)
  {
    $q = "SELECT regemail FROM userdata WHERE id=$uid LIMIT 1";
    $a = do_query($q, __FUNCTION__)->fetch_array();
    return ($a['regemail'] != NULL);
  }

  function db_get_prefs($uid)
  {
    $q= "SELECT user, email, byline, pagesize, days_viewed, style, optionstyle FROM userdata WHERE id=$uid LIMIT 1";
    return do_query($q,__FUNCTION__)->fetch_array();
  }

  function db_set_byline($uid,$byline)
  {
    $q = "UPDATE LOW_PRIORITY userdata SET byline='$byline' WHERE id=$uid LIMIT 1";
    do_query($q,__FUNCTION__);
  }

  function db_set_passwd($uid,$passwd)
  {
    $q = "UPDATE LOW_PRIORITY userdata SET passwd='$passwd' WHERE id=$uid LIMIT 1";
    do_query($q,__FUNCTION__);
  }

  function db_get_style($uid)
  {
    $q = "SELECT style FROM userdata WHERE id=$uid LIMIT 1";
    $a = do_query($q,__FUNCTION__)->fetch_array();
    return ($a['style']);
  }

  function db_set_style($uid, $style)
  {
      $q = "UPDATE LOW_PRIORITY userdata SET style='$style' WHERE id=$uid LIMIT 1";
      do_query($q,__FUNCTION__);
  }

  function db_get_option_style($uid)
  {
    $q = "SELECT optionstyle FROM userdata WHERE id=$uid LIMIT 1";
    $a = do_query($q,__FUNCTION__)->fetch_array();
    return ($a['optionstyle']);
  }

  function db_set_option_style($uid, $style)
  {
      $q = "UPDATE LOW_PRIORITY userdata SET optionstyle='$style' WHERE id=$uid LIMIT 1";
      do_query($q,__FUNCTION__);
  }

  function db_get_days_viewed($uid)
  {
    $q = "SELECT days_viewed FROM userdata WHERE id=$uid LIMIT 1";
    $a = do_query($q,__FUNCTION__)->fetch_array();
    return ($a['days_viewed']);
  }

  function db_set_days_viewed($uid, $days_viewed)
  {
      $q = "UPDATE LOW_PRIORITY userdata SET days_viewed=$days_viewed WHERE id=$uid LIMIT 1";
      do_query($q,__FUNCTION__);
  }

  function db_set_pagesize($uid, $pagesize)
  {
      $q = "UPDATE LOW_PRIORITY userdata SET pagesize='$pagesize' WHERE id=$uid LIMIT 1";
      do_query($q,__FUNCTION__);
  }

  function db_get_pagesize($uid)
  {
    $q = "SELECT pagesize FROM userdata WHERE id=$uid LIMIT 1";
    $a = do_query($q,__FUNCTION__)->fetch_array();
    return ($a['pagesize']);
  }

  function db_update_recent($uid)
  {
//    $q = "UPDATE LOW_PRIORITY userdata SET recent=NOW() WHERE id=$uid LIMIT 1";
//    do_query($q,__FUNCTION__);
// change amde to log the last IP with each login.
// JRK 2-21-08
    $ip = $_SERVER['REMOTE_ADDR'];
    $q = "UPDATE LOW_PRIORITY userdata SET recent=NOW(), last_ip='$ip' WHERE id=$uid LIMIT 1";
    do_query($q,__FUNCTION__);
  }

  function db_get_admin($uid)
  {
    $q = "SELECT admin_banned, admin_oldthreads FROM userdata WHERE id=$uid LIMIT 1";
    //echo $q; exit(0);
    return(do_query($q,__FUNCTION__)->fetch_array());
  }
  function db_update_admin($uid)
  {
    db_purge_bans();
    $q = "UPDATE LOW_PRIORITY userdata SET admin_oldthreads=".db_old_threads($uid).", ".
         "admin_banned=".db_ban_count($uid)." WHERE id=$uid LIMIT 1";
    do_query($q,__FUNCTION__);
  }

//-----------------------------------------
// profile

  function db_get_profile($uid)
  {
    $q= "SELECT user, email, byline, profile, recent FROM userdata WHERE id=$uid LIMIT 1";
    return do_query($q,__FUNCTION__)->fetch_array();
  }

  function db_save_profile($uid, $txt)
  {
    $q = "UPDATE LOW_PRIORITY userdata SET profile='$txt' WHERE id=$uid LIMIT 1";
    do_query($q,__FUNCTION__);
  }

//-----------------------------------------
  // thread stuff

  function db_get_thread_info($thread)
  {
    $q = "SELECT name, userdata.user AS creator, postcount, uid, email, ".
         "threads.id as id, description, archive, ".
	 "(DATE_SUB(CURDATE(), INTERVAL ".THREAD_LIFECLOCK." DAY) > lastmod) as deleteable, ".
	 "((DATE_SUB(CURDATE(), INTERVAL ".THREAD_ORPHANAGE." DAY) > lastmod AND archive IS NULL) OR ".
	 " (DATE_SUB(CURDATE(), INTERVAL ".USER_LIFECLOCK." DAY) > recent)) as adoptable ".
	 "FROM threads, userdata ".
	 "WHERE uid=userdata.id AND threads.id = $thread LIMIT 1";
    return (do_query($q, __FUNCTION__)->fetch_array());
  }

  function db_thread_exists($name)
  {
     $q = "SELECT name FROM threads WHERE name='$name' LIMIT 1";
     return (do_query($q, __FUNCTION__)->fetch_array());
  }

  function db_thread_adoptable($thread)
  {
    $q = " SELECT ((DATE_SUB(CURDATE(), INTERVAL ".THREAD_ORPHANAGE." DAY) > lastmod AND archive IS NULL) OR ".
	 " (DATE_SUB(CURDATE(), INTERVAL ".USER_LIFECLOCK." DAY) > recent)) as adoptable ".
	 "FROM threads, userdata ".
	 "WHERE uid=userdata.id AND threads.id = $thread LIMIT 1";
    $a = do_query($q, __FUNCTION__)->fetch_array();
    return ($a['adoptable']);
  }

  function db_thread_deleteable($thread)
  {
    $q = "SELECT (DATE_SUB(CURDATE(), INTERVAL ".THREAD_LIFECLOCK." DAY) > lastmod) as deleteable ".
         "FROM threads WHERE id = $thread LIMIT 1";
    $a = do_query($q, __FUNCTION__)->fetch_array();
    return ($a['deleteable']);
  }

  function db_create_thread($uid,$name,$desc)
  {
     $q = "INSERT LOW_PRIORITY INTO threads ".
          "(name, uid, db_text_encode(description)) ".
	  "VALUES ".
	  "('$name', $uid, '$desc')";
     $r = do_query($q, __FUNCTION__);
     $q = "SELECT id FROM threads WHERE name='$name'";
     $a = do_query($q, __FUNCTION__)->fetch_array();
     return ($a['id']);
  }

  function db_set_thread_description($thread, $desc)
  {
    $q = "UPDATE LOW_PRIORITY threads SET description='$desc', lastmod=lastmod WHERE id=$thread LIMIT 1";
    //echo $q; exit(0);
    do_query($q, __FUNCTION__);
  }

  function db_set_thread_owner($thread, $own)
  {
    $q = "UPDATE LOW_PRIORITY threads SET uid=$own, lastmod=lastmod WHERE id=$thread LIMIT 1";
    //echo $q; exit(0);
    do_query($q, __FUNCTION__);
  }

  function db_init_arch_threadlist($uid, $days,  $priority)
  {
    $q = "SELECT id, name, postcount, description ".
	 "FROM threads ".
	 "WHERE archive IS NOT NULL ".
         "ORDER BY name ASC";
    return do_query($q, __FUNCTION__);
  }

  function db_init_threadlist($uid, $days,  $priority)
  {
    $q = "SELECT id, name, lastmod, postcount, lastread, priority, description ".
	 "FROM threads LEFT JOIN subs ON id=thread ".
	 " AND (subs.uid=$uid OR subs.uid IS NULL) ".
	 "WHERE archive IS NULL ";
    if ($priority > 0)
    {
      $q .= " AND (priority >= $priority OR ($priority <=2 AND priority IS NULL)) ";
      if ($days > 0)
        $q .= "AND (lastmod > (CURDATE() - INTERVAL $days DAY) OR priority = 3) ";
    }
    $q .= "ORDER BY lastmod DESC";
    return do_query($q, __FUNCTION__);
  }

  
  function db_get_creator($thread)
  {
    $q = "SELECT uid FROM threads WHERE id=$thread";
    $a = do_query($q,__FUNCTION__)->fetch_array();
    return $a['uid'];
  }

  function db_delete_thread($th)
  {
    // get rid of thread info
    $q = "DELETE LOW_PRIORITY FROM threads WHERE id=$th";
    do_query($q, __FUNCTION__);
    // get rid of posts
    $q = "DELETE LOW_PRIORITY FROM posts WHERE thread_id=$th";
    do_query($q, __FUNCTION__);
    // get rid of subs
    $q = "DELETE LOW_PRIORITY FROM subs WHERE thread=$th";
    do_query($q, __FUNCTION__);
    // get rid of bans
    $q = "DELETE LOW_PRIORITY FROM bans WHERE thread=$th";
    do_query($q, __FUNCTION__);
    // get rid of bookmarks
    $q = "DELETE LOW_PRIORITY FROM bookmarks WHERE thread=$th";
    do_query($q, __FUNCTION__);
  }

  function db_old_threads($uid)
  {
    $q = "SELECT count(*) as count ".
         "FROM threads ".
	 "WHERE uid = $uid AND DATE_SUB(CURDATE(), INTERVAL ".THREAD_LIFECLOCK." DAY) > lastmod ".
	 " AND archive  IS NULL ";
    $a = do_query($q,__FUNCTION__)->fetch_array();
    return ($a['count']);
  }

//-----------------------------------------
// thread archiving
  function db_archive_thread($thread, $reason)
  {
    $q = "UPDATE LOW_PRIORITY threads SET archive='$reason', lastmod=lastmod WHERE id=$thread";
    do_query($q,__FUNCTION__);
  }

  function db_unarchive_thread($thread)
  {
    $q = "UPDATE LOW_PRIORITY threads SET archive=NULL, lastmod=lastmod WHERE id=$thread";
    do_query($q,__FUNCTION__);
  }
//-----------------------------------------
// thread banning

  function db_purge_bans()
  {
    $q = "DELETE LOW_PRIORITY FROM bans WHERE expire IS NOT NULL AND expire<NOW()";
    do_query($q,__FUNCTION__);
  }

  function db_inc_ban($thread, $post, $reason, $time)
  {
    $q = "SELECT uid FROM posts WHERE thread_id=$thread AND post_id=$post LIMIT 1";
    $a = do_query($q,__FUNCTION__.'1')->fetch_array();
    $uid = $a['uid'];
    $q = "SELECT level, reason, expire FROM bans where uid=$uid AND thread= $thread";
    if ($time >0)
    {
      $t_string = ", expire=DATE_ADD(NOW(), INTERVAL $time HOUR) ";
    }
    if ($a = do_query($q,__FUNCTION__.'2')->fetch_array())
    {
      $level = $a['level'] + 1;
      if ($a['expire'] !== NULL)
      {
        $t_string = ", expire='".$a['expire']."'";
      }
      $reason = addslashes($a['reason']);
    }else{
      $level = 1;
    }
    $q = "REPLACE LOW_PRIORITY INTO bans SET uid=$uid, thread=$thread, reason='$reason', level=$level $t_string";
    do_query($q,__FUNCTION__.'3');
  }

  function db_unban_by_uid($thread, $uid)
  {
    $q = "DELETE LOW_PRIORITY FROM bans WHERE uid=$uid AND thread=$thread";
    do_query($q,__FUNCTION__);
  }

  function db_unban_by_post($thread, $post)
  {
    $q = "SELECT uid FROM posts WHERE thread_id=$thread AND post_id=$post LIMIT 1";
    $a = do_query($q,__FUNCTION__)->fetch_array();
    db_unban_by_uid($thread,$a['uid']);
  }

  function db_get_ban_reason($uid,$thread)
  {
    $q = "SELECT reason FROM bans WHERE thread=$thread AND uid=$uid";
    // returns null if there is no entry...
    $a = do_query($q,__FUNCTION__)->fetch_array();
    return $a['reason'];
  }

  function db_banned($uid,$thread)
  {
    db_purge_bans();
    $q = "SELECT level FROM bans WHERE thread=$thread AND uid=$uid";
    // returns null if there is no entry...
    if ($a = do_query($q,__FUNCTION__)->fetch_array())
    {
      return $a['level'];
    }
    return NULL;
  }

  function db_init_get_bans($uid)
  {
    $q = "SELECT userdata.user AS name, threads.name AS thread, ".
         "bans.thread AS thread_id, bans.uid AS uid, ".
	 "level, expire ".
         "FROM bans ".
	 "INNER JOIN threads ON bans.thread=threads.id ".
	 "INNER JOIN userdata ON bans.uid=userdata.id ".
	 "WHERE threads.uid = $uid";
	 return do_query($q,__FUNCTION__);
  }

  function db_ban_count($uid)
  {
    $q = "SELECT count(*) as count ".
         "FROM bans ".
	 "INNER JOIN threads ON bans.thread=threads.id ".
	 "WHERE threads.uid=$uid";
    $a = do_query($q,__FUNCTION__)->fetch_array();

    return ($a['count']);
  }


//-----------------------------------------
// subscription stuff 

  function db_has_unread($thread, $uid)
  {
    $q = "SELECT postcount, lastread ".
         "FROM threads LEFT JOIN subs ON id=thread AND (subs.uid=$uid OR subs.uid IS NULL) ".
         "WHERE id=$thread LIMIT 1";
    $a = do_query($q,__FUNCTION__)->fetch_array();
    return ($a['postcount'] > $a['lastread']);
  }

  function db_next_unread($uid, $p = 2)
  {
    $q = "SELECT id, priority, IF(subs.uid IS NULL, 1, lastread+1) AS nextindex FROM threads ".
         "LEFT JOIN subs ON id=thread AND (subs.uid=$uid OR subs.uid IS NULL) ".
	 "INNER JOIN posts ON thread_id=id AND post_id=IF(subs.uid IS NULL, 1, lastread+1) ".
         "WHERE (subs.uid IS NULL AND $p <= 2) OR(subs.priority>=$p AND lastread < postcount) ".
	 " AND archive IS NULL ".
	 "ORDER BY priority DESC, ctime LIMIT 1";
	 echo $q;
    if ($a = do_query($q,__FUNCTION__)->fetch_array())
    {
      return $a['id'];
    }else{
      return (0);
    }
  }

  function db_catchup($uid, $hours)
  {
    //first add entries for all new threads
    $q = "INSERT LOW_PRIORITY IGNORE INTO subs (uid, thread) SELECT $uid, id FROM threads";
    do_query($q,__FUNCTION__.'1');
    // then find out the index of the last post before the time limit
    $q = "CREATE TEMPORARY TABLE catchup SELECT thread_id AS thread, MAX(post_id) AS catchup FROM posts ".
         "WHERE DATE_SUB(NOW(), INTERVAL $hours HOUR) >posts.ctime GROUP BY thread";
    do_query($q,__FUNCTION__.'2');
    // and set the lastread to that post.
    $q = "UPDATE LOW_PRIORITY subs, catchup ".
         "SET subs.lastread=catchup.catchup ".
	 "WHERE subs.uid=$uid AND subs.thread=catchup.thread AND ".
	 "catchup.catchup> subs.lastread";
    //echo $q; exit(0);
    do_query($q,__FUNCTION__.'3');
  }

  function db_get_last_created()
  {
      $q= "SELECT id FROM threads ORDER BY id DESC LIMIT 1";
      $a = do_query($q,__FUNCTION__)->fetch_array();
      return $a['id'];
  }

  function db_get_lastread($thread, $uid)
  {
    $q = "SELECT lastread FROM subs WHERE uid=$uid AND thread=$thread LIMIT 1";
    //echo "$q<br>";
    $r = do_query($q, __FUNCTION__);
    if ($ar = $r->fetch_array())
    {
      return $ar['lastread'];
    }else{
      return 0;
    }
  }

  function db_get_subs($thread, $uid)
  {
    $q = "SELECT lastread, priority FROM  subs WHERE thread=$thread AND uid=$uid";
    $a = do_query($q, __FUNCTION__)->fetch_array();
    if (!$a)
    {
      $a['lastread'] = 0;
      $a['priority'] = 2;
    }
    return $a;
  }

  function db_set_subs($thread, $uid, $last_seen, $priority)
  {
    //add_msg("setting $thread: last=$last_seen, p=$priority");
    $q = "REPLACE INTO subs SET  uid=$uid, thread=$thread, lastread=$last_seen, priority='$priority'";
    do_query($q, __FUNCTION__);
  }

//-----------------------------------------
// post stuff 

  function db_init_get_post($thread,$start,$count,$creator)
  {
    if ($creator)
    {
      db_purge_bans();
      $ban = ", bans.level AS banned";
      $banjoin = "LEFT JOIN bans ON (thread=thread_id AND posts.uid=bans.uid) ";
    }
    $q = "SELECT userdata.user AS user, userdata.id as uid, DATE_FORMAT(time, '%b %d %Y, %l:%i%p') AS time, ".
       "text, post_id, email, byline $ban ".
       "FROM (posts, userdata) $banjoin WHERE ".
       "userdata.id=posts.uid ".
       "AND thread_id = $thread ".
       "AND post_id >= $start ".
       "ORDER BY post_id ASC LIMIT  $count";
    return (do_query($q, __FUNCTION__));
  }

  function db_add_post($thread, $uid, $text)
  {
      //$user = db_get_user($uid);
      $q = "INSERT LOW_PRIORITY INTO posts ".
           "(thread_id, uid, text, ctime) ".
	    "VALUES ".
	    "($thread, $uid, '" . db_text_encode($text) . "', now())";
      do_query($q, __FUNCTION__);
      // update thread count in posts list.
      $q = "SELECT COUNT(*) FROM posts WHERE thread_id=$thread";
      $r = do_query($q, __FUNCTION__);
      $total = $r->fetch_row()[0];
      $q = "UPDATE LOW_PRIORITY threads SET postcount=$total, lastmod=CURRENT_TIMESTAMP WHERE id=$thread LIMIT 1";
      $r = do_query($q, __FUNCTION__);
      return ($total);
  }

  function db_get_post_author($thread, $post)
  {
    $q = "SELECT uid FROM posts WHERE ".
         "thread_id = $thread AND ".
	 "post_id = $post";
    $r = do_query($q, __FUNCTION__);
    if ($a = $r->fetch_array())
    {
      return $a['uid'];
    }else{
      return 0;
    }
  }

  function db_get_post_text($thread, $post)
  {
    $q = "SELECT text FROM posts WHERE ".
         "thread_id = $thread AND ".
	 "post_id = $post";
    //echo "$q<br>\n";
    $r = do_query($q, __FUNCTION__);
    if ($a = $r->fetch_array())
    {
      return $a['text'];
    }else{
      return '';
    }
  }

  function db_set_post_text($thread, $post, $text)
  {
    $q = "UPDATE LOW_PRIORITY posts SET text='" . db_text_encode($text) . "' WHERE thread_id=$thread AND post_id=$post";
    do_query($q, __FUNCTION__);
  }

//-----------------------------------------
// user stuff

  function db_get_passwd($uid)
  {
     $q = "SELECT passwd FROM userdata WHERE id=$uid";
     //echo "$q<br>\n";
     if($ar = do_query($q,__FUNCTION__)->fetch_array())
     {
       return $ar['passwd'];
     }
  }

  function db_get_user($uid)
  {
     $q = "SELECT user FROM userdata WHERE id=$uid";
     if($ar = do_query($q,__FUNCTION__)->fetch_array())
     {
       return $ar['user'];
     }
  }

  function db_get_uid($user)
  {
     $q = "SELECT id FROM userdata WHERE user='$user'";
     if($ar = do_query($q,__FUNCTION__)->fetch_array())
     {
       return $ar['id'];
     }
     return (0);
  }

  function db_get_users_like($name)
  {
    $q = "SELECT id, user FROM userdata WHERE user LIKE '%$name%'";
    return do_query($q,__FUNCTION__);
  }

  function db_add_user($u, $p, $e)
  {
     $q = "INSERT LOW_PRIORITY INTO userdata ".
          "(user, email, passwd) ".
	  "VALUES ".
	  "('$u', '$e', '" . db_text_encode($p) . "')";
     do_query($q, __FUNCTION__);
  }
  
//-----------------------------------------
// search stuff

  $search_char_length = "default";

  function db_init_search($search)
  {
    global $search_char_length;
    $search_char_length = "default";
    $search = preg_replace("/\s+/", " ", trim($search));
    $search = stripslashes($search);
    $search = preg_replace('/(?=[%_\\\\])/', "\\", $search);
    //$search = addslashes($search);
    
    $m = array();
    $res = array();
    $s_clause = '';
    $a_clause = '';
    $t_clause = '';
    $d_clause = '';

    while ($search != NULL)
    {
      preg_match('/\s*(.:|-|)(\".*?\"|\S+)/', $search, $m);
      $t = $m[1];
      $str = strtolower($m[2]);
      if ($str[0] == '"')
      {
        $s = preg_replace("/\s/", "[[:blank:]]+", $str);
        $s = 'RLIKE \'[[:<:]]'.addslashes(substr($s, 1, -1)).'[[:>:]]\'';
      }else{
        $s = addslashes($str);
        $s = "LIKE '%$s%'";
      }

      $search = substr($search, strlen($m[0]));
      switch ($t[0])
      {
        case 'A':
          // $res[] = 'Author: '.$s;
	  if ($a_clause != '') { $a_clause .= " OR "; }
	  $a_clause .= "(user $s)";
	  break;
        case 'T':
          // $res[] = 'Thread: '.$s;
	  if ($t_clause != '') { $t_clause .= " OR "; }
	  $t_clause .= "(threads.name $s)";
	  break;
        case 'D':
          // $res[] = 'Days: '.$s;
	  if ($str[0] == '"')
	  {
            $str = addslashes(substr($str, 1, -1));
	  }
	  if (preg_match("/^\d+$/", $str) != 0)
	  {
	  $str = intval($str);
	    if ($str < 1) $str = 1;
	    $d_clause = "DATE_SUB(CURDATE(),INTERVAL $str DAY) <= ctime";
	  }else{
	      // date("Y-m-d", strtotime($s));
	    if(preg_match("/(.*)-(.*)/", $str, $m)) //range
	    {
	      //echo $m[1]." - ".strtotime($m[1])." / ".$m[2]." - ".strtotime($m[2]);
	      $d_clause = '';
	      if ($m[1] != '')
	      {
	        $d_clause = "DATE_FORMAT(ctime,'%Y%m%d') >= '".date("Ymd", strtotime($m[1]))."'";
		if ($m[2] != '')
		{
		  $d_clause .= "  ";
		}
	      }
	      if ($m[2] != '')
	      {
	        $d_clause .= "DATE_FORMAT(ctime,'%Y%m%d') <= '".date("Ymd", strtotime($m[2]))."'";
	      }
	    }else{ //just one date
	        $d_clause = "DATE_FORMAT(ctime,'%Y%m%d') = '".date("Ymd", strtotime($str))."'";
	    }
	  }
	  break;
        case 'X':
        case '-':
          //$res[] = 'Ignore: '.$s;
	  $s_clause .= " AND ";
          $s_clause .= "(text NOT $s) ";
	  break;
        case 'L':
          // $res[] = 'Length: '.$s;
          $search_char_length = $str;
	  break;
        default:
          //$res[] = 'Search: '.$t.$s;
	  $s_clause .= " AND ";
          $s_clause .= "(text $s) ";
      }
    } 

    if ($a_clause != '')
    {
      $s_clause .= " AND ($a_clause)";
    }

    if ($t_clause != '')
    {
      $s_clause .= " AND ($t_clause)";
    }
    
    if ($d_clause != '')
    {
      $s_clause = "  ($d_clause) $s_clause";
    }

    $q = "SELECT thread_id, post_id, threads.name AS threadname, userdata.user AS user, ctime, ".
         "DATE_FORMAT(time, '%b %d %Y, %l:%i%p') AS time, text ".
         "FROM posts, userdata, threads ".
	 "WHERE userdata.id=posts.uid AND thread_id=threads.id  $s_clause ".
         "ORDER BY ctime DESC";

    // echo $q; // exit(0);

    return do_query($q, __FUNCTION__);
  }

  function db_search_len()
  {
    global $search_char_length;
    return ($search_char_length);
  }


  function db_init_get_userthreads($uid)
  {
    $q = "SELECT name, id, archive, (TO_DAYS(CURDATE())-TO_DAYS(lastmod)) AS age, ".
         "(DATE_SUB(CURDATE(), INTERVAL ".THREAD_LIFECLOCK." DAY) > lastmod) AS deleteable ".
	 "FROM threads ".
	 "WHERE ".
	 "uid = $uid ORDER BY age ASC";
    return (do_query($q, __FUNCTION__));
  }

  function db_init_get_userposts($uid)
  {
    $q = "SELECT DATE_FORMAT(time, '%b %d %Y, %l:%i%p') AS time, ".
         "text, threads.name AS thread, thread_id, post_id ".
         "FROM posts ".
	 "JOIN threads ".
	 "WHERE ".
	 "threads.id=posts.thread_id ".
	 "AND posts.uid = $uid ".
	 "ORDER BY posts.time ASC";
    return (do_query($q, __FUNCTION__));
  }


//-----------------------------------------
// pw reset and validate hashing functions

  function db_make_hash($uid, $data="")
  {
    $name = db_get_user($uid);
    // remove potential duplicates first.
    $q = "DElETE FROM hash WHERE uid='$uid' AND data='" . db_text_encode($data) . "'";
    do_query($q, __FUNCTION__);
    do
    {
      $hash = md5($name.microtime(1));
      $q = "INSERT LOW_PRIORITY IGNORE hash SET hash='$hash', uid=$uid, data='" . db_text_encode($data) . "'";
      do_query($q, __FUNCTION__);
    } while (get_db()->affected_rows < 1);
    return $hash;
  }

  function db_clear_hash($hash)
  {
      $q = "DElETE FROM hash WHERE hash='$hash'";
      do_query($q, __FUNCTION__);
  }

  function db_get_hash_user($hash)
  {
    $q = "SELECT uid FROM hash WHERE hash='$hash'";
    if($ar = do_query($q,__FUNCTION__)->fetch_array())
    {
      return $ar['uid'];
    }
    return (0);
  }

  function db_get_hash_data($hash)
  {
    $q = "SELECT data FROM hash WHERE hash='$hash'";
    if($ar = do_query($q,__FUNCTION__)->fetch_array())
    {
      return $ar['data'];
    }
    return (0);
  }

//-----------------------------------------
// plonk stuff

  function db_plonk($uid, $pl)
  {
    $q = "REPLACE LOW_PRIORITY INTO plonk SET uid=$uid, pl=$pl";
    do_query($q, __FUNCTION__);
  }

  function db_unplonk($uid, $pl)
  {
    $q = "DELETE LOW_PRIORITY FROM plonk WHERE uid=$uid AND pl=$pl";
    do_query($q, __FUNCTION__);
  }

  function db_plonked($uid, $pl)
  {
    $q = "SELECT pl  FROM plonk WHERE uid=$uid AND pl=$pl";
    // returns null if there is no entry...
    return (do_query($q,__FUNCTION__)->fetch_array());
  }

//-----------------------------------------
// bookmark stuff

  function db_addbookmark($uid,$t,$p)
  {
    $q= "REPLACE LOW_PRIORITY INTO bookmarks SET uid=$uid, thread=$t, post=$p";
    do_query($q, __FUNCTION__);
  }
  
  function db_unbookmark($uid,$t,$p)
  {
    $q= "DELETE LOW_PRIORITY FROM bookmarks WHERE uid=$uid AND thread=$t AND post=$p";
    do_query($q, __FUNCTION__);
  }
  
  function db_init_get_bookmarks($uid)
  {
    $q = "SELECT threads.name AS threadname, userdata.user AS author, ".
         "DATE_FORMAT(posts.time, '%b %d %Y, %l:%i%p') AS time, ".
	 "bookmarks.thread AS thread, bookmarks.post AS post ".
         "FROM bookmarks, threads, posts, userdata ".
	 "WHERE bookmarks.uid=$uid AND thread=threads.id AND ".
	 "posts.thread_id=thread AND posts.post_id=post AND ".
	 "userdata.id = posts.uid";
    return do_query($q, __FUNCTION__);
  }

  function db_text_encode($text)
  {
    return str_replace("'", "''", $text);
  }

?>
