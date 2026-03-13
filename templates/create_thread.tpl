<!-- $Header: /hsphere/local/home/tgoesh/cvs/3playa/templates/create_thread.tpl,v 1.6 2004/04/20 22:48:35 tgoesh Exp $ -->
<html><head>
<LINK REL="StyleSheet" TYPE="text/css" HREF="<?= get_css()?>">
<LINK REL="Shortcut Icon" HREF="./3.ico" type="image/x-icon">
<LINK REL="Shortcut" HREF="./3.ico" type="image/x-icon">
<title>Add Thread</title>
</head><body onLoad="document.forms[0].create_thread.focus()">
<div class="title titlebox">Add Thread</div>
<div class="error"> <?= $err ?></div>
<form method="post" action=".">
Thread Name:<input type="text" name="create_thread" size="50" maxlength="50"/><br />
Description:<input type="text" name="thread_description" size="64" maxlength="1024"/><br />
<input type="submit" value="Create" />
<input type=button value="Nevermind" onClick="history.go(-1)" />
</form>
<div class="version"><?= copyright() ?></div>
<div class="version">3playa v<? include "lib/version" ?></div>
</body></html>
