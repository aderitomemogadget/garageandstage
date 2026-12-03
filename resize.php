<?php
chdir(dirname(__FILE__));
$file = $_GET['file'];

$original = dirname(__FILE__)."$file";
//$original = dirname(__FILE__)."/files/products/$file";
$target=str_replace('.png','.webp', $original);


// Send the file header
$data = getimagesize($original);
if (!$data)die("Cannot get mime type");
else header('Content-Type: ' . $data['mime']);

// Send the file to the browser
/*if(strpos($_SERVER['HTTP_USER_AGENT'], 'Chrome') !== FALSE) readfile($target);
else readfile($original);*/


if( strpos( $_SERVER['HTTP_ACCEPT'], 'image/webp' ) !== false ) {

	if(file_exists($original)) $original_data=date("Y-m-d H:i:s",filemtime($original));
	if(file_exists($target)) $target_data=date("Y-m-d H:i:s",filemtime($target));
	if($target_data<$original_data) $target=_convert_webp($original,$target);

	if(file_exists($target))readfile($target);
	else readfile($original);
    // webp is supported!
}
else readfile($original);


function _convert_webp($src='')
{
	$dest=str_replace('.png','.webp', $src);

	/*$im = new Imagick();
	$im->readImage($src);
	$im->setImageFormat( "webp" );
	$im->setOption('webp:method', '6');
	$im->writeImage($dest);
	return $dest;*/



	/*if($size=@getimagesize($image_src)){}
	else return false;
	$testGD=get_extension_funcs('gd');
	if(in_array('imagegd2',$testGD)) $gd_version='<2';
	switch($size[2])
	{
		case 1: $img=@imagecreatefromgif($image_src);break;
		case 2: $img=@imagecreatefromjpeg($image_src);break;
		case 3: $img=@imagecreatefrompng($image_src);break;
		default: ''; break;
	}
	$image_src=str_replace('.png','.webp', $image_src);
	imagewebp($img,$image_src);
	return $image_src;*/


	//Metodo 3 com cwebp
	exec('/opt/libwebp-0.6.1-linux-x86-32/bin/cwebp -q 75 '.$src.' -o '.$dest);
	return $src;

}
