<?php
// $Header: /hsphere/local/home/tgoesh/cvs/3playa/index.php,v 1.27 2005/03/21 22:23:53 tgoesh Exp $
?>
<?php
// do header stuff first
  ob_start();
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<!-- Copyright Friedrich Knauss 2003
This program is free software: you can redistribute it and/or modify
it under the terms of the GNU General Public License version 3
as published by the Free Software Foundation.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
GNU General Public License for more details.

You should have received a copy of the GNU General Public License
along with this program.  If not, see <http://www.gnu.org/licenses/>.
-->
<?php
  
  //////////////////////// support functions /////////////////////////
  require "lib/std.php";
  start_session(); // get session stuff going.
  require "lib/db.php";

  error_reporting(E_ALL ^ (E_NOTICE | E_WARNING));

  /////////////////// configuration data /////////////////////////////

  define ("SESSION_TIMEOUT", 45*60); // 45 minutes
  define ("THREAD_LIFECLOCK", 4*30); // how many days old a thread must be before it can be deleted
  define ("THREAD_ORPHANAGE", 6*30); // how many days old a thread must be before it's put up for adoption
  define ("USER_LIFECLOCK", 6*30); // how many days a user must be gone before his threads are put up for adoption

  //////////////////////// support functions /////////////////////////
  
//-----------------------------------------
  // login session time out stuff
  function init_timeout()
  {
    $_SESSION['timestamp'] = time();
  }

  function check_timeout()
  {

    $t = time();
    $delta = $t-$_SESSION['timestamp'];
    if ( $delta > SESSION_TIMEOUT)
    {
      $delta /= 60;
      do_logout(sprintf( "Session timed out. (%d:%02d)<br /<br />", floor($delta/60), ($delta%60)));
    }
    // echo "time = $t; delta = $delta;<br>\n";
    $_SESSION['timestamp']=$t;
  }

//-----------------------------------------
  // registry and login stuff

  // create encrypted version of the password. should probably base the salt off of the username,
  // but this is easier and we're not fort knox.
  function crypt_passwd($pass)
  {
    return crypt($pass, "3p");
  }

  function cmp_passwd($uid, $pass)
  {
    return (db_get_passwd($uid) == crypt_passwd($pass));
  }

  // config info we need often
  function init_session_vars($uid)
  {
    $_SESSION['uid'] = $uid;
    $_SESSION['style'] = db_get_style($uid);
    $_SESSION['display_count'] = db_get_pagesize($uid);
    $_SESSION['days_viewed'] = db_get_days_viewed($uid);
    $_SESSION['optionstyle'] = db_get_option_style($uid);
    $_SESSION['priority'] = 2;
    load_admin();
  }

  // create new user entry.
  function do_register()
  {
    $url=$_POST['url']; // can either be from login or register page
    if(POSThas('register_submit'))
    {      // process registration and continue on to main page
       $user = $_POST['user'];
       $pw = $_POST['passwd'];
       $email = $_POST['email'];
       $url = $_POST['url'];
       $err = 'x';
       if (db_get_uid($user))
       {
         $err = "User already exists.";
       }
       elseif ($pw != $_POST['passwd2'])
       {
         $err = "Passwords don't match.";
       }
       elseif (strlen($pw) < 4)
       {
         $err = "Password is too short.";
       }
       elseif (strlen($user) < 1)
       {
          $err = "Need Username.";
       }else{
         db_add_user($user,crypt_passwd($pw),$email);
	 $uid = db_get_uid($user);
	 init_session_vars($uid);
         init_timeout();
	 db_update_recent($uid);
         redirect_url($url);		// go to regular login attempt
      }
    }
    include "templates/register.tpl";	// no submission - display registry page.
    exit(0) ;
  }

  function do_login()
  {
    $user = $_POST['user'];
    $pass = $_POST['passwd'];
    $url = $_POST['url'];
    $err = '';
    if (POSThas('login'))
    {
      $uid = db_get_uid($user);
      if (($uid != 0) &&  cmp_passwd($uid, $pass))
      {
	init_session_vars($uid);
        init_timeout();
	db_update_recent($uid);
        redirect_url($url); 		//login successful - go to regular page.
      }
      $_SESSION['login_message']= "<div class=\"error\">Login failed.</div>\n";
    }
    show_login();		// no login submitted - show form.
  }
  
  function show_login()
  {
    $url = $_SERVER['REQUEST_URI'];
    if (SESSIONhas('login_message'))
    {
      $msg = $_SESSION['login_message'];
      unset ($_SESSION['login_message']);
    }
    include "templates/login.tpl";
    exit (0);
  }
  
  function do_logout($err = '')
  {
//    session_unregister('uid');
    $_SESSION['new_sid']=TRUE;
    if ($err != '') $_SESSION['login_message']=$err;
    if(GEThas('logout'))
    {
      redirect_func();
    }else{
      show_login();
    }
  }
/////////////////////////////////// shorthands ///////////////////////////////

function GEThas($key)
{
  return array_key_exists($key, $_GET);
}

function POSThas($key)
{
  return array_key_exists($key,$_POST);
}

function SESSIONhas($key)
{
  return array_key_exists($key, $_SESSION);
}


/////////////////////////////////// start of main ///////////////////////////////

  // check for login form stuff first.
  if (POSThas('forgotpw') ||
      POSThas('resetpw') ||
      GEThas('resetpw'))
  {
    include "lib/resetpw.php"; //halts
  }

  // doing authentication
  if (GEThas('authenticate')) //unlogged in link, from email.
  {
    include "lib/authenticate.php"; //halts
  }

  if (!get_uid())  // if not logged in, either register or login
  {
    if(POSThas('register'))
    {
      do_register();	//halts if unsuccesful
    }
    else
    {
      do_login();	//halts if unsuccesful
    }
  }
  check_timeout();  //halts if timed out

  // roadblock everything if authentication link hasn't been sent.
  if (! db_is_registered(get_uid()))
  {
    include "lib/authenticate.php"; //halts
  }

  // big switch to decide which pages to load.
  switch (true)
  {
    case (GEThas('logout')):
      do_logout();
    break;
    case (GEThas('edit_post')):  // displays form
    case (POSThas('edit_post')): // process form
      include "lib/edit.php";
    break;
    case (POSThas('edit_prefs')):
    case (GEThas('edit_prefs')):
      include "lib/edit_prefs.php";
    break;
    case (POSThas('edit_thread')):
    case (GEThas('edit_thread')):
      include "lib/edit_thread.php";
    break;
    case (GEThas('search')): //display
    case (POSThas('search')): //process
      include "lib/search.php";
    break;
    case (GEThas('view_thread')):
    case (GEThas('view_unread')):
    case (POSThas('post_text')):
    case (GEThas('ban')):
    case (POSThas('ban')):
    case (GEThas('unban')):
    case (GEThas('plonk')):
    case (GEThas('unplonk')):
    case (GEThas('bookmark')):
    case (GEThas('thread_priority')):
    case (GEThas('adopt')):
    case (GEThas('archthread')):
      include "lib/posts.php";
    break;
    case (GEThas('delete_thread')):
    case (GEThas('admin')):
      include "lib/admin.php";
    break;
    case (GEThas('archive')):
      include "lib/arch_threads.php";
    break;
    case (GEThas('profile')):
    case (POSThas('profile')):
      include "lib/user_profile.php";
    break;
    default: // display threads, done below.
      include "lib/threads.php";
    break;
  }
?>
