<!-- $Header: /hsphere/local/home/tgoesh/cvs/3playa/templates/authenticate.tpl,v 1.1 2004/04/16 21:38:28 tgoesh Exp $ -->
<html><head>
<LINK REL="StyleSheet" TYPE="text/css" HREF="<?=get_css()?>">
<LINK REL="Shortcut Icon" HREF="./3.ico" type="image/x-icon">
<LINK REL="Shortcut" HREF="./3.ico" type="image/x-icon">
<title>Email Verification</title>
</head><body onLoad="document.forms[0].user.focus()">
<div class="title titlebox">Email Verification</div>
<? if ($msg) { echo $msg;}else{ ?>
The 3playa requires a valid email address for participation. Please ensure that the email below is valid.
Submitting will send an email to that address, which needs to be responded to in order to activate your account.
This only needs to be done once.
<br /><br />
There may be concerns that email addresses used on the 3playa may be harvested
by spammers. There is twofold protection against this: (1) posts, and the
associated authors cannot be seen without registering, and (2) the email addresses
are obfuscated from harvesters by means of javascript, which is opaque (and
expensive to implement) to current harvesting bots.
<? } ?>
<br /><br />
<form method="post" action=".">
Email: <input class="form" type="text" name="authenticate" value="<?= $email ?>" /><br />
<input class="form" type="submit" name="submit" value="Verify This Address" />
</form>
<br><br>
<div class="version"><?= copyright() ?></div>
<div class="version">3playa v<? include "lib/version" ?></div>
</body></html>
