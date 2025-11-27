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
<div class="atoz_member_block seatoz_clearfix sesatoz_bxs">
  <div class="atoz_member_block_heading">
  	<h2><?php echo $this->translate($this->heading); ?></h2>
    <p class="sesatoz_text_light"><?php echo $this->translate($this->caption); ?></p>
  </div>
	<div class="atoz_member_block_members">
    <?php foreach( $this->paginator as $user ): ?>
      <?php if($this->memberlink == 1){ ?>
      <a href="<?php echo $user->getHref(); ?>" <?php if($this->showinfotooltip == 1){ ?> class="core_tooltip" <?php } ?> data-src="<?php echo $user->getGuid(); ?>">
      <?php } ?>
      <?php echo $this->itemPhoto($user, 'thumb.profile') ?>
      <?php if($this->memberlink == 1){ ?>
      </a>
      <?php } ?>
    <?php endforeach; ?>
  </div>
</div>
<style type="text/css">
/*.atoz_member_block{height:<?php echo $this->height * 1 ?>px}*/
.atoz_member_block_members > a,
.atoz_member_block_members > img{height:<?php echo $this->height ?>px;width:<?php echo $this->width ?>px;max-width:<?php echo $this->width ?>px;}
</style>
