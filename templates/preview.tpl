<!-- $Header: /hsphere/local/home/tgoesh/cvs/3playa/templates/preview.tpl,v 1.8 2005/07/29 18:08:54 tgoesh Exp $ -->
<html><head>
<LINK REL="StyleSheet" TYPE="text/css" HREF="<?=get_css()?>">
<LINK REL="Shortcut Icon" HREF="./3.ico" type="image/x-icon">
<LINK REL="Shortcut" HREF="./3.ico" type="image/x-icon">
<title>Preview</title>
</head><body>
<div class="title titlebox">Preview</div>
<br /><br />
<?= munge_text(stripslashes($text)) ?>
<br /><br />
<form method="POST" action=".">
<input class="form" type="submit" name="post" value=" Post " />
<input type=button value="Nevermind" onClick="document.location='./?view_thread=<?=$thread?>'" /><br />
<textarea class="form" name="post_text" ROWS="12" COLS="60" wrap="virtual"><?=stripslashes($text)?></textarea><br>
<input type="hidden" name="uid" value="<?=get_uid()?>" />
<input type="hidden" name="thread" value="<?=$thread?>" />
<input class="form" type="submit" name="preview" value=" Preview Again " />
</form>
<?include "templates/formatting_rules.tpl"?>
<br><br>
<div class="version"><?= copyright() ?></div>
<div class="version">3playa v<? include "lib/version" ?></div>
</body></html>
