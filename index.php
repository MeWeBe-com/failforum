<?php include('connection/config.php');
$db->set_charset("utf8");
include('slug.php');

$sql = "SELECT *  FROM `general`";
$general = mysqlFetchRow($sql); ?>

<!DOCTYPE html>
<html lang="en">

<head>
	<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title><?php echo $general['meta_title'] ?></title>

	<?php if (!empty($general['meta_keyword'])) { ?>
		<meta name="keywords" content="<?php echo $general['meta_keyword'] ?>">
	<?php }
	if (!empty($general['meta_description'])) { ?>
		<meta name="description" content="<?php echo $general['meta_description'] ?>">
	<?php } ?>
	<meta http-equiv="Content-type" content="text/html; charset=utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=0.6">

	<!-- Meta Description -->
	<meta name="description" content="Welcome to FailForum, a blogging platform where we post weekly articles across a variety of categories including News, Software, Movies, Gaming, and more. Join our affiliate program and showcase your products through dedicated blog posts. Explore blogs on topics like Home, Forums, Virus, China, Skin Care, Food, Comics, and Drawing. Stay updated with the latest trends and discussions." />


	<!-- Meta Keywords -->
	<meta name="keywords" content="FailForum, blogging website, weekly blogs, affiliate program, product blogs, news blogs, software blogs, movies, gaming, forums, virus, China, skin care, food, drawing, comics, people" />


	<!-- Twitter Meta Tags -->
	<meta name="twitter:card" content="summary_large_image">
	<meta name="twitter:title" content="FailForum - Weekly Blogs & Affiliate Programs">
	<meta name="twitter:description" content="Read the latest blogs every week on FailForum. Discover articles on news, software, gaming, and more. Join our affiliate program and promote your products through our blogging platform." />
	<meta name="twitter:image" content="https://www.failforum.net/img/logo/failforumlogo.png" />

	<!-- Facebook/Open Graph Meta Tags -->
	<meta property="og:type" content="website">
	<meta property="og:url" content="https://www.failforum.net/">
	<meta property="og:title" content="FailForum - Blogging Website with Affiliate Programs">
	<meta property="og:description" content="Explore FailForum's weekly blog posts covering diverse categories such as software, movies, skin care, and gaming. Join our affiliate program to feature your products." />
	<meta property="og:image" content="https://www.failforum.net/img/logo/failforumlogo.png">



	<link rel="icon" href="/img/favicon.ico" type="image/gif" sizes="16x16">

	<?php include('header.php');

	if (isset($_GET['page_no']) && $_GET['page_no'] != "") {
		$page_no = $_GET['page_no'];
	} else {
		$page_no = 1;
	}

	$total_records_per_page = 25;

	$offset = ($page_no - 1) * $total_records_per_page;
	$previous_page = $page_no - 1;
	$next_page = $page_no + 1;
	$adjacents = "2";

	$sql = "SELECT COUNT(*) As total_records FROM `articles` where status = 1";
	$total_records = mysqlFetchRow($sql);

	$total_records = $total_records['total_records'];
	$total_no_of_pages = ceil($total_records / $total_records_per_page);

	$second_last = $total_no_of_pages - 1;
	?>


	<div class="container">
		<div class="wrapper mt-20">
			<?php include('left-menu.php'); ?><div class="md-sde display-inline">

				<?php if (isset($_GET['moreinfohere'])) { ?>
					<h2 class="mb-10">Oops, Page Not Found!</h2>
				<?php } ?>



				<?php if (!empty($general['home_summary'])) { ?>
					<div class="thm-clr font-wgt-600 pb-5">
						<?php echo $general['home_summary']; ?>
					</div>

				<?php } ?>

				<?php $Query = "SELECT art.*,cat.category_name,sub.sub_category_name FROM `articles` as art 
								left join `sub_category` as sub on sub.sub_category_id =  art.sub_category_id 
								inner join `category` as cat on cat.category_id = art.category_id
								where art.status = 1
								order by article_id  desc
								LIMIT $offset, $total_records_per_page";
				$Articles = mysqlFetchRows($Query);

				foreach ($Articles as $art) {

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


				<ul class="pagination">
					<?php
					$pn = $page_no;
					$total_pages = $total_no_of_pages;

					/*$k = (($pn+4>$total_pages)?$total_pages-4:(($pn-4<1)?5:$pn));

                    $pagLink = "";
                    if($pn>=2){
                        echo "<li><a href='?page_no=1'> < </a></li>";
                    }
                    for ($i=-4; $i<=4; $i++) {
                    	    if($i >= 2){
	                            if($k+$i==$pn)
	                                $pagLink .= "<li class='active'><a href='?page_no=".($k+$i)."'>".($k+$i)."</a></li>";
	                            else
	                                $pagLink .= "<li><a href='?page_no=".($k+$i)."'>".($k+$i)."</a></li>";
	                        };
	                };
                    echo $pagLink;
                    if($pn<$total_pages){
                        echo "<li><a href='?page_no=".$total_pages."'> > </a></li>";
                    }*/

					if ($pn >= 2) {
						echo "<li><a href='?page_no=" . ($pn - 1) . "'>  Prev </a></li>";
					}

					for ($i = 1; $i <= $total_pages; $i++) {
						if ($i == $pn) {
							$pagLink .= "<li class = 'active'><a href='?page_no="
								. $i . "'>" . $i . " </a></li>";
						} else {
							$pagLink .= "<li><a href='?page_no=" . $i . "'>   
			                                                    " . $i . " </a></li>";
						}
					};
					echo $pagLink;

					if ($pn < $total_pages) {
						echo "<li><a href='?page_no=" . ($pn + 1) . "'>  Next </a></li>";
					}

					?>

				</ul>

			</div><?php include('commentside.php'); ?><?php include('ad.php'); ?>
		</div>
	</div>

	<?php include('footer.php'); ?>