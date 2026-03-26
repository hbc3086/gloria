<?php
if (!defined('_GNUBOARD_')) exit; // 개별 페이지 접근 불가

if (G5_IS_MOBILE) {
    include_once(G5_THEME_MOBILE_PATH.'/head.php');
    return;
}

if(G5_COMMUNITY_USE === false) {
    define('G5_IS_COMMUNITY_PAGE', true);
    include_once(G5_THEME_SHOP_PATH.'/shop.head.php');
    return;
}
include_once(G5_THEME_PATH.'/head.sub.php');
include_once(G5_LIB_PATH.'/latest.lib.php');
include_once(G5_LIB_PATH.'/outlogin.lib.php');
include_once(G5_LIB_PATH.'/poll.lib.php');
include_once(G5_LIB_PATH.'/visit.lib.php');
include_once(G5_LIB_PATH.'/connect.lib.php');
include_once(G5_LIB_PATH.'/popular.lib.php');

if($bo_table=="A") {
    $title="역대 공연 포스터";
}elseif($bo_table=="B") {
    $title="공연갤러리";
}elseif($bo_table=="C") {
    $title="콩쿠르";
}elseif($bo_table=="D") {
    $title="보도자료 및 공연 평";
}elseif($bo_table=="E") {
    $title="뉴스 / 공지사항";
}elseif($bo_table=="F") {
    $title="Q&A";
}elseif($bo_table=="G") {
    $title="기부금 활용실적";
}
?>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
   <link rel="stylesheet" href="../../inc_html/css/style.css">
    <link rel="stylesheet" href="../../inc_html/css/common.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
</head>

