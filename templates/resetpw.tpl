<!-- $Header: /hsphere/local/home/tgoesh/cvs/3playa/templates/resetpw.tpl,v 1.1 2004/04/11 03:16:47 tgoesh Exp $ -->
<html><head>
<LINK REL="StyleSheet" TYPE="text/css" HREF="<?=get_css()?>">
<LINK REL="Shortcut Icon" HREF="./3.ico" type="image/x-icon">
<LINK REL="Shortcut" HREF="./3.ico" type="image/x-icon">
<title>Reset 3playa Password.</title>
</head><body onLoad="document.forms[0].user.focus()">
<div class="title titlebox">Reset 3playa Password.</div>
<? if ($msg) { echo $msg;}else{ ?>
Resetting passwd for <?= $username ?>:
<? } ?>
<br /><br />
<form method="post" action=".">
Password:<input class="form" type="password" name="passwd" /><br />
Verify:<input class="form" type="password" name="pwconfirm" /><br />
<input type="hidden" name="hash" value="<?= $hash ?>" />
<input class="form" type="submit" name="resetpw" value="Set Passwd" />
</form>
<br><br>
<a href=".">Home</a>
<br><br>
<div class="version"><?= copyright() ?></div>
<div class="version">3playa v<? include "lib/version" ?></div>
</body></html>
