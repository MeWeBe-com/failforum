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
$users_edit = new users_edit();

// Run the page
$users_edit->run();

// Setup login status
SetupLoginStatus();
SetClientVar("login", LoginStatus());

// Global Page Rendering event (in userfn*.php)
Page_Rendering();

// Page Rendering event
$users_edit->Page_Render();
?>
<?php include_once "header.php"; ?>
<script>
var fusersedit, currentPageID;
loadjs.ready("head", function() {

	// Form object
	currentPageID = ew.PAGE_ID = "edit";
	fusersedit = currentForm = new ew.Form("fusersedit", "edit");

	// Validate form
	fusersedit.validate = function() {
		if (!this.validateRequired)
			return true; // Ignore validation
		var $ = jQuery, fobj = this.getForm(), $fobj = $(fobj);
		if ($fobj.find("#confirm").val() == "confirm")
			return true;
		var elm, felm, uelm, addcnt = 0;
		var $k = $fobj.find("#" + this.formKeyCountName); // Get key_count
		var rowcnt = ($k[0]) ? parseInt($k.val(), 10) : 1;
		var startcnt = (rowcnt == 0) ? 0 : 1; // Check rowcnt == 0 => Inline-Add
		var gridinsert = ["insert", "gridinsert"].includes($fobj.find("#action").val()) && $k[0];
		for (var i = startcnt; i <= rowcnt; i++) {
			var infix = ($k[0]) ? String(i) : "";
			$fobj.data("rowindex", infix);
			<?php if ($users_edit->first_name->Required) { ?>
				elm = this.getElements("x" + infix + "_first_name");
				if (elm && !ew.isHidden(elm) && !ew.hasValue(elm))
					return this.onError(elm, "<?php echo JsEncode(str_replace("%s", $users_edit->first_name->caption(), $users_edit->first_name->RequiredErrorMessage)) ?>");
			<?php } ?>
			<?php if ($users_edit->last_name->Required) { ?>
				elm = this.getElements("x" + infix + "_last_name");
				if (elm && !ew.isHidden(elm) && !ew.hasValue(elm))
					return this.onError(elm, "<?php echo JsEncode(str_replace("%s", $users_edit->last_name->caption(), $users_edit->last_name->RequiredErrorMessage)) ?>");
			<?php } ?>
			<?php if ($users_edit->user_alias->Required) { ?>
				elm = this.getElements("x" + infix + "_user_alias");
				if (elm && !ew.isHidden(elm) && !ew.hasValue(elm))
					return this.onError(elm, "<?php echo JsEncode(str_replace("%s", $users_edit->user_alias->caption(), $users_edit->user_alias->RequiredErrorMessage)) ?>");
			<?php } ?>
			<?php if ($users_edit->user_email->Required) { ?>
				elm = this.getElements("x" + infix + "_user_email");
				if (elm && !ew.isHidden(elm) && !ew.hasValue(elm))
					return this.onError(elm, "<?php echo JsEncode(str_replace("%s", $users_edit->user_email->caption(), $users_edit->user_email->RequiredErrorMessage)) ?>");
			<?php } ?>
			<?php if ($users_edit->password->Required) { ?>
				elm = this.getElements("x" + infix + "_password");
				if (elm && !ew.isHidden(elm) && !ew.hasValue(elm))
					return this.onError(elm, "<?php echo JsEncode(str_replace("%s", $users_edit->password->caption(), $users_edit->password->RequiredErrorMessage)) ?>");
			<?php } ?>

				// Call Form_CustomValidate event
				if (!this.Form_CustomValidate(fobj))
					return false;
		}

		// Process detail forms
		var dfs = $fobj.find("input[name='detailpage']").get();
		for (var i = 0; i < dfs.length; i++) {
			var df = dfs[i], val = df.value;
			if (val && ew.forms[val])
				if (!ew.forms[val].validate())
					return false;
		}
		return true;
	}

	// Form_CustomValidate
	fusersedit.Form_CustomValidate = function(fobj) { // DO NOT CHANGE THIS LINE!

		// Your custom validation code here, return false if invalid.
		return true;
	}

	// Use JavaScript validation or not
	fusersedit.validateRequired = <?php echo Config("CLIENT_VALIDATE") ? "true" : "false" ?>;

	// Dynamic selection lists
	loadjs.done("fusersedit");
});
</script>
<script>
loadjs.ready("head", function() {

	// Client script
	// Write your client script here, no need to add script tags.

});
</script>
<?php $users_edit->showPageHeader(); ?>
<?php
$users_edit->showMessage();
?>
<form name="fusersedit" id="fusersedit" class="<?php echo $users_edit->FormClassName ?>" action="<?php echo CurrentPageName() ?>" method="post">
<?php if ($Page->CheckToken) { ?>
<input type="hidden" name="<?php echo Config("TOKEN_NAME") ?>" value="<?php echo $Page->Token ?>">
<?php } ?>
<input type="hidden" name="t" value="users">
<input type="hidden" name="action" id="action" value="update">
<input type="hidden" name="modal" value="<?php echo (int)$users_edit->IsModal ?>">
<div class="ew-edit-div"><!-- page* -->
<?php if ($users_edit->first_name->Visible) { // first_name ?>
	<div id="r_first_name" class="form-group row">
		<label id="elh_users_first_name" for="x_first_name" class="<?php echo $users_edit->LeftColumnClass ?>"><?php echo $users_edit->first_name->caption() ?><?php echo $users_edit->first_name->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
		<div class="<?php echo $users_edit->RightColumnClass ?>"><div <?php echo $users_edit->first_name->cellAttributes() ?>>
<span id="el_users_first_name">
<input type="text" data-table="users" data-field="x_first_name" name="x_first_name" id="x_first_name" size="30" maxlength="255" placeholder="<?php echo HtmlEncode($users_edit->first_name->getPlaceHolder()) ?>" value="<?php echo $users_edit->first_name->EditValue ?>"<?php echo $users_edit->first_name->editAttributes() ?>>
</span>
<?php echo $users_edit->first_name->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($users_edit->last_name->Visible) { // last_name ?>
	<div id="r_last_name" class="form-group row">
		<label id="elh_users_last_name" for="x_last_name" class="<?php echo $users_edit->LeftColumnClass ?>"><?php echo $users_edit->last_name->caption() ?><?php echo $users_edit->last_name->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
		<div class="<?php echo $users_edit->RightColumnClass ?>"><div <?php echo $users_edit->last_name->cellAttributes() ?>>
<span id="el_users_last_name">
<input type="text" data-table="users" data-field="x_last_name" name="x_last_name" id="x_last_name" size="30" maxlength="255" placeholder="<?php echo HtmlEncode($users_edit->last_name->getPlaceHolder()) ?>" value="<?php echo $users_edit->last_name->EditValue ?>"<?php echo $users_edit->last_name->editAttributes() ?>>
</span>
<?php echo $users_edit->last_name->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($users_edit->user_alias->Visible) { // user_alias ?>
	<div id="r_user_alias" class="form-group row">
		<label id="elh_users_user_alias" for="x_user_alias" class="<?php echo $users_edit->LeftColumnClass ?>"><?php echo $users_edit->user_alias->caption() ?><?php echo $users_edit->user_alias->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
		<div class="<?php echo $users_edit->RightColumnClass ?>"><div <?php echo $users_edit->user_alias->cellAttributes() ?>>
<span id="el_users_user_alias">
<input type="text" data-table="users" data-field="x_user_alias" name="x_user_alias" id="x_user_alias" size="30" maxlength="255" placeholder="<?php echo HtmlEncode($users_edit->user_alias->getPlaceHolder()) ?>" value="<?php echo $users_edit->user_alias->EditValue ?>"<?php echo $users_edit->user_alias->editAttributes() ?>>
</span>
<?php echo $users_edit->user_alias->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($users_edit->user_email->Visible) { // user_email ?>
	<div id="r_user_email" class="form-group row">
		<label id="elh_users_user_email" for="x_user_email" class="<?php echo $users_edit->LeftColumnClass ?>"><?php echo $users_edit->user_email->caption() ?><?php echo $users_edit->user_email->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
		<div class="<?php echo $users_edit->RightColumnClass ?>"><div <?php echo $users_edit->user_email->cellAttributes() ?>>
<span id="el_users_user_email">
<input type="text" data-table="users" data-field="x_user_email" name="x_user_email" id="x_user_email" size="30" maxlength="255" placeholder="<?php echo HtmlEncode($users_edit->user_email->getPlaceHolder()) ?>" value="<?php echo $users_edit->user_email->EditValue ?>"<?php echo $users_edit->user_email->editAttributes() ?>>
</span>
<?php echo $users_edit->user_email->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($users_edit->password->Visible) { // password ?>
	<div id="r_password" class="form-group row">
		<label id="elh_users_password" for="x_password" class="<?php echo $users_edit->LeftColumnClass ?>"><?php echo $users_edit->password->caption() ?><?php echo $users_edit->password->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
		<div class="<?php echo $users_edit->RightColumnClass ?>"><div <?php echo $users_edit->password->cellAttributes() ?>>
<span id="el_users_password">
<input type="text" data-table="users" data-field="x_password" name="x_password" id="x_password" size="30" maxlength="255" placeholder="<?php echo HtmlEncode($users_edit->password->getPlaceHolder()) ?>" value="<?php echo $users_edit->password->EditValue ?>"<?php echo $users_edit->password->editAttributes() ?>>
</span>
<?php echo $users_edit->password->CustomMsg ?></div></div>
	</div>
<?php } ?>
</div><!-- /page* -->
	<input type="hidden" data-table="users" data-field="x_user_id" name="x_user_id" id="x_user_id" value="<?php echo HtmlEncode($users_edit->user_id->CurrentValue) ?>">
<?php if (!$users_edit->IsModal) { ?>
<div class="form-group row"><!-- buttons .form-group -->
	<div class="<?php echo $users_edit->OffsetColumnClass ?>"><!-- buttons offset -->
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit"><?php echo $Language->phrase("SaveBtn") ?></button>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" data-href="<?php echo $users_edit->getReturnUrl() ?>"><?php echo $Language->phrase("CancelBtn") ?></button>
	</div><!-- /buttons offset -->
</div><!-- /buttons .form-group -->
<?php } ?>
</form>
<?php
$users_edit->showPageFooter();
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
$users_edit->terminate();
?>