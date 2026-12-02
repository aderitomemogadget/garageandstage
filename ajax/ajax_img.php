<?php
	
	if(intval($_GET['prod_id']) > 0)
	{	
		if(file_exists(dirname( __FILE__ ) .'/../files/products/'.intval($_GET['prod_id']).'_1_thum.JPG')) echo 'files/products/'.intval($_GET['prod_id']).'_1_thum.JPG';
		elseif(file_exists(dirname( __FILE__ ) .'/../files/products/'.intval($_GET['prod_id']).'_1_thum.jpg')) echo 'files/products/'.intval($_GET['prod_id']).'_1_thum.jpg';
		elseif(file_exists(dirname( __FILE__ ) .'/../files/products/'.intval($_GET['prod_id']).'_1_thum.PNG')) echo 'files/products/'.intval($_GET['prod_id']).'_1_thum.PNG';
		elseif(file_exists(dirname( __FILE__ ) .'/../files/products/'.intval($_GET['prod_id']).'_1_thum.png')) echo 'files/products/'.intval($_GET['prod_id']).'_1_thum.png';
		elseif(file_exists(dirname( __FILE__ ) .'/../files/products/'.$id.'_1.png')) $image='files/products/'.$id.'_1.png';
		elseif(file_exists(dirname( __FILE__ ) .'/../files/products/'.$id.'_1.jpg')) $image='files/products/'.$id.'_1.jpg';
	}
?>