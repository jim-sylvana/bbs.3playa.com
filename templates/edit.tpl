<!-- $Header: /hsphere/local/home/tgoesh/cvs/3playa/templates/edit.tpl,v 1.6 2004/07/01 00:02:24 tgoesh Exp $ -->
<html><head>
<LINK REL="StyleSheet" TYPE="text/css" HREF="<?=get_css()?>">
<LINK REL="Shortcut Icon" HREF="./3.ico" type="image/x-icon">
<LINK REL="Shortcut" HREF="./3.ico" type="image/x-icon">
<title>Editing Post</title>
</head><body>
<div class="title titlebox">Editing Post</div>
<br />
<form method="POST" action=".">
<textarea class="form" name="edit_text" ROWS="12" COLS="60" wrap="virtual"><?=$text?></textarea><br>
<input type="hidden" name="edit_post" value="<?=$post?>" />
<input type="hidden" name="thread" value="<?=$thread?>" />
<input class="form" type="submit" value=" Save " />
<input type=button value="Nevermind" onClick="document.location='./?view_thread=<?=$thread?>&start=<?=$post?>'" />
</form>
<?include "templates/formatting_rules.tpl"?>
<br><br>
<div class="version"><?= copyright() ?></div>
<div class="version">3playa v<? include "lib/version" ?></div>
</body></html>
