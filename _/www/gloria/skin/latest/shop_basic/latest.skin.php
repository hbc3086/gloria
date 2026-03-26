<?php
if (!defined('_GNUBOARD_')) exit; // 개별 페이지 접근 불가
include_once(G5_LIB_PATH.'/thumbnail.lib.php');

// add_stylesheet('css 구문', 출력순서); 숫자가 작을 수록 먼저 출력됨
add_stylesheet('<link rel="stylesheet" href="'.$latest_skin_url.'/style.css">', 0);
$thumb_width = 260;
$thumb_height = 378;
$list_count = (is_array($list) && $list) ? count($list) : 0;
$status = Array("0" => "접수", "1" => "진행중", "2" => "마감", "3" => "종료", "4" => "대기");
?>


		<?php
		for ($i=0; $i<$list_count; $i++) {
			$thumb = get_list_thumbnail($bo_table, $list[$i]['wr_id'], $thumb_width, $thumb_height, false, true);

			if($thumb['src']) {
				$img = $thumb['src'];
			} else {
				$img = G5_IMG_URL.'/no_img.png';
				$thumb['alt'] = '이미지가 없습니다.';
			}
			$img_content = '<img src="'.$img.'" alt="'.$thumb['alt'].'" >';
			$wr_href = get_pretty_url($bo_table, $list[$i]['wr_id']);

			if ($list[$i]['is_notice'])
				$list[$i]['subject'] = "<strong>".$list[$i]['subject']."</strong>";

		?>
			<div>
				<div class="list_thumb">
					<a href="<?php echo $wr_href; ?>" class="">
					<?php echo run_replace('thumb_image_tag', $img_content, $thumb); ?>
					</a>
				</div>
				<div class="list_wrap tbox">
					<?php if($list[$i]['ca_name']){ ?><p class="txt01"><?php echo $list[$i]['ca_name'];?></p><?php } ?>
					<p class="txt02 subject">
						<a href="<?php echo $wr_href; ?>" class=""><?php echo $list[$i]['subject']; ?></a>
					</p>
					<div class="list_cate style0<?php echo $list[$i]['wr_1'];?>"><?php echo $status[$list[$i]['wr_1']];?></div>
		            <ul class="list_info">
						<li class="con"><?php echo cut_str(strip_tags($list[$i]['wr_content']), 30, "..."); ?></li>
<!-- 						<li class="date"><?php echo $list[$i]['datetime'] ?></li> -->
		            </ul>
				</div>

				<!-- <a href="<?php echo ($list[$i]['wr_link1'])?$list[$i]['wr_link1']:$wr_href; ?>" target="_blank">자세히보기</a> -->

			</div>
		<?php }  ?>
	<?php if(!$list_count) { ?>
	<div class="post-none">등록된 글이 없습니다.</div>
	<?php } ?>
   <!--  <a href="<?php echo get_pretty_url($bo_table); ?>" class="lt_more"><span class="sound_only"><?php echo $bo_subject ?></span>더보기</a> -->
