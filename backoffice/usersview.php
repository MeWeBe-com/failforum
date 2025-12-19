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
$users_view = new users_view();

// Run the page
$users_view->run();

// Setup login status
SetupLoginStatus();
SetClientVar("login", LoginStatus());

// Global Page Rendering event (in userfn*.php)
Page_Rendering();

// Page Rendering event
$users_view->Page_Render();
?>
<?php include_once "header.php"; ?>
<?php if (!$users_view->isExport()) { ?>
<script>
var fusersview, currentPageID;
loadjs.ready("head", function() {

	// Form object
	currentPageID = ew.PAGE_ID = "view";
	fusersview = currentForm = new ew.Form("fusersview", "view");
	loadjs.done("fusersview");
});
</script>
<script>
loadjs.ready("head", function() {

	// Client script
	// Write your client script here, no need to add script tags.

});
</script>
<?php } ?>
<?php if (!$users_view->isExport()) { ?>
<div class="btn-toolbar ew-toolbar">
<?php $users_view->ExportOptions->render("body") ?>
<?php $users_view->OtherOptions->render("body") ?>
<div class="clearfix"></div>
</div>
<?php } ?>
<?php $users_view->showPageHeader(); ?>
<?php
$users_view->showMessage();
?>
<form name="fusersview" id="fusersview" class="form-inline ew-form ew-view-form" action="<?php echo CurrentPageName() ?>" method="post">
<?php if ($Page->CheckToken) { ?>
<input type="hidden" name="<?php echo Config("TOKEN_NAME") ?>" value="<?php echo $Page->Token ?>">
<?php } ?>
<input type="hidden" name="t" value="users">
<input type="hidden" name="modal" value="<?php echo (int)$users_view->IsModal ?>">
<table class="table table-striped table-sm ew-view-table">
<?php if ($users_view->user_id->Visible) { // user_id ?>
	<tr id="r_user_id">
		<td class="<?php echo $users_view->TableLeftColumnClass ?>"><span id="elh_users_user_id"><?php echo $users_view->user_id->caption() ?></span></td>
		<td data-name="user_id" <?php echo $users_view->user_id->cellAttributes() ?>>
<span id="el_users_user_id">
<span<?php echo $users_view->user_id->viewAttributes() ?>><?php echo $users_view->user_id->getViewValue() ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($users_view->first_name->Visible) { // first_name ?>
	<tr id="r_first_name">
		<td class="<?php echo $users_view->TableLeftColumnClass ?>"><span id="elh_users_first_name"><?php echo $users_view->first_name->caption() ?></span></td>
		<td data-name="first_name" <?php echo $users_view->first_name->cellAttributes() ?>>
<span id="el_users_first_name">
<span<?php echo $users_view->first_name->viewAttributes() ?>><?php echo $users_view->first_name->getViewValue() ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($users_view->last_name->Visible) { // last_name ?>
	<tr id="r_last_name">
		<td class="<?php echo $users_view->TableLeftColumnClass ?>"><span id="elh_users_last_name"><?php echo $users_view->last_name->caption() ?></span></td>
		<td data-name="last_name" <?php echo $users_view->last_name->cellAttributes() ?>>
<span id="el_users_last_name">
<span<?php echo $users_view->last_name->viewAttributes() ?>><?php echo $users_view->last_name->getViewValue() ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($users_view->user_alias->Visible) { // user_alias ?>
	<tr id="r_user_alias">
		<td class="<?php echo $users_view->TableLeftColumnClass ?>"><span id="elh_users_user_alias"><?php echo $users_view->user_alias->caption() ?></span></td>
		<td data-name="user_alias" <?php echo $users_view->user_alias->cellAttributes() ?>>
<span id="el_users_user_alias">
<span<?php echo $users_view->user_alias->viewAttributes() ?>><?php echo $users_view->user_alias->getViewValue() ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($users_view->user_email->Visible) { // user_email ?>
	<tr id="r_user_email">
		<td class="<?php echo $users_view->TableLeftColumnClass ?>"><span id="elh_users_user_email"><?php echo $users_view->user_email->caption() ?></span></td>
		<td data-name="user_email" <?php echo $users_view->user_email->cellAttributes() ?>>
<span id="el_users_user_email">
<span<?php echo $users_view->user_email->viewAttributes() ?>><?php echo $users_view->user_email->getViewValue() ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($users_view->password->Visible) { // password ?>
	<tr id="r_password">
		<td class="<?php echo $users_view->TableLeftColumnClass ?>"><span id="elh_users_password"><?php echo $users_view->password->caption() ?></span></td>
		<td data-name="password" <?php echo $users_view->password->cellAttributes() ?>>
<span id="el_users_password">
<span<?php echo $users_view->password->viewAttributes() ?>><?php echo $users_view->password->getViewValue() ?></span>
</span>
</td>
	</tr>
<?php } ?>
</table>
</form>
<?php
$users_view->showPageFooter();
if (Config("DEBUG"))
	echo GetDebugMessage();
?>
<?php if (!$users_view->isExport()) { ?>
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
$users_view->terminate();
?>