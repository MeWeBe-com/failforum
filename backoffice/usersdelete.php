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
$users_delete = new users_delete();

// Run the page
$users_delete->run();

// Setup login status
SetupLoginStatus();
SetClientVar("login", LoginStatus());

// Global Page Rendering event (in userfn*.php)
Page_Rendering();

// Page Rendering event
$users_delete->Page_Render();
?>
<?php include_once "header.php"; ?>
<script>
var fusersdelete, currentPageID;
loadjs.ready("head", function() {

	// Form object
	currentPageID = ew.PAGE_ID = "delete";
	fusersdelete = currentForm = new ew.Form("fusersdelete", "delete");
	loadjs.done("fusersdelete");
});
</script>
<script>
loadjs.ready("head", function() {

	// Client script
	// Write your client script here, no need to add script tags.

});
</script>
<?php $users_delete->showPageHeader(); ?>
<?php
$users_delete->showMessage();
?>
<form name="fusersdelete" id="fusersdelete" class="form-inline ew-form ew-delete-form" action="<?php echo CurrentPageName() ?>" method="post">
<?php if ($Page->CheckToken) { ?>
<input type="hidden" name="<?php echo Config("TOKEN_NAME") ?>" value="<?php echo $Page->Token ?>">
<?php } ?>
<input type="hidden" name="t" value="users">
<input type="hidden" name="action" id="action" value="delete">
<?php foreach ($users_delete->RecKeys as $key) { ?>
<?php $keyvalue = is_array($key) ? implode(Config("COMPOSITE_KEY_SEPARATOR"), $key) : $key; ?>
<input type="hidden" name="key_m[]" value="<?php echo HtmlEncode($keyvalue) ?>">
<?php } ?>
<div class="card ew-card ew-grid">
<div class="<?php echo ResponsiveTableClass() ?>card-body ew-grid-middle-panel">
<table class="table ew-table">
	<thead>
	<tr class="ew-table-header">
<?php if ($users_delete->first_name->Visible) { // first_name ?>
		<th class="<?php echo $users_delete->first_name->headerCellClass() ?>"><span id="elh_users_first_name" class="users_first_name"><?php echo $users_delete->first_name->caption() ?></span></th>
<?php } ?>
<?php if ($users_delete->last_name->Visible) { // last_name ?>
		<th class="<?php echo $users_delete->last_name->headerCellClass() ?>"><span id="elh_users_last_name" class="users_last_name"><?php echo $users_delete->last_name->caption() ?></span></th>
<?php } ?>
<?php if ($users_delete->user_alias->Visible) { // user_alias ?>
		<th class="<?php echo $users_delete->user_alias->headerCellClass() ?>"><span id="elh_users_user_alias" class="users_user_alias"><?php echo $users_delete->user_alias->caption() ?></span></th>
<?php } ?>
<?php if ($users_delete->user_email->Visible) { // user_email ?>
		<th class="<?php echo $users_delete->user_email->headerCellClass() ?>"><span id="elh_users_user_email" class="users_user_email"><?php echo $users_delete->user_email->caption() ?></span></th>
<?php } ?>
<?php if ($users_delete->password->Visible) { // password ?>
		<th class="<?php echo $users_delete->password->headerCellClass() ?>"><span id="elh_users_password" class="users_password"><?php echo $users_delete->password->caption() ?></span></th>
<?php } ?>
	</tr>
	</thead>
	<tbody>
<?php
$users_delete->RecordCount = 0;
$i = 0;
while (!$users_delete->Recordset->EOF) {
	$users_delete->RecordCount++;
	$users_delete->RowCount++;

	// Set row properties
	$users->resetAttributes();
	$users->RowType = ROWTYPE_VIEW; // View

	// Get the field contents
	$users_delete->loadRowValues($users_delete->Recordset);

	// Render row
	$users_delete->renderRow();
?>
	<tr <?php echo $users->rowAttributes() ?>>
<?php if ($users_delete->first_name->Visible) { // first_name ?>
		<td <?php echo $users_delete->first_name->cellAttributes() ?>>
<span id="el<?php echo $users_delete->RowCount ?>_users_first_name" class="users_first_name">
<span<?php echo $users_delete->first_name->viewAttributes() ?>><?php echo $users_delete->first_name->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($users_delete->last_name->Visible) { // last_name ?>
		<td <?php echo $users_delete->last_name->cellAttributes() ?>>
<span id="el<?php echo $users_delete->RowCount ?>_users_last_name" class="users_last_name">
<span<?php echo $users_delete->last_name->viewAttributes() ?>><?php echo $users_delete->last_name->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($users_delete->user_alias->Visible) { // user_alias ?>
		<td <?php echo $users_delete->user_alias->cellAttributes() ?>>
<span id="el<?php echo $users_delete->RowCount ?>_users_user_alias" class="users_user_alias">
<span<?php echo $users_delete->user_alias->viewAttributes() ?>><?php echo $users_delete->user_alias->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($users_delete->user_email->Visible) { // user_email ?>
		<td <?php echo $users_delete->user_email->cellAttributes() ?>>
<span id="el<?php echo $users_delete->RowCount ?>_users_user_email" class="users_user_email">
<span<?php echo $users_delete->user_email->viewAttributes() ?>><?php echo $users_delete->user_email->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($users_delete->password->Visible) { // password ?>
		<td <?php echo $users_delete->password->cellAttributes() ?>>
<span id="el<?php echo $users_delete->RowCount ?>_users_password" class="users_password">
<span<?php echo $users_delete->password->viewAttributes() ?>><?php echo $users_delete->password->getViewValue() ?></span>
</span>
</td>
<?php } ?>
	</tr>
<?php
	$users_delete->Recordset->moveNext();
}
$users_delete->Recordset->close();
?>
</tbody>
</table>
</div>
</div>
<div>
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit"><?php echo $Language->phrase("DeleteBtn") ?></button>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" data-href="<?php echo $users_delete->getReturnUrl() ?>"><?php echo $Language->phrase("CancelBtn") ?></button>
</div>
</form>
<?php
$users_delete->showPageFooter();
if (Config("DEBUG"))
	echo GetDebugMessage();
?>
<script>
loadjs.ready("load", function() {

	// Startup script
	// Write your table-specific startup script here
	// console.log("page loaded");

});
</script>
<?php include_once "footer.php"; ?>
<?php
$users_delete->terminate();
?>