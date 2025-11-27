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
<style>
  #slideshow_container	{ width:512px; height:384px; position:relative; }
  #slideshow_container img { display:block; position:absolute; top:0; left:0; z-index:1; }
</style>
<?php 
	$identity = $this->identity;
?>
<script>
en4.core.runonce.add(function () {
  var showDuration = 10000;
  var images = scriptJquery('#slideshow_container_<?php echo $identity; ?>').find('img');
  var contents = scriptJquery('#slideshow_container_<?php echo $identity; ?>').find('.atoz_banner_content_inner');
  var currentIndex = 0;
  var interval;

  // Hide all except first
  images.each(function (index) {
    if (index > 0) {
      scriptJquery(this).css('opacity', 0);
    }
  });

  contents.each(function (index) {
    if (index > 0) {
      scriptJquery(this).hide();
    }
  });

  var show = function () {
    var elem = scriptJquery('#slideshow_container_<?php echo $identity; ?>').find('img');
    var content = scriptJquery('#slideshow_container_<?php echo $identity; ?>').find('.atoz_banner_content_inner');

    // Fade out current
    elem.eq(currentIndex).animate({ opacity: 0 });
    content.eq(currentIndex).fadeOut();

    // Move to next slide
    currentIndex = (currentIndex < elem.length - 1) ? currentIndex + 1 : 0;

    // Fade in new slide
    elem.eq(currentIndex).animate({ opacity: 1 });
    content.eq(currentIndex).fadeIn();
  };

  // Start Slideshow
  interval = setInterval(show, showDuration);
});
</script>
<div id="slideshow_container_<?php echo $this->identity; ?>"  class="atoz_banner_container_wrapper sesatoz_bxs<?php if($this->full_width){ ?> isfull<?php } ?> " style="height:<?php echo $this->height.'px'; ?>;">
  <div class="atoz_banner_container">
		<div class="atoz_banner_img_container" style="height:<?php echo $this->height.'px'; ?>;">
			<?php foreach($this->paginator as $itemdata): ?>
				<?php $item = Engine_Api::_()->getItem('sesatoz_slide',$itemdata->slide_id); ?>
				<img src="<?php echo $item->getFilePath('file_id'); ?>" />
			<?php endforeach; ?>
		</div>
		<div class="atoz_banner_content" style="height:<?php echo $this->height.'px'; ?>;">
     <?php 
     $counter = 1;
     foreach($this->paginator as $item): ?>
			<div class="atoz_banner_content_inner" <?php if($counter > 1){ ?> style="display:none;" <?php } ?>>
				<?php if($item->title != '' || $item->description  != '') { ?>	
					<?php if($item->title != ''){ ?>
						<h2 class="atoz_banner_title" style="color:#<?php echo $item->title_button_color; ?>"><?php echo $this->translate($item->title); ?></h2>
					<?php } ?>
				<?php } ?>
				<?php if($item->description  != ''){ ?>
					<p class="atoz_banner_des" style="color:#<?php echo $item->description_button_color; ?>"><?php echo $this->translate($item->description); ?></p>
				<?php } ?>
				<?php if($item->extra_button){ ?>
        	<div class="atoz_banner_btns">
						<a <?php if(!empty($item->extra_button_linkopen)) { ?> target="_blank" <?php } ?> href="<?php echo $item->extra_button_link != '' ? $item->extra_button_link : 'javascript:void(0)'; ?>" class="atoz_banner_btn"><?php echo $this->translate($item->extra_button_text); ?></a>
          </div>
				<?php } ?> 
			</div>
      <?php $counter++;
        endforeach; ?>
		</div>
	</div>
</div>
<?php if($this->full_width){ ?>
  <script type="application/javascript">
  en4.core.runonce.add(function(){
    scriptJquery('#global_content').css('padding-top',0);
    scriptJquery('#global_wrapper').css('padding-top',0);	
  });
  </script>
<?php } ?>
