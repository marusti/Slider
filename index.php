<?php

if(!defined('IS_CMS')) die();

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

class Slider extends Plugin {
	
	public $admin_lang;
	private $cms_lang;
	var $GalleryClass;
	
	function getContent($value) {

		global $CMS_CONF;
		global $syntax;


		$this->cms_lang = new Language(PLUGIN_DIR_REL.'Slider/sprachen/cms_language_'.$CMS_CONF->get('cmslanguage').'.txt');
		
		    # Speed abfragen
       if ($this->settings->get("speed") == true) {
     $speed = $this->settings->get("speed");
     }else {
     $speed = '3000';
     }
     
		    # animation abfragen
       if ($this->settings->get("animation") == "none") {
     $animation = "";
     }else {
     $animation = $this->settings->get("animation");
     }
		
		// get params
		$values = explode('|', $value);
		
		$param_id = rawurlencode(trim($values[0]));

		// initialize gallery
		include_once(BASE_DIR.'cms/GalleryClass.php');
		$this->GalleryClass = new GalleryClass();

		$this->GalleryClass->initial_Galleries(false, false, false, true);
		
//		var_dump($this->GalleryClass->initial_Galleries);

		// if gallery exists read pictures, otherwise warn
		if(in_array($param_id,$this->GalleryClass->get_GalleriesArray())) 
			$pictures = $this->GalleryClass->get_GalleryImagesArray($param_id);
//		else 
			//return '<div class="mr-Slider-error 2">'.$this->cms_lang->getLanguageValue("error_nogallery", $param_id).'</div>';
			
		if(empty($pictures)) 
			return '<div class="mr-slider-error">'.$this->cms_lang->getLanguageValue("error_nopictures", $param_id).'</div>';
			

		$content = '';
		
		$content .= '<div id="mr-slider">';
		foreach($pictures as $picture) {
			$content .= '<div class="mr-slides '.$animation.'">
							<img src="'.$this->GalleryClass->get_ImageSrc($param_id, $picture, false).'" alt="'.$this->GalleryClass->get_ImageDescription($param_id, $picture, false).'">';
							
       if ($this->settings->get("caption") == "yes") {
     $content .= '<div class="text">'.$this->GalleryClass->get_ImageDescription($param_id, $picture, false).'</div>';
     }     
     $content .= '</div>';
     
		}
		$content .= '</div>';

		$content .= '<script>let slideIndex = 0;
showSlides();

function showSlides() {
  let i;
  let slides = document.getElementsByClassName("mr-slides");
  for (i = 0; i < slides.length; i++) {
    slides[i].style.display = "none";  
  }
  slideIndex++;
  if (slideIndex > slides.length) {slideIndex = 1}    
  slides[slideIndex-1].style.display = "block";  

  setTimeout(showSlides, '.$speed.'); 
}</script>';
		
		// return Slider
		return $content;

	} // function getContent
	
	
	function getConfig() {

		$config = array();

    // caption
    $config['caption']  = array(
      'type' => 'radio',
      'description' => $this->admin_lang->getLanguageValue('config_caption'),
      'descriptions' => array(
        'yes' => $this->admin_lang->getLanguageValue('config_caption_yes'),
        'no' => $this->admin_lang->getLanguageValue('config_caption_no')
      )
    );
    
 // speed
    $config['speed']  = array(
      'type' => 'text',
      'description' => $this->admin_lang->getLanguageValue('config_speed'),

    );
    
// animation
    $config['animation']  = array(
      'type' => 'select',
      'description' => $this->admin_lang->getLanguageValue('config_animation'),
      'descriptions' => array(
        'fade' => 'Fade',
			'flip' => 'Flip',
        'slideInRight' => 'slideInRight',
        'none' => $this->admin_lang->getLanguageValue('config_animation_none')
      ),
      'multiple' => false
    );


		return $config;
		
	} // function getConfig    
	
	
	function getInfo() {
		global $ADMIN_CONF;

		$this->admin_lang = new Language(PLUGIN_DIR_REL."Slider/sprachen/admin_language_".$ADMIN_CONF->get("language").".txt");
				
		$info = array(
			// Plugin-Name + Version
			'<b>Slider</b> 1.1',
			// moziloCMS-Version
			'2.0 / 3.x',
			// Kurzbeschreibung nur <span> und <br /> sind erlaubt
			$this->admin_lang->getLanguageValue('description'), 
			// Name des Autors
			'Marusti WebDesign',
			// Docu-URL
			'https://www.marusti.com',
			// Platzhalter für die Selectbox in der Editieransicht 
			array(
				'{Slider|galerie}' => $this->admin_lang->getLanguageValue('placeholder'),
			)
		);
		// return plugin information
		return $info;
		
	} // function getInfo

}

?>