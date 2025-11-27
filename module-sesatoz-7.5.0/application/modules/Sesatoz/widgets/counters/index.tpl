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

<div class="sesatoz_counters_wrapper" style="background-image:url(<?php echo Engine_Api::_()->core()->getFileUrl($this->backgroundimage); ?>);">
  <div class="sesatoz_counters_wrapper_inner sesatoz_landing_counters">
    <?php if($allParams['counter1'] && $allParams['counter1text']) { ?>
      <div class="counter_item">
          <span class="icon"><i class="far fa-smile" aria-hidden="true"></i></span>
          <span class="counter count" data-count="<?php echo str_replace('+','',$allParams['counter1']); ?>"> 0 </span>
          <?php if(strpos($allParams['counter1'],'+') !== false ){ ?>
            <span class="counterplus">+</span>
          <?php } ?>
          <span class="name"><?php echo $allParams['counter1text']; ?></span>
      </div>
     <?php } ?>
    <?php if($allParams['counter2'] && $allParams['counter2text']) { ?>
      <div class="counter_item">
          <span class="icon"><i class="far fa-folder-open" aria-hidden="true"></i></span>
          <span class="counter count" data-count="<?php echo str_replace('+','',$allParams['counter2']); ?>"> 0 </span>
          <?php if(strpos($allParams['counter2'],'+') !== false ){ ?>
            <span class="counterplus">+</span>
          <?php } ?>
          <span class="name"><?php echo $allParams['counter2text']; ?></span>
      </div>
     <?php } ?>
    <?php if($allParams['counter3'] && $allParams['counter3text']) { ?>
      <div class="counter_item">
          <span class="icon"><i class="fa fa-laptop" aria-hidden="true"></i></span>
          <span class="counter count" data-count="<?php echo str_replace('+','',$allParams['counter3']); ?>"> 0 </span>
          <?php if(strpos($allParams['counter3'],'+') !== false ){ ?>
            <span class="counterplus">+</span>
          <?php } ?>
          <span class="name"><?php echo $allParams['counter3text']; ?></span>
      </div>
     <?php } ?>
    <?php if($allParams['counter4'] && $allParams['counter4text']) { ?>
      <div class="counter_item">
          <span class="icon"><i class="far fa-flag" aria-hidden="true"></i></span>
          <span class="counter count" data-count="<?php echo str_replace('+','',$allParams['counter4']); ?>"> 0 </span>
          <?php if(strpos($allParams['counter4'],'+') !== false ){ ?>
            <span class="counterplus">+</span>
          <?php } ?>
          <span class="name"><?php echo $allParams['counter4text']; ?></span>
      </div>
     <?php } ?>
  </div>
</div>


<script type="text/javascript">
   var counted = 0;
   scriptJquery(window).scroll(function() {
   
   var oTop = scriptJquery('.sesatoz_landing_counters').offset().top - window.innerHeight;
    if (counted == 0 && scriptJquery(window).scrollTop() > oTop) {
      scriptJquery('.count').each(function() {
       var $this = $(this),
         countTo = $this.attr('data-count');
         scriptJquery({
         countNum: $this.text()
       }).animate({
           countNum: countTo
         },
   
         {
           duration: 5000,
           easing: 'swing',
           step: function() {
             $this.text(Math.floor(this.countNum));
           },
           complete: function() {
             $this.text(this.countNum);
             //alert('finished');
           }
   
         });
     });
     counted = 1;
    }
  });
</script>