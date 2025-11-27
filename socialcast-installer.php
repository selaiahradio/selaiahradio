<?php
/**
 * ============================================================
 * SOCIALCAST MODULE + THEME INSTALLER FOR SOCIALENGINE 5.6+
 * ============================================================
 * Version: 1.0.0
 * 
 * INSTRUCCIONES:
 * 1. Sube este archivo a la RAIZ de tu SocialEngine
 * 2. Ejecuta: http://tusitio.com/socialcast-installer.php
 * 3. Elimina este archivo despues de la instalacion
 * ============================================================
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);
set_time_limit(300);

// Verificar que estamos en la raiz de SocialEngine
if (!file_exists('application/modules/Core/Bootstrap.php')) {
    die('<h1 style="color:red;">ERROR: Este archivo debe estar en la raiz de SocialEngine</h1>');
}

$basePath = dirname(__FILE__);
$moduleVersion = '1.0.0';
$now = date('Y-m-d H:i:s');

// ============================================================
// FUNCIONES HELPER
// ============================================================

function createDir($path) {
    if (!is_dir($path)) {
        return mkdir($path, 0755, true);
    }
    return true;
}

function writeFile($path, $content) {
    $dir = dirname($path);
    createDir($dir);
    return file_put_contents($path, $content) !== false;
}

// ============================================================
// ARCHIVOS DEL MODULO
// ============================================================

$moduleFiles = array();

// ========== PACKAGE.JSON ==========
$moduleFiles['application/modules/Socialcast/package.json'] = json_encode(array(
    'type' => 'module',
    'name' => 'socialcast',
    'version' => $moduleVersion,
    'path' => 'application/modules/Socialcast',
    'title' => 'SocialCast - Radio & DJ Virtual IA',
    'description' => 'Sistema completo de Radio Streaming con DJ Virtual IA, Biblia y Chat Inteligente',
    'author' => 'Selaiah Radio',
    'actions' => array('install', 'upgrade', 'refresh', 'enable', 'disable'),
    'callback' => array(
        'path' => 'application/modules/Socialcast/settings/install.php',
        'class' => 'Socialcast_Installer'
    ),
    'dependencies' => array(
        array('type' => 'module', 'name' => 'core', 'minVersion' => '5.0.0')
    )
), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);

// ========== MANIFEST.PHP ==========
$moduleFiles['application/modules/Socialcast/settings/manifest.php'] = '<?php
return array(
  "package" => array(
    "type" => "module",
    "name" => "socialcast",
    "version" => "' . $moduleVersion . '",
    "path" => "application/modules/Socialcast",
    "title" => "SocialCast - Radio & DJ Virtual IA",
    "description" => "Sistema completo de Radio Streaming con DJ Virtual IA",
    "author" => "Selaiah Radio",
    "actions" => array("install", "upgrade", "refresh", "enable", "disable"),
    "callback" => array(
      "path" => "application/modules/Socialcast/settings/install.php",
      "class" => "Socialcast_Installer",
    ),
    "directories" => array(
      "application/modules/Socialcast",
    ),
  ),
  
  // ============================================
  // WIDGETS - Para el Layout Editor
  // ============================================
  "items" => array(
    "socialcast_radio_player",
    "socialcast_now_playing",
    "socialcast_dj_schedule",
    "socialcast_bible_verse",
    "socialcast_chat",
  ),
  
  // ============================================
  // MENUS
  // ============================================
  "menus" => array(
    "socialcast_admin_main" => array(
      "name" => "socialcast_admin_main",
      "type" => "standard",
      "title" => "SocialCast Admin",
    ),
    "socialcast_main" => array(
      "name" => "socialcast_main",
      "type" => "standard", 
      "title" => "SocialCast Menu",
    ),
  ),
  
  // ============================================
  // ITEMS DEL MENU DE ADMIN
  // ============================================
  "menuitems" => array(
    // Menu principal en Plugins
    "core_admin_main_plugins_socialcast" => array(
      "name" => "core_admin_main_plugins_socialcast",
      "menu" => "core_admin_main_plugins",
      "label" => "SocialCast Radio",
      "route" => "admin_default",
      "module" => "socialcast",
      "controller" => "admin-settings",
      "action" => "index",
      "icon" => "fa fa-music",
      "order" => 999,
    ),
    // Submenus de admin
    "socialcast_admin_main_settings" => array(
      "name" => "socialcast_admin_main_settings",
      "menu" => "socialcast_admin_main",
      "label" => "Configuracion General",
      "route" => "admin_default",
      "module" => "socialcast",
      "controller" => "admin-settings",
      "action" => "index",
      "order" => 1,
    ),
    "socialcast_admin_main_radio" => array(
      "name" => "socialcast_admin_main_radio",
      "menu" => "socialcast_admin_main",
      "label" => "Radio Streaming",
      "route" => "admin_default",
      "module" => "socialcast",
      "controller" => "admin-radio",
      "action" => "index",
      "order" => 2,
    ),
    "socialcast_admin_main_dj" => array(
      "name" => "socialcast_admin_main_dj",
      "menu" => "socialcast_admin_main",
      "label" => "DJ Virtual IA",
      "route" => "admin_default",
      "module" => "socialcast",
      "controller" => "admin-dj",
      "action" => "index",
      "order" => 3,
    ),
    "socialcast_admin_main_bible" => array(
      "name" => "socialcast_admin_main_bible",
      "menu" => "socialcast_admin_main",
      "label" => "Biblia",
      "route" => "admin_default",
      "module" => "socialcast",
      "controller" => "admin-bible",
      "action" => "index",
      "order" => 4,
    ),
    "socialcast_admin_main_chat" => array(
      "name" => "socialcast_admin_main_chat",
      "menu" => "socialcast_admin_main",
      "label" => "Chat IA",
      "route" => "admin_default",
      "module" => "socialcast",
      "controller" => "admin-chat",
      "action" => "index",
      "order" => 5,
    ),
    "socialcast_admin_main_widgets" => array(
      "name" => "socialcast_admin_main_widgets",
      "menu" => "socialcast_admin_main",
      "label" => "Widgets",
      "route" => "admin_default",
      "module" => "socialcast",
      "controller" => "admin-widgets",
      "action" => "index",
      "order" => 6,
    ),
  ),
  
  // ============================================
  // RUTAS PUBLICAS
  // ============================================
  "routes" => array(
    "socialcast_general" => array(
      "route" => "socialcast/:action/*",
      "defaults" => array(
        "module" => "socialcast",
        "controller" => "index",
        "action" => "index",
      ),
      "reqs" => array(
        "action" => "\w+",
      ),
    ),
    "socialcast_radio" => array(
      "route" => "radio/*",
      "defaults" => array(
        "module" => "socialcast",
        "controller" => "radio",
        "action" => "index",
      ),
    ),
    "socialcast_bible" => array(
      "route" => "biblia/*",
      "defaults" => array(
        "module" => "socialcast",
        "controller" => "bible",
        "action" => "index",
      ),
    ),
    "socialcast_chat" => array(
      "route" => "chat-ia/*",
      "defaults" => array(
        "module" => "socialcast",
        "controller" => "chat",
        "action" => "index",
      ),
    ),
  ),
);';

// ========== INSTALL.PHP ==========
$moduleFiles['application/modules/Socialcast/settings/install.php'] = '<?php
class Socialcast_Installer extends Engine_Package_Installer_Module
{
  public function onInstall()
  {
    $db = $this->getDb();
    
    // ========================================
    // CREAR TABLAS
    // ========================================
    
    $db->query("
      CREATE TABLE IF NOT EXISTS engine4_socialcast_settings (
        setting_id INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
        setting_key VARCHAR(128) NOT NULL,
        setting_value TEXT,
        setting_type VARCHAR(32) DEFAULT \'string\',
        category VARCHAR(64) DEFAULT \'general\',
        label VARCHAR(255) DEFAULT NULL,
        description TEXT,
        sort_order INT(5) DEFAULT 0,
        created_date DATETIME NOT NULL,
        modified_date DATETIME NOT NULL,
        PRIMARY KEY (setting_id),
        UNIQUE KEY (setting_key)
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");
    
    $db->query("
      CREATE TABLE IF NOT EXISTS engine4_socialcast_streams (
        stream_id INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
        name VARCHAR(255) NOT NULL,
        stream_url VARCHAR(500) NOT NULL,
        fallback_url VARCHAR(500) DEFAULT NULL,
        format VARCHAR(32) DEFAULT \'mp3\',
        bitrate VARCHAR(32) DEFAULT \'128kbps\',
        is_active TINYINT(1) DEFAULT 1,
        is_primary TINYINT(1) DEFAULT 0,
        azuracast_api_url VARCHAR(500) DEFAULT NULL,
        created_date DATETIME NOT NULL,
        modified_date DATETIME NOT NULL,
        PRIMARY KEY (stream_id)
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");
    
    $db->query("
      CREATE TABLE IF NOT EXISTS engine4_socialcast_dj_interventions (
        intervention_id INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
        intervention_type VARCHAR(64) NOT NULL,
        script TEXT,
        audio_url VARCHAR(500) DEFAULT NULL,
        status VARCHAR(32) DEFAULT \'pending\',
        scheduled_time DATETIME DEFAULT NULL,
        played_at DATETIME DEFAULT NULL,
        created_date DATETIME NOT NULL,
        PRIMARY KEY (intervention_id)
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");
    
    $db->query("
      CREATE TABLE IF NOT EXISTS engine4_socialcast_bible_verses (
        verse_id INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
        book VARCHAR(64) NOT NULL,
        chapter INT(5) NOT NULL,
        verse_num INT(5) NOT NULL,
        verse_text TEXT NOT NULL,
        version VARCHAR(32) DEFAULT \'RVR1960\',
        is_daily TINYINT(1) DEFAULT 0,
        scheduled_date DATE DEFAULT NULL,
        created_date DATETIME NOT NULL,
        PRIMARY KEY (verse_id),
        KEY (book, chapter, verse_num)
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");
    
    // ========================================
    // INSERTAR CONFIGURACIONES POR DEFECTO
    // ========================================
    
    $settings = array(
      array(\'stream_url\', \'\', \'string\', \'radio\', \'URL del Stream\', \'URL principal del stream de audio\', 10),
      array(\'stream_format\', \'mp3\', \'string\', \'radio\', \'Formato\', \'Formato del stream (mp3, aac, ogg)\', 20),
      array(\'openai_api_key\', \'\', \'password\', \'api\', \'OpenAI API Key\', \'Clave para Chat IA y DJ Virtual\', 30),
      array(\'openai_model\', \'gpt-4o-mini\', \'string\', \'api\', \'Modelo OpenAI\', \'gpt-4o-mini, gpt-4o, gpt-3.5-turbo\', 35),
      array(\'elevenlabs_api_key\', \'\', \'password\', \'api\', \'ElevenLabs API Key\', \'Clave para sintesis de voz del DJ\', 40),
      array(\'elevenlabs_voice_id\', \'JBFqnCBsd6RMkjVDRZzb\', \'string\', \'api\', \'Voice ID\', \'ID de la voz de ElevenLabs\', 45),
      array(\'dj_name\', \'DJ SocialCast\', \'string\', \'dj\', \'Nombre del DJ\', \'Nombre del DJ Virtual\', 50),
      array(\'dj_personality\', \'amigable y entusiasta\', \'string\', \'dj\', \'Personalidad\', \'Personalidad del DJ\', 55),
      array(\'bible_default_version\', \'RVR1960\', \'string\', \'bible\', \'Version por Defecto\', \'RVR1960, NVI, TLA\', 60),
      array(\'chat_system_prompt\', \'Eres un asistente cristiano amable y servicial.\', \'text\', \'chat\', \'Prompt del Sistema\', \'Instrucciones para el chat IA\', 70),
    );
    
    foreach ($settings as $s) {
      $db->query("
        INSERT IGNORE INTO engine4_socialcast_settings 
        (setting_key, setting_value, setting_type, category, label, description, sort_order, created_date, modified_date) 
        VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), NOW())
      ", array($s[0], $s[1], $s[2], $s[3], $s[4], $s[5], $s[6]));
    }
    
    // ========================================
    // REGISTRAR MENUS EN LA BASE DE DATOS
    // ========================================
    
    // Menu principal del modulo
    \$db->query("
      INSERT IGNORE INTO engine4_core_menus (name, type, title) 
      VALUES (\'socialcast_admin_main\', \'standard\', \'SocialCast Admin\')
    ");
    
    // Item en el menu de Plugins del Admin
    \$db->query("
      INSERT IGNORE INTO engine4_core_menuitems 
      (name, menu, label, plugin, params, custom, sort_order, enabled) 
      VALUES (
        \'core_admin_main_plugins_socialcast\',
        \'core_admin_main_plugins\',
        \'SocialCast Radio\',
        \'\',
        \'{"route":"admin_default","module":"socialcast","controller":"admin-settings","action":"index"}\',
        0,
        999,
        1
      )
    ");
    
    // Subitems del menu de navegacion interna
    \$db->query("INSERT IGNORE INTO engine4_core_menuitems (name, menu, label, plugin, params, custom, sort_order, enabled) VALUES (\'socialcast_admin_main_settings\', \'socialcast_admin_main\', \'Configuracion General\', \'\', \'{"route":"admin_default","module":"socialcast","controller":"admin-settings","action":"index"}\', 0, 1, 1)");
    \$db->query("INSERT IGNORE INTO engine4_core_menuitems (name, menu, label, plugin, params, custom, sort_order, enabled) VALUES (\'socialcast_admin_main_radio\', \'socialcast_admin_main\', \'Radio Streaming\', \'\', \'{"route":"admin_default","module":"socialcast","controller":"admin-radio","action":"index"}\', 0, 2, 1)");
    \$db->query("INSERT IGNORE INTO engine4_core_menuitems (name, menu, label, plugin, params, custom, sort_order, enabled) VALUES (\'socialcast_admin_main_dj\', \'socialcast_admin_main\', \'DJ Virtual IA\', \'\', \'{"route":"admin_default","module":"socialcast","controller":"admin-dj","action":"index"}\', 0, 3, 1)");
    \$db->query("INSERT IGNORE INTO engine4_core_menuitems (name, menu, label, plugin, params, custom, sort_order, enabled) VALUES (\'socialcast_admin_main_bible\', \'socialcast_admin_main\', \'Biblia\', \'\', \'{"route":"admin_default","module":"socialcast","controller":"admin-bible","action":"index"}\', 0, 4, 1)");
    \$db->query("INSERT IGNORE INTO engine4_core_menuitems (name, menu, label, plugin, params, custom, sort_order, enabled) VALUES (\'socialcast_admin_main_chat\', \'socialcast_admin_main\', \'Chat IA\', \'\', \'{"route":"admin_default","module":"socialcast","controller":"admin-chat","action":"index"}\', 0, 5, 1)");
    \$db->query("INSERT IGNORE INTO engine4_core_menuitems (name, menu, label, plugin, params, custom, sort_order, enabled) VALUES (\'socialcast_admin_main_widgets\', \'socialcast_admin_main\', \'Widgets\', \'\', \'{"route":"admin_default","module":"socialcast","controller":"admin-widgets","action":"index"}\', 0, 6, 1)")
    
    // ========================================
    // REGISTRAR WIDGETS/CONTENT ITEMS
    // ========================================
    
    $widgets = array(
      array(\'socialcast.radio-player\', \'SocialCast Radio Player\', \'Widget del reproductor de radio\'),
      array(\'socialcast.now-playing\', \'Now Playing\', \'Muestra la cancion actual\'),
      array(\'socialcast.dj-schedule\', \'DJ Schedule\', \'Horario de programas\'),
      array(\'socialcast.bible-verse\', \'Bible Verse\', \'Versiculo del dia\'),
      array(\'socialcast.chat-widget\', \'Chat IA Widget\', \'Widget de chat con IA\'),
    );
    
    foreach ($widgets as $w) {
      $db->query("
        INSERT IGNORE INTO engine4_core_content 
        (type, name, page_id, parent_content_id, order, params, attribs) 
        VALUES (\'widget\', ?, 0, 0, 1, \'{}\', \'{}\')
      ", array($w[0]));
    }
    
    parent::onInstall();
  }
  
  public function onEnable()
  {
    $db = $this->getDb();
    $db->query("UPDATE engine4_core_menuitems SET enabled = 1 WHERE name LIKE \'%socialcast%\'");
    parent::onEnable();
  }
  
  public function onDisable()
  {
    $db = $this->getDb();
    $db->query("UPDATE engine4_core_menuitems SET enabled = 0 WHERE name LIKE \'%socialcast%\'");
    parent::onDisable();
  }
}';

// ========== CONTENT MANIFEST (Para widgets en Layout Editor) ==========
$moduleFiles['application/modules/Socialcast/settings/content.php'] = '<?php
return array(
  array(
    "title" => "SocialCast Radio Player",
    "description" => "Reproductor de radio en vivo",
    "category" => "SocialCast",
    "type" => "widget",
    "name" => "socialcast.radio-player",
    "defaultParams" => array(
      "title" => "Radio en Vivo",
      "showTitle" => true,
      "autoplay" => false,
    ),
    "adminForm" => array(
      "elements" => array(
        array(
          "Text",
          "title",
          array(
            "label" => "Titulo",
            "value" => "Radio en Vivo",
          ),
        ),
        array(
          "Checkbox",
          "autoplay",
          array(
            "label" => "Autoplay",
            "value" => false,
          ),
        ),
      ),
    ),
  ),
  array(
    "title" => "Now Playing",
    "description" => "Muestra la cancion que esta sonando",
    "category" => "SocialCast",
    "type" => "widget",
    "name" => "socialcast.now-playing",
    "defaultParams" => array(
      "title" => "Sonando Ahora",
    ),
  ),
  array(
    "title" => "DJ Schedule",
    "description" => "Horario de programas de radio",
    "category" => "SocialCast",
    "type" => "widget",
    "name" => "socialcast.dj-schedule",
    "defaultParams" => array(
      "title" => "Programacion",
      "limit" => 5,
    ),
  ),
  array(
    "title" => "Bible Verse",
    "description" => "Versiculo biblico del dia",
    "category" => "SocialCast",
    "type" => "widget",
    "name" => "socialcast.bible-verse",
    "defaultParams" => array(
      "title" => "Versiculo del Dia",
      "version" => "RVR1960",
    ),
  ),
  array(
    "title" => "Chat IA Widget",
    "description" => "Asistente de chat con inteligencia artificial",
    "category" => "SocialCast",
    "type" => "widget",
    "name" => "socialcast.chat-widget",
    "defaultParams" => array(
      "title" => "Asistente IA",
    ),
  ),
);';

// ========== MY.SQL (Para instalacion manual) ==========
$moduleFiles['application/modules/Socialcast/settings/my.sql'] = '
-- SocialCast Tables for SocialEngine

CREATE TABLE IF NOT EXISTS engine4_socialcast_settings (
  setting_id INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  setting_key VARCHAR(128) NOT NULL,
  setting_value TEXT,
  setting_type VARCHAR(32) DEFAULT \'string\',
  category VARCHAR(64) DEFAULT \'general\',
  label VARCHAR(255) DEFAULT NULL,
  description TEXT,
  sort_order INT(5) DEFAULT 0,
  created_date DATETIME NOT NULL,
  modified_date DATETIME NOT NULL,
  PRIMARY KEY (setting_id),
  UNIQUE KEY (setting_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS engine4_socialcast_streams (
  stream_id INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  stream_url VARCHAR(500) NOT NULL,
  fallback_url VARCHAR(500) DEFAULT NULL,
  format VARCHAR(32) DEFAULT \'mp3\',
  bitrate VARCHAR(32) DEFAULT \'128kbps\',
  is_active TINYINT(1) DEFAULT 1,
  is_primary TINYINT(1) DEFAULT 0,
  azuracast_api_url VARCHAR(500) DEFAULT NULL,
  created_date DATETIME NOT NULL,
  modified_date DATETIME NOT NULL,
  PRIMARY KEY (stream_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS engine4_socialcast_dj_interventions (
  intervention_id INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  intervention_type VARCHAR(64) NOT NULL,
  script TEXT,
  audio_url VARCHAR(500) DEFAULT NULL,
  status VARCHAR(32) DEFAULT \'pending\',
  scheduled_time DATETIME DEFAULT NULL,
  played_at DATETIME DEFAULT NULL,
  created_date DATETIME NOT NULL,
  PRIMARY KEY (intervention_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS engine4_socialcast_bible_verses (
  verse_id INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  book VARCHAR(64) NOT NULL,
  chapter INT(5) NOT NULL,
  verse_num INT(5) NOT NULL,
  verse_text TEXT NOT NULL,
  version VARCHAR(32) DEFAULT \'RVR1960\',
  is_daily TINYINT(1) DEFAULT 0,
  scheduled_date DATE DEFAULT NULL,
  created_date DATETIME NOT NULL,
  PRIMARY KEY (verse_id),
  KEY (book, chapter, verse_num)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
';

// ========== BOOTSTRAP.PHP ==========
$moduleFiles['application/modules/Socialcast/Bootstrap.php'] = '<?php
class Socialcast_Bootstrap extends Engine_Application_Bootstrap_Abstract
{
  public function __construct($application)
  {
    parent::__construct($application);
  }
  
  protected function _initModule()
  {
    $this->initViewHelpers();
  }
  
  public function initViewHelpers()
  {
    $view = Zend_Registry::get(\'Zend_View\');
    $view->addHelperPath(
      APPLICATION_PATH . \'/modules/Socialcast/View/Helper/\',
      \'Socialcast_View_Helper_\'
    );
  }
}';

// ========== API/CORE.PHP ==========
$moduleFiles['application/modules/Socialcast/Api/Core.php'] = '<?php
class Socialcast_Api_Core extends Core_Api_Abstract
{
  protected $_settingsCache = null;
  
  public function getSetting($key, $default = null)
  {
    if ($this->_settingsCache === null) {
      $this->_loadSettings();
    }
    return isset($this->_settingsCache[$key]) ? $this->_settingsCache[$key] : $default;
  }
  
  public function setSetting($key, $value)
  {
    $table = Engine_Api::_()->getDbtable(\'settings\', \'socialcast\');
    $select = $table->select()->where(\'setting_key = ?\', $key);
    $row = $table->fetchRow($select);
    
    if ($row) {
      $row->setting_value = $value;
      $row->modified_date = date(\'Y-m-d H:i:s\');
      $row->save();
    } else {
      $table->insert(array(
        \'setting_key\' => $key,
        \'setting_value\' => $value,
        \'created_date\' => date(\'Y-m-d H:i:s\'),
        \'modified_date\' => date(\'Y-m-d H:i:s\'),
      ));
    }
    
    $this->_settingsCache[$key] = $value;
    return $this;
  }
  
  public function getAllSettings($category = null)
  {
    $table = Engine_Api::_()->getDbtable(\'settings\', \'socialcast\');
    $select = $table->select()->order(\'sort_order ASC\');
    
    if ($category) {
      $select->where(\'category = ?\', $category);
    }
    
    return $table->fetchAll($select);
  }
  
  protected function _loadSettings()
  {
    $this->_settingsCache = array();
    $settings = $this->getAllSettings();
    
    foreach ($settings as $setting) {
      $this->_settingsCache[$setting->setting_key] = $setting->setting_value;
    }
  }
  
  public function getActiveStream()
  {
    $table = Engine_Api::_()->getDbtable(\'streams\', \'socialcast\');
    $select = $table->select()
      ->where(\'is_active = ?\', 1)
      ->where(\'is_primary = ?\', 1)
      ->limit(1);
    
    $stream = $table->fetchRow($select);
    
    if (!$stream) {
      $select = $table->select()->where(\'is_active = ?\', 1)->limit(1);
      $stream = $table->fetchRow($select);
    }
    
    return $stream;
  }
}';

// ========== PLUGIN/MENUS.PHP ==========
$moduleFiles['application/modules/Socialcast/Plugin/Menus.php'] = '<?php
class Socialcast_Plugin_Menus
{
  public static function canView()
  {
    return true;
  }
  
  public static function onMenuInitialize_CoreAdminMainPluginsSocialcast()
  {
    return true;
  }
}';

// ========== PLUGIN/CORE.PHP ==========
$moduleFiles['application/modules/Socialcast/Plugin/Core.php'] = '<?php
class Socialcast_Plugin_Core extends Zend_Controller_Plugin_Abstract
{
  public function onRenderLayoutDefault($event)
  {
    return;
  }
}';

// ========== MODEL DBTABLES ==========
$moduleFiles['application/modules/Socialcast/Model/DbTable/Settings.php'] = '<?php
class Socialcast_Model_DbTable_Settings extends Engine_Db_Table
{
  protected $_rowClass = \'Socialcast_Model_Setting\';
  protected $_name = \'socialcast_settings\';
}';

$moduleFiles['application/modules/Socialcast/Model/Setting.php'] = '<?php
class Socialcast_Model_Setting extends Core_Model_Item_Abstract
{
  protected $_searchTriggers = false;
}';

$moduleFiles['application/modules/Socialcast/Model/DbTable/Streams.php'] = '<?php
class Socialcast_Model_DbTable_Streams extends Engine_Db_Table
{
  protected $_rowClass = \'Socialcast_Model_Stream\';
  protected $_name = \'socialcast_streams\';
}';

$moduleFiles['application/modules/Socialcast/Model/Stream.php'] = '<?php
class Socialcast_Model_Stream extends Core_Model_Item_Abstract
{
  protected $_searchTriggers = false;
}';

// ========== ADMIN CONTROLLERS ==========
$moduleFiles['application/modules/Socialcast/controllers/AdminSettingsController.php'] = '<?php
class Socialcast_AdminSettingsController extends Core_Controller_Action_Admin
{
  public function indexAction()
  {
    $this->view->navigation = Engine_Api::_()->getApi(\'menus\', \'core\')
      ->getNavigation(\'socialcast_admin_main\', array(), \'socialcast_admin_main_settings\');
    
    $this->view->form = $form = new Socialcast_Form_Admin_Settings_General();
    
    // Cargar valores actuales
    $api = Engine_Api::_()->getApi(\'core\', \'socialcast\');
    $form->populate(array(
      \'stream_url\' => $api->getSetting(\'stream_url\'),
      \'openai_api_key\' => $api->getSetting(\'openai_api_key\'),
      \'elevenlabs_api_key\' => $api->getSetting(\'elevenlabs_api_key\'),
      \'dj_name\' => $api->getSetting(\'dj_name\', \'DJ SocialCast\'),
    ));
    
    if ($this->getRequest()->isPost() && $form->isValid($this->getRequest()->getPost())) {
      $values = $form->getValues();
      
      foreach ($values as $key => $value) {
        if ($key != \'submit\') {
          $api->setSetting($key, $value);
        }
      }
      
      $form->addNotice(\'Configuracion guardada correctamente\');
    }
  }
}';

$moduleFiles['application/modules/Socialcast/controllers/AdminRadioController.php'] = '<?php
class Socialcast_AdminRadioController extends Core_Controller_Action_Admin
{
  public function indexAction()
  {
    $this->view->navigation = Engine_Api::_()->getApi(\'menus\', \'core\')
      ->getNavigation(\'socialcast_admin_main\', array(), \'socialcast_admin_main_radio\');
    
    $this->view->form = $form = new Socialcast_Form_Admin_Radio_Stream();
    
    // Cargar streams existentes
    $streamsTable = Engine_Api::_()->getDbtable(\'streams\', \'socialcast\');
    $this->view->streams = $streamsTable->fetchAll($streamsTable->select()->order(\'is_primary DESC\'));
    
    if ($this->getRequest()->isPost() && $form->isValid($this->getRequest()->getPost())) {
      $values = $form->getValues();
      
      $streamsTable->insert(array(
        \'name\' => $values[\'name\'],
        \'stream_url\' => $values[\'stream_url\'],
        \'format\' => $values[\'format\'],
        \'is_active\' => 1,
        \'is_primary\' => $values[\'is_primary\'] ? 1 : 0,
        \'created_date\' => date(\'Y-m-d H:i:s\'),
        \'modified_date\' => date(\'Y-m-d H:i:s\'),
      ));
      
      $form->addNotice(\'Stream agregado correctamente\');
    }
  }
  
  public function deleteAction()
  {
    $id = $this->_getParam(\'id\');
    $streamsTable = Engine_Api::_()->getDbtable(\'streams\', \'socialcast\');
    $streamsTable->delete(array(\'stream_id = ?\' => $id));
    
    $this->_redirect(\'admin/socialcast/admin-radio\');
  }
}';

$moduleFiles['application/modules/Socialcast/controllers/AdminDjController.php'] = '<?php
class Socialcast_AdminDjController extends Core_Controller_Action_Admin
{
  public function indexAction()
  {
    $this->view->navigation = Engine_Api::_()->getApi(\'menus\', \'core\')
      ->getNavigation(\'socialcast_admin_main\', array(), \'socialcast_admin_main_dj\');
    
    $this->view->form = $form = new Socialcast_Form_Admin_Dj_Settings();
    
    $api = Engine_Api::_()->getApi(\'core\', \'socialcast\');
    $form->populate(array(
      \'dj_name\' => $api->getSetting(\'dj_name\', \'DJ SocialCast\'),
      \'dj_personality\' => $api->getSetting(\'dj_personality\'),
      \'elevenlabs_api_key\' => $api->getSetting(\'elevenlabs_api_key\'),
      \'elevenlabs_voice_id\' => $api->getSetting(\'elevenlabs_voice_id\'),
    ));
    
    if ($this->getRequest()->isPost() && $form->isValid($this->getRequest()->getPost())) {
      $values = $form->getValues();
      foreach ($values as $key => $value) {
        if ($key != \'submit\') {
          $api->setSetting($key, $value);
        }
      }
      $form->addNotice(\'Configuracion del DJ guardada\');
    }
  }
}';

$moduleFiles['application/modules/Socialcast/controllers/AdminBibleController.php'] = '<?php
class Socialcast_AdminBibleController extends Core_Controller_Action_Admin
{
  public function indexAction()
  {
    $this->view->navigation = Engine_Api::_()->getApi(\'menus\', \'core\')
      ->getNavigation(\'socialcast_admin_main\', array(), \'socialcast_admin_main_bible\');
    
    $this->view->form = $form = new Socialcast_Form_Admin_Bible_Settings();
    
    $api = Engine_Api::_()->getApi(\'core\', \'socialcast\');
    $form->populate(array(
      \'bible_default_version\' => $api->getSetting(\'bible_default_version\', \'RVR1960\'),
    ));
    
    if ($this->getRequest()->isPost() && $form->isValid($this->getRequest()->getPost())) {
      $values = $form->getValues();
      foreach ($values as $key => $value) {
        if ($key != \'submit\') {
          $api->setSetting($key, $value);
        }
      }
      $form->addNotice(\'Configuracion de Biblia guardada\');
    }
  }
}';

$moduleFiles['application/modules/Socialcast/controllers/AdminChatController.php'] = '<?php
class Socialcast_AdminChatController extends Core_Controller_Action_Admin
{
  public function indexAction()
  {
    $this->view->navigation = Engine_Api::_()->getApi(\'menus\', \'core\')
      ->getNavigation(\'socialcast_admin_main\', array(), \'socialcast_admin_main_chat\');
    
    $this->view->form = $form = new Socialcast_Form_Admin_Chat_Settings();
    
    $api = Engine_Api::_()->getApi(\'core\', \'socialcast\');
    $form->populate(array(
      \'openai_api_key\' => $api->getSetting(\'openai_api_key\'),
      \'openai_model\' => $api->getSetting(\'openai_model\', \'gpt-4o-mini\'),
      \'chat_system_prompt\' => $api->getSetting(\'chat_system_prompt\'),
    ));
    
    if ($this->getRequest()->isPost() && $form->isValid($this->getRequest()->getPost())) {
      $values = $form->getValues();
      foreach ($values as $key => $value) {
        if ($key != \'submit\') {
          $api->setSetting($key, $value);
        }
      }
      $form->addNotice(\'Configuracion del Chat IA guardada\');
    }
  }
}';

$moduleFiles['application/modules/Socialcast/controllers/AdminWidgetsController.php'] = '<?php
class Socialcast_AdminWidgetsController extends Core_Controller_Action_Admin
{
  public function indexAction()
  {
    $this->view->navigation = Engine_Api::_()->getApi(\'menus\', \'core\')
      ->getNavigation(\'socialcast_admin_main\', array(), \'socialcast_admin_main_widgets\');
    
    // Lista de widgets disponibles
    $this->view->widgets = array(
      array(\'name\' => \'socialcast.radio-player\', \'title\' => \'Radio Player\', \'description\' => \'Reproductor de radio en vivo\'),
      array(\'name\' => \'socialcast.now-playing\', \'title\' => \'Now Playing\', \'description\' => \'Cancion actual\'),
      array(\'name\' => \'socialcast.dj-schedule\', \'title\' => \'DJ Schedule\', \'description\' => \'Programacion\'),
      array(\'name\' => \'socialcast.bible-verse\', \'title\' => \'Bible Verse\', \'description\' => \'Versiculo del dia\'),
      array(\'name\' => \'socialcast.chat-widget\', \'title\' => \'Chat IA\', \'description\' => \'Asistente de chat\'),
    );
  }
}';

// ========== PUBLIC CONTROLLERS ==========
$moduleFiles['application/modules/Socialcast/controllers/IndexController.php'] = '<?php
class Socialcast_IndexController extends Core_Controller_Action_Standard
{
  public function indexAction()
  {
    $this->_helper->content->setEnabled();
  }
}';

$moduleFiles['application/modules/Socialcast/controllers/RadioController.php'] = '<?php
class Socialcast_RadioController extends Core_Controller_Action_Standard
{
  public function indexAction()
  {
    $this->_helper->content->setEnabled();
    
    $api = Engine_Api::_()->getApi(\'core\', \'socialcast\');
    $this->view->stream = $api->getActiveStream();
    $this->view->streamUrl = $this->view->stream ? $this->view->stream->stream_url : $api->getSetting(\'stream_url\');
  }
  
  public function nowPlayingAction()
  {
    $this->_helper->layout->disableLayout();
    $this->_helper->viewRenderer->setNoRender(true);
    
    $api = Engine_Api::_()->getApi(\'core\', \'socialcast\');
    $stream = $api->getActiveStream();
    $data = array(\'title\' => \'En Vivo\', \'artist\' => \'SocialCast Radio\', \'listeners\' => 0);
    
    // Intentar obtener datos de AzuraCast si hay URL configurada
    if ($stream && !empty($stream->azuracast_api_url)) {
      try {
        $json = @file_get_contents($stream->azuracast_api_url);
        if ($json) {
          $payload = @json_decode($json, true);
          if (is_array($payload)) {
            // Compatibilidad básica con /nowplaying
            if (isset($payload[\'now_playing\'][\'song\'])) {
              $song = $payload[\'now_playing\'][\'song\'];
              $data[\'title\'] = isset($song[\'title\']) ? $song[\'title\'] : $data[\'title\'];
              $data[\'artist\'] = isset($song[\'artist\']) ? $song[\'artist\'] : $data[\'artist\'];
            }
            if (isset($payload[\'listeners\'][\'total\'])) {
              $data[\'listeners\'] = (int)$payload[\'listeners\'][\'total\'];
            }
          }
        }
      } catch (Exception $e) { /* silencioso */ }
    }
    
    echo json_encode($data);
  }
}';

