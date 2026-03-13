<!-- $Header: /hsphere/local/home/tgoesh/cvs/3playa/templates/admin.tpl,v 1.11 2005/04/23 13:55:04 tgoesh Exp $ -->
<html><head>
<LINK REL="StyleSheet" TYPE="text/css" HREF="<?=get_css()?>">
<LINK REL="Shortcut Icon" HREF="./3.ico" type="image/x-icon">
<LINK REL="Shortcut" HREF="./3.ico" type="image/x-icon">
<title>Admin for <?=$user?></title>
</head><body>

<div class="title titlebox">Admin Page for <?=$user?></div> <br />
<? if ($msg != '') {?>
<div class ="error"><?= $msg?></div>
<? } ?>
<a href="./?edit_prefs">Prefs</a> -
<a href="./?profile=<?=get_uid()?>">Profile</a> -
<a href="javascript:history.back(1)">Back</a> -
<a href="help_admin.html">Help</a> -
<a href=".">Home</a>
<div class="titlebox"></div>
Threads that are more than <?= THREAD_LIFECLOCK?> days old may be deleted. Unarchived threads that are
more than <?= THREAD_ORPHANAGE?> days old may be adopted by other users for administration.
Threads belonging to users that have not logged on in more than <?= USER_LIFECLOCK?> days
may also be adopted. 
<div class="titlebox"></div>
<a class="link" href="?create_thread">New Thread</a>
<div class="titlebox"></div>
Blocked &amp; Warned Users:<ul>
<? while ($a = get_bans()) { ?>
<li> <?=$a['name']?> in <a href="?view_thread=<?=$a['thread_id']?>"><?=$a['thread']?></a>
<a href="./?unban&thread=<?=$a['thread_id']?>&uid=<?=$a['uid']?>">(<?= $a['level'] ==2?'unban':'unwarn'?>)</a>
<?=$a['expire']?></li>
<? } ?>
</ul>

<div class="titlebox"></div>
Your Threads:<ul>
<?while ($a = get_threads()) { ?>
<li>
<a href="?view_thread=<?=$a['id']?>"><?=$a['name']?></a>
(<a href="?edit_thread=<?=$a['id']?>"><?= ($a['archive'] === NULL)?'edit':'archived'?></a>)
(<?= $a['age']?>)
<?   if ($a['deleteable']) { ?>
(<a href="?delete_thread=<?=$a['id']?>">delete</a>)
<?   } ?>
</li>
<? } ?>

</ul>

<div class="titlebox"></div>
<a href="./?edit_prefs">Prefs</a> -
<a href="./?profile=<?=get_uid()?>">Profile</a> -
<a href="javascript:history.back(1)">Back</a> -
<a href=".">Home</a>
<br><br>
<div class="version"><?= copyright() ?></div>
<div class="version">3playa v<? include "lib/version" ?></div>
</body></html>
