<!-- $Header: /hsphere/local/home/tgoesh/cvs/3playa/templates/login.tpl,v 1.12 2004/10/17 15:18:02 tgoesh Exp $ -->
<html><head>
<LINK REL="StyleSheet" TYPE="text/css" HREF="<?=get_css()?>">
<LINK REL="Shortcut Icon" HREF="./3.ico" type="image/x-icon">
<LINK REL="Shortcut" HREF="./3.ico" type="image/x-icon">
<title>3Playa</title>
<SCRIPT LANGUAGE="JavaScript"> 
<!-- Begin
function m(n,d,e)
{
  var a="mailto:"+n+"@"+d+"."+e;
  document.location=a;
}

// End -->
</SCRIPT>
</head><body onLoad="document.forms[0].user.focus()">
<div class="title titlebox">3Playa</div>
<? if ($msg) { ?>
<?= $msg ?>
<? }else{ ?>
Welcome to the 3Playa, a no frills (and fairly fast paced) forum for communicating with members
of the Burning Man community and other likeminded creative individuals.
This system is under regular development. Outages or temporary weirdnesses
may occur. Your patience is appreciated.
<br /><br />
If you are a first time visitor, please register to use this forum.
<? } ?>
<br /><br />
<form method="post" action=".">
Username:<input class="form" type="text" name="user" /><br />
Password:<input class="form" type="password" name="passwd" /><br />
<input type="hidden" name="url" value="<?=$url?>" />
<input class="form" type="submit" name="login" value="Login" />
<input class="form" type="submit" name="register" value="Register" />
<input class="form" type="submit" name="forgotpw" value="Forgotten Password" />

</form>
<br><br>
If you experience difficulties, please contact the <a href="javascript:m("3playa_admin","3playa.cultureshark","net")>administrator</a>.
<br><br>
The 3playa does not currently need any financial support.
However, there other groups that the 3playa creators endorse. If you would like to show your thanks for the 3playa,
please consider donating to one of these groups instead.
<ul><li>
The <a href="http://www.laf.org/">Lance Armstrong Foundation</a>, devoted to helping survivors of cancer.
</li><li>
<a href="http://www.kxlu.com/Fundrazor/onlinepledgeform.html">KXLU</a>, independent non-commercial radio in Los Angeles.
</li><li>
The <a href="http://www.exploratorium.edu/support/index.html">Exploratorium</a>, a wonderful educational resource for
today's youth.
</li></ul>
<br><br>
<div class="version"><?= copyright() ?></div>
<div class="version">3playa v<? include "lib/version" ?></div>
</body></html>
