<!-- $Header: /hsphere/local/home/tgoesh/cvs/3playa/templates/posts_arch.tpl,v 1.3 2005/08/10 21:05:06 tgoesh Exp $ -->
<? while ($p = loop_posts()) { // $p has ?>

<div class="post_header" width="100%">
<a class="author" href="./?profile=<?=$p['uid']?>" title="<?=$p['info']?>"><?=$p['user']?></a>
<a href=".?view_thread=<?=$t['id']?>&start=<?=$p['post_id']?>" title="Link to this post">-</a>
<span class="date"><?=$p['time']?></span>
<? if ($p['plonked']) { ?>
<a class="auxiliary" href="?unplonk&post=<?=$p['post_id']?>&thread=<?=$t['id']?>" title="Unplonk <?=$p['user']?>">(plonked)</a></div><br />
<?   }else{ ?>
<?     if (!$p['is_author']){ ?>
<a class="auxiliary" href="?plonk&post=<?=$p['post_id']?>&thread=<?=$t['id']?>" title="Plonk <?=$p['user']?>">(x)</a>
<?     } ?>
<div class="tagline"><?=$p['byline']?></div></div>
<div class="post_body post">
<!-- BEGIN POST -->
<?=$p['text']?>
<!-- END POST -->
</div>
<?   } ?>
<? } ?>
