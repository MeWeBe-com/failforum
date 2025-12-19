<?php include('connection/config.php');
//$db->set_charset("utf8");
include('slug.php');

$sql = "SELECT *  FROM `general`";
$general = mysqlFetchRow($sql);  ?>


<?php $cat_name = $_GET['cat_name'];
$cat_name = str_replace("-", " ", $cat_name);
//$cat_name = str_replace("and", "&", $cat_name);


$Query = "SELECT category_id,category_description FROM `category` where category_name = '" . $cat_name . "'";
$Cat_id = mysqlFetchRows($Query);

// if (!$Cat_id[0]['category_id'] == 37 || !$Cat_id[0]['category_id'] == 38) {
// 	$db->set_charset("utf8");
// }

$category_id = $Cat_id[0]['category_id'];
$category_description = $Cat_id[0]['category_description'];

if (isset($_GET['sub_cat_name']) && $_GET['sub_cat_name'] != 'main') {
	$sub_cat_name = $_GET['sub_cat_name'];
	$sub_cat_name = str_replace("-", " ", $sub_cat_name);
	$sub_cat_name = str_replace("and", "&", $sub_cat_name);

	$sql = "SELECT sub_category_id FROM `sub_category` where sub_category_name = '" . $sub_cat_name . "' And category_id = " . $category_id . "";
	$Sub_Cat_id = mysqlFetchRows($sql);
	$Sub_Cat_id = $Sub_Cat_id[0]['sub_category_id'];

	$subSql = "And art.sub_category_id = '" . $Sub_Cat_id . "' ";
} else {
	$subSql = "And art.sub_category_id IS NULL";
}

if (isset($_GET['article'])) {

	$article = $_GET['article'];
}



$Query = "SELECT art.*,cat.category_name,sub.sub_category_name FROM `articles` as art 
					left join `sub_category` as sub on sub.sub_category_id =  art.sub_category_id 
					inner join `category` as cat on cat.category_id = art.category_id
					where art.slug = '" . $article . "' and art.category_id = '" . $category_id . "' " . $subSql . "
					";

$Article = mysqlFetchRow($Query);

$meta_title = $Article['meta_title'];
$meta_keyword = $Article['meta_keyword'];
$meta_description = $Article['meta_description'];


if (empty($Article)) {
	echo '<script type="text/javascript"> window.location = "/" </script>';
}


?>

<!DOCTYPE html>
<html lang="en">

