<?php
// Preserve the old constructor while using the maintained PHP 8 library.
$migrationMpdfPublic=__DIR__;
while(basename($migrationMpdfPublic)!=='public_html' && dirname($migrationMpdfPublic)!==$migrationMpdfPublic)$migrationMpdfPublic=dirname($migrationMpdfPublic);
if(basename($migrationMpdfPublic)!=='public_html')throw new RuntimeException('Site root not found for PDF runtime');
require_once dirname($migrationMpdfPublic).'/private/lib/mpdf8/vendor/autoload.php';
if(!class_exists('mPDF',false)){
 #[AllowDynamicProperties]
 class mPDF extends \Mpdf\Mpdf {
  public function __construct($mode='',$format='A4',$default_font_size=0,$default_font='',$mgl=15,$mgr=15,$mgt=16,$mgb=16,$mgh=9,$mgf=9,$orientation='P'){
   $options=is_array($mode)?$mode:array('mode'=>$mode,'format'=>$format,'default_font_size'=>$default_font_size,'default_font'=>$default_font,'margin_left'=>$mgl,'margin_right'=>$mgr,'margin_top'=>$mgt,'margin_bottom'=>$mgb,'margin_header'=>$mgh,'margin_footer'=>$mgf,'orientation'=>$orientation);
   $site=$GLOBALS['migration_site_base']??dirname($GLOBALS['site_shell_url']??'');
   if(!$site || !is_dir($site.'/private'))throw new RuntimeException('Private PDF runtime directory not found');
   $options['tempDir']=$site.'/private/tmp/mpdf';
   parent::__construct($options);
  }
  public function mPDF(...$arguments){$this->__construct(...$arguments);}
 }
}
