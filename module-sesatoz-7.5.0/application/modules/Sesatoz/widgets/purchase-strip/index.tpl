<?php

 /**
 * socialnetworking.solutions
 *
 * @category   Application_Modules
 * @package    Sesatoz
 * @copyright  Copyright 2014-2020 Ahead WebSoft Technologies Pvt. Ltd.
 * @license    https://socialnetworking.solutions/license/
 * @version    $Id: index.tpl 2018-10-05 00:00:00 socialnetworking.solutions $
 * @author     socialnetworking.solutions
 */
 
?>
<?php $allParams = $this->allParams; ?>

<div class="sesatoz_purcahse_main sesatoz_bxs clearfix">
  <div class="sesatoz_purcahse_inner">
    <div class="_text"><?php echo $this->translate($allParams['description']); ?></div>
    <div class="_link"><a href="<?php echo $allParams['buttonlink']; ?>" target="_blank"><?php echo $this->translate($allParams['buttontext']); ?></a></div>
  </div>
</div>

