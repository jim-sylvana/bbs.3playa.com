<!-- $Header: /hsphere/local/home/tgoesh/cvs/3playa/templates/threads.tpl,v 1.33 2005/07/27 06:28:06 tgoesh Exp $ -->
<html><head>
<LINK REL="StyleSheet" TYPE="text/css" HREF="<?= get_css()?>">
<LINK REL="Shortcut Icon" HREF="./3.ico" type="image/x-icon">
<LINK REL="Shortcut" HREF="./3.ico" type="image/x-icon">
<title>3Playa</title>
</head><body>
<?=get_msg()?>
<?$user = db_get_user(get_uid());?>
<div class="title titlebox">3Playa</div>

<div class="link_box">
<a class="link" href="?view_unread" tabindex="1">View Unread</a> - 
<a class="link" href=".">Home</a> - 
<a class="link" href="?archive">Archive</a> - 
<a class="link" href="?search">Search</a>  
<br />
Show: 
<? if ($_SESSION['priority'] != 3) {?><a href=".?show_priority=3">Hi</a><?}else{?>Hi<?}?>|
<? if ($_SESSION['priority'] != 2) {?><a href=".?show_priority=2">Norm</a><?}else{?>Norm<?}?>|
<? if ($_SESSION['priority'] != 1) {?><a href=".?show_priority=1">Lo</a><?}else{?>Lo<?}?>|
<? if ($_SESSION['priority'] != 0) {?><a href=".?show_priority=0">All</a><?}else{?>All<?}?> 
<br />
<a class="link" href="?edit_prefs">Prefs</a> - 
<a class="link" href="./?profile=<?=get_uid()?>">Profile</a> -
<? if (check_admin()) { ?>
<b><a href="./?admin">Admin</a></b>
<? }else{ ?>
<a href="./?admin">Admin</a>
<? } ?>
- <a class="link" href="./help_home.html">Help</a>
- <a class="link" href="?logout">Logout <?=$user?></a><br />
</div>

<ul class="thread_list_box" style="list-style-type:none">
<? while ($a = loop_thread()) { ?>
<li class="thread_box"><?= $a["priority"]==3?"<b>+</b> ":($a["priority"]==2?"&bull; ":($a["priority"]==1?"<b>-</b> ":"-- ")) ?>
<a class="<?=$a['unread']>0?"thread_unread":"thread_read"?>
" href="./?view_thread=<?=$a['id']?>&start=<?=$a['lastread']?>
" title="<?=$a['description']?>
"><?=$a['name']?></a>
<?=  $a['unread']>0?"($a[unread])":"" ?> </li>
<? } ?>
</ul>

<div class="link_box">
<a class="link" href="?view_unread" tabindex="1">View Unread</a> - 
<a class="link" href=".">Home</a> - 
<a class="link" href="?archive">Archive</a> - 
<a class="link" href="?search">Search</a>  
<br />
Show: 
<? if ($_SESSION['priority'] != 3) {?><a href=".?show_priority=3">Hi</a><?}else{?>Hi<?}?>|
<? if ($_SESSION['priority'] != 2) {?><a href=".?show_priority=2">Norm</a><?}else{?>Norm<?}?>|
<? if ($_SESSION['priority'] != 1) {?><a href=".?show_priority=1">Lo</a><?}else{?>Lo<?}?>|
<? if ($_SESSION['priority'] != 0) {?><a href=".?show_priority=0">All</a><?}else{?>All<?}?> 
<br />
<a class="link" href="?edit_prefs">Prefs</a> - 
<a class="link" href="./?profile=<?=get_uid()?>">Profile</a> -
<? if (check_admin()) { ?>
<b><a href="./?admin">Admin</a></b>
<? }else{ ?>
<a href="./?admin">Admin</a>
<? } ?>
- <a class="link" href="./help_home.html">Help</a>
- <a class="link" href="?logout">Logout <?=$user?></a><br />
</div>

<div class="version"><?= copyright() ?></div>
<div class="version">3playa v<? include "lib/version" ?></div>
</body></html>
