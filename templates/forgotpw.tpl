<!-- $Header: /hsphere/local/home/tgoesh/cvs/3playa/templates/forgotpw.tpl,v 1.1 2004/04/11 03:16:47 tgoesh Exp $ -->
<html><head>
<LINK REL="StyleSheet" TYPE="text/css" HREF="<?=get_css()?>">
<LINK REL="Shortcut Icon" HREF="./3.ico" type="image/x-icon">
<LINK REL="Shortcut" HREF="./3.ico" type="image/x-icon">
<title>Forgot 3playa Password.</title>
</head><body onLoad="document.forms[0].user.focus()">
<div class="title titlebox">Forgot 3playa Password.</div>
<? if ($msg) { echo $msg;}else{ ?>
Your password is not stored in a retrievable format. You will have to reset it.
In order to protect you, a unique link will be sent to your registered email address,
which will load a page allowing you to reset your password.
<? } ?>
<br /><br />
<form method="post" action=".">
Username:<input class="form" type="text" name="username" /><br />
<input class="form" type="submit" name="forgotpw" value="Send me mail" />
</form>
<br><br>
<a href=".">Home</a>
<br><br>
<div class="version"><?= copyright() ?></div>
<div class="version">3playa v<? include "lib/version" ?></div>
</body></html>
