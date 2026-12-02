<?php
// Serve originals in product sheets; retain an old variant only when no
// original can be found. Listing and cart thumbnails keep their own sizes.
function migration_product_is_large_variant($path)
{
    return is_string($path) && preg_match('~(?:^|/)[0-9]+(?:_[0-9]+)?_prod(?:_v_[0-9]+)?\.(?:jpe?g|png|webp|gif|avif)(?:[?].*)?$~iD', $path);
}
function migration_product_original_only(){return true;}
function migration_product_full_image_path($original)
{
    static $cache=array();
    $root=rtrim(isset($GLOBALS['site_shell_url'])?$GLOBALS['site_shell_url']:'','/').'/';
    $original=preg_replace('/[?].*$/','',(string)$original);$key=$root.'|'.$original;
    if(isset($cache[$key]))return $cache[$key];if(count($cache)>=512)$cache=array();
    if(!preg_match('~^files/products/([0-9]+(?:_[0-9]+)?)\.([a-zA-Z0-9]+)$~D',$original,$match))return $original;
    $base='files/products/'.$match[1];$extensions=array('jpg','jpeg','png','webp','gif','avif','JPG','JPEG','PNG','WEBP','GIF','AVIF');$candidates=array($original);
    foreach($extensions as $extension)$candidates[]=$base.'.'.$extension;
    $directory=realpath($root.'files/products');
    foreach(array_unique($candidates) as $candidate){
        $absolute=$root.$candidate;$real=realpath($absolute);
        if($directory!==false&&$real!==false&&strpos($real,$directory.DIRECTORY_SEPARATOR)===0&&!migration_product_is_large_variant($real)&&is_file($absolute)&&@getimagesize($absolute))return $cache[$key]=$candidate;
    }
    // An orphan variant is kept visible until an actual original is recovered.
    foreach($extensions as $extension){$candidate=$base.'_prod.'.$extension;if(is_file($root.$candidate)&&@getimagesize($root.$candidate))return $cache[$key]=$candidate;}
    return $cache[$key]=$original;
}
function migration_product_full_image_url($original)
{
    $path=migration_product_full_image_path($original);$root=rtrim(isset($GLOBALS['site_shell_url'])?$GLOBALS['site_shell_url']:'','/').'/';
    if(is_file($root.$path))return $path.'?dp='.filemtime($root.$path);
    return (isset($GLOBALS['site_http_url'])?$GLOBALS['site_http_url']:'/').'layout/'.(defined('PROJETO')?PROJETO:'default').'/images/no_photo2.png';
}
