<!-- $Header: /hsphere/local/home/tgoesh/cvs/3playa/templates/posts.tpl,v 1.54 2005/08/10 21:05:06 tgoesh Exp $ -->
<?
// data in $t: lastread, name, creator, is_creator, postcount, uid, email, next, prev, last, first
?>
<html><head>
<LINK REL="StyleSheet" TYPE="text/css" HREF="<?= get_css()?>">
<LINK REL="Shortcut Icon" HREF="./3.ico" type="image/x-icon">
<LINK REL="Shortcut" HREF="./3.ico" type="image/x-icon">
<title><?= $t['nameclean']?></title>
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
<?= get_msg() ?>
<div class="titlebox"><div class="title"><?=$t['name']?></div> </div>
<div class="thread_infobox">
<table width="100%"><tr><td width="60%" valign="top">
<? if ($t['description']) { ?>
<span class="thread_info"><?=$t['description']?></span>
<? } ?>
</td><td valign="bottom">
<div class="thread_author" style="text-align:right">
<? if ($t['is_creator']) { ?>
(<a href="./?edit_thread=<?=$t['id']?>">edit</a>)
<?   if ($t['deleteable']) { ?>
(<a href="./?delete_thread=<?=$t['id']?>">delete</a>)
<?   } ?>
<? }else{ ?>
<?   if ($t['adoptable']) { ?>
(<a href=".?adopt=<?=$t['id']?>&start=<?=enc($t['start'])?>">adopt from <?=$t['creator']?></a>)
(<a href=".?archthread=<?=$t['id']?>">archive</a>)
<?   }else{ ?>
Owned by
<a href=".?profile=<?=$t['uid']?>" title="<?=$t['info']?>">
<?=$t['creator']?></a>.
<?   } ?>
<? } ?>
<? if ($t['archive'] === NULL) { ?>
<? $pnames = array("Ignored","Low","Normal","High") ?>
<br />Priority:
<?= $pnames[$t["priority"]]?>
<? if ($t['priority']>0){?> <a href=".?thread_priority=down&thread=<?=$t['id']?>&start=<?=enc($t['start'])?>">(-)</a><?}?>
<? if ($t['priority']<3){?> <a href=".?thread_priority=up&thread=<?=$t['id']?>&start=<?=enc($t['start'])?>">(+)</a><?}?>
<? } ?>
</td></tr></table>
</div>
<!-- this semicolon is intentional. not quite wabi sabi, but perhaps the illusion of it. either that, or it's crack. -->
<div style="text-align:right">;</div>
<div class="link_box" style="margin-top:0">
<a class="link" href="?view_unread&thread=<?=$t['id']?>">View Unread</a> -
<a class="link" href=".">Home</a> -
<? if ($t['next']) {?>
<a class="link" href=".?view_thread=<?=$t['id']?>&start=<?=$t['next']?>">Next</a> -
<? }else{ ?>
<span class="link">Next</span> -
<? } ?>
<? if ($t['prev']) {?>
<a class="link" href=".?view_thread=<?=$t['id']?>&end=<?=$t['prev']?>#bottom">Prev</a> -
<? }else{ ?>
<span class="link">Prev</span> -
<? } ?>
<? if ($t['first']) {?>
<a class="link" href=".?view_thread=<?=$t['id']?>&start=<?=$t['first']?>">First</a> -
<? }else{ ?>
<span class="link">First</span> -
<? } ?>
<a class="link" href=".?view_thread=<?=$t['id']?>&end=<?=$t['last']?>#bottom">Last</a> 

</div>
<?php
    if ($t['archive'] !== NULL)
    {
      if ($_SESSION['optionstyle'] == 'hidden')
      {
        include ("templates/posts_arch_opt.tpl");
      }else{
        include ("templates/posts_arch.tpl");
      }
    }else{
      if ($_SESSION['optionstyle'] == 'hidden')
      {
        include ("templates/posts_opt.tpl");
      }else{
        include ("templates/posts_abb.tpl");
      }
    }
?>

<div class="link_box">
<a class="link" href="?view_unread&thread=<?=$t['id']?>" tabindex="1">View Unread</a> -
<a class="link" href=".">Home</a> -
<? if ($t['next']) {?>
<a class="link" href=".?view_thread=<?=$t['id']?>&start=<?=$t['next']?>">Next</a> -
<? }else{ ?>
<span class="link">Next</span> -
<? } ?>
<? if ($t['prev']) {?>
<a class="link" href=".?view_thread=<?=$t['id']?>&end=<?=$t['prev']?>#bottom">Prev</a> -
<? }else{ ?>
<span class="link">Prev</span> -
<? } ?>
<? if ($t['first']) {?>
<a class="link" href=".?view_thread=<?=$t['id']?>&start=<?=$t['first']?>">First</a> -
<? }else{ ?>
<span class="link">First</span> -
<? } ?>
<a class="link" href=".?view_thread=<?=$t['id']?>&end=<?=$t['last']?>#bottom">Last</a>
<br />
<a class="link" href="?search">Search</a> -
<a class="link" href="?edit_prefs">Prefs</a> -
<a class="link" href="./?profile=<?=get_uid()?>">Profile</a> -
<? if (check_admin()) { ?>
<b><a href="./?admin">Admin</a></b> -
<? }else{ ?>
<a href="./?admin">Admin</a> -
<? } ?>
<a class="link" href="./help_thread.html">Help</a> -
<a class="link" href="?logout">Logout <?=db_get_user(get_uid())?></a>
</div>
<? if ($t['archive'] !== NULL) { ?>
<p class="error">This discussion has been archived.<br /><?=$t['archive']?></p>
<? }elseif ($t['at_end']) { ?>
<?   if ($t['is_banned'] == 2) { ?>
<p class="error">You may not post in this discussion.<br /><br />Reason: <?=$t['ban_reason']?></p>
<?   }else{ ?>
<?     if ($t['is_banned'] == 1) { ?>
<p class="error">WARNING: <?=$t['ban_reason']?></p>
<?     } ?>
<form method="POST" action=".">
<textarea class="form" name="post_text" ROWS="12" COLS="60" wrap="virtual" tabindex="1"></textarea><br />
<input type="hidden" name="thread" value="<?=$t['id']?>" />
<input type="hidden" name="uid" value="<?=get_uid()?>" />
<input class="form" type="submit" name="post" value=" Post in '<?=$t['name']?>' "  tabindex = "1"/><br />
<input class="form" type="submit" name="preview" value=" Preview " tabindex="1"/>
<input class="form" type="reset" value=" Nevermind " /><br />
</form>
<? include "templates/formatting_rules.tpl"?>
<?   } ?>
<? } ?>
<a name="bottom"></a>
<div class="version"><?= copyright() ?></div>
<div class="version">3playa v<? include "lib/version" ?></div>
</body></html>
