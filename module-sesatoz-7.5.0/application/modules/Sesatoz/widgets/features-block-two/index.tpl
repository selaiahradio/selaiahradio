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


<div class="sesatoz_features_two_wrapper clearfix sesatoz_bxs">
  <?php if($allParams['heading']) { ?>
  <h3><?php echo $this->translate($allParams['heading']); ?></h3>
  <?php } ?>
  <?php if($allParams['description']) { ?>
  <p class="sesatoz_text_light"><?php echo $this->translate($allParams['description']); ?></p>
  <?php } ?>
  <div class="sesatoz_features_two_inner">
    <div class="row">
      <?php for($i=1;$i<=8;$i++) { ?>
      <div class="col-lg-3 col-md-4 col-sm-6 col-12">
        <?php if(!empty($allParams['fe'.$i.'img']) || !empty($allParams['fe'.$i.'heading']) || !empty($allParams['fe'.$i.'description'])) { ?>
        <?php $image = !empty($allParams['fe'.$i.'img']) ? Engine_Api::_()->core()->getFileUrl($allParams['fe'.$i.'img']) : 'application/modules/Sesatoz/externals/images/feature-icons/'.$i.'.png'; ?>
        <div class="sesatoz_features_two_item">
          <div class="_icon"><i><img src="<?php echo $this->layout()->staticBaseUrl . $image; ?>" /></i></div>
          <?php if(!empty($allParams['fe'.$i.'heading'])) { ?>
          <span class="_head"><?php echo $this->translate($allParams['fe'.$i.'heading']); ?></span>
          <?php } ?>
          <?php if(!empty($allParams['fe'.$i.'description'])) { ?>
          <span class="_desc sesatoz_text_light"><?php echo $this->translate($allParams['fe'.$i.'description']); ?></span>
          <?php } ?>
        </div>
        <?php } ?>
      </div>
      <?php } ?>
    </div>
  </div>
</div>
