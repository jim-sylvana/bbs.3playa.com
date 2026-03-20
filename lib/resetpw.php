<?php
 
   // 4 cases
   // - clicked on "forgot password button" - forgotpw in POST
   // - clicked on "send me mail" - forgotpw & username in POST
   // - clicked submit of form from mail. - resetpw in POST
   // - clicked on url in mail  - resetpw in GET

   if (array_key_exists('forgotpw',$_POST) && array_key_exists('username', $_POST)) // send me mail
   {
     $user = $_POST['username'];
     $uid = db_get_uid($user);
     if ($uid)
     {
       $email = db_get_email($uid);
       $hash = db_make_hash($uid, "passwd");
       $url = "http://".$_SERVER['SERVER_NAME'].$_SERVER['SCRIPT_NAME']."?resetpw=".$hash;
       $msg = "A request has been made to reset your password on the 3playa.\n".
              "To do so, please go to the link below and follow the directions.\n\n".
              $url."\n\n".
	      "If this mail seems to have been received in error, please send mail to ".
	      "3playa_admin@".$_SERVER['SERVER_NAME'];
       $frm = "From: admin@".$_SERVER['SERVER_NAME'];
       mail ($email, "Password Reset", $msg, $frm);
       $msg = "Mail sent. Please check your email, and use the link sent to you to reset your password.";
	      
     }else{ //no such user
       $msg = "Unknown user.";
     }
     // drop through to display request page with message.
   } else if (array_key_exists('resetpw',$_POST)) // actually reset pw
   {
     $hash = $_POST['hash'];
     $pw1 = $_POST['passwd'];
     $pw2 = $_POST['pwconfirm'];
     $uid = db_get_hash_user($hash);
     if (db_get_hash_data($hash) !== "passwd")
     {
       $msg = "Bad Code.";
     }
     elseif ($pw1 != $pw2)
     {
       $msg = "Passwords don't match.";
     }
     elseif (strlen($pw1) < 4)
     {
       $msg = "Password is too short.";
     }
     else // everything's okay.
     {
       db_set_passwd($uid,crypt_passwd($pw1));
       db_clear_hash($hash);
       $msg = "Password set successfully.<br>(use Home link to login)";
     }
     include "templates/resetpw.tpl";
     exit (0);
   } else if (array_key_exists('resetpw',$_GET)) // display pw reset page
   {
     $hash = $_GET['resetpw'];
     if (db_get_hash_data($hash) === "passwd")
     {
       $username = db_get_user(db_get_hash_user($hash));
       include "templates/resetpw.tpl";
       exit (0);
     }
     echo "Error: invalid or superceded key.";
     exit(0);
   }
   

   //default - display page
   include "templates/forgotpw.tpl";
   exit(0);

?>
