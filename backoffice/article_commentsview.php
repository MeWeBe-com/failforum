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
$article_comments_view = new article_comments_view();

// Run the page
$article_comments_view->run();

// Setup login status
SetupLoginStatus();
SetClientVar("login", LoginStatus());

// Global Page Rendering event (in userfn*.php)
Page_Rendering();

// Page Rendering event
$article_comments_view->Page_Render();
?>
<?php include_once "header.php"; ?>
<?php if (!$article_comments_view->isExport()) { ?>
<script>
var farticle_commentsview, currentPageID;
loadjs.ready("head", function() {

	// Form object
	currentPageID = ew.PAGE_ID = "view";
	farticle_commentsview = currentForm = new ew.Form("farticle_commentsview", "view");
	loadjs.done("farticle_commentsview");
});
</script>
<script>
loadjs.ready("head", function() {

	// Client script
	// Write your client script here, no need to add script tags.

});
</script>
<?php } ?>
<?php if (!$article_comments_view->isExport()) { ?>
<div class="btn-toolbar ew-toolbar">
<?php $article_comments_view->ExportOptions->render("body") ?>
<?php $article_comments_view->OtherOptions->render("body") ?>
<div class="clearfix"></div>
</div>
<?php } ?>
<?php $article_comments_view->showPageHeader(); ?>
<?php
$article_comments_view->showMessage();
?>
<form name="farticle_commentsview" id="farticle_commentsview" class="form-inline ew-form ew-view-form" action="<?php echo CurrentPageName() ?>" method="post">
<?php if ($Page->CheckToken) { ?>
<input type="hidden" name="<?php echo Config("TOKEN_NAME") ?>" value="<?php echo $Page->Token ?>">
<?php } ?>
<input type="hidden" name="t" value="article_comments">
<input type="hidden" name="modal" value="<?php echo (int)$article_comments_view->IsModal ?>">
<table class="table table-striped table-sm ew-view-table">
<?php if ($article_comments_view->comment_id->Visible) { // comment_id ?>
	<tr id="r_comment_id">
		<td class="<?php echo $article_comments_view->TableLeftColumnClass ?>"><span id="elh_article_comments_comment_id"><?php echo $article_comments_view->comment_id->caption() ?></span></td>
		<td data-name="comment_id" <?php echo $article_comments_view->comment_id->cellAttributes() ?>>
<span id="el_article_comments_comment_id">
<span<?php echo $article_comments_view->comment_id->viewAttributes() ?>><?php echo $article_comments_view->comment_id->getViewValue() ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($article_comments_view->category_id->Visible) { // category_id ?>
	<tr id="r_category_id">
		<td class="<?php echo $article_comments_view->TableLeftColumnClass ?>"><span id="elh_article_comments_category_id"><?php echo $article_comments_view->category_id->caption() ?></span></td>
		<td data-name="category_id" <?php echo $article_comments_view->category_id->cellAttributes() ?>>
<span id="el_article_comments_category_id">
<span<?php echo $article_comments_view->category_id->viewAttributes() ?>><?php echo $article_comments_view->category_id->getViewValue() ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($article_comments_view->name->Visible) { // name ?>
	<tr id="r_name">
		<td class="<?php echo $article_comments_view->TableLeftColumnClass ?>"><span id="elh_article_comments_name"><?php echo $article_comments_view->name->caption() ?></span></td>
		<td data-name="name" <?php echo $article_comments_view->name->cellAttributes() ?>>
<span id="el_article_comments_name">
<span<?php echo $article_comments_view->name->viewAttributes() ?>><?php echo $article_comments_view->name->getViewValue() ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($article_comments_view->_email->Visible) { // email ?>
	<tr id="r__email">
		<td class="<?php echo $article_comments_view->TableLeftColumnClass ?>"><span id="elh_article_comments__email"><?php echo $article_comments_view->_email->caption() ?></span></td>
		<td data-name="_email" <?php echo $article_comments_view->_email->cellAttributes() ?>>
<span id="el_article_comments__email">
<span<?php echo $article_comments_view->_email->viewAttributes() ?>><?php echo $article_comments_view->_email->getViewValue() ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($article_comments_view->title->Visible) { // title ?>
	<tr id="r_title">
		<td class="<?php echo $article_comments_view->TableLeftColumnClass ?>"><span id="elh_article_comments_title"><?php echo $article_comments_view->title->caption() ?></span></td>
		<td data-name="title" <?php echo $article_comments_view->title->cellAttributes() ?>>
<span id="el_article_comments_title">
<span<?php echo $article_comments_view->title->viewAttributes() ?>><?php echo $article_comments_view->title->getViewValue() ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($article_comments_view->comment_status->Visible) { // comment_status ?>
	<tr id="r_comment_status">
		<td class="<?php echo $article_comments_view->TableLeftColumnClass ?>"><span id="elh_article_comments_comment_status"><?php echo $article_comments_view->comment_status->caption() ?></span></td>
		<td data-name="comment_status" <?php echo $article_comments_view->comment_status->cellAttributes() ?>>
<span id="el_article_comments_comment_status">
<span<?php echo $article_comments_view->comment_status->viewAttributes() ?>><?php echo $article_comments_view->comment_status->getViewValue() ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($article_comments_view->comment_text->Visible) { // comment_text ?>
	<tr id="r_comment_text">
		<td class="<?php echo $article_comments_view->TableLeftColumnClass ?>"><span id="elh_article_comments_comment_text"><?php echo $article_comments_view->comment_text->caption() ?></span></td>
		<td data-name="comment_text" <?php echo $article_comments_view->comment_text->cellAttributes() ?>>
<span id="el_article_comments_comment_text">
<span<?php echo $article_comments_view->comment_text->viewAttributes() ?>><?php echo $article_comments_view->comment_text->getViewValue() ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($article_comments_view->comment_created->Visible) { // comment_created ?>
	<tr id="r_comment_created">
		<td class="<?php echo $article_comments_view->TableLeftColumnClass ?>"><span id="elh_article_comments_comment_created"><?php echo $article_comments_view->comment_created->caption() ?></span></td>
		<td data-name="comment_created" <?php echo $article_comments_view->comment_created->cellAttributes() ?>>
<span id="el_article_comments_comment_created">
<span<?php echo $article_comments_view->comment_created->viewAttributes() ?>><?php echo $article_comments_view->comment_created->getViewValue() ?></span>
</span>
</td>
	</tr>
<?php } ?>
</table>
</form>
<?php
$article_comments_view->showPageFooter();
if (Config("DEBUG"))
	echo GetDebugMessage();
?>
<?php if (!$article_comments_view->isExport()) { ?>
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
$article_comments_view->terminate();
?>