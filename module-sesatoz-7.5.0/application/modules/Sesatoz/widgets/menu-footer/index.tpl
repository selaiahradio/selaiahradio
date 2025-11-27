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
<?php $settings = Engine_Api::_()->getApi('settings', 'core'); ?>
<div class="sesatoz_footer_main sesatoz_bxs clearfix">
 <div class="sesatoz_footer_container">
   <div class="sesatoz_footer_inner">
      <ul>
        <?php if(!empty($this->leftcolumnenable)) { ?>
          <li class="footer_about">
            <h4><?php echo $this->translate($this->leftcolhdingtext); ?></h4>
            <p><?php echo $this->translate($this->leftcolhdingdes); ?></p>
            <ul class="footer_contact_info">
              <?php if($this->leftcolhdinglocation) { ?>
                <li><i class="fa fa-map-marker"></i><?php echo $this->translate($this->leftcolhdinglocation); ?></li>
              <?php } ?>
              <?php if($this->leftcolhdingemail) { ?>
                <li><i class="far fa-envelope"></i><?php echo $this->translate($this->leftcolhdingemail); ?></li>
              <?php } ?>
              <?php if($this->leftcolhdingphone) { ?>
                <li><i class="fa fa-phone"></i><?php echo $this->translate($this->leftcolhdingphone); ?></li>
              <?php } ?>
              <li>
                <?php //Languages ?>
                <?php echo $this->partial('_languages.tpl', 'core', array('languageNameList' => $this->languageNameList)); ?>
              </li>
            </ul>
          </li>
        <?php } ?>
        <?php  if($this->quicklinksenable) { ?>
          <li class="footer_menu_links">
          <h4><?php echo $this->translate("Explore"); ?></h4>
            <div class="footer_main_links clearfix">
              <ul class="seatoz_clearfix">
                <?php foreach( $this->quickLinksMenu as $link ): 
                $attribs = array_diff_key(array_filter($link->toArray()), array_flip(array(
                  'reset_params', 'route', 'module', 'controller', 'action', 'type',
                  'visible', 'label', 'href'
                )));
                ?>
                  <li>
                      <?php if($link->get('icon')) { ?>
                        <i class="fa <?php echo $link->get('icon') ? $link->get('icon') : 'fa-star' ?>"></i>
                      <?php } ?>
                      <?php echo $this->htmlLink($link->getHref(), $this->translate($link->getLabel()), $attribs) ?>
                    </a>
                  </li>
                <?php endforeach; ?>
              </ul>
            </div>
          </li>
        <?php } ?>
        <li class="footer_social_links">
        <?php if($settings->getSetting('sesatoz.rightcolumnenable', '1')) { ?>
         <h4><?php echo $this->translate($settings->getSetting('sesatoz.rightcolhdingtext', 'MOBILE APPS')); ?></h4>
         <p><?php echo $this->translate($settings->getSetting('sesatoz.rightcolhdingdes', 'Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s.')); ?></p>
        <?php } ?>
        <div class="footer-newsletter">
            <?php if(Engine_Api::_()->getDbTable('modules', 'core')->isModuleEnabled('sesnewsletter')) { ?>
              <?php echo $this->content()->renderWidget("sesnewsletter.newsletter"); ?>
            <?php } else { ?>
              <input name="email" id="sesatoz_newsletteremailfooter" type="email" placeholder="<?php echo $this->translate('Enter Your Email Address'); ?>"/>
              <button id="sesatoz_newsletterbuttonfooter" type="submit"><?php echo $this->translate("Subscribe"); ?></button>
            <?php } ?>
         </div>
        <div style="display:none;" class="sesatoz_newsletter_tip" id='sesatoz_newsletter_successmsg'><span><?php echo $this->translate("Thank you for subscribing."); ?></span></div>
        <div style="display:none;" class="sesatoz_newsletter_tip" id='sesatoz_newsletter_erromsg'><span><?php echo $this->translate("You have already subscribed."); ?></span></div>
        <?php if($this->socialenable && engine_count($this->core_social_sites) > 0) { ?>
          <div class="footer_social seatoz_clearfix">
            <?php foreach( $this->core_social_sites as $link ): ?>
              <a href='<?php echo $link->getHref() ?>' class="<?php echo $link->getClass() ? ' ' . $link->getClass() : ''  ?>"
                <?php if( $link->get('target') ): ?> target='<?php echo $link->get('target') ?>' <?php endif; ?> >
                <i class="fab <?php echo $link->get('icon') ? $link->get('icon') : 'fa-star' ?>"></i>
              </a>
            <?php endforeach; ?>
          </div>
        <?php } ?>
        <div class="sesatoz-app-box">
          <?php if($this->rightcolhdingbtn1) { ?>
           <div class="app-item applestore">
             <a href="<?php echo $this->rightcolhdingbtn1; ?>" title="" target="_blank">
               <i class="fab fa-apple" aria-hidden="true"></i>
             </a>
           </div>
           <?php } ?>
           <?php if($this->rightcolhdingbtn2) { ?>
            <div class="app-item playstorestore">
             <a href="<?php echo $this->rightcolhdingbtn2; ?>" title="" target="_blank">
               <i class="fa fa-play" aria-hidden="true"></i>
             </a>
           </div>
           <?php } ?>
          </div>
        </li>
           <?php if($this->sesatoz_twitterembed) { ?>
          <li class="footer_post_col">
            <div class="footer_posts">
              <?php echo $this->sesatoz_twitterembed; ?>
            </div>
          </li>
        <?php } ?>
      </ul>
  </div>
	<div class="footer_links">
    <div class="footer_help_links clearfix">
       <?php  if($this->helpenable) { ?>
        <ul class="seatoz_clearfix">
          <?php foreach( $this->navigation as $link ): 
          $attribs = array_diff_key(array_filter($link->toArray()), array_flip(array(
            'reset_params', 'route', 'module', 'controller', 'action', 'type',
            'visible', 'label', 'href'
          )));
          ?>
            <li>
              <a href='<?php echo $link->getHref() ?>' class="<?php echo $link->getClass() ? ' ' . $link->getClass() : ''  ?>"
                <?php if( $link->get('target') ): ?> target='<?php echo $link->get('target') ?>' <?php endif; ?> >
                <?php if($link->get('icon')) { ?>
                  <i class="fa <?php echo $link->get('icon') ? $link->get('icon') : 'fa-star' ?>"></i>
                <?php } ?>
                <?php echo $this->htmlLink($link->getHref(), $this->translate($link->getLabel()), $attribs) ?>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
        <?php } ?>
        <div class="footer_copy sesatoz_bxs">
          <?php echo $this->translate('Copyright &copy;%s', date('Y')) ?>
        </div>
      </div>
  </div>
  <?php  if($this->quicklinksenable) { ?>
    <div class="clearfix footer_column" style="display:none;">
      <div class="footer_column_heading">
        <?php echo $this->translate($this->quicklinksheading);?>
      </div>
    </div>
    <?php } ?>
    <?php  if($this->helpenable) { ?>
    <div class="clearfix footer_column" style="display:none;">
      <div class="footer_column_heading">
        <?php echo $this->translate($this->helpheading);?>
      </div>
    </div>
  <?php } ?>
