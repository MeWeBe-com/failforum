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
$sub_category_view = new sub_category_view();

// Run the page
$sub_category_view->run();

// Setup login status
SetupLoginStatus();
SetClientVar("login", LoginStatus());

// Global Page Rendering event (in userfn*.php)
Page_Rendering();

// Page Rendering event
$sub_category_view->Page_Render();
?>
<?php include_once "header.php"; ?>
<?php if (!$sub_category_view->isExport()) { ?>
<script>
var fsub_categoryview, currentPageID;
loadjs.ready("head", function() {

	// Form object
	currentPageID = ew.PAGE_ID = "view";
	fsub_categoryview = currentForm = new ew.Form("fsub_categoryview", "view");
	loadjs.done("fsub_categoryview");
});
</script>
<script>
loadjs.ready("head", function() {

	// Client script
	// Write your client script here, no need to add script tags.

});
</script>
<?php } ?>
<?php if (!$sub_category_view->isExport()) { ?>
<div class="btn-toolbar ew-toolbar">
<?php $sub_category_view->ExportOptions->render("body") ?>
<?php $sub_category_view->OtherOptions->render("body") ?>
<div class="clearfix"></div>
</div>
<?php } ?>
<?php $sub_category_view->showPageHeader(); ?>
<?php
$sub_category_view->showMessage();
?>
<form name="fsub_categoryview" id="fsub_categoryview" class="form-inline ew-form ew-view-form" action="<?php echo CurrentPageName() ?>" method="post">
<?php if ($Page->CheckToken) { ?>
<input type="hidden" name="<?php echo Config("TOKEN_NAME") ?>" value="<?php echo $Page->Token ?>">
<?php } ?>
<input type="hidden" name="t" value="sub_category">
<input type="hidden" name="modal" value="<?php echo (int)$sub_category_view->IsModal ?>">
<table class="table table-striped table-sm ew-view-table">
<?php if ($sub_category_view->sub_category_id->Visible) { // sub_category_id ?>
	<tr id="r_sub_category_id">
		<td class="<?php echo $sub_category_view->TableLeftColumnClass ?>"><span id="elh_sub_category_sub_category_id"><?php echo $sub_category_view->sub_category_id->caption() ?></span></td>
		<td data-name="sub_category_id" <?php echo $sub_category_view->sub_category_id->cellAttributes() ?>>
<span id="el_sub_category_sub_category_id">
<span<?php echo $sub_category_view->sub_category_id->viewAttributes() ?>><?php echo $sub_category_view->sub_category_id->getViewValue() ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($sub_category_view->meta_title->Visible) { // meta_title ?>
	<tr id="r_meta_title">
		<td class="<?php echo $sub_category_view->TableLeftColumnClass ?>"><span id="elh_sub_category_meta_title"><?php echo $sub_category_view->meta_title->caption() ?></span></td>
		<td data-name="meta_title" <?php echo $sub_category_view->meta_title->cellAttributes() ?>>
<span id="el_sub_category_meta_title">
<span<?php echo $sub_category_view->meta_title->viewAttributes() ?>><?php echo $sub_category_view->meta_title->getViewValue() ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($sub_category_view->meta_keyword->Visible) { // meta_keyword ?>
	<tr id="r_meta_keyword">
		<td class="<?php echo $sub_category_view->TableLeftColumnClass ?>"><span id="elh_sub_category_meta_keyword"><?php echo $sub_category_view->meta_keyword->caption() ?></span></td>
		<td data-name="meta_keyword" <?php echo $sub_category_view->meta_keyword->cellAttributes() ?>>
<span id="el_sub_category_meta_keyword">
<span<?php echo $sub_category_view->meta_keyword->viewAttributes() ?>><?php echo $sub_category_view->meta_keyword->getViewValue() ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($sub_category_view->meta_description->Visible) { // meta_description ?>
	<tr id="r_meta_description">
		<td class="<?php echo $sub_category_view->TableLeftColumnClass ?>"><span id="elh_sub_category_meta_description"><?php echo $sub_category_view->meta_description->caption() ?></span></td>
		<td data-name="meta_description" <?php echo $sub_category_view->meta_description->cellAttributes() ?>>
<span id="el_sub_category_meta_description">
<span<?php echo $sub_category_view->meta_description->viewAttributes() ?>><?php echo $sub_category_view->meta_description->getViewValue() ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($sub_category_view->category_id->Visible) { // category_id ?>
	<tr id="r_category_id">
		<td class="<?php echo $sub_category_view->TableLeftColumnClass ?>"><span id="elh_sub_category_category_id"><?php echo $sub_category_view->category_id->caption() ?></span></td>
		<td data-name="category_id" <?php echo $sub_category_view->category_id->cellAttributes() ?>>
<span id="el_sub_category_category_id">
<span<?php echo $sub_category_view->category_id->viewAttributes() ?>><?php echo $sub_category_view->category_id->getViewValue() ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($sub_category_view->sub_category_name->Visible) { // sub_category_name ?>
	<tr id="r_sub_category_name">
		<td class="<?php echo $sub_category_view->TableLeftColumnClass ?>"><span id="elh_sub_category_sub_category_name"><?php echo $sub_category_view->sub_category_name->caption() ?></span></td>
		<td data-name="sub_category_name" <?php echo $sub_category_view->sub_category_name->cellAttributes() ?>>
<span id="el_sub_category_sub_category_name">
<span<?php echo $sub_category_view->sub_category_name->viewAttributes() ?>><?php echo $sub_category_view->sub_category_name->getViewValue() ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($sub_category_view->order_id->Visible) { // order_id ?>
	<tr id="r_order_id">
		<td class="<?php echo $sub_category_view->TableLeftColumnClass ?>"><span id="elh_sub_category_order_id"><?php echo $sub_category_view->order_id->caption() ?></span></td>
		<td data-name="order_id" <?php echo $sub_category_view->order_id->cellAttributes() ?>>
<span id="el_sub_category_order_id">
<span<?php echo $sub_category_view->order_id->viewAttributes() ?>><?php echo $sub_category_view->order_id->getViewValue() ?></span>
</span>
</td>
	</tr>
<?php } ?>
</table>
</form>
<?php
$sub_category_view->showPageFooter();
if (Config("DEBUG"))
	echo GetDebugMessage();
?>
<?php if (!$sub_category_view->isExport()) { ?>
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
$sub_category_view->terminate();
?>