// ========== FORMS ==========
$moduleFiles['application/modules/Socialcast/Form/Admin/Settings/General.php'] = '<?php
class Socialcast_Form_Admin_Settings_General extends Engine_Form
{
  public function init()
  {
    $this->setTitle(\'Configuracion General de SocialCast\')
         ->setDescription(\'Configure los ajustes principales del modulo.\');
    
    $this->addElement(\'Text\', \'stream_url\', array(
      \'label\' => \'URL del Stream Principal\',
      \'description\' => \'URL completa del stream de audio (ej: https://servidor:8000/stream)\',
      \'filters\' => array(\'StringTrim\'),
    ));
    
    $this->addElement(\'Text\', \'openai_api_key\', array(
      \'label\' => \'OpenAI API Key\',
      \'description\' => \'Clave API para el Chat IA y DJ Virtual. Obtenla en platform.openai.com\',
      \'filters\' => array(\'StringTrim\'),
    ));
    
    $this->addElement(\'Text\', \'elevenlabs_api_key\', array(
      \'label\' => \'ElevenLabs API Key\',
      \'description\' => \'Clave API para sintesis de voz del DJ Virtual. Obtenla en elevenlabs.io\',
      \'filters\' => array(\'StringTrim\'),
    ));
    
    $this->addElement(\'Text\', \'dj_name\', array(
      \'label\' => \'Nombre del DJ Virtual\',
      \'description\' => \'Nombre que usara el DJ en sus intervenciones\',
      \'value\' => \'DJ SocialCast\',
    ));
    
    $this->addElement(\'Button\', \'submit\', array(
      \'label\' => \'Guardar Configuracion\',
      \'type\' => \'submit\',
      \'ignore\' => true,
      \'decorators\' => array(\'ViewHelper\'),
    ));
  }
}';