</div>
</div>
<script>
  en4.core.runonce.add(function() {
    scriptJquery("#sesatoz_newsletterbuttonfooter").click(function(e) {
      e.preventDefault();
      var sesatoz_newsletteremail = scriptJquery('#sesatoz_newsletteremailfooter').val();
      if(sesatoz_newsletteremailfooter)
        sendNewsletterFooter();
    });
    
    scriptJquery('#sesatoz_newsletteremailfooter').keydown(function(e) {
      if (e.which === 13) {
        sendNewsletterFooter();
      }
    });
  });
  
  function sendNewsletterFooter() {
  
    var newsletter_email = scriptJquery('#sesatoz_newsletteremailfooter').val();
    if(newsletter_email == '')
      return;
    scriptJquery('#sesatoz_newsletteremailfooter').val('');
    scriptJquery.ajax({
      url: en4.core.baseUrl + 'sesatoz/index/newsletter',
      dataType : 'json',
      data: {
        format: 'json',
        email: newsletter_email,
      },
      success: function(responseJSON) {
        if(responseJSON.newsletteremail_id) {
          scriptJquery('#sesatoz_newsletter_successmsg').show();
          scriptJquery('#sesatoz_newsletter_successmsg').fadeOut("slow", function(){
            setTimeout(function() {
              scriptJquery('#sesatoz_newsletter_successmsg').hide();
            }, 1000);
          });
        } else {
          scriptJquery('#sesatoz_newsletter_erromsg').show();
          scriptJquery('#sesatoz_newsletter_erromsg').fadeOut("slow", function(){
            setTimeout(function() {
              scriptJquery('#sesatoz_newsletter_erromsg').hide();
            }, 1000);
          });
        }
      }
    });
  }
</script>
