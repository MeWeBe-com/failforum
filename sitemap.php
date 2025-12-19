<?php header ("Content-Type:text/xml"); 
include('connection/config.php');

?>


<?php echo "<urlset>";?>
	<url>
		<loc>https://www.failforum.net/</loc>
		<lastmod><?php echo date('Y-m-d');?></lastmod>
		<changefreq>daily</changefreq>
		<priority>1.0</priority>
	</url>

	<?php $Query = "SELECT * FROM `category` order by order_id asc ";
			$Categories = mysqlFetchRows($Query);
			?>

			<?php foreach($Categories as $cat){ ?>
		<url>
			<loc>
				https://www.failforum.net/category/<?php echo slug($cat['category_name']);?>/
			</loc>
			<lastmod>
				<?php echo date('Y-m-d');?>
					
				</lastmod>
			<changefreq>
				daily
			</changefreq>
			<priority>
				0.9
			</priority>
		</url>

	<?php } ?>

	<?php 

	if (isset($_GET['limit']) && $_GET['limit'] != "") {
    	$page_no = $_GET['limit'];
    	 $total_records_per_page = 50 ;
    } else {
        $page_no = 1;
        $total_records_per_page = 1 ;
    }
   
    $offset = ($page_no-1) * $total_records_per_page;
	$previous_page = $page_no - 1;
	$next_page = $page_no + 1;
	$adjacents = "2";

	$sql = "SELECT COUNT(*) As total_records FROM `articles` as art 
			  left join `sub_category` as sub on sub.sub_category_id =  art.sub_category_id 
			  inner join `category` as cat on cat.category_id = art.category_id";
	$total_records = mysqlFetchRow($sql);


	$total_records = $total_records['total_records'];
	$total_no_of_pages = ceil($total_records / $total_records_per_page);

	$second_last = $total_no_of_pages - 1; ?>

			  <?php if($total_records_per_page == 1){

			  	$Query = "SELECT art.*,cat.category_name,sub.sub_category_name FROM `articles` as art 
			  left join `sub_category` as sub on sub.sub_category_id =  art.sub_category_id 
			  inner join `category` as cat on cat.category_id = art.category_id order by art.article_id desc";

			  }else{

			  	$Query = "SELECT art.*,cat.category_name,sub.sub_category_name FROM `articles` as art 
			  left join `sub_category` as sub on sub.sub_category_id =  art.sub_category_id 
			  inner join `category` as cat on cat.category_id = art.category_id
			  order by art.article_id desc
			  LIMIT $offset, $total_records_per_page";

			  }

			$articles = mysqlFetchRows($Query);
			?>

			<?php foreach($articles as $art){ ?>
		<url>
			<loc>https://www.failforum.net/article/<?php echo slug($art['category_name']).'/'; if(!empty($art['sub_category_name'])){ echo slug($art['sub_category_name']).'/' ; } ?><?php echo $art['slug']; ?></loc>
			<lastmod><?php echo date('Y-m-d');?></lastmod>
			<changefreq>daily</changefreq>
			<priority>0.8</priority>
		</url>

	<?php } ?>


<?php echo "</urlset>";?>