<body>
    <?php include_once("../../inc_html/inc_Top_proc.php"); ?>
    <?php include_once("../../inc_html/menu_proc.php"); ?>
    <?if($bo_table=="A"){?>
        <div class="wrap sub" id="gallery">
    <?}elseif($bo_table=="B"){?>
        <div class="wrap sub" id="gallery">
    <?}elseif($bo_table=="C"){?>
        <div class="wrap sub" id="gallery">
    <?}elseif($bo_table=="D"){?>
        <div class="wrap sub" id="gallery">
    <?}elseif($bo_table=="E"){?>
        <div class="wrap sub notice" id="gallery">
    <?}elseif($bo_table=="F"){?>
        <div class="wrap sub" id="gallery">
    <?}elseif($bo_table=="G"){?>
        <div class="wrap sub" id="member">
    <?}?>
        <div class="top">
            <? if($bo_table=="A"){?>
                <div class="sub_nav">
                    <img src="../../images/nav_icon.png" alt="아이콘">
                    <div class="bar"></div>
                    <ul>
                        <li><a href="../../gloria/bbs/board.php?bo_table=A">공연 갤러리</a>
                            <ul>
                                <li><a href="../../inc_html/greetings.html">글로리아오페라단</a></li>
                                <li><a href="../../gloria/bbs/board.php?bo_table=D">자료실</a></li>
                                <li><a href="../../gloria/bbs/board.php?bo_table=E">커뮤니티</a></li>
                                <li><a href="../../inc_html/recruit.html">후원회원</a></li>
                            </ul>
                        </li>
                    </ul>
                    <div class="bar"></div>
                    <ul>
                        <li><a href="../../gloria/bbs/board.php?bo_table=A">역대 공연 포스터</a>
                            <ul>
                                <li><a href="../../gloria/bbs/board.php?bo_table=B">공연 갤러리</a></li>
                                <li><a href="../../gloria/bbs/board.php?bo_table=C">콩쿠르</a></li>
                            </ul>
                        </li>
                    </ul>
                    <div class="bar"></div>
                </div>
            <?}elseif($bo_table=="B"){?>
                <div class="sub_nav">
                    <img src="../../images/nav_icon.png" alt="아이콘">
                    <div class="bar"></div>
                    <ul>
                        <li><a href="../../gloria/bbs/board.php?bo_table=A">공연 갤러리</a>
                            <ul>
                                <li><a href="../../inc_html/greetings.html">글로리아오페라단</a></li>
                                <li><a href="../../gloria/bbs/board.php?bo_table=D">자료실</a></li>
                                <li><a href="../../gloria/bbs/board.php?bo_table=E">커뮤니티</a></li>
                                <li><a href="../../inc_html/recruit.html">후원회원</a></li>
                            </ul>
                        </li>
                    </ul>
                    <div class="bar"></div>
                    <ul>
                        <li><a href="../../gloria/bbs/board.php?bo_table=B">공연 갤러리</a>
                            <ul>
                                <li><a href="../../gloria/bbs/board.php?bo_table=A">역대 공연 포스터</a></li>
                                <li><a href="../../gloria/bbs/board.php?bo_table=C">콩쿠르</a></li>
                            </ul>
                        </li>
                    </ul>
                    <div class="bar"></div>
                </div>
            <?}elseif($bo_table=="C"){?>
                <div class="sub_nav">
                    <img src="../../images/nav_icon.png" alt="아이콘">
                    <div class="bar"></div>
                    <ul>
                        <li><a href="../../gloria/bbs/board.php?bo_table=A">공연 갤러리</a>
                            <ul>
                                <li><a href="../../inc_html/greetings.html">글로리아오페라단</a></li>
                                <li><a href="../../gloria/bbs/board.php?bo_table=D">자료실</a></li>
                                <li><a href="../../gloria/bbs/board.php?bo_table=E">커뮤니티</a></li>
                                <li><a href="../../inc_html/recruit.html">후원회원</a></li>
                            </ul>
                        </li>
                    </ul>
                    <div class="bar"></div>
                    <ul>
                        <li><a href="../../gloria/bbs/board.php?bo_table=C">콩쿠르</a>
                            <ul>
                                <li><a href="../../gloria/bbs/board.php?bo_table=A">역대 공연 포스터</a></li>
                                <li><a href="../../gloria/bbs/board.php?bo_table=B">공연 갤러리</a></li>
                            </ul>
                        </li>
                    </ul>
                    <div class="bar"></div>
                </div>
            <?}elseif($bo_table=="D"){?>
                <div class="sub_nav">
                    <img src="../../images/nav_icon.png" alt="아이콘">
                    <div class="bar"></div>
                    <ul>
                        <li><a href="../../gloria/bbs/board.php?bo_table=D">자료실</a>
                            <ul>
                                <li><a href="../../inc_html/greetings.html">글로리아오페라단</a></li>
                                <li><a href="../../gloria/bbs/board.php?bo_table=A">공연 갤러리</a></li>
                                <li><a href="../../gloria/bbs/board.php?bo_table=E">커뮤니티</a></li>
                                <li><a href="../../inc_html/recruit.html">후원회원</a></li>
                            </ul>
                        </li>
                    </ul>
                    <div class="bar"></div>
                    <ul>
                        <li><a href="../../gloria/bbs/board.php?bo_table=D">보도자료 및 공연 평</a>
                        </li>
                    </ul>
                    <div class="bar"></div>
                </div>
            <?}elseif($bo_table=="E"){?>
                <div class="sub_nav">
                    <img src="../../images/nav_icon.png" alt="아이콘">
                    <div class="bar"></div>
                    <ul>
                        <li><a href="../../gloria/bbs/board.php?bo_table=E">커뮤니티</a>
                            <ul>
                                <li><a href="../../inc_html/greetings.html">글로리아오페라단</a></li>
                                <li><a href="../../gloria/bbs/board.php?bo_table=A">공연 갤러리</a></li>
                                <li><a href="../../gloria/bbs/board.php?bo_table=D">자료실</a></li>
                                <li><a href="../../inc_html/recruit.html">후원회원</a></li>
                            </ul>
                        </li>
                    </ul>
                    <div class="bar"></div>
                    <ul>
                        <li><a href="../../gloria/bbs/board.php?bo_table=E">뉴스 / 공지사항</a>
                            <ul>
                                <li><a href="../../gloria/bbs/board.php?bo_table=F">Q&A</a></li>
                            </ul>
                        </li>
                    </ul>
                    <div class="bar"></div>
                </div>
            <?}elseif($bo_table=="F"){?>
                <div class="sub_nav">
                    <img src="../../images/nav_icon.png" alt="아이콘">
                    <div class="bar"></div>
                    <ul>
                        <li><a href="../../gloria/bbs/board.php?bo_table=E">커뮤니티</a>
                            <ul>
                                <li><a href="../../inc_html/greetings.html">글로리아오페라단</a></li>
                                <li><a href="../../gloria/bbs/board.php?bo_table=A">공연 갤러리</a></li>
                                <li><a href="../../gloria/bbs/board.php?bo_table=D">자료실</a></li>
                                <li><a href="../../inc_html/recruit.html">후원회원</a></li>
                            </ul>
                        </li>
                    </ul>
                    <div class="bar"></div>
                    <ul>
                        <li><a href="../../gloria/bbs/board.php?bo_table=F">Q&A</a>
                            <ul>
                                <li><a href="../../gloria/bbs/board.php?bo_table=E">뉴스 / 공지사항</a></li>
                            </ul>
                        </li>
                    </ul>
                    <div class="bar"></div>
                </div>
            <?}elseif($bo_table=="G"){?>
                <div class="sub_nav">
                    <img src="../../images/nav_icon.png" alt="아이콘">
                    <div class="bar"></div>
                    <ul>
                        <li><a href="../../inc_html/recruit.html">후원회원</a>
                            <ul>
                                <li><a href="../../inc_html/greetings.html">글로리아오페라단</a></li>
                                <li><a href="../../gloria/bbs/board.php?bo_table=A">공연 갤러리</a></li>
                                <li><a href="../../gloria/bbs/board.php?bo_table=D">자료실</a></li>
                                <li><a href="../../gloria/bbs/board.php?bo_table=E">커뮤니티</a></li>
                            </ul>
                        </li>
                    </ul>
                    <div class="bar"></div>
                    <ul>
                        <li><a href="../../gloria/bbs/board.php?bo_table=G">기부금 활용실적</a>
                            <ul>
                                <li><a href="../../inc_html/recruit.html">모십니다</a></li>
                                <li><a href="../../inc_html/sponsor.html">후원회원</a></li>
                            </ul>
                        </li>
                    </ul>
                    <div class="bar"></div>
                </div>
            <?}?>
            
            <div class="title">
                <?=$title?>
            </div>
        </div>
        <div class="section" id="section1">
            <div class="article">

            </div>
        </div>
        <div class="section" id="section2">
            <div class="article">
