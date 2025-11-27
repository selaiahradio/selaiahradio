<?php

 /**
 * socialnetworking.solutions
 *
 * @category   Application_Modules
 * @package    Sesatoz
 * @copyright  Copyright 2014-2020 Ahead WebSoft Technologies Pvt. Ltd.
 * @license    https://socialnetworking.solutions/license/
 * @version    $Id: landing-page-settings.tpl 2018-10-05 00:00:00 socialnetworking.solutions $
 * @author     socialnetworking.solutions
 */
 
?>

<?php include APPLICATION_PATH .  '/application/modules/Sesatoz/views/scripts/dismiss_message.tpl';?>
<h3><?php echo "Manage Landing Page Content"; ?></h3>
<p><?php echo "Here, you can configure the content to be shown in various blocks on landing page of your website. The content added below will display in their respective widgets. You can also place the widgets on other pages of your website."; ?> </p>
<br />
<div class='sesatoz_lp_settings_wrapper'>
    <div class="sesatoz_lp_settings_tabs">
      <ul class="nav_cnt">
       <li <?php if($this->param == 'banner'): ?> class="active" <?php endif; ?>><a href="javascript:;">Banner Image</a></li>
       <li <?php if($this->param == 'featuredwidget'): ?> class="active" <?php endif; ?>><a href="javascript:;">6 Content Circle</a></li>
       <li <?php if($this->param == 'membercloud'): ?> class="active" <?php endif; ?>><a href="javascript:;">Member Cloud</a></li>
      </ul>
    </div>
    
    <?php
    //New File System Code
    $banner_options = array('' => '');
    $files = Engine_Api::_()->getDbTable('files', 'core')->getFiles(array('fetchAll' => 1, 'extension' => array('gif', 'jpg', 'jpeg', 'png', 'webp')));
    foreach( $files as $file ) {
      $banner_options[$file->storage_path] = $file->name;
    }
    $fileLink = $this->baseUrl() . '/admin/files/';
    ?>
    <?php $settings = Engine_Api::_()->getApi('settings', 'core'); ?>
    <div class="landing_page_widget_container sesatoz_lp_settings_content">
      <div class="container" id="banner_widget">
        <form action="admin/sesatoz/manage/landing-page-settings/param/banner" method="post">
        <h3><?php echo "Manage Banner Image Content"; ?></h3>
        <p><?php echo "In this section, you can manage the banner image content - upload the banner image, small image on banner, add title and description to be added on the banner image."; ?> </p>
        <br />
         <div class="settings">
          <div class="form-wrapper">
            <div class="form-label"><label>Banner Image</label></div>
            <div class="form-element">
            	<p class="description">Choose from below the banner image. [Note: You can add a new photo from the "File & Media Manager" section from here: <a href="<?php echo $fileLink ?>" target="_blank">File & Media Manager</a>.]</p>
            	<?php if(engine_count($banner_options)){ ?>
                <?php for($i=1;$i<=5;$i++) { ?>
                  <select name="sesatoz_banner_bgimage_<?php echo $i; ?>">
                    <?php foreach($banner_options as $key=>$banner_option){ ?>
                    <option value="<?php echo $key; ?>" <?php if($settings->getSetting('sesatoz.banner.bgimage.'.$i, '') == $key){ echo "selected"; } ?>><?php echo $banner_option; ?></option>
                    <?php } ?>
                  </select>
            		<?php } ?>
           		<?php } ?>
          	</div> 
          </div>
          <div class="form-wrapper">
            <div class="form-label"><label>Banner Caption</label></div>
            <div class="form-element">
              <p class="description">Enter the caption to be shown on the banner image.</p>
            	<input type="text" name="sesatoz_staticcontent" value="<?php echo $settings->getSetting('sesatoz.staticcontent', ''); ?>">
            </div>  
          </div>
          <div class="form-wrapper">
            <div class="form-label">
          		<label>Moving Descriptions</label>
            </div>
            <div class="form-element">
              <p class="description">Enter the moving descriptions to be shown on the banner image. Click on "<a href="javascript:;" class="add_banner_widget"><i class="fa fa-plus"></i>&nbsp;<b class="bold">Add</b></a>" link to add new description.</p>
              <div class="input_field_banner_txt" id="menu_list">
                <?php $sesatoz_banner_content = $settings->getSetting('sesatoz.banner.content', ''); ?>
                <?php if(!$sesatoz_banner_content){ ?>
                  <div style="cursor:move" class="item_label">
                    <input type="text" name="sesatoz_banner_content[]">
                    <span><a href="javascript:;" class="delete_input_field_banner_txt fa fa-trash"></a></span>
                  </div>
                <?php }else{ 
                  $sesatoz_banner_contents = explode('||',$sesatoz_banner_content);
                  foreach($sesatoz_banner_contents as $sesatoz_banner_content){
                ?>
                  <div style="cursor:move" class="item_label">
                    <input type="text" name="sesatoz_banner_content[]" value="<?php echo htmlentities($sesatoz_banner_content); ?>">
                    <span title="Delete"><a href="javascript:;" class="delete_input_field_banner_txt fa fa-trash"></a></span>
                  </div>
                <?php } ?>
                <?php } ?>
              </div>
          	</div>
          </div>
          <div class="form-wrapper">
          	<button type="submit" name="">Save Changes</button>
          </div>
         </div>
        </form>
      </div>
      <div style="display:none;" id="featured_widget" class="container">
        <form action="admin/sesatoz/manage/landing-page-settings/param/featuredwidget" method="post">
          <h3><?php echo "Manage 6 Content Circle"; ?></h3>
          <p>In this section, you can manage the content which forms a circle of content by adding title, description, URL, logo, etc.</p>
          <br />
          <div class="settings">

            <div class="form-wrapper">
              <div class="form-label"><label>Title</label></div>
              <div class="form-element">
                <p>Enter the title of this block.</p>
              	<input type="text" name="sesatoz_feature_heading" value="<?php echo $settings->getSetting('sesatoz.feature.heading', ''); ?>">
              </div>  
            </div>
            
            <div class="form-wrapper">
              <div class="form-label">
              	<label>Description</label>
              </div>
              <div class="form-element">
                <p>Enter the description of this block.</p>
              	<input type="text" name="sesatoz_feature_caption" value="<?php echo $settings->getSetting('sesatoz.feature.caption', ''); ?>">
              </div>
            </div>
            <div class="form-wrapper">
              <div class="form-label">
              	<label>Main background image</label>
              </div>
              <div class="form-element">
              <p class="form-description">Choose from below the main background image which will be shown in the center of this block. [Note: You can add a new photo from the "File & Media Manager" section from here: <a href="<?php echo $fileLink ?>" target="_blank">File & Media Manager</a>.</p>
                <?php if(engine_count($banner_options)){ ?>
                  <select name="sesatoz_feature_bgimage">
                    <?php foreach($banner_options as $key=>$banner_option){ ?>
                      <option value="<?php echo $key; ?>" <?php if($settings->getSetting('sesatoz.feature.bgimage', '') == $key){ echo "selected"; } ?>><?php echo $banner_option; ?></option>
                    <?php } ?>
                  </select>
                <?php } ?>
             	</div>
            </div>
            <div class="form-wrapper">
              <div class="form-label">
              	<label>YouTube Video URL</label>
              </div>
              <div class="form-element">
                <p>Enter the youtube url of this block.</p>
              	<input type="text" name="sesatoz_youtubevideolink" value="<?php echo $settings->getSetting('sesatoz.youtubevideolink', ''); ?>">
              </div>
            </div>
            <div class="form-sub-heading form-wrapper">
             	<div class="form-label">Enter below the 6 content for this block.</div>
             	<div id="add_feature_content" class="form-element"><a href="javascript:;" class="add_feature_content"><i class="fa fa-plus"></i>&nbsp;<b class="bold">Add</b></a></div>
            </div>
             <div class="sesatoz_feature_content_container" id="menu_list_feature">
               <?php $featureContent = $settings->getSetting('sesatoz.feature.content', ''); 
                if(!$featureContent){
                 $featureContent = array();
                 $featureKey = 1;  
                }else{
                 $featureKey = max(array_keys($featureContent)) + 1;
                }                
               ?>
             <?php if(engine_count($featureContent)){ 
              foreach($featureContent as $key => $content){
             ?>
               <div style="cursor:move;" class="item_label_feature">
                <div class="form-wrapper">
                  <div class="form-label"><label>Title</label></div>
                   <div class="form-element">
                    <input type="text" name="sesatoz_feature_content[<?php echo $key; ?>][caption]" value="<?php echo $content['caption']; ?>">
                   </div>
                 </div>
                 <div class="form-wrapper">
                  <div class="form-label"><label>Description</label></div>
                  <div class="form-element">
                    <input type="text" name="sesatoz_feature_content[<?php echo $key; ?>][description]" value="<?php echo $content['description']; ?>">
                  </div>
                </div> 
								<div class="form-wrapper">
                	<div class="form-label"><label>URL</label></div>
                    <div class="form-element">
                    	<input type="text" name="sesatoz_feature_content[<?php echo $key; ?>][url]" value="<?php echo $content['url']; ?>">
                    </div>
                 </div>
                 <div class="form-wrapper">
                  <div class="form-label"><label>Icon Image</label></div>
                 	<div class="form-element">
                  	<p class="description">Choose from below the image for icon of this content. [Note: You can add a new photo from the "File & Media Manager" section from here: <a href="<?php echo $fileLink ?>" target="_blank">File & Media Manager</a>.</p>
                  <?php if(engine_count($banner_options)){ ?>
                  <select name="sesatoz_feature_content[<?php echo $key; ?>][iconimage]">
                    <?php foreach($banner_options as $key=>$banner_option){ ?>
                      <option value="<?php echo $key; ?>" <?php if($content['iconimage'] == $key){ echo "selected"; } ?>><?php echo $banner_option; ?></option>
                  <?php } ?>
                  </select>
                  <div style="padding-top:10px;">
                  	<a href="javascript:;" class="delete_feature_content"><i class="fa fa-trash"></i>&nbsp;Delete</a>     
                 	</div>  
                  </div>
                 <?php } ?>
   
               </div> 
               </div>  
             <?php 
                }
              }else{ ?> 
             	<div style="cursor:move;" class="item_label_feature">
             		<div class="form-wrapper">
                   <div class="form-label"><label>Title</label></div>
                   <div class="form-element">
                    <input type="text" name="sesatoz_feature_content[0][caption]" value="">
                   </div>
                 </div> 
                 <div class="form-wrapper">
                  <div class="form-label">
                    <label>Description</label>
                  </div>
                  <div class="form-element">
                  	<input type="text" name="sesatoz_feature_content[0][description]" value="">
                  </div>
                 </div>
                 <div class="form-wrapper">
                 	<div class="form-label">
                 		<label>URL</label>
                  </div>
                  <div class="form-element">  
                 		<input type="text" name="sesatoz_feature_content[0][url]" value="">
                  </div>
                </div>
                <div class="form-wrapper">
                	<div class="form-label">    
                 <label>Icon Image</label>
                 </div>
                 <div class="form-element">
                 <p class="description">Choose from below the logo image for your website. [Note: You can add a new photo from the "File & Media Manager" section from here: <a href="<?php echo $fileLink ?>" target="_blank">File & Media Manager</a>. Leave the field blank if you do not want to show logo.]</p>
                  <?php if(engine_count($banner_options)){ ?>
                  <select name="sesatoz_feature_content[0][iconimage]">
                    <?php foreach($banner_options as $key=>$banner_option){ ?>
                      <option value="<?php echo $key; ?>"><?php echo $banner_option; ?></option>
                  <?php } ?>
                  </select>
                 <?php } ?>
                 <div style="padding-top:10px;">
                  <a href="javascript:;" class="delete_feature_content"><i class="fa fa-trash"></i>&nbsp;Delete</a>     
                 </div>    
                 </div>
                 </div>
               </div>   
             <?php } ?>   
             </div>
             <div class="form-wrapper">
             	<button type="submit" name="">Submit</button>
             </div>
          </div>
        </form>
      </div>
      <div style="display:none;" id="membercloud_widget" class="container">
        <form action="admin/sesatoz/manage/landing-page-settings/param/membercloud" method="post">
          <h3><?php echo "Manage Member Cloud Section"; ?></h3>
          <p><?php echo "In this section, you can manage the member cloud settings - choose height, width, caption, description, etc to be shown in this block."; ?> </p>
          <br />
          <div class="settings">
            <div class="form-wrapper">
              <div class="form-label"><label>Caption</label></div>
              <div class="form-element">
                <p><?php echo "Enter the caption to be shown on the member cloud block."; ?> </p>
              	<input type="text" name="sesatoz_memeber_heading" value="<?php echo $settings->getSetting('sesatoz.memeber.heading', ''); ?>">
              </div>  
            </div>
            <div class="form-wrapper">
            	<div class="form-label">
              	<label>Description</label>
              </div>
              <div class="form-element">
                <p><?php echo "Enter the description to be shown on the member cloud block."; ?> </p>
              	<input type="text" name="sesatoz_memeber_caption" value="<?php echo $settings->getSetting('sesatoz.memeber.caption', ''); ?>">
              </div>  
            </div>
            <div class="form-wrapper">
            	<div class="form-label">
              	<label>Member Photo Height</label>
              </div>
              <div class="form-element">
                <p><?php echo "Enter the height of the member profile photos."; ?> </p>
              	<input type="text" name="sesatoz_memeber_height" value="<?php echo $settings->getSetting('sesatoz.memeber.height', ''); ?>">
              </div>  
            </div>
            <div class="form-wrapper">
            	<div class="form-label">
              	<label>Member Photo Height</label>
              </div>
              <div class="form-element">
                <p><?php echo "Enter the width of the member profile photos."; ?> </p>
              	<input type="text" name="sesatoz_memeber_width" value="<?php echo $settings->getSetting('sesatoz.memeber.width', ''); ?>">
                </div>
            </div>
            <div class="form-wrapper">
            	<div class="form-label">
              	<label>Enable Links to Profile</label>
              </div>
              <div class="form-element">
              	<p class="description">Do you want to enable the links on member profile, so that when users click on member photos, they redirect to their profiles?</p>  
              	<select name="sesatoz_member_link">
                  <?php 
                  $designs = array('1'=>'Yes','2'=>'No');
                  foreach($designs as $key=>$link){ ?>
                    <option value="<?php echo $key; ?>" <?php if($settings->getSetting('sesatoz.member.link', '') == $key){ echo "selected"; } ?>><?php echo $link; ?></option>
                  <?php } ?>
                </select>
              </div>  
            </div>
            <div class="form-wrapper">
            	<div class="form-label">
              	<label>Show Info Tooltip</label>
              </div>
              <div class="form-element">
              	<p class="description">Do you want to show the Info tooltip when users mouse over on Member Profile pictures?</p>  
              	<select name="sesatoz_member_infotooltip">
                  <?php 
                  $designs = array('1'=>'Yes','2'=>'No');
                  foreach($designs as $key=>$link){ ?>
                    <option value="<?php echo $key; ?>" <?php if($settings->getSetting('sesatoz.member.infotooltip', 1) == $key){ echo "selected"; } ?>><?php echo $link; ?></option>
                  <?php } ?>
                </select>
              </div>  
            </div>
            <div class="form-wrapper">
            <button type="submit" name="">Submit</button>
            </div>
          </div>
        </form>
      </div>
    </div>
    
  </div>
</div>

<script type="application/javascript">

  var landingpageparam = '<?php echo $this->param; ?>';
  if(landingpageparam == 'banner') {
    document.getElementById('banner_widget').style.display = 'block';
    document.getElementById('featured_widget').style.display = 'none';
    document.getElementById('membercloud_widget').style.display = 'none';
  
  } else if(landingpageparam == 'featuredwidget') {
    document.getElementById('banner_widget').style.display = 'none';
    document.getElementById('featured_widget').style.display = 'block';
    document.getElementById('membercloud_widget').style.display = 'none';
  } else if(landingpageparam == 'membercloud') {
    document.getElementById('banner_widget').style.display = 'none';
    document.getElementById('featured_widget').style.display = 'none';
    document.getElementById('membercloud_widget').style.display = 'block';
  }

  var elementCounter = <?php echo $featureKey; ?>;
  AttachEventListerSE('click','.delete_feature_content',function(){
   scriptJquery(this).parent().parent().parent().parent().remove();
   elementCounter--;
    if(elementCounter < 6){
      if(document.getElementById('add_feature_content'))
        document.getElementById('add_feature_content').style.display = 'block';
    }
  });
  
  var childElement = scriptJquery("#menu_list_feature > div > div > div > div").children().length;

  scriptJquery('.add_feature_content').click(function(){

    var html = '<div style="cursor:move;" class="item_label_feature"><div class="form-wrapper"><div class="form-label"><label>Title</label></div><div class="form-element"><input type="text" name="sesatoz_feature_content['+elementCounter+'][caption]" value=""></div></div><div class="form-wrapper"><div class="form-label"><label>Description</label></div><div class="form-element"><input type="text" name="sesatoz_feature_content['+elementCounter+'][description]" value=""></div></div><div class="form-wrapper"><div class="form-label"><label>URL</label></div><div class="form-element"><input type="text" name="sesatoz_feature_content['+elementCounter+'][url]" value=""></div></div><div class="form-wrapper"><div class="form-label"><label>Icon Image</label></div><div class="form-element"><p class="description">Choose from below the logo image for your website. [Note: You can add a new photo from the "File & Media Manager" section from here: <a href="<?php echo $fileLink ?>" target="_blank">File & Media Manager</a>. Leave the field blank if you do not want to show logo.]</p><?php if(engine_count($banner_options)){ ?><select name="sesatoz_feature_content['+elementCounter+'][iconimage]"><?php foreach($banner_options as $key=>$banner_option){ ?><option value="<?php echo $key; ?>"><?php echo $banner_option; ?></option><?php } ?></select><?php } ?><div style="padding-top:10px;"><a href="javascript:;" class="delete_feature_content"><i class="fa fa-trash"></i>&nbsp;Delete</a></div></div></div></div>';
    elementCounter++;
    scriptJquery('.sesatoz_feature_content_container').append(html);
    SortablesInstance = new SortablesSes('menu_list_feature', {
      clone: true,
      constrain: false,
      handle: '.item_label_feature',
    });
    if(elementCounter == 6){
      if(document.getElementById('add_feature_content'))
        document.getElementById('add_feature_content').style.display = 'none';
    }
  });
 
  scriptJquery('.add_banner_widget').click(function(){
    var html = '<div style="cursor:move" class="item_label"><input type="text" name="sesatoz_banner_content[]">&nbsp;<span><a href="javascript:;" class="delete_input_field_banner_txt fa fa-trash"></a></span></div>';
    scriptJquery('.input_field_banner_txt').append(html);
//     SortablesInstance = new SortablesSes('menu_list', {
//       clone: true,
//       constrain: false,
//       handle: '.item_label',
//       onComplete: function(e) {
//       }
//     });
  });
  AttachEventListerSE('click','.delete_input_field_banner_txt',function(){
    scriptJquery(this).parent().parent().remove();
  });  
  AttachEventListerSE('click','ul.nav_cnt li a',function(){
    scriptJquery('ul.nav_cnt').find('li').removeClass('active');
    scriptJquery(this).parent().addClass('active');
    scriptJquery('.landing_page_widget_container').find('div.container').hide();
    scriptJquery('.landing_page_widget_container').children().eq(scriptJquery(this).parent().index()).show();
  });
</script>
<script type="text/javascript"> 
  en4.core.runonce.add(function() {
    var elementCounter = <?php echo $featureKey; ?>;
    if(elementCounter == 6){
      if(document.getElementById('add_feature_content'))
        document.getElementById('add_feature_content').style.display = 'none';
    }
    
    scriptJquery('#menu_list_feature').addClass('sortable');
    var SortablesInstance = scriptJquery('#menu_list_feature').sortable({
      stop: function( event, ui ) {
        var ids = [];
        scriptJquery('#menu_list_feature > div').each(function(e) {
          var el = scriptJquery(this);
          //ids.push(el.attr('id'));
        });
      }
    });
  });
</script>
