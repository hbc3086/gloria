<?
include_once("_common.php");

@extract($_GET);
@extract($_POST);
@extract($_SERVER);

if ($sub == "1")		$imgSub = "sub1";
if ($sub == "2")		$imgSub = "sub2";
if ($sub == "3")		$imgSub = "sub3";
if ($sub == "4")		$imgSub = "sub4";
if ($sub == "5")		$imgSub = "sub5";
if ($sub == "6")		$imgSub = "sub6";
if ($sub == "7")		$imgSub = "sub7";
if ($sub == "8")		$imgSub = "sub8";
if ($sub == "9")		$imgSub = "sub9";
if ($sub == "10")		$imgSub = "sub10";
?>
<!DOCTYPE html>
<html lang="kr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/style.css">
    <link rel="stylesheet" href="./css/common.css">
    <link rel="stylesheet" href="../gloria/css/default.css">
    <!-- <link rel="stylesheet" href="../gloria/css/default_shop.css"> -->
    <!-- <link rel="stylesheet" href="../gloria/css/mobile.css">
    <link rel="stylesheet" href="../gloria/css/mobile_shop.css.css"> -->
    <meta name="Location" content="South korea">
    <meta name="Distribution" content="global">
    <meta property="og:url" content="">
    <meta property="og:title" content="글로리아오페라">
    <meta property="og:image" content="../images/gloria_thumbnail.png">
    <meta property="og:description" content="'희노애락'을 오페라로 승화시켜 감동을 전하는 최고의 오페라단입니다.">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <title>글로리아오페라</title>