$moduleFiles['application/modules/Socialcast/Form/Admin/Radio/Stream.php'] = '<?php
class Socialcast_Form_Admin_Radio_Stream extends Engine_Form
{
  public function init()
  {
    $this->setTitle(\'Agregar Stream de Radio\');
    
    $this->addElement(\'Text\', \'name\', array(
      \'label\' => \'Nombre del Stream\',
      \'required\' => true,
    ));
    
    $this->addElement(\'Text\', \'stream_url\', array(
      \'label\' => \'URL del Stream\',
      \'required\' => true,
      \'description\' => \'URL completa incluyendo puerto y mount point\',
    ));
    
    $this->addElement(\'Select\', \'format\', array(
      \'label\' => \'Formato\',
      \'multiOptions\' => array(
        \'mp3\' => \'MP3\',
        \'aac\' => \'AAC\',
        \'ogg\' => \'OGG\',
      ),
    ));
    
    $this->addElement(\'Checkbox\', \'is_primary\', array(
      \'label\' => \'Stream Principal\',
      \'description\' => \'Marcar como stream principal\',
    ));
    
    $this->addElement(\'Button\', \'submit\', array(
      \'label\' => \'Agregar Stream\',
      \'type\' => \'submit\',
      \'ignore\' => true,
    ));
  }
}';

