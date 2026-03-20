<!-- $Header: /hsphere/local/home/tgoesh/cvs/3playa/templates/edit_thread.tpl,v 1.10 2005/01/29 23:56:01 tgoesh Exp $ -->
<html><head>
<LINK REL="StyleSheet" TYPE="text/css" HREF="<?=get_css()?>">
<LINK REL="Shortcut Icon" HREF="./3.ico" type="image/x-icon">
<LINK REL="Shortcut" HREF="./3.ico" type="image/x-icon">
<title>Edit <?=$a['name']?></title>
</head><body>

<div class="title titlebox">Edit <?=$a['name']?></div>
<br />
<form method="post" action=".">
<input type="hidden" name="edit_thread" value="<?=$a['id']?>" />

Description: <input type="text" size="64" maxwidth="1024" name="set_description" value="<?=$a['description']?>" />
<input class="form" type="submit" value=" Set " />
</form>

<? if ($a['archive'] !== NULL ) { ?>
Thread is archived. <a href="?edit_thread=<?=$a['id']?>&unarchive">Unarchive</a>?
<br /><br />
<? }else{ ?>
<form method="post" action=".">
<input type="hidden" name="edit_thread" value="<?=$a['id']?>" />
Archive Comment: <input type="text" size="64" maxwidth="1024" name="archive" />
<input class="form" type="submit" value=" Archive " />
</form>
<? } ?>

<? if (isset($no)) { ?>
Transfer ownership to: <ul>
<? while ($n = get_new_owners($no)){ ?>
<li> <a href="./?edit_thread=<?=$a['id']?>&change_owner=<?=$n['id']?>"><?=$n['user']?></a></li>
<? } ?>
</ul>
<?  } else { ?>
<form method="post" action=".">
<input type="hidden" name="edit_thread" value="<?=$a['id']?>" />
New Owner: <input type="text" size="30" maxwidth="64" name="new_owner" />
<input class="form" type="submit" value=" Transfer Ownership " />
<br /><small>(you only need to use part of the name, and will be asked to choose if there is ambiguity)<small>
</form>
<? } ?>

<a href="?view_thread=<?=$a['id']?>">Read</a> -
<a href="javascript:history.back(1)">Back</a> -
<a href="./help_thread_edit.html">Help</a> -
<a href="./">Home</a>
<br><br>
<div class="version"><?= copyright() ?></div>
<div class="version">3playa v<? include "lib/version" ?></div>
</body></html>
