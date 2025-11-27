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

<?php if($this->bgimage): ?>
  <?php 
    $photoUrl = Engine_Api::_()->core()->getFileUrl($this->bgimage);
    ?>
  <?php else: ?>
	<?php 
    $photoUrl = $this->baseUrl() . '/application/modules/Sesatoz/externals/images/parallax-bg.jpeg';
	?>
  <?php endif; ?>
  <div class="atoz_parallax_block_wrapper sesatoz_bxs seatoz_clearfix">
    <div class="atoz_parallax_block" style="background-image: url(<?php echo $photoUrl ?>);">
      <div class="atoz_parallax_foreground_container">
        <div class="atoz_parallax_foreground_content">
          <div>
          	<div class="atoz_parallax_content">
            	<span class="atoz_parallax_title"><?php echo $this->translate($this->heading); ?></span>
              <span class="atoz_parallax_desc">
                 <?php echo $this->translate($this->description); ?>
              </span>
              <span class="atoz_parallax_btn">
                <a href="<?php echo $this->translate($this->buttonlink); ?>"><?php echo $this->translate($this->buttontext); ?></a>
              </span>
            </div>  
          </div>
        </div>
      </div>
    </div>
  </div>
