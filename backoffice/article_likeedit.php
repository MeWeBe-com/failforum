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
$article_like_edit = new article_like_edit();

// Run the page
$article_like_edit->run();

// Setup login status
SetupLoginStatus();
SetClientVar("login", LoginStatus());

// Global Page Rendering event (in userfn*.php)
Page_Rendering();

// Page Rendering event
$article_like_edit->Page_Render();
?>
<?php include_once "header.php"; ?>
<script>
var farticle_likeedit, currentPageID;
loadjs.ready("head", function() {

	// Form object
	currentPageID = ew.PAGE_ID = "edit";
	farticle_likeedit = currentForm = new ew.Form("farticle_likeedit", "edit");

	// Validate form
	farticle_likeedit.validate = function() {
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
			<?php if ($article_like_edit->article_id->Required) { ?>
				elm = this.getElements("x" + infix + "_article_id");
				if (elm && !ew.isHidden(elm) && !ew.hasValue(elm))
					return this.onError(elm, "<?php echo JsEncode(str_replace("%s", $article_like_edit->article_id->caption(), $article_like_edit->article_id->RequiredErrorMessage)) ?>");
			<?php } ?>
			<?php if ($article_like_edit->ip->Required) { ?>
				elm = this.getElements("x" + infix + "_ip");
				if (elm && !ew.isHidden(elm) && !ew.hasValue(elm))
					return this.onError(elm, "<?php echo JsEncode(str_replace("%s", $article_like_edit->ip->caption(), $article_like_edit->ip->RequiredErrorMessage)) ?>");
			<?php } ?>
			<?php if ($article_like_edit->status->Required) { ?>
				elm = this.getElements("x" + infix + "_status");
				if (elm && !ew.isHidden(elm) && !ew.hasValue(elm))
					return this.onError(elm, "<?php echo JsEncode(str_replace("%s", $article_like_edit->status->caption(), $article_like_edit->status->RequiredErrorMessage)) ?>");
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
	farticle_likeedit.Form_CustomValidate = function(fobj) { // DO NOT CHANGE THIS LINE!

		// Your custom validation code here, return false if invalid.
		return true;
	}

	// Use JavaScript validation or not
	farticle_likeedit.validateRequired = <?php echo Config("CLIENT_VALIDATE") ? "true" : "false" ?>;

	// Dynamic selection lists
	farticle_likeedit.lists["x_article_id"] = <?php echo $article_like_edit->article_id->Lookup->toClientList($article_like_edit) ?>;
	farticle_likeedit.lists["x_article_id"].options = <?php echo JsonEncode($article_like_edit->article_id->lookupOptions()) ?>;
	farticle_likeedit.lists["x_status"] = <?php echo $article_like_edit->status->Lookup->toClientList($article_like_edit) ?>;
	farticle_likeedit.lists["x_status"].options = <?php echo JsonEncode($article_like_edit->status->options(FALSE, TRUE)) ?>;
	loadjs.done("farticle_likeedit");
});
</script>
<script>
loadjs.ready("head", function() {

	// Client script
	// Write your client script here, no need to add script tags.

});
</script>
<?php $article_like_edit->showPageHeader(); ?>
<?php
$article_like_edit->showMessage();
?>
<form name="farticle_likeedit" id="farticle_likeedit" class="<?php echo $article_like_edit->FormClassName ?>" action="<?php echo CurrentPageName() ?>" method="post">
<?php if ($Page->CheckToken) { ?>
<input type="hidden" name="<?php echo Config("TOKEN_NAME") ?>" value="<?php echo $Page->Token ?>">
<?php } ?>
<input type="hidden" name="t" value="article_like">
<input type="hidden" name="action" id="action" value="update">
<input type="hidden" name="modal" value="<?php echo (int)$article_like_edit->IsModal ?>">
<div class="ew-edit-div"><!-- page* -->
<?php if ($article_like_edit->article_id->Visible) { // article_id ?>
	<div id="r_article_id" class="form-group row">
		<label id="elh_article_like_article_id" for="x_article_id" class="<?php echo $article_like_edit->LeftColumnClass ?>"><?php echo $article_like_edit->article_id->caption() ?><?php echo $article_like_edit->article_id->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
		<div class="<?php echo $article_like_edit->RightColumnClass ?>"><div <?php echo $article_like_edit->article_id->cellAttributes() ?>>
<span id="el_article_like_article_id">
<div class="input-group">
	<select class="custom-select ew-custom-select" data-table="article_like" data-field="x_article_id" data-value-separator="<?php echo $article_like_edit->article_id->displayValueSeparatorAttribute() ?>" id="x_article_id" name="x_article_id"<?php echo $article_like_edit->article_id->editAttributes() ?>>
			<?php echo $article_like_edit->article_id->selectOptionListHtml("x_article_id") ?>
		</select>
</div>
<?php echo $article_like_edit->article_id->Lookup->getParamTag($article_like_edit, "p_x_article_id") ?>
</span>
<?php echo $article_like_edit->article_id->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($article_like_edit->ip->Visible) { // ip ?>
	<div id="r_ip" class="form-group row">
		<label id="elh_article_like_ip" for="x_ip" class="<?php echo $article_like_edit->LeftColumnClass ?>"><?php echo $article_like_edit->ip->caption() ?><?php echo $article_like_edit->ip->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
		<div class="<?php echo $article_like_edit->RightColumnClass ?>"><div <?php echo $article_like_edit->ip->cellAttributes() ?>>
<span id="el_article_like_ip">
<input type="text" data-table="article_like" data-field="x_ip" name="x_ip" id="x_ip" size="30" maxlength="255" placeholder="<?php echo HtmlEncode($article_like_edit->ip->getPlaceHolder()) ?>" value="<?php echo $article_like_edit->ip->EditValue ?>"<?php echo $article_like_edit->ip->editAttributes() ?>>
</span>
<?php echo $article_like_edit->ip->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($article_like_edit->status->Visible) { // status ?>
	<div id="r_status" class="form-group row">
		<label id="elh_article_like_status" for="x_status" class="<?php echo $article_like_edit->LeftColumnClass ?>"><?php echo $article_like_edit->status->caption() ?><?php echo $article_like_edit->status->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
		<div class="<?php echo $article_like_edit->RightColumnClass ?>"><div <?php echo $article_like_edit->status->cellAttributes() ?>>
<span id="el_article_like_status">
<div class="input-group">
	<select class="custom-select ew-custom-select" data-table="article_like" data-field="x_status" data-value-separator="<?php echo $article_like_edit->status->displayValueSeparatorAttribute() ?>" id="x_status" name="x_status"<?php echo $article_like_edit->status->editAttributes() ?>>
			<?php echo $article_like_edit->status->selectOptionListHtml("x_status") ?>
		</select>
</div>
</span>
<?php echo $article_like_edit->status->CustomMsg ?></div></div>
	</div>
<?php } ?>
</div><!-- /page* -->
	<input type="hidden" data-table="article_like" data-field="x_id" name="x_id" id="x_id" value="<?php echo HtmlEncode($article_like_edit->id->CurrentValue) ?>">
<?php if (!$article_like_edit->IsModal) { ?>
<div class="form-group row"><!-- buttons .form-group -->
	<div class="<?php echo $article_like_edit->OffsetColumnClass ?>"><!-- buttons offset -->
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit"><?php echo $Language->phrase("SaveBtn") ?></button>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" data-href="<?php echo $article_like_edit->getReturnUrl() ?>"><?php echo $Language->phrase("CancelBtn") ?></button>
	</div><!-- /buttons offset -->
</div><!-- /buttons .form-group -->
<?php } ?>
</form>
<?php
$article_like_edit->showPageFooter();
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
$article_like_edit->terminate();
?>