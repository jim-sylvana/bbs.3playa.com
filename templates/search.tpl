<!-- $Header: /hsphere/local/home/tgoesh/cvs/3playa/templates/search.tpl,v 1.14 2005/07/27 06:16:51 tgoesh Exp $ -->
<html><head>
<LINK REL="StyleSheet" TYPE="text/css" HREF="<?=get_css()?>">
<LINK REL="Shortcut Icon" HREF="./3.ico" type="image/x-icon">
<LINK REL="Shortcut" HREF="./3.ico" type="image/x-icon">
<title>Search</title>
</head><body onLoad="document.forms[0].search.focus()">
<div class="title titlebox">Search</div>
<br />
<a href="javascript:history.back(1)">Back</a> -
<a href="./help_search.html">Help</a> -
<a href=".">Home</a><br /><br />
<form method="GET" action=".">
Search for:<input class="form" type="text" name="search" size="50" value="<?=$search?>" />
<input class="form" type="submit" value=" Search " /><br>
</form>

<? if ($search) { ?>
  <? while ($a =loop_search()) { ?>
<!-- Next Item --> <br />
<a href=".?view_thread=<?=$a['thread_id']?>&start=<?=$a['post_id']?>">
<span class="link"><?=$a['threadname']?> - <?=$a['user']?> - <?=$a['time']?></span></a><br />
<span class="post"><?=$a['text']?></span><br />

  <? } ?>
<? }else{ ?>
<div class="post">
<ul><li>
Searches are not case sensitive.
</li><li>
<b>Word</b> will match posts with "word" in any part of it, including as part of other words like "sword".
</li><li>
<b>"Word"</b> will match posts that have "word" exactly, but not as part of another word.
</li><li>
<b>"The word"</b> will match posts that have the phrase "the word" in it.
</li><li>
Prefixes must be capitalized, and have no space between them and the following word or phrase.
</li><li>
Prefixing a <b>X:</b> will exclude posts matching that word.
</li><li>
Prefixing an <b>A:</b> will search for matching authors.
</li><li>
Prefixing a <b>T:</b> will search for matching threads.
</li><li>
<b>D:# / D:date / D:date-date</b> can be used to restrict the search to the past # days 
or a date or range of dates. Valid formats for dates are 2/19/2005 or 5march2005.
</li><li>
<b>L:#</b> Will display # characters of the post, us <b>L:all</b> to display the whole post.
</li></ul>
<br />
</div>
<? } ?>
<br /><br />
<div class="version"><?= copyright() ?></div>
<div class="version">3playa v<? include "lib/version" ?></div>
</body></html>