$moduleFiles['application/modules/Socialcast/Form/Admin/Dj/Settings.php'] = '<?php
class Socialcast_Form_Admin_Dj_Settings extends Engine_Form
{
  public function init()
  {
    $this->setTitle(\'Configuracion del DJ Virtual IA\')
         ->setDescription(\'Configura la personalidad y voz del DJ Virtual.\');
    
    $this->addElement(\'Text\', \'dj_name\', array(
      \'label\' => \'Nombre del DJ\',
      \'value\' => \'DJ SocialCast\',
    ));
    
    $this->addElement(\'Textarea\', \'dj_personality\', array(
      \'label\' => \'Personalidad del DJ\',
      \'description\' => \'Describe como debe comportarse el DJ (ej: amigable, entusiasta, espiritual)\',
      \'rows\' => 3,
    ));
    
    $this->addElement(\'Text\', \'elevenlabs_api_key\', array(
      \'label\' => \'ElevenLabs API Key\',
    ));
    
    $this->addElement(\'Text\', \'elevenlabs_voice_id\', array(
      \'label\' => \'Voice ID de ElevenLabs\',
      \'description\' => \'ID de la voz a usar. Puedes encontrarlo en tu cuenta de ElevenLabs.\',
    ));
    
    $this->addElement(\'Button\', \'submit\', array(
      \'label\' => \'Guardar\',
      \'type\' => \'submit\',
      \'ignore\' => true,
    ));
  }
}';

