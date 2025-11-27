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

<div class="sesatoz_features_wrapper clearfix sesatoz_bxs">
  <?php if($this->heading) { ?>
    <h3><?php echo $this->translate($this->heading); ?></h3>
	<?php } ?>
	<?php if($this->caption) { ?>
    <p class="sesatoz_text_light"><?php echo $this->translate($this->caption); ?></p>
  <?php } ?>
  
  <?php if($this->design == 1) { ?>
    <div class="sesatoz_features_block">
      <div class="sesatoz_feature_inner">
      <div class="sesatoz_feature_item_main">
      <?php 
      $counter = 0;
      foreach($this->content as $content) {
        if($counter == 6)
          break;
      ?>
        <div class="sesatoz_feature_item wow slideInLeft">
          <div class="sesatoz_feature_item_icon">
            <i class="icon_feature" style="background-image:url(<?php echo Engine_Api::_()->core()->getFileUrl($content['iconimage']); ?>);"></i>
          </div>
          <?php if($content['caption'] || $content['description']) { ?>
            <div class="sesatoz_feature_item_cont sesatoz_bg">
              <?php if($content['caption']) { ?>
                <h3><a href="<?php if($content['url']){ echo $content['url'];}else{ echo 'javascript:;'; } ?>"><?php echo $this->translate($content['caption']); ?></a></h3>
              <?php } ?>
              <?php if($content['description']) { ?>
                <p class="sesatoz_text_light"><?php echo $this->translate($content['description']); ?></p>
              <?php } ?>
            </div>
          <?php } ?>
        </div>
      <?php 
      $counter++;
        } ?>
        </div>
        <div class="sesatoz_feature_bg sesatoz_bg wow slideInRight">
          <?php if($this->bgimage) { ?>
            <img src="<?php echo Engine_Api::_()->core()->getFileUrl($this->bgimage) ?>" />
          <?php } ?>
          <?php if(Engine_Api::_()->getApi('settings', 'core')->getSetting('sesatoz.youtubevideolink', '')) { ?>
            <a href="<?php echo Engine_Api::_()->getApi('settings', 'core')->getSetting('sesatoz.youtubevideolink', ''); ?>" data-lity><i class="fa fa-play"></i></a>
          <?php } ?>
        </div>
      </div>
    </div>
  <?php } else { ?>
    <div class="sesatoz_features_second">
      <div class="sesatoz_feature_second_left">
        <?php 
        $counter = 0;
        foreach($this->content as $content) {
          if($counter == 4)
            break;
        ?>
        <div class="feature-item">
          <div class="feature-icon">
             <i class="icon_feature" style="background-image:url(<?php echo Engine_Api::_()->core()->getFileUrl($content['iconimage']); ?>);"></i>
          </div>
          <div class="feature-text">
            <h3><a href="<?php if($content['url']){ echo $content['url'];}else{ echo 'javascript:;'; } ?>"><?php echo $this->translate($content['caption']); ?></a></h3>
            <p class="sesatoz_text_light"><?php echo $this->translate($content['description']); ?></p>
          </div>
        </div>
        <?php 
        $counter++;
        } ?>
      </div>
      <div class="sesatoz_feature_second_right">
        <div class="feature-img">
          <?php if($this->bgimage) { ?>
            <img src="<?php echo Engine_Api::_()->core()->getFileUrl($this->bgimage) ?>"  />
          <?php } ?>
        </div>
      </div>
    </div>
  <?php } ?>
</div>
