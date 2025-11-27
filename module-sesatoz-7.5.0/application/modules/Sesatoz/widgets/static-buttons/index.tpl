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


<div class="sesatoz_static_buttons_wrapper">
  <div class="sesatoz_static_buttons_inner">
    <?php if($this->heading) { ?>
      <h3><?php echo $this->translate($this->heading); ?></h3>
    <?php } ?>
    <?php if($this->buttton1text || $this->buttton1url || $this->buttton2text || $this->buttton2url || $this->buttton3text || $this->buttton3url) { ?>
      <div class="sesatoz_static_buttons seatoz_clearfix">
        <?php if($this->buttton1text || $this->buttton1url) { ?>
          <a href="<?php echo $this->buttton1url; ?>" class="button"><i class="far fa-comment" aria-hidden="true"></i><?php echo $this->translate($this->buttton1text); ?></a>
        <?php } ?>
        <?php if($this->buttton2text || $this->buttton2url) { ?>
          <a href="<?php echo $this->buttton2url; ?>"  class="button"><i class="far fa-calendar" aria-hidden="true"></i><?php echo $this->translate($this->buttton2text); ?></a>
        <?php } ?>
        <?php if($this->buttton3text || $this->buttton3url) { ?>
          <a href="<?php echo $this->buttton3url; ?>"  class="button"><i class="far fa-user" aria-hidden="true"></i><?php echo $this->translate($this->buttton3text); ?></a>
        <?php } ?>
      </div>
    <?php } ?>
  </div>
</div>
