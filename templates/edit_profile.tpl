<!-- $Header: /hsphere/local/home/tgoesh/cvs/3playa/templates/edit_profile.tpl,v 1.19 2005/03/22 03:17:41 tgoesh Exp $ -->
<html><head>
<LINK REL="StyleSheet" TYPE="text/css" HREF="<?=get_css()?>">
<LINK REL="Shortcut Icon" HREF="./3.ico" type="image/x-icon">
<LINK REL="Shortcut" HREF="./3.ico" type="image/x-icon">
<title>Prefs for <?=$user?></title>
</head><body>

<div class="title titlebox">Edit Profile for <?=$user?>
<div class="tagline"><?=$byline?></div>
</div>
<div class="link_box">
<a class="link" href=".">Home</a> -
<a class="link" href="javascript:history.back(1)">Back</a> -
<a class="link" href="?edit_prefs">Prefs</a> - 
<? if (check_admin()) { ?>
<b><a href="./?admin">Admin</a></b>
<? }else{ ?>
<a href="./?admin">Admin</a>
<? } ?>
<a class="link" href="./help_profile.html">Help</a>
</div>
<?= $munged ?>
<br /> <br />
<form method="POST" action=".">
<textarea class="form" name="profile" ROWS="20" COLS="60" wrap="virtual"><?=$profile?></textarea><br>
<input class="form" type="submit" value=" Save " />
<input type=button value="Nevermind" onClick="document.location='.'" />

<br><br>
<div class="version"><?= copyright() ?></div>
<div class="version">3playa v<? include "lib/version" ?></div>
</body></html>
