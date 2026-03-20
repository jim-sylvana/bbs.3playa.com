<!-- $Header: /hsphere/local/home/tgoesh/cvs/3playa/templates/posts_arch_opt.tpl,v 1.2 2005/08/10 21:05:06 tgoesh Exp $ -->
<SCRIPT LANGUAGE="JavaScript"> 
<!-- Begin
function m(n,d,e)
{
  var a="mailto:"+n+"@"+d+"."+e;
  document.location=a;
}

function toggleopt(id)
{
  //alert(id);
  var obj = document.getElementById(id); 
  //alert(obj);
  //alert (obj.style.display);
  if (obj.style.display == "inline")
  {
    obj.style.display = "none";
  }else{
    obj.style.display = "inline";
  }
}

// End -->
</SCRIPT>

<? while ($p = loop_posts()) { // $p has ?>

<div class="post_header" width="100%">
<a class="author" href="javascript:toggleopt('<?=$p['post_id']?>')" title="Toggle options for this post"><?=$p['user']?></a> - <span class="date"><?=$p['time']?></span>
<span class="auxiliary" style="display:none" id="<?=$p['post_id']?>">
<a href="./?profile=<?=$p['uid']?>" title="<?=$p['info']?>">profile</a>
- <a href=".?view_thread=<?=$t['id']?>&start=<?=$p['post_id']?>" title="Link to this post">link</a>
<? if (!$p['plonked']) { ?>
<?     if (!$p['is_author']){ ?>
- <a href="?plonk&post=<?=$p['post_id']?>&thread=<?=$t['id']?>" title="Plonk <?=$p['user']?>">plonk</a>
<?     } ?>
<? } ?>
</span>
<? if ($p['plonked']) { ?>
<a class="auxiliary" href="?unplonk&post=<?=$p['post_id']?>&thread=<?=$t['id']?>" title="Unplonk <?=$p['user']?>">(plonked)</a></div><br />
<?   }else{ ?>
<div class="tagline"><?=$p['byline']?></div></div>
<div class="post_body post">
<!-- BEGIN POST -->
<?=$p['text']?>
<!-- END POST -->
</div>
<?   } ?>
<? } ?>

