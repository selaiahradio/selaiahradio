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


<div class="sesatoz_features_three_wrapper clearfix sesatoz_bxs">
  <?php if($allParams['heading']) { ?>
  <h3><?php echo $this->translate($allParams['heading']); ?></h3>
  <?php } ?>
  <?php if($allParams['description']) { ?>
  <p class="sesatoz_text_light"><?php echo $this->translate($allParams['description']); ?></p>
  <?php } ?>
  <div class="sesatoz_features_three_inner">
    <div class="row">
      <?php if(!empty($allParams['fe1img']) || !empty($allParams['fe1heading']) || !empty($allParams['fe1description'])) { ?>
      <?php $image = !empty($allParams['fe1img']) ? Engine_Api::_()->core()->getFileUrl($allParams['fe1img']) : 'application/modules/Sesatoz/externals/images/story.png'; ?>
      <div class="col-lg-4 col-md-4 col-sm-12 col-12">
        <div class="sesatoz_features_three_item">
          <?php if($image) { ?>
          <div class="_icon"><i><img src="<?php echo $image; ?>" /></i></div>
          <?php } ?>
          <?php if($allParams['fe1heading']) { ?>
          <span class="_head"><?php echo $this->translate($allParams['fe1heading']); ?></span>
          <?php } ?>
          <?php if($allParams['fe1description']) { ?>
          <span class="_desc"><?php echo $this->translate($allParams['fe1description']); ?></span>
          <?php } ?>
        </div>
      </div>
      <?php } ?>
      <?php if(!empty($allParams['fe2img']) || !empty($allParams['fe2heading']) || !empty($allParams['fe2description'])) { ?>
      <?php $image = !empty($allParams['fe2img']) ? Engine_Api::_()->core()->getFileUrl($allParams['fe2img']) : 'application/modules/Sesatoz/externals/images/story.png'; ?>
      <div class="col-lg-4 col-md-4 col-sm-12 col-12">
        <div class="sesatoz_features_three_item">
          <?php if($image) { ?>
          <div class="_icon"><i><img src="<?php echo $image; ?>" /></i></div>
          <?php } ?>
          <?php if($allParams['fe2heading']) { ?>
          <span class="_head"><?php echo $this->translate($allParams['fe2heading']); ?></span>
          <?php } ?>
          <?php if($allParams['fe2description']) { ?>
          <span class="_desc"><?php echo $this->translate($allParams['fe2description']); ?></span>
          <?php } ?>
        </div>
      </div>
      <?php } ?>
      <?php if(!empty($allParams['fe3img']) || !empty($allParams['fe3heading']) || !empty($allParams['fe3description'])) { ?>
      <?php $image = !empty($allParams['fe3img']) ? Engine_Api::_()->core()->getFileUrl($allParams['fe3img']) : 'application/modules/Sesatoz/externals/images/story.png'; ?>
      <div class="col-lg-4 col-md-4 col-sm-12 col-12">
        <div class="sesatoz_features_three_item">
          <?php if($image) { ?>
          <div class="_icon"><i><img src="<?php echo $image; ?>" /></i></div>
          <?php } ?>
          <?php if($allParams['fe3heading']) { ?>
          <span class="_head"><?php echo $this->translate($allParams['fe3heading']); ?></span>
          <?php } ?>
          <?php if($allParams['fe3description']) { ?>
          <span class="_desc"><?php echo $this->translate($allParams['fe3description']); ?></span>
          <?php } ?>
        </div>
      </div>
      <?php } ?>
    </div>
  </div>
</div>
