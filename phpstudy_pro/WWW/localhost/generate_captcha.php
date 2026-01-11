<?php
session_start();

// 生成一个随机验证码并存储在 session 中
$captcha_code = substr(md5(mt_rand()), 0, 5);
$_SESSION['captcha'] = $captcha_code;

// 创建一张空白图片
$width = 100;
$height = 40;
$image = imagecreate($width, $height);

// 设置背景颜色
$background_color = imagecolorallocate($image, 255, 255, 255);

// 设置文本颜色
$text_color = imagecolorallocate($image, 0, 0, 0);

// 绘制验证码文字
imagestring($image, 5, 10, 10, $captcha_code, $text_color);

// 设置响应头为图片格式
header("Content-Type: image/png");

// 输出图片
imagepng($image);

// 销毁图片资源
imagedestroy($image);
