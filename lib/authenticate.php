<?php
 
   // 3 cases
   // - forwarded from login page. - default
   // - clicked on send me mail - authenticate in POST.
   // - clicked on url in mail. - authenticate in GET.

   if (array_key_exists('authenticate',$_POST) ) // send me mail
   {
     $email = $_POST['authenticate'];
     $uid = get_uid();
     db_set_email($uid,$email);
     $hash = db_make_hash($uid, "authenticate");
     $url = "http://".$_SERVER['SERVER_NAME'].$_SERVER['SCRIPT_NAME']."?authenticate=".$hash;
     $msg = "This message is to verify that the email address you have submitted to the 3playa is valid. ".
            "The 3playa contains some adult content. By registering for the 3playa, you are indicating that ".
	    "you are both of legal age to view adult content, and accept that you may be exposed to adult content. ".
            "To verify the address, please visit the following link. ".
	    "You may then continue using the 3playa normally\n\n".
            $url."\n\n".
	    "If this mail seems to have been received in error, please send mail to ".
	    "3playa_admin@".$_SERVER['SERVER_NAME'];
     $frm = "From: admin@".$_SERVER['SERVER_NAME'];
     mail ($email, "3playa email verification", $msg, $frm);
     $msg = "<br />Mail sent. Please check your email, and use the link sent to you to complete your validation. ".
	    "<br /><hr /><hr />".
	    "<br /><br />".
            "If the email was invalid, please ensure that you are responding to the most recent email, ".
	    " and then use the form below if you need to resend a valid one.".
	    "<br /><br />".
	    "ONLY USE THE FORM BELOW IF YOU USED AN IMPROPER EMAIL ADDRESS. OTHERWISE IT WILL INVALIDATE ".
	    "THE VERIFICATION LINK THAT HAS JUST BEEN SENT TO YOU.";
     // drop through to display request page with message.
   } else if (array_key_exists('authenticate',$_GET)) // display pw reset page
   {
     $hash = $_GET['authenticate'];
     if (db_get_hash_data($hash) === "authenticate")
     {
       $uid = db_get_hash_user($hash);
       //save email
       db_set_registered($uid);
       //clear out hash entry
       db_clear_hash($hash);
       // set subscriptions to posts in last 2 days.
       db_catchup($uid, 48);
       //pretend login
       init_session_vars(get_uid());
       //login?
       add_msg("Registration complete");
       redirect_url('./help.html');
       exit (0);
     }
     echo "Authentication Error: Invalid or Expired key. Make sure you are responding to the most ".
          "recent email. <a href=\"./\">Login</a> to get new key by mail.";
     exit(0);
   }else{ 					// notification
     $email = db_get_email(get_uid());
   }
   
   //default - display page
   include "templates/authenticate.tpl";
   exit(0);

?>
