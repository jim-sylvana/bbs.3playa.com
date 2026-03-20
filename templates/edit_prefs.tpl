<!-- $Header: /hsphere/local/home/tgoesh/cvs/3playa/templates/edit_prefs.tpl,v 1.2 2005/03/21 22:24:09 tgoesh Exp $ -->
<html><head>
<LINK REL="StyleSheet" TYPE="text/css" HREF="<?=get_css()?>">
<LINK REL="Shortcut Icon" HREF="./3.ico" type="image/x-icon">
<LINK REL="Shortcut" HREF="./3.ico" type="image/x-icon">
<title>Prefs for <?=$user?></title>
</head><body>

<div class="title titlebox">Prefs for <?=$user?></div> <br />
<? if (check_admin()) { ?>
<b><a href="./?admin">Admin</a></b> -
<? }else{ ?>
<a href="./?admin">Admin</a> -
<? } ?>
<a class="link" href="./?profile=<?=get_uid()?>">Profile</a> -
<a href="javascript:history.back(1)">Back</a> -
<a href="./help_prefs.html">Help</a> -
<a href=".">Home</a>
<div class="titlebox"></div>

<form method="post" action=".">
<input type="hidden" name="edit_prefs" value="1" />
Byline: <input class="form" type="text" name="byline" size="64" value="<?=$byline?>" />
<input class="form" type="submit" value=" Set " />
</form>
<div class="titlebox"></div>

<form method="post" action=".">
<input type="hidden" name="edit_prefs" value="1" />
e-mail: <input class="form" type="text" name="email" size="64" value="<?=$email?>"/>
<input class="form" type="submit" value=" Set " />
</form>
<div class="titlebox"></div>

<form method="post" action=".">
<input type="hidden" name="edit_prefs" value="1" />
Password: <?=$passwdstatus?><br />
Old:<input class="form" type="password" name="oldpass" size="16" maxlength="16" value="" />
New:<input class="form" type="password" name="newpass" size="16" maxlength="16" value="" /> 
Verify:<input class="form" type="password" name="verpass" size="16" maxlength="16" value="" />
<input class="form" type="submit" value=" Set " />
</form>
<div class="titlebox"></div>

<form method="post" action=".">
<input type="hidden" name="edit_prefs" value="1" />
Display <select class="form" name="pagesize">\n<?=$page_count_select?></select> messages per page.
<input class="form" type="submit" value=" Set " />
</form>
<div class="titlebox"></div>

<form method="post" action=".">
<input type="hidden" name="edit_prefs" value="1" />
Ignore threads older than: <select class="form" name="days_viewed">
<?=$day_select?>
</select>  days.
<input class="form" type="submit" value=" Set " />
</form>
<div class="titlebox"></div>

<form method="post" action=".">
<input type="hidden" name="edit_prefs" value="1" />
Use <select class="form" name="style"><?=$style_select?></select>  style.
<input class="form" type="submit" value=" Set " />
</form>
<div class="titlebox"></div>

<form method="post" action=".">
<input type="hidden" name="edit_prefs" value="1" />
Use <select class="form" name="optionstyle"><?=$option_style_select?></select>  option style.
<input class="form" type="submit" value=" Set " />
</form>
<div class="titlebox"></div>
Mark threads read up to:
<a href="./?edit_prefs=1&catchup=0">Now</a> |
<a href="./?edit_prefs=1&catchup=1">1 Hour ago</a> |
<a href="./?edit_prefs=1&catchup=6">6 Hours ago</a> |
<a href="./?edit_prefs=1&catchup=24">1 Day ago</a> |
<a href="./?edit_prefs=1&catchup=48">2 Days ago</a>
<div class="titlebox"></div>

Bookmarks:<ul>
<?while ($a = get_bookmarks()) { ?>
<li><a href="?view_thread=<?=$a['thread']?>&start=<?=$a['post']?>"><?=$a['threadname']?>:
<?=$a['author']?> - <?=$a['time']?></a>
<a href="?edit_prefs&unbookmark&thread=<?=$a['thread']?>&post=<?=$a['post']?>">(clear)</a></li>
<? } ?>
</ul>

<div class="titlebox"></div>

<? if (check_admin()) { ?>
<b><a href="./?admin">Admin</a></b> -
<? }else{ ?>
<a href="./?admin">Admin</a> -
<? } ?>
<a class="link" href="./?profile=<?=get_uid()?>">Profile</a> -
<a href="javascript:history.back(1)">Back</a> -
<a href=".">Home</a>
<br><br>
<div class="version"><?= copyright() ?></div>
<div class="version">3playa v<? include "lib/version" ?></div>
</body></html>