$moduleFiles['application/modules/Socialcast/Form/Admin/Bible/Settings.php'] = '<?php
class Socialcast_Form_Admin_Bible_Settings extends Engine_Form
{
  public function init()
  {
    $this->setTitle(\'Configuracion de Biblia\');
    
    $this->addElement(\'Select\', \'bible_default_version\', array(
      \'label\' => \'Version por Defecto\',
      \'multiOptions\' => array(
        \'RVR1960\' => \'Reina Valera 1960\',
        \'NVI\' => \'Nueva Version Internacional\',
        \'TLA\' => \'Traduccion en Lenguaje Actual\',
        \'DHH\' => \'Dios Habla Hoy\',
      ),
    ));
    
    $this->addElement(\'Button\', \'submit\', array(
      \'label\' => \'Guardar\',
      \'type\' => \'submit\',
      \'ignore\' => true,
    ));
  }
}';

$moduleFiles['application/modules/Socialcast/Form/Admin/Chat/Settings.php'] = '<?php
class Socialcast_Form_Admin_Chat_Settings extends Engine_Form
{
  public function init()
  {
    $this->setTitle(\'Configuracion del Chat IA\');
    
    $this->addElement(\'Text\', \'openai_api_key\', array(
      \'label\' => \'OpenAI API Key\',
    ));
    
    $this->addElement(\'Select\', \'openai_model\', array(
      \'label\' => \'Modelo de OpenAI\',
      \'multiOptions\' => array(
        \'gpt-4o-mini\' => \'GPT-4o Mini (Rapido y economico)\',
        \'gpt-4o\' => \'GPT-4o (Mas potente)\',
        \'gpt-3.5-turbo\' => \'GPT-3.5 Turbo (Legacy)\',
      ),
    ));
    
    $this->addElement(\'Textarea\', \'chat_system_prompt\', array(
      \'label\' => \'System Prompt\',
      \'description\' => \'Instrucciones para el comportamiento del chat IA\',
      \'rows\' => 5,
      \'value\' => \'Eres un asistente cristiano amable y servicial. Respondes preguntas sobre la Biblia y la fe con amor y sabiduria.\',
    ));
    
    $this->addElement(\'Button\', \'submit\', array(
      \'label\' => \'Guardar\',
      \'type\' => \'submit\',
      \'ignore\' => true,
    ));
  }
}';

// ========== ADMIN VIEWS ==========
$moduleFiles['application/modules/Socialcast/views/scripts/admin-settings/index.tpl'] = '<?php
echo $this->navigation->render();
?>
<div class="settings">
  <div class="admin_home_right">
    <div class="admin_search admin_home_section">
      <h3><i class="fa fa-cog"></i> Configuracion General de SocialCast</h3>
      <p class="description">Configura los ajustes principales del modulo SocialCast Radio.</p>
      
      <div style="background: #f8f9fa; border-radius: 8px; padding: 15px; margin-bottom: 20px; border-left: 4px solid #3b82f6;">
        <h4 style="margin: 0 0 10px 0; color: #1e40af;">📻 Caracteristicas Incluidas:</h4>
        <ul style="margin: 0; padding-left: 20px; color: #4b5563;">
          <li>Radio Streaming en vivo</li>
          <li>DJ Virtual con IA</li>
          <li>Biblia integrada</li>
          <li>Chat IA inteligente</li>
          <li>Widgets para Layout Editor</li>
        </ul>
      </div>
      
      <?php echo $this->form->render(); ?>
    </div>
  </div>
</div>';

$moduleFiles['application/modules/Socialcast/views/scripts/admin-radio/index.tpl'] = '<?php
echo $this->navigation->render();
?>
<div class="settings">
  <div class="admin_home_right">
    <div class="admin_search admin_home_section">
      <h3><i class="fa fa-music"></i> Radio Streaming</h3>
      <p class="description">Administra los streams de radio.</p>
      
      <?php if (count($this->streams) > 0): ?>
      <table class="admin_table" style="width: 100%; margin-bottom: 20px;">
        <thead>
          <tr>
            <th>Nombre</th>
            <th>URL</th>
            <th>Formato</th>
            <th>Principal</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($this->streams as $stream): ?>
          <tr>
            <td><?php echo $this->escape($stream->name); ?></td>
            <td><code><?php echo $this->escape($stream->stream_url); ?></code></td>
            <td><?php echo strtoupper($stream->format); ?></td>
            <td><?php echo $stream->is_primary ? \'<span style="color:green;">Si</span>\' : \'No\'; ?></td>
            <td>
              <a href="<?php echo $this->url(array(\'action\' => \'delete\', \'id\' => $stream->stream_id)); ?>" 
                 onclick="return confirm(\'Eliminar este stream?\');"
                 class="smoothbox">Eliminar</a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <?php else: ?>
      <p style="color: #6b7280; font-style: italic;">No hay streams configurados aun.</p>
      <?php endif; ?>
      
      <h4 style="margin-top: 30px;">Agregar Nuevo Stream</h4>
      <?php echo $this->form->render(); ?>
    </div>
  </div>
</div>';

$moduleFiles['application/modules/Socialcast/views/scripts/admin-dj/index.tpl'] = '<?php
echo $this->navigation->render();
?>
<div class="settings">
  <div class="admin_home_right">
    <div class="admin_search admin_home_section">
      <h3><i class="fa fa-microphone"></i> DJ Virtual IA</h3>
      <p class="description">Configura el DJ virtual con inteligencia artificial.</p>
      
      <div style="background: #fef3c7; border-radius: 8px; padding: 15px; margin-bottom: 20px; border-left: 4px solid #f59e0b;">
        <h4 style="margin: 0 0 10px 0; color: #92400e;">🎙️ Sobre el DJ Virtual</h4>
        <p style="margin: 0; color: #78350f;">
          El DJ Virtual usa IA para generar locuciones automaticas entre canciones. 
          Necesitas una cuenta de <a href="https://elevenlabs.io" target="_blank">ElevenLabs</a> para la sintesis de voz.
        </p>
      </div>
      
      <?php echo $this->form->render(); ?>
    </div>
  </div>
</div>';

$moduleFiles['application/modules/Socialcast/views/scripts/admin-bible/index.tpl'] = '<?php
echo $this->navigation->render();
?>
<div class="settings">
  <div class="admin_home_right">
    <div class="admin_search admin_home_section">
      <h3><i class="fa fa-book"></i> Configuracion de Biblia</h3>
      <p class="description">Configura las opciones de la Biblia integrada.</p>
      
      <?php echo $this->form->render(); ?>
    </div>
  </div>
</div>';

$moduleFiles['application/modules/Socialcast/views/scripts/admin-chat/index.tpl'] = '<?php
echo $this->navigation->render();
?>
<div class="settings">
  <div class="admin_home_right">
    <div class="admin_search admin_home_section">
      <h3><i class="fa fa-comments"></i> Chat IA</h3>
      <p class="description">Configura el asistente de chat con inteligencia artificial.</p>
      
      <div style="background: #ecfdf5; border-radius: 8px; padding: 15px; margin-bottom: 20px; border-left: 4px solid #10b981;">
        <h4 style="margin: 0 0 10px 0; color: #065f46;">🤖 Sobre el Chat IA</h4>
        <p style="margin: 0; color: #047857;">
          El Chat IA responde preguntas de los usuarios usando OpenAI. 
          Puedes personalizar su comportamiento con el System Prompt.
        </p>
      </div>
      
      <?php echo $this->form->render(); ?>
    </div>
  </div>
</div>';

