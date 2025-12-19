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
$article_like_view = new article_like_view();

// Run the page
$article_like_view->run();

// Setup login status
SetupLoginStatus();
SetClientVar("login", LoginStatus());

// Global Page Rendering event (in userfn*.php)
Page_Rendering();

// Page Rendering event
$article_like_view->Page_Render();
?>
<?php include_once "header.php"; ?>
<?php if (!$article_like_view->isExport()) { ?>
<script>
var farticle_likeview, currentPageID;
loadjs.ready("head", function() {

	// Form object
	currentPageID = ew.PAGE_ID = "view";
	farticle_likeview = currentForm = new ew.Form("farticle_likeview", "view");
	loadjs.done("farticle_likeview");
});
</script>
<script>
loadjs.ready("head", function() {

	// Client script
	// Write your client script here, no need to add script tags.

});
</script>
<?php } ?>
<?php if (!$article_like_view->isExport()) { ?>
<div class="btn-toolbar ew-toolbar">
<?php $article_like_view->ExportOptions->render("body") ?>
<?php $article_like_view->OtherOptions->render("body") ?>
<div class="clearfix"></div>
</div>
<?php } ?>
<?php $article_like_view->showPageHeader(); ?>
<?php
$article_like_view->showMessage();
?>
<form name="farticle_likeview" id="farticle_likeview" class="form-inline ew-form ew-view-form" action="<?php echo CurrentPageName() ?>" method="post">
<?php if ($Page->CheckToken) { ?>
<input type="hidden" name="<?php echo Config("TOKEN_NAME") ?>" value="<?php echo $Page->Token ?>">
<?php } ?>
<input type="hidden" name="t" value="article_like">
<input type="hidden" name="modal" value="<?php echo (int)$article_like_view->IsModal ?>">
<table class="table table-striped table-sm ew-view-table">
<?php if ($article_like_view->id->Visible) { // id ?>
	<tr id="r_id">
		<td class="<?php echo $article_like_view->TableLeftColumnClass ?>"><span id="elh_article_like_id"><?php echo $article_like_view->id->caption() ?></span></td>
		<td data-name="id" <?php echo $article_like_view->id->cellAttributes() ?>>
<span id="el_article_like_id">
<span<?php echo $article_like_view->id->viewAttributes() ?>><?php echo $article_like_view->id->getViewValue() ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($article_like_view->article_id->Visible) { // article_id ?>
	<tr id="r_article_id">
		<td class="<?php echo $article_like_view->TableLeftColumnClass ?>"><span id="elh_article_like_article_id"><?php echo $article_like_view->article_id->caption() ?></span></td>
		<td data-name="article_id" <?php echo $article_like_view->article_id->cellAttributes() ?>>
<span id="el_article_like_article_id">
<span<?php echo $article_like_view->article_id->viewAttributes() ?>><?php echo $article_like_view->article_id->getViewValue() ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($article_like_view->ip->Visible) { // ip ?>
	<tr id="r_ip">
		<td class="<?php echo $article_like_view->TableLeftColumnClass ?>"><span id="elh_article_like_ip"><?php echo $article_like_view->ip->caption() ?></span></td>
		<td data-name="ip" <?php echo $article_like_view->ip->cellAttributes() ?>>
<span id="el_article_like_ip">
<span<?php echo $article_like_view->ip->viewAttributes() ?>><?php echo $article_like_view->ip->getViewValue() ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($article_like_view->status->Visible) { // status ?>
	<tr id="r_status">
		<td class="<?php echo $article_like_view->TableLeftColumnClass ?>"><span id="elh_article_like_status"><?php echo $article_like_view->status->caption() ?></span></td>
		<td data-name="status" <?php echo $article_like_view->status->cellAttributes() ?>>
<span id="el_article_like_status">
<span<?php echo $article_like_view->status->viewAttributes() ?>><?php echo $article_like_view->status->getViewValue() ?></span>
</span>
</td>
	</tr>
<?php } ?>
</table>
</form>
<?php
$article_like_view->showPageFooter();
if (Config("DEBUG"))
	echo GetDebugMessage();
?>
<?php if (!$article_like_view->isExport()) { ?>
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
$article_like_view->terminate();
?>