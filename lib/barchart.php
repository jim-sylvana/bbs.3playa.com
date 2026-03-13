<?php

class barchart_style
{
  var width;
  var title;
  var color;
}

class barchart
{
  barchart_style $style;
  var $values=array();

  function barchart($style = NULL)
  {
    $this->style = ($style?$style:new barchartstyle);
  }

  function add($tag, $value)
  {
  }


}
?>