$moduleFiles['application/modules/Socialcast/views/scripts/admin-widgets/index.tpl'] = '<?php
echo $this->navigation->render();
?>
<div class="settings">
  <div class="admin_home_right">
    <div class="admin_search admin_home_section">
      <h3><i class="fa fa-th-large"></i> Widgets de SocialCast</h3>
      <p class="description">Estos widgets estan disponibles en el Layout Editor.</p>
      
      <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 15px; margin-top: 20px;">
        <?php foreach ($this->widgets as $widget): ?>
        <div style="background: #fff; border: 1px solid #e5e7eb; border-radius: 8px; padding: 15px;">
          <h4 style="margin: 0 0 8px 0; color: #1f2937;"><?php echo $widget[\'title\']; ?></h4>
          <p style="margin: 0; color: #6b7280; font-size: 13px;"><?php echo $widget[\'description\']; ?></p>
          <code style="display: block; margin-top: 10px; font-size: 11px; color: #3b82f6;"><?php echo $widget[\'name\']; ?></code>
        </div>
        <?php endforeach; ?>
      </div>
      
      <div style="margin-top: 30px; padding: 15px; background: #eff6ff; border-radius: 8px;">
        <h4 style="margin: 0 0 10px 0;">📍 Como usar los widgets:</h4>
        <ol style="margin: 0; padding-left: 20px; color: #4b5563;">
          <li>Ve a <strong>Admin → Layout → Layout Editor</strong></li>
          <li>Selecciona la pagina donde quieres agregar el widget</li>
          <li>Busca los widgets de <strong>SocialCast</strong> en la lista</li>
          <li>Arrastra el widget a la posicion deseada</li>
          <li>Guarda los cambios</li>
        </ol>
      </div>
    </div>
  </div>
</div>';

// ========== PUBLIC VIEWS ==========
$moduleFiles['application/modules/Socialcast/views/scripts/index/index.tpl'] = '<div class="socialcast-home layout_middle">
  <h2>Bienvenido a SocialCast Radio</h2>
  <p>Sistema de radio streaming con DJ virtual e inteligencia artificial.</p>
</div>';

$moduleFiles['application/modules/Socialcast/views/scripts/radio/index.tpl'] = '<div class="socialcast-radio layout_middle">
  <h2>Radio en Vivo</h2>
  
  <?php if ($this->streamUrl): ?>
  <div class="socialcast-player" style="background: linear-gradient(135deg, #3b82f6, #8b5cf6); border-radius: 16px; padding: 30px; text-align: center; color: white; margin: 20px 0;">
    <div class="now-playing" id="now-playing" style="margin-bottom: 20px;">
      <h3 style="margin: 0;">En Vivo</h3>
      <p style="opacity: 0.9;">SocialCast Radio</p>
    </div>
    
    <audio id="socialcast-player" controls style="width: 100%; border-radius: 8px;">
      <source src="<?php echo $this->escape($this->streamUrl); ?>" type="audio/mpeg">
      Tu navegador no soporta audio HTML5.
    </audio>
  </div>
  <?php else: ?>
  <div style="background: #fef3c7; border-radius: 8px; padding: 20px; border-left: 4px solid #f59e0b;">
    <p style="margin: 0; color: #92400e;">
      <strong>Stream no configurado.</strong> 
      El administrador debe configurar la URL del stream en el panel de admin.
    </p>
  </div>
  <?php endif; ?>
</div>';

// ========== WIDGETS ==========
$moduleFiles['application/modules/Socialcast/widgets/radio-player/index.tpl'] = '<div class="socialcast-widget-radio">
  <?php
  $api = Engine_Api::_()->getApi(\'core\', \'socialcast\');
  $stream = $api->getActiveStream();
  $streamUrl = $stream ? $stream->stream_url : $api->getSetting(\'stream_url\');
  ?>
  
  <?php if ($streamUrl): ?>
  <div style="background: linear-gradient(135deg, #3b82f6, #8b5cf6); border-radius: 12px; padding: 20px; text-align: center; color: white;">
    <div style="font-size: 18px; font-weight: bold; margin-bottom: 10px;">📻 Radio en Vivo</div>
    <audio controls style="width: 100%;">
      <source src="<?php echo $this->escape($streamUrl); ?>" type="audio/mpeg">
    </audio>
  </div>
  <?php else: ?>
  <p style="color: #6b7280; text-align: center;">Radio no configurada</p>
  <?php endif; ?>
</div>';

$moduleFiles['application/modules/Socialcast/widgets/radio-player/Controller.php'] = '<?php
class Socialcast_Widget_RadioPlayerController extends Engine_Content_Widget_Abstract
{
  public function indexAction()
  {
    $this->view->stream = Engine_Api::_()->getApi(\'core\', \'socialcast\')->getActiveStream();
  }
}';

$moduleFiles['application/modules/Socialcast/widgets/now-playing/index.tpl'] = '<div class="socialcast-widget-now-playing" style="text-align: center; padding: 15px;">
  <div style="font-weight: bold; color: #3b82f6;">🎵 Sonando Ahora</div>
  <div id="sc-now-playing-title" style="font-size: 16px; margin-top: 8px;">Cargando...</div>
  <div id="sc-now-playing-artist" style="color: #6b7280; font-size: 14px;">-</div>
</div>

<script>
function updateNowPlaying() {
  fetch(\'/socialcast/radio/now-playing\')
    .then(r => r.json())
    .then(data => {
      document.getElementById(\'sc-now-playing-title\').textContent = data.title || \'En Vivo\';
      document.getElementById(\'sc-now-playing-artist\').textContent = data.artist || \'SocialCast Radio\';
    })
    .catch(() => {});
}
updateNowPlaying();
setInterval(updateNowPlaying, 30000);
</script>';

$moduleFiles['application/modules/Socialcast/widgets/now-playing/Controller.php'] = '<?php
class Socialcast_Widget_NowPlayingController extends Engine_Content_Widget_Abstract
{
  public function indexAction()
  {
  }
}';

$moduleFiles['application/modules/Socialcast/widgets/bible-verse/index.tpl'] = '<div class="socialcast-widget-bible" style="padding: 15px; background: #fffbeb; border-radius: 8px; border-left: 4px solid #f59e0b;">
  <div style="font-weight: bold; color: #92400e; margin-bottom: 10px;">📖 Versiculo del Dia</div>
  <blockquote style="margin: 0; font-style: italic; color: #78350f;">
    "Porque de tal manera amo Dios al mundo, que ha dado a su Hijo unigenito, para que todo aquel que en el cree, no se pierda, mas tenga vida eterna."
  </blockquote>
  <cite style="display: block; margin-top: 10px; color: #b45309; font-size: 13px;">- Juan 3:16 (RVR1960)</cite>
</div>';

$moduleFiles['application/modules/Socialcast/widgets/bible-verse/Controller.php'] = '<?php
class Socialcast_Widget_BibleVerseController extends Engine_Content_Widget_Abstract
{
  public function indexAction()
  {
  }
}';

// ========== EXTERNALS ==========
$moduleFiles['application/modules/Socialcast/externals/styles/main.css'] = '/* SocialCast Module Styles */
.socialcast-radio { padding: 20px; }
.socialcast-radio audio { width: 100%; margin-top: 15px; }
.socialcast-home { padding: 20px; text-align: center; }
.socialcast-player { max-width: 500px; margin: 0 auto; }';

// ============================================================
// ARCHIVOS DEL TEMA
// ============================================================

$themeFiles = array();

// Package.json del tema
$themeFiles['application/themes/socialcast/package.json'] = json_encode(array(
    'type' => 'theme',
    'name' => 'socialcast',
    'version' => $moduleVersion,
    'path' => 'application/themes/socialcast',
    'title' => 'SocialCast Theme',
    'description' => 'Tema visual moderno para SocialCast Radio',
    'author' => 'Selaiah Radio',
    'thumb' => 'application/themes/socialcast/thumb.jpg',
    'actions' => array('install', 'upgrade', 'refresh', 'enable', 'disable'),
), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);

// Manifest del tema
$themeFiles['application/themes/socialcast/manifest.php'] = '<?php
return array(
  "package" => array(
    "type" => "theme",
    "name" => "socialcast",
    "version" => "' . $moduleVersion . '",
    "path" => "application/themes/socialcast",
    "title" => "SocialCast Theme",
    "description" => "Tema visual moderno para SocialCast Radio con soporte para streaming y DJ virtual IA",
    "author" => "Selaiah Radio",
    "thumb" => "application/themes/socialcast/thumb.jpg",
    "actions" => array("install", "upgrade", "refresh", "enable", "disable"),
  ),
  "files" => array(
    "theme.css",
    "constants.css",
  ),
);';

// Theme.css
$themeFiles['application/themes/socialcast/theme.css'] = '/**
 * SocialCast Theme for SocialEngine
 * Version: ' . $moduleVersion . '
 */

/* === VARIABLES === */
:root {
  --sc-primary: #3b82f6;
  --sc-secondary: #8b5cf6;
  --sc-bg-dark: #0f172a;
  --sc-bg-medium: #1e293b;
  --sc-text: #f8fafc;
  --sc-text-muted: #94a3b8;
}

/* === BASE === */
body {
  font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
  background: linear-gradient(180deg, var(--sc-bg-dark), var(--sc-bg-medium));
  color: var(--sc-text);
}

a { color: var(--sc-primary); }
a:hover { color: var(--sc-secondary); }

/* === LAYOUT === */
.layout_page_container { background: var(--sc-bg-dark); min-height: 100vh; }
.layout_header { background: rgba(0,0,0,0.9); border-bottom: 1px solid rgba(255,255,255,0.1); }
.layout_footer { background: rgba(0,0,0,0.5); border-top: 1px solid rgba(255,255,255,0.1); }

.layout_middle, .layout_right, .layout_left, .generic_layout_container {
  background: var(--sc-bg-medium);
  border-radius: 12px;
  padding: 20px;
  margin-bottom: 15px;
  border: 1px solid rgba(255,255,255,0.05);
}

/* === BUTTONS === */
button, .button, input[type="submit"] {
  background: linear-gradient(135deg, var(--sc-primary), var(--sc-secondary));
  color: white;
  border: none;
  padding: 10px 20px;
  border-radius: 8px;
  cursor: pointer;
}

button:hover, .button:hover { opacity: 0.9; }

/* === FORMS === */
input[type="text"], input[type="email"], input[type="password"], textarea, select {
  background: var(--sc-bg-dark);
  border: 1px solid rgba(255,255,255,0.1);
  color: var(--sc-text);
  padding: 10px;
  border-radius: 8px;
}

input:focus, textarea:focus, select:focus {
  border-color: var(--sc-primary);
  outline: none;
}

/* === NAVIGATION === */
.navigation ul li a {
  color: var(--sc-text-muted);
  padding: 8px 15px;
  border-radius: 6px;
}

.navigation ul li a:hover, .navigation ul li.active a {
  background: var(--sc-primary);
  color: white;
}

/* === RESPONSIVE === */
@media (max-width: 768px) {
  .layout_middle, .layout_right, .layout_left { padding: 15px; }
}
';

// Constants.css
$themeFiles['application/themes/socialcast/constants.css'] = '/**
 * SocialCast Theme Constants
 */

/* Theme colors */
@theme-color-primary: #3b82f6;
@theme-color-secondary: #8b5cf6;
@theme-color-background: #0f172a;
@theme-color-text: #f8fafc;
@theme-font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
';

// ============================================================
// EJECUTAR INSTALACION
// ============================================================

echo "<!DOCTYPE html><html><head>
<title>SocialCast Installer</title>
<meta charset='UTF-8'>
<style>
body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; max-width: 900px; margin: 40px auto; padding: 20px; background: #0f172a; color: #e2e8f0; }
h1 { color: #3b82f6; border-bottom: 2px solid #3b82f6; padding-bottom: 15px; }
h2 { color: #8b5cf6; margin-top: 25px; font-size: 18px; }
.ok { color: #22c55e; }
.err { color: #ef4444; }
.file { padding: 5px 10px; margin: 2px 0; background: #1e293b; border-radius: 4px; font-family: monospace; font-size: 12px; display: flex; justify-content: space-between; }
.btn { display: inline-block; padding: 12px 25px; background: linear-gradient(135deg, #3b82f6, #8b5cf6); color: white; text-decoration: none; border-radius: 8px; margin: 5px; font-weight: 600; }
.btn:hover { opacity: 0.9; }
.box { background: #1e293b; padding: 15px; border-radius: 10px; margin: 15px 0; }
.warn { background: #7c2d12; border-left: 4px solid #f97316; }
.info { background: #1e3a5f; border-left: 4px solid #3b82f6; }
</style>
</head><body>";

echo "<h1>🚀 SocialCast Installer v" . $moduleVersion . "</h1>";

$created = 0;
$errors = 0;

// Crear modulo
echo "<h2>📦 Modulo SocialCast</h2>";
foreach ($moduleFiles as $path => $content) {
    $fullPath = $basePath . '/' . $path;
    $content = is_string($content) ? stripslashes($content) : $content;
    
    if (writeFile($fullPath, $content)) {
        $short = str_replace('application/modules/Socialcast/', '', $path);
        echo "<div class='file'><span>" . htmlspecialchars($short) . "</span><span class='ok'>✓</span></div>";
        $created++;
    } else {
        echo "<div class='file'><span>" . htmlspecialchars($path) . "</span><span class='err'>✗</span></div>";
        $errors++;
    }
}

// Crear tema
echo "<h2>🎨 Tema SocialCast</h2>";
foreach ($themeFiles as $path => $content) {
    $fullPath = $basePath . '/' . $path;
    $content = stripslashes($content);
    
    if (writeFile($fullPath, $content)) {
        $short = str_replace('application/themes/socialcast/', '', $path);
        echo "<div class='file'><span>" . htmlspecialchars($short) . "</span><span class='ok'>✓</span></div>";
        $created++;
    } else {
        echo "<div class='file'><span>" . htmlspecialchars($path) . "</span><span class='err'>✗</span></div>";
        $errors++;
    }
}

// Crear imagen del tema
$thumbPath = $basePath . '/application/themes/socialcast/thumb.jpg';
if (!file_exists($thumbPath) && function_exists('imagecreatetruecolor')) {
    $img = imagecreatetruecolor(300, 200);
    $bg = imagecolorallocate($img, 15, 23, 42);
    $blue = imagecolorallocate($img, 59, 130, 246);
    $purple = imagecolorallocate($img, 139, 92, 246);
    $white = imagecolorallocate($img, 255, 255, 255);
    
    imagefill($img, 0, 0, $bg);
    
    // Gradiente simulado
    for ($i = 0; $i < 100; $i++) {
        $r = 59 + (int)(($i / 100) * (139 - 59));
        $g = 130 + (int)(($i / 100) * (92 - 130));
        $c = imagecolorallocate($img, $r, $g, 246);
        imagefilledrectangle($img, 50, 50 + $i, 250, 51 + $i, $c);
    }
    
    imagestring($img, 5, 65, 85, "SocialCast Theme", $white);
    imagestring($img, 2, 85, 110, "Radio & DJ Virtual IA", imagecolorallocate($img, 200, 200, 200));
    
    imagejpeg($img, $thumbPath, 90);
    imagedestroy($img);
    echo "<div class='file'><span>thumb.jpg</span><span class='ok'>✓ generado</span></div>";
    $created++;
}

// Resumen
echo "<div class='box info'>";
echo "<strong>📊 Resumen:</strong> $created archivos creados";
if ($errors > 0) echo ", <span class='err'>$errors errores</span>";
echo "</div>";

echo "<div class='box warn'>";
echo "<strong>⚠️ IMPORTANTE - Siguientes pasos:</strong><br><br>";
echo "1. <strong>Elimina este archivo</strong> (socialcast-installer.php)<br>";
echo "2. Ve a <strong>Admin → Manage → Packages</strong><br>";
echo "3. Haz clic en <strong>Install Packages</strong><br>";
echo "4. Selecciona <strong>SocialCast</strong> e instala<br>";
echo "5. El menu aparecera en <strong>Admin → Plugins → SocialCast Radio</strong><br>";
echo "6. El tema estara en <strong>Admin → Appearance → Themes</strong><br>";
echo "7. Los widgets en <strong>Admin → Layout → Layout Editor</strong>";
echo "</div>";

echo "<p style='margin-top: 20px;'>";
echo "<a href='admin' class='btn'>Panel de Admin</a>";
echo "<a href='admin/manage/package' class='btn'>Manage Packages</a>";
echo "</p>";

echo "</body></html>";
