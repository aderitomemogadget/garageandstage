<?php
// Compatibility for old browser/catalogue caches, restricted to product images.
$requested=isset($_GET['image'])?(string)$_GET['image']:'';
if(!preg_match('~^((?:[A-Za-z0-9_-]+/)*)(files/products/)([0-9]+(?:_[0-9]+)?)_prod(?:_v_[0-9]+)?\.(jpg|jpeg|png|webp|gif|avif)$~iD',$requested,$match)){http_response_code(404);exit;}
$publicFolders=array('files/products/'); // ORIGINAL_IMAGE_FOLDERS
if(!in_array($match[1].'files/products/',$publicFolders,true)||preg_match('~(?:^|/)(?:admin[0-9P]*|conf|private|backup|backups|bk|rolisa)/~i',$requested)){http_response_code(404);exit;}
$base=__DIR__.'/'.$match[1];$root=realpath(__DIR__);$folder=realpath($base.'files/products');
if($folder===false||strpos($folder,$root.DIRECTORY_SEPARATOR)!==0){http_response_code(404);exit;}
require_once __DIR__.'/core/migration_product_originals.php';
$GLOBALS['site_shell_url']=$base;$path=migration_product_full_image_path('files/products/'.$match[3].'.'.$match[4]);$absolute=$base.$path;$real=realpath($absolute);
if($real===false||strpos($real,$folder.DIRECTORY_SEPARATOR)!==0||!is_file($real)||!($info=@getimagesize($real))){http_response_code(404);exit;}
header('X-Content-Type-Options: nosniff');
if(!migration_product_is_large_variant($path)){
    header('Cache-Control: public,max-age=3600');header('Location: /'.$match[1].$path.'?dp='.filemtime($real),true,302);exit;
}
// A genuine missing-original exception still serves its retained old image.
header('Content-Type: '.$info['mime']);header('Content-Length: '.filesize($real));header('Cache-Control: public,max-age=1800');readfile($real);
