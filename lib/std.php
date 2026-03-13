<?php
// $Header: /hsphere/local/home/tgoesh/cvs/3playa/lib/std.php,v 1.31 2005/08/16 06:08:10 tgoesh Exp $
?>
<?php 
// common functions

//-----------------------------------------
  //session stuff

  function start_session()
  {
    require('lib/passwds.php');
    require_once('lib/class.DB_eSession.php');
    $params= array();
    $params['db_host']=$session_host;
    $params['db_user']=$session_user;
    $params['db_pswd']=$session_passwd;
    $params['db_name']=$session_name;
    $params['errors_path']='lib/';
    $params['gc_maxlifetime'] = 24*60*60;
    $params['stop_on_warn']=true;
    $params['detail_err_msgs']=true;
    $params['new_sid'] = array_key_exists('login',$_POST);
    //$params['cookie_lifetime'] = $params['gc_maxlifetime']*4;
    //print_r($params);
    $sess = new DB_eSession($params);      // session_start() done.
    error_reporting(E_ERROR | E_WARNING | E_PARSE | E_NOTICE);
    ini_set( 'display_errors', 0);
    //$ans = $sess->getSessInfo();
    //echo $ans['sess_id'];
  }
//-----------------------------------------
  //misc

  function get_uid()
  {
    return (session_is_registered("uid")?$_SESSION['uid']:NULL);
  }

  function get_css()
  {
    return ("./css/".(session_is_registered("style")?$_SESSION['style']:'default').".css");
  }

  // for debugging through redirects
  function add_msg($m)
  {
    $_SESSION['msg'] .= "$m<br />\n";
  }

  function get_msg()
  {
    if (session_is_registered("msg"))
    {
      $a = "<hr /> $_SESSION[msg] <hr />";
      session_unregister('msg');
    }else{
      $a = '';
    }
    return $a;
  }

  function load_admin()
  {
    $a = db_get_admin(get_uid());
    $_SESSION["admin_banned"] = $a["admin_banned"];
    $_SESSION["admin_oldthreads"] = $a["admin_oldthreads"];
  }

  function check_admin()
  {
    return (db_old_threads(get_uid())>$_SESSION["admin_oldthreads"]
         || db_ban_count(get_uid())>$_SESSION["admin_banned"]);
  }

  function reset_admin()
  {
    db_update_admin(get_uid());
    load_admin();
  }

//-----------------------------------------
  //redirct stuff
  function redirect_url($url)
  {
    header('Cache-Control: public');
    header("Location: $url");
    header("Connection: close"); 
    ob_end_clean();
    exit();
  }

  function redirect_none()
  {
    header("Status: 204");
    header("HTTP/1.0 204 No Response");
    ob_end_clean();
    exit();
  }

  function redirect_func($f = '')
  {
    redirect_url("./".($f == ''?$f:"?$f"));
  }

  function redirect_thread($thread,$start=-1)
  {
    redirect_func("view_thread=$thread".($start==-1?"":"&start=$start"));
  }

//-----------------------------------------
  // template redirect, and release output buffering

  function display($t)
  {
    ob_end_flush();
    include ("templates/$t");
  }