<head>
	<?php if ($Article['article_id'] > 249) {
		$db->set_charset("utf8");

		$Article = mysqlFetchRow($Query);

		$meta_title = $Article['meta_title'];
		$meta_keyword = $Article['meta_keyword'];
		$meta_description = $Article['meta_description'];
	?>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
	<?php } ?>
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title><?php if (!empty($meta_title)) {
				echo $meta_title . ' - ';
			} else {
				echo $Article['title'] . ' - ';
			} ?><?php echo $general['meta_title'] ?></title>

	<?php if (!empty($meta_keyword)) { ?>
		<meta name="keywords" content="<?php echo $meta_keyword; ?>">
	<?php } ?>

	<meta name="description" content="<?php if (!empty($meta_description)) {
											echo ($meta_description);
										} else {
											echo substr_replace(strip_tags(($Article['description'])), "", 160);
										} ?>">

	<meta name="viewport" content="width=device-width, initial-scale=0.6">

	<link rel="icon" href="/img/favicon.ico" type="image/gif" sizes="16x16">

	<style>
		.aff_title {
			display: inline-block;
			padding: 12px 24px;
			background-color: #ff6600;
			color: #ffffff;
			font-weight: bold;
			text-decoration: none;
			border-radius: 8px;
			transition: background-color 0.3s ease, transform 0.2s ease;
			text-decoration: underline;
		}

		.aff_title:hover {
			background-color: #e65c00;
			transform: scale(1.05);
		}

		pre {
			white-space: pre-line !important;
		}
	</style>

	<?php include('header.php'); ?>


	<div class="container">
		<div class="wrapper mt-20">
			<?php include('left-menu.php'); ?><div class="md-sde display-inline">
				<div class="Description_box">
					<p class="thm-clr font-wgt-600">
						<?php echo ($category_description); ?>
					</p>
				</div>

				<?php
				$Query = "SELECT COUNT('status') as Likes FROM `article_like` where article_id = '" . $Article['article_id'] . "' ";
				$Likes = mysqlFetchRow($Query); ?>

				<div class="article pt-10 pb-10">
					<h2><?php echo ($Article['title']); //iconv('UTF-8', 'ISO-8859-1//IGNORE', $Article['title']); 
						?></h2>
					<span class="gry-clr"><?php $date = date_create($Article['created_at']);
											echo date_format($date, "d F Y"); ?><?php if (!empty($art['source'])) { ?> (<?php echo $Article['source']; ?>) <?php } ?>
					<span class="speech" id="like_<?php echo $Article['article_id']; ?>" onclick="heart(<?php echo $Article['article_id']; ?>)">
						&#x2764; <?php echo $Likes['Likes']; ?>
					</span>
					</span>
					<div>
						<img class="articleimginner" alt="<?php echo $Article['title']; ?>"
							src="/img/articleimg/<?php echo $Article['feature_img']; ?>" />
					</div>

					<div id="ArticleText" class="ArticleText">
						<span></span>
						<?php if (!empty($Article['description'])) { ?>
							<p>
								<?php //echo iconv('CP1252', 'ASCII//TRANSLIT', $Article['description']);
								?>

								<?php

								function convertBrToP($content)
								{
									// Replace multiple <br> tags with closing and opening <p> tags
									$content = preg_replace('/(<br\s*\/?>\s*){2,}/i', '</p><p>', $content);

									// Replace a single <br> tag with a <p> or <div> tag (or just wrap in <p>)
									$content = preg_replace('/<br\s*\/?>/i', '', $content);

									// Ensure content is wrapped with a <p> tag if not already wrapped
									$content = '<p>' . $content . '</p>';

									return $content;
								}
								$replacer_tag = array("<br /><br />", "<p>", "</p>");
								$text =  str_replace($replacer_tag, "", trim($Article['description']));
								$text =  str_replace("<br>", " ", $text);
								$text = convertBrToP($text);
								echo str_replace("<a href", "<a target='_blank' href", $text);
								//$text = iconv('UTF-8', 'ISO-8859-1//IGNORE', $Article['description']); 
								?>


							</p>
						<?php } else { ?>
							<p>
								<?php echo ($Article['short_description']); //iconv('UTF-8','ISO-8859-1//IGNORE', $Article['short_description']); 
								?>
							</p>
						<?php } ?>

					</div>


				</div>


				<h3>Related Articles:</h3>
				<?php 
				$db->set_charset("utf8");
				$RelatedQuery = "SELECT art.*,cat.category_name,sub.sub_category_name FROM `articles` as art 
								left join `sub_category` as sub on sub.sub_category_id =  art.sub_category_id 
								inner join `category` as cat on cat.category_id = art.category_id
								where art.status = 1 AND cat.category_id = $category_id
								order by rand() desc
								LIMIT 3";
				$RelatedArticles = mysqlFetchRows($RelatedQuery);
						
				foreach ($RelatedArticles as $art) {

					$Query = "SELECT COUNT('status') as Likes FROM `article_like` where article_id = '" . $art['article_id'] . "' ";
					$Likes = mysqlFetchRow($Query);
				?>

					<div class="article pt-10 pb-10">
						<h2><?php

							echo ucfirst(($art['title'])); ?></h2>
						<span class="gry-clr"><?php $date = date_create($art['created_at']);
												echo date_format($date, "d F Y"); ?><?php if (!empty($art['source'])) { ?> (<?php echo $art['source']; ?>) <?php } ?>

						<span id="like_<?php echo $art['article_id']; ?>" class="speech" onclick="heart(<?php echo $art['article_id']; ?>)">
							&#x2764; <?php echo $Likes['Likes']; ?>
						</span>

						</span>

						<?php if (!empty($art['description'])) {
							$articleURL = '/article/' . slug($art['category_name']);
							if (!empty($art['sub_category_name'])) {
								$articleURL = $articleURL . '/' . slug($art['sub_category_name']) . '/';
							}
							$articleURL  = $articleURL . '/' . $art['slug'];
						?>

							<div>
								<a href="<?php echo $articleURL; ?>">
									<img class="articleimg" alt="<?php echo ucfirst(($art['title'])); ?>" loading="lazy"
										src="/lib.php?path=img/articleimg/<?php echo $art['feature_img']; ?>&width=200&height=200" style="width: 170px;height: 170px;" />
								</a>

							</div>

							<p class="pt-10 pb-10 font-wgt-600">
								<a href="<?php echo $articleURL; ?>" style="color: black;">
									<?php

									echo strip_tags($art['short_description']);
									//echo utf8_encode($art['short_description']); 
									?>

									<span class="thm-clr">
										Read More
									</span>
								</a>

							</p>
						<?php } ?>

					</div>

				<?php } ?>





			</div><?php include('commentside.php'); ?><?php include('ad.php'); ?>
		</div>
	</div>

	<script>
		setTimeout(() => {
			document.querySelectorAll('p').forEach(function(paragraph) {
				if (paragraph.textContent.trim() === '') {
					paragraph.style.display = 'none';
				}
			});
		}, 250)
	</script>
	<?php include('footer.php'); ?>