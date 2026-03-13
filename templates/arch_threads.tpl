<!-- $Header: /hsphere/local/home/tgoesh/cvs/3playa/templates/arch_threads.tpl,v 1.5 2005/03/21 22:24:09 tgoesh Exp $ -->
<html><head>
<LINK REL="StyleSheet" TYPE="text/css" HREF="<?= get_css()?>">
<LINK REL="Shortcut Icon" HREF="./3.ico" type="image/x-icon">
<LINK REL="Shortcut" HREF="./3.ico" type="image/x-icon">
<title>3Playa</title>
</head><body>
<?=get_msg()?>
<div class="title titlebox">3Playa Archive</div>

<div class="link_box">
<a class="link" href=".">Home</a> - 
<a class="link" href="?search">Search</a> - 
<a class="link" href="?edit_prefs">Prefs</a> - 
<a class="link" href="./?profile=<?=get_uid()?>">Profile</a> -
<a class="link" href="?admin">Admin</a> - 
<a class="link" href="./help_archive.html">Help</a> - 
<a class="link" href="?logout">Logout</a><br />
</div>

<ul class="thread_list_box">
<? while ($a = loop_arch_thread()) { ?>
<li class="thread_box">
<a class="thread_read" href="./?view_thread=<?=$a['id']?>&end=<?=$a['postcount']?>" title="<?=$a['description']?>"><?=$a['name']?></a> </li>
<? } ?>
</ul>

<div class="link_box">
<a class="link" href=".">Home</a> - 
<a class="link" href="?search">Search</a> - 
<a class="link" href="?edit_prefs">Prefs</a> - 
<a class="link" href="./?profile=<?=get_uid()?>">Profile</a> -
<a class="link" href="?admin">Admin</a> - 
<a class="link" href="./help.html">Help</a> - 
<a class="link" href="?logout">Logout</a><br />
</div>

<div class="version"><?= copyright() ?></div>
<div class="version">3playa v<? include "lib/version" ?></div>
</body></html>
