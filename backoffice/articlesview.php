<?php
namespace PHPMaker2020\wachatradefinal;

// Autoload
include_once "autoload.php";

// Session
if (session_status() !== PHP_SESSION_ACTIVE)
	\Delight\Cookie\Session::start(Config("COOKIE_SAMESITE")); // Init session data

// Output buffering
ob_start();
?>
<?php

// Write header
WriteHeader(FALSE);

// Create page object
$articles_view = new articles_view();

// Run the page
$articles_view->run();

// Setup login status
SetupLoginStatus();
SetClientVar("login", LoginStatus());

// Global Page Rendering event (in userfn*.php)
Page_Rendering();

// Page Rendering event
$articles_view->Page_Render();
?>
<?php include_once "header.php"; ?>
<?php if (!$articles_view->isExport()) { ?>
<script>
var farticlesview, currentPageID;
loadjs.ready("head", function() {

	// Form object
	currentPageID = ew.PAGE_ID = "view";
	farticlesview = currentForm = new ew.Form("farticlesview", "view");
	loadjs.done("farticlesview");
});
</script>
<script>
loadjs.ready("head", function() {

	// Client script
	// Write your client script here, no need to add script tags.

});
</script>
<?php } ?>
<?php if (!$articles_view->isExport()) { ?>
<div class="btn-toolbar ew-toolbar">
<?php $articles_view->ExportOptions->render("body") ?>
<?php $articles_view->OtherOptions->render("body") ?>
<div class="clearfix"></div>
</div>
<?php } ?>
<?php $articles_view->showPageHeader(); ?>
<?php
$articles_view->showMessage();
?>
<form name="farticlesview" id="farticlesview" class="form-inline ew-form ew-view-form" action="<?php echo CurrentPageName() ?>" method="post">
<?php if ($Page->CheckToken) { ?>
<input type="hidden" name="<?php echo Config("TOKEN_NAME") ?>" value="<?php echo $Page->Token ?>">
<?php } ?>
<input type="hidden" name="t" value="articles">
<input type="hidden" name="modal" value="<?php echo (int)$articles_view->IsModal ?>">
<table class="table table-striped table-sm ew-view-table">
<?php if ($articles_view->article_id->Visible) { // article_id ?>
	<tr id="r_article_id">
		<td class="<?php echo $articles_view->TableLeftColumnClass ?>"><span id="elh_articles_article_id"><?php echo $articles_view->article_id->caption() ?></span></td>
		<td data-name="article_id" <?php echo $articles_view->article_id->cellAttributes() ?>>
<span id="el_articles_article_id">
<span<?php echo $articles_view->article_id->viewAttributes() ?>><?php echo $articles_view->article_id->getViewValue() ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($articles_view->meta_title->Visible) { // meta_title ?>
	<tr id="r_meta_title">
		<td class="<?php echo $articles_view->TableLeftColumnClass ?>"><span id="elh_articles_meta_title"><?php echo $articles_view->meta_title->caption() ?></span></td>
		<td data-name="meta_title" <?php echo $articles_view->meta_title->cellAttributes() ?>>
<span id="el_articles_meta_title">
<span<?php echo $articles_view->meta_title->viewAttributes() ?>><?php echo $articles_view->meta_title->getViewValue() ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($articles_view->meta_keyword->Visible) { // meta_keyword ?>
	<tr id="r_meta_keyword">
		<td class="<?php echo $articles_view->TableLeftColumnClass ?>"><span id="elh_articles_meta_keyword"><?php echo $articles_view->meta_keyword->caption() ?></span></td>
		<td data-name="meta_keyword" <?php echo $articles_view->meta_keyword->cellAttributes() ?>>
<span id="el_articles_meta_keyword">
<span<?php echo $articles_view->meta_keyword->viewAttributes() ?>><?php echo $articles_view->meta_keyword->getViewValue() ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($articles_view->meta_description->Visible) { // meta_description ?>
	<tr id="r_meta_description">
		<td class="<?php echo $articles_view->TableLeftColumnClass ?>"><span id="elh_articles_meta_description"><?php echo $articles_view->meta_description->caption() ?></span></td>
		<td data-name="meta_description" <?php echo $articles_view->meta_description->cellAttributes() ?>>
<span id="el_articles_meta_description">
<span<?php echo $articles_view->meta_description->viewAttributes() ?>><?php echo $articles_view->meta_description->getViewValue() ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($articles_view->source->Visible) { // source ?>
	<tr id="r_source">
		<td class="<?php echo $articles_view->TableLeftColumnClass ?>"><span id="elh_articles_source"><?php echo $articles_view->source->caption() ?></span></td>
		<td data-name="source" <?php echo $articles_view->source->cellAttributes() ?>>
<span id="el_articles_source">
<span<?php echo $articles_view->source->viewAttributes() ?>><?php echo $articles_view->source->getViewValue() ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($articles_view->category_id->Visible) { // category_id ?>
	<tr id="r_category_id">
		<td class="<?php echo $articles_view->TableLeftColumnClass ?>"><span id="elh_articles_category_id"><?php echo $articles_view->category_id->caption() ?></span></td>
		<td data-name="category_id" <?php echo $articles_view->category_id->cellAttributes() ?>>
<span id="el_articles_category_id">
<span<?php echo $articles_view->category_id->viewAttributes() ?>><?php echo $articles_view->category_id->getViewValue() ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($articles_view->sub_category_id->Visible) { // sub_category_id ?>
	<tr id="r_sub_category_id">
		<td class="<?php echo $articles_view->TableLeftColumnClass ?>"><span id="elh_articles_sub_category_id"><?php echo $articles_view->sub_category_id->caption() ?></span></td>
		<td data-name="sub_category_id" <?php echo $articles_view->sub_category_id->cellAttributes() ?>>
<span id="el_articles_sub_category_id">
<span<?php echo $articles_view->sub_category_id->viewAttributes() ?>><?php echo $articles_view->sub_category_id->getViewValue() ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($articles_view->title->Visible) { // title ?>
	<tr id="r_title">
		<td class="<?php echo $articles_view->TableLeftColumnClass ?>"><span id="elh_articles_title"><?php echo $articles_view->title->caption() ?></span></td>
		<td data-name="title" <?php echo $articles_view->title->cellAttributes() ?>>
<span id="el_articles_title">
<span<?php echo $articles_view->title->viewAttributes() ?>><?php echo $articles_view->title->getViewValue() ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($articles_view->short_description->Visible) { // short_description ?>
	<tr id="r_short_description">
		<td class="<?php echo $articles_view->TableLeftColumnClass ?>"><span id="elh_articles_short_description"><?php echo $articles_view->short_description->caption() ?></span></td>
		<td data-name="short_description" <?php echo $articles_view->short_description->cellAttributes() ?>>
<span id="el_articles_short_description">
<span<?php echo $articles_view->short_description->viewAttributes() ?>><?php echo $articles_view->short_description->getViewValue() ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($articles_view->description->Visible) { // description ?>
	<tr id="r_description">
		<td class="<?php echo $articles_view->TableLeftColumnClass ?>"><span id="elh_articles_description"><?php echo $articles_view->description->caption() ?></span></td>
		<td data-name="description" <?php echo $articles_view->description->cellAttributes() ?>>
<span id="el_articles_description">
<span<?php echo $articles_view->description->viewAttributes() ?>><?php echo $articles_view->description->getViewValue() ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($articles_view->feature_img->Visible) { // feature_img ?>
	<tr id="r_feature_img">
		<td class="<?php echo $articles_view->TableLeftColumnClass ?>"><span id="elh_articles_feature_img"><?php echo $articles_view->feature_img->caption() ?></span></td>
		<td data-name="feature_img" <?php echo $articles_view->feature_img->cellAttributes() ?>>
<span id="el_articles_feature_img">
<span<?php echo $articles_view->feature_img->viewAttributes() ?>><?php echo GetFileViewTag($articles_view->feature_img, $articles_view->feature_img->getViewValue(), FALSE) ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($articles_view->created_at->Visible) { // created_at ?>
	<tr id="r_created_at">
		<td class="<?php echo $articles_view->TableLeftColumnClass ?>"><span id="elh_articles_created_at"><?php echo $articles_view->created_at->caption() ?></span></td>
		<td data-name="created_at" <?php echo $articles_view->created_at->cellAttributes() ?>>
<span id="el_articles_created_at">
<span<?php echo $articles_view->created_at->viewAttributes() ?>><?php echo $articles_view->created_at->getViewValue() ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($articles_view->status->Visible) { // status ?>
	<tr id="r_status">
		<td class="<?php echo $articles_view->TableLeftColumnClass ?>"><span id="elh_articles_status"><?php echo $articles_view->status->caption() ?></span></td>
		<td data-name="status" <?php echo $articles_view->status->cellAttributes() ?>>
<span id="el_articles_status">
<span<?php echo $articles_view->status->viewAttributes() ?>><?php echo $articles_view->status->getViewValue() ?></span>
</span>
</td>
	</tr>
<?php } ?>
</table>
</form>
<?php
$articles_view->showPageFooter();
if (Config("DEBUG"))
	echo GetDebugMessage();
?>
<?php if (!$articles_view->isExport()) { ?>
<script>
loadjs.ready("load", function() {

	// Startup script
	// Write your table-specific startup script here
	// console.log("page loaded");

});
</script>
<?php } ?>
<?php include_once "footer.php"; ?>
<?php
$articles_view->terminate();
?>