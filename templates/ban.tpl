<!-- $Header: /hsphere/local/home/tgoesh/cvs/3playa/templates/ban.tpl,v 1.5 2005/04/23 04:20:23 tgoesh Exp $ -->
<html><head>
<LINK REL="StyleSheet" TYPE="text/css" HREF="<?=get_css()?>">
<LINK REL="Shortcut Icon" HREF="./3.ico" type="image/x-icon">
<LINK REL="Shortcut" HREF="./3.ico" type="image/x-icon">
<title>Block User</title>
</head><body>
<div class="title titlebox">Warn User</div>
<br />
<i>Warning is now a prerequisite for blocking.</i><br />
Give an explanation for why you're warning <?= $author ?> in "<?= $threadname ?>":
<form method="POST" action=".">
<textarea class="form" name="reason" ROWS="4" COLS="60" wrap="virtual"><?=stripslashes($text)?></textarea><br>
<input type="hidden" name="thread" value="<?=$thread?>" />
<input type="hidden" name="post" value="<?=$post?>" />
<input type="hidden" name="ban" />
<select class="form" name="time">
<option class="form" value="6">1/2 day
<option class="form" value="24">1 day
<option class="form" value="72">3 days
<option class="form" value="-1">forever
</select>
<input class="form" type="submit" value=" Warn User " />
<input type=button value="Nevermind" onClick="history.go(-1)" />
</form>
<div class="version"><?= copyright() ?></div>
<div class="version">3playa v<? include "lib/version" ?></div>
</body></html>