//-----------------------------------------
  // text munging
  function strip_br($m)
  {
    return '<pre>'.preg_replace('#<br />#','',$m[2]).'</pre>';
  }

  function munge_text($text)
  {
    // disable html
    $text = str_replace('<','&lt;',$text);

    // line breaks
    $text = str_replace("\n","<br />",$text);

    // italics
    $text = preg_replace('/%%(.*?)%%/', '<i>$1</i>', $text);
    // bold
    $text = preg_replace('/##(.*?)##/', '<b>$1</b>', $text);
    // underline
    $text = preg_replace('/__(.*?)__/', '<u>$1</u>', $text);
    // strikethrough
    $text = preg_replace('/~~(.*?)~~/', '<s>$1</s>', $text);
    // smaller
    $text = preg_replace('/,,(.*?),,/', '<small>$1</small>', $text);
    // bigger
    $text = preg_replace('/\'\'(.*?)\'\'/', '<big>$1</big>', $text);
    // quote
    $text = preg_replace('#""(.*?)""(\s*<br />)?#', '<blockquote><tt>$1</tt></blockquote>', $text);
    // preformat
    $text = preg_replace_callback('#(^|\r<br />)\|\|\r<br />(.*?)\r<br />\|\|($|\r<br />)#', 'strip_br', $text);
    // images with width
    $text = preg_replace('#\[\[\s*?(\S*?://\S*?)\s*?\:\s*?(\d{1,3}\%?)\s*?]]#i',
                         '<img src="$1" width="$2">', $text);
    // forced images
    $text = preg_replace('%\[\[\s*?(\S*?://\S*?)\s*:\s*?]]%i',
                         '<img src="$1">', $text);
    // images
    $text = preg_replace('%\[\[\s*?(\S*?://\S*?\.(jpg|jpeg|gif))\s*?]]%i',
                         '<img src="$1">', $text);
    // named urls
    $url = "http://".$_SERVER['HTTP_HOST'];
    $text = preg_replace('%\[\[\s*?([^]]*?)\s*?\|\s*?('.$url.'[^]\s]*?)\s*?]]%',
                         '<a href="$2">$1</a>', $text);
    $text = preg_replace('%\[\[\s*?([^]]*?)\s*?\|\s*?([^]\s]*?://[^]\s]*?)\s*?]]%',
                         '<a href="$2" target="_blank">$1</a>', $text);
    // other urls
    $text = preg_replace('%\[\[\s*?('.$url.'\S*?)\s*?]]%',
                         '<a href="$1">$1</a>', $text);
    $text = preg_replace('%\[\[\s*?([^]\s]*?://\S*?)\s*?]]%',
                         '<a href="$1" target="_blank">$1</a>', $text);

    return $text;
  }
  
  function munge_clean($text) // remove formattting return plain text.
  {
    // disable html
    $text = str_replace('<','&lt;',$text);

    // line breaks
    $text = str_replace("\n","<br />",$text);

    // italics
    $text = preg_replace('/%%(.*?)%%/', '$1', $text);
    // bold
    $text = preg_replace('/##(.*?)##/', '$1', $text);
    // underline
    $text = preg_replace('/__(.*?)__/', '$1', $text);
    // strikethrough
    $text = preg_replace('/~~(.*?)~~/', '$1</s>', $text);
    // smaller
    $text = preg_replace('/,,(.*?),,/', '$1</small>', $text);
    // bigger
    $text = preg_replace('/\'\'(.*?)\'\'/', '$1</big>', $text);
    // quote
    $text = preg_replace('#""(.*?)""(\s*<br />)?#', '$1', $text);
    // preformat
    $text = preg_replace('#(^|\r<br />)\|\|\r<br />(.*?)\r<br />\|\|($|\r<br />)#', '$2', $text);
    // images with width
    $text = preg_replace('#\[\[\s*?(\S*?://\S*?)\s*?\:\s*?(\d{1,3}\%?)\s*?]]#i',
                         '[$1]', $text);
    // forced images
    $text = preg_replace('%\[\[\s*?(\S*?://\S*?)\s*:\s*?]]%i',
                         '[$1]', $text);
    // images
    $text = preg_replace('%\[\[\s*?(\S*?://\S*?\.(jpg|jpeg|gif))\s*?]]%i',
                         '[$1]', $text);
    // named urls
    $url = "http://".$_SERVER['HTTP_HOST'];
    $text = preg_replace('%\[\[\s*?([^]]*?)\s*?\|\s*?('.$url.'[^]\s]*?)\s*?]]%',
                         '$1', $text);
    $text = preg_replace('%\[\[\s*?([^]]*?)\s*?\|\s*?([^]\s]*?://[^]\s]*?)\s*?]]%',
                         '$1', $text);
    // other urls
    $text = preg_replace('%\[\[\s*?('.$url.'\S*?)\s*?]]%',
                         '[$1]', $text);
    $text = preg_replace('%\[\[\s*?([^]\s]*?://\S*?)\s*?]]%',
                         '[$1]', $text);

    return $text;
  }

  function email_info($email)
  {
    preg_match('/(.*)@(.*)\.(.*)/',$email, $m);
    return "$m[1] at $m[2].$m[3]";
  }

  function munge_email($email)
  {
    preg_match('/(.*)@(.*)\.(.*)/',$email, $m);
    return "'$m[1]','$m[2]','$m[3]'";
  }

  function copyright()
  {
    return "All Content Copyright (c) 2003-".date("Y")." 3playa.cultureshark.net";
  }


  function enc($i)
  {
    return dechex($i);
  }

  function dec($i)
  {
    return hexdec($i);
  }
?>
