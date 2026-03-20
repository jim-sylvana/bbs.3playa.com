<!-- $Header: /hsphere/local/home/tgoesh/cvs/3playa/templates/register.tpl,v 1.7 2005/03/21 22:24:09 tgoesh Exp $ -->
<html><head>
<LINK REL="StyleSheet" TYPE="text/css" HREF="<?=get_css()?>">
<LINK REL="Shortcut Icon" HREF="./3.ico" type="image/x-icon">
<LINK REL="Shortcut" HREF="./3.ico" type="image/x-icon"><title>Register</title>
</head><body>
<div class="title titlebox">Register</div>
<? if ($err) { ?>
<div class="error"><?=$err?></div><br /><hr />
<? } ?>
<form method="post" action=".">
Username:<input class="form" type="text" name="user" size="16" maxlength="16"/><br />
Password:<input class="form" type="password" name="passwd" size="16" maxlength="16"/><br />
Again   :<input class="form" type="password" name="passwd2" size="16" maxlength="16"/><br />
e-mail  :<input class="form" type="text" name="email" /><br />
<input type="hidden" name="register_submit" />
<input type="hidden" name="url" value="<?=$url?>" />
<input class="form" type="submit" name="register" value="Register" /><br />
</form>
<a class=\"link\" href=".">Never Mind.</a><br>
<h3>Adult Content</h3>
The 3playa contains some adult content. By registering for the 3playa, you are indicating that
you are both of legal age to view adult content, and accept that you may be exposed to adult content.
<h3>3Playa Security Issues:</h3>
<p>This connection is *not* secure. (Most online BBSs are not. Only URLs beginning
with https may be
secure, and even that is not a sure bet.) Your passwords are kept in an
encrypted form, but there are potential weaknesses between here and there.
It is recommended that you do not use the same password that you might
use for other important (such as financial or medical) information.
<p> Your email addresses do not appear in plaintext within the html.
That, combined with the need to register to actually view the
pages, will hopefully be sufficient to counter harvesting efforts
for spam purposes.
<br /><br />
<div class="version"><?= copyright() ?></div>
<div class="version">3playa v<? include "lib/version" ?></div>
</body></html>
