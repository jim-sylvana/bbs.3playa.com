<!-- $Header: /hsphere/local/home/tgoesh/cvs/3playa/templates/user_profile.tpl,v 1.5 2005/05/07 20:30:57 tgoesh Exp $ -->
<html><head>
<LINK REL="StyleSheet" TYPE="text/css" HREF="<?= get_css()?>">
<LINK REL="Shortcut Icon" HREF="./3.ico" type="image/x-icon">
<LINK REL="Shortcut" HREF="./3.ico" type="image/x-icon">
<title>Profile for <?=$user?></title>
<SCRIPT LANGUAGE="JavaScript"> 
<!-- Begin
function m(n,d,e)
{
  var a="mailto:"+n+"@"+d+"."+e;
  document.location=a;
}
// End -->
</SCRIPT>
</head><body>
<div class="title titlebox"><?=$user?>
<div class="tagline"><?=$byline?></div>
</div>
<div class="link_box">
<a href=".">Home</a> -
<a class="link" href="javascript:history.back(1)">Back</a> -
<a class="link" href="?edit_prefs">Prefs</a> - 
<? if (check_admin()) { ?>
<b><a href="./?admin">Admin</a></b>
<? }else{ ?>
<a href="./?admin">Admin</a>
<? } ?>
- <a class="link" href="./help_profile.html">Help</a><br/>
<a class="link" href="javascript:m(<?=$email?>)">email</a> -
Last Login: <?= $recent ?>
</div>
<?= $munged ?>
<br /><br />
<div class="version"><?= copyright() ?></div>
<div class="version">3playa v<? include "lib/version" ?></div>
</body></html>
