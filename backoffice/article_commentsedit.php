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
$article_comments_edit = new article_comments_edit();

// Run the page
$article_comments_edit->run();

// Setup login status
SetupLoginStatus();
SetClientVar("login", LoginStatus());

// Global Page Rendering event (in userfn*.php)
Page_Rendering();

// Page Rendering event
$article_comments_edit->Page_Render();
?>
<?php include_once "header.php"; ?>
<script>
var farticle_commentsedit, currentPageID;
loadjs.ready("head", function() {

	// Form object
	currentPageID = ew.PAGE_ID = "edit";
	farticle_commentsedit = currentForm = new ew.Form("farticle_commentsedit", "edit");

	// Validate form
	farticle_commentsedit.validate = function() {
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
			<?php if ($article_comments_edit->category_id->Required) { ?>
				elm = this.getElements("x" + infix + "_category_id");
				if (elm && !ew.isHidden(elm) && !ew.hasValue(elm))
					return this.onError(elm, "<?php echo JsEncode(str_replace("%s", $article_comments_edit->category_id->caption(), $article_comments_edit->category_id->RequiredErrorMessage)) ?>");
			<?php } ?>
			<?php if ($article_comments_edit->name->Required) { ?>
				elm = this.getElements("x" + infix + "_name");
				if (elm && !ew.isHidden(elm) && !ew.hasValue(elm))
					return this.onError(elm, "<?php echo JsEncode(str_replace("%s", $article_comments_edit->name->caption(), $article_comments_edit->name->RequiredErrorMessage)) ?>");
			<?php } ?>
			<?php if ($article_comments_edit->_email->Required) { ?>
				elm = this.getElements("x" + infix + "__email");
				if (elm && !ew.isHidden(elm) && !ew.hasValue(elm))
					return this.onError(elm, "<?php echo JsEncode(str_replace("%s", $article_comments_edit->_email->caption(), $article_comments_edit->_email->RequiredErrorMessage)) ?>");
			<?php } ?>
			<?php if ($article_comments_edit->title->Required) { ?>
				elm = this.getElements("x" + infix + "_title");
				if (elm && !ew.isHidden(elm) && !ew.hasValue(elm))
					return this.onError(elm, "<?php echo JsEncode(str_replace("%s", $article_comments_edit->title->caption(), $article_comments_edit->title->RequiredErrorMessage)) ?>");
			<?php } ?>
			<?php if ($article_comments_edit->comment_status->Required) { ?>
				elm = this.getElements("x" + infix + "_comment_status");
				if (elm && !ew.isHidden(elm) && !ew.hasValue(elm))
					return this.onError(elm, "<?php echo JsEncode(str_replace("%s", $article_comments_edit->comment_status->caption(), $article_comments_edit->comment_status->RequiredErrorMessage)) ?>");
			<?php } ?>
			<?php if ($article_comments_edit->comment_text->Required) { ?>
				elm = this.getElements("x" + infix + "_comment_text");
				if (elm && !ew.isHidden(elm) && !ew.hasValue(elm))
					return this.onError(elm, "<?php echo JsEncode(str_replace("%s", $article_comments_edit->comment_text->caption(), $article_comments_edit->comment_text->RequiredErrorMessage)) ?>");
			<?php } ?>
			<?php if ($article_comments_edit->comment_created->Required) { ?>
				elm = this.getElements("x" + infix + "_comment_created");
				if (elm && !ew.isHidden(elm) && !ew.hasValue(elm))
					return this.onError(elm, "<?php echo JsEncode(str_replace("%s", $article_comments_edit->comment_created->caption(), $article_comments_edit->comment_created->RequiredErrorMessage)) ?>");
			<?php } ?>
				elm = this.getElements("x" + infix + "_comment_created");
				if (elm && !ew.checkDateDef(elm.value))
					return this.onError(elm, "<?php echo JsEncode($article_comments_edit->comment_created->errorMessage()) ?>");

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
	farticle_commentsedit.Form_CustomValidate = function(fobj) { // DO NOT CHANGE THIS LINE!

		// Your custom validation code here, return false if invalid.
		return true;
	}

	// Use JavaScript validation or not
	farticle_commentsedit.validateRequired = <?php echo Config("CLIENT_VALIDATE") ? "true" : "false" ?>;

	// Dynamic selection lists
	farticle_commentsedit.lists["x_category_id"] = <?php echo $article_comments_edit->category_id->Lookup->toClientList($article_comments_edit) ?>;
	farticle_commentsedit.lists["x_category_id"].options = <?php echo JsonEncode($article_comments_edit->category_id->lookupOptions()) ?>;
	farticle_commentsedit.lists["x_comment_status"] = <?php echo $article_comments_edit->comment_status->Lookup->toClientList($article_comments_edit) ?>;
	farticle_commentsedit.lists["x_comment_status"].options = <?php echo JsonEncode($article_comments_edit->comment_status->options(FALSE, TRUE)) ?>;
	loadjs.done("farticle_commentsedit");
});
</script>
<script>
loadjs.ready("head", function() {

	// Client script
	// Write your client script here, no need to add script tags.

});
</script>
<?php $article_comments_edit->showPageHeader(); ?>
<?php
$article_comments_edit->showMessage();
?>
<form name="farticle_commentsedit" id="farticle_commentsedit" class="<?php echo $article_comments_edit->FormClassName ?>" action="<?php echo CurrentPageName() ?>" method="post">
<?php if ($Page->CheckToken) { ?>
<input type="hidden" name="<?php echo Config("TOKEN_NAME") ?>" value="<?php echo $Page->Token ?>">
<?php } ?>
<input type="hidden" name="t" value="article_comments">
<input type="hidden" name="action" id="action" value="update">
<input type="hidden" name="modal" value="<?php echo (int)$article_comments_edit->IsModal ?>">
<div class="ew-edit-div"><!-- page* -->
<?php if ($article_comments_edit->category_id->Visible) { // category_id ?>
	<div id="r_category_id" class="form-group row">
		<label id="elh_article_comments_category_id" for="x_category_id" class="<?php echo $article_comments_edit->LeftColumnClass ?>"><?php echo $article_comments_edit->category_id->caption() ?><?php echo $article_comments_edit->category_id->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
		<div class="<?php echo $article_comments_edit->RightColumnClass ?>"><div <?php echo $article_comments_edit->category_id->cellAttributes() ?>>
<span id="el_article_comments_category_id">
<div class="input-group">
	<select class="custom-select ew-custom-select" data-table="article_comments" data-field="x_category_id" data-value-separator="<?php echo $article_comments_edit->category_id->displayValueSeparatorAttribute() ?>" id="x_category_id" name="x_category_id"<?php echo $article_comments_edit->category_id->editAttributes() ?>>
			<?php echo $article_comments_edit->category_id->selectOptionListHtml("x_category_id") ?>
		</select>
</div>
<?php echo $article_comments_edit->category_id->Lookup->getParamTag($article_comments_edit, "p_x_category_id") ?>
</span>
<?php echo $article_comments_edit->category_id->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($article_comments_edit->name->Visible) { // name ?>
	<div id="r_name" class="form-group row">
		<label id="elh_article_comments_name" for="x_name" class="<?php echo $article_comments_edit->LeftColumnClass ?>"><?php echo $article_comments_edit->name->caption() ?><?php echo $article_comments_edit->name->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
		<div class="<?php echo $article_comments_edit->RightColumnClass ?>"><div <?php echo $article_comments_edit->name->cellAttributes() ?>>
<span id="el_article_comments_name">
<input type="text" data-table="article_comments" data-field="x_name" name="x_name" id="x_name" size="30" maxlength="255" placeholder="<?php echo HtmlEncode($article_comments_edit->name->getPlaceHolder()) ?>" value="<?php echo $article_comments_edit->name->EditValue ?>"<?php echo $article_comments_edit->name->editAttributes() ?>>
</span>
<?php echo $article_comments_edit->name->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($article_comments_edit->_email->Visible) { // email ?>
	<div id="r__email" class="form-group row">
		<label id="elh_article_comments__email" for="x__email" class="<?php echo $article_comments_edit->LeftColumnClass ?>"><?php echo $article_comments_edit->_email->caption() ?><?php echo $article_comments_edit->_email->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
		<div class="<?php echo $article_comments_edit->RightColumnClass ?>"><div <?php echo $article_comments_edit->_email->cellAttributes() ?>>
<span id="el_article_comments__email">
<input type="text" data-table="article_comments" data-field="x__email" name="x__email" id="x__email" size="30" maxlength="255" placeholder="<?php echo HtmlEncode($article_comments_edit->_email->getPlaceHolder()) ?>" value="<?php echo $article_comments_edit->_email->EditValue ?>"<?php echo $article_comments_edit->_email->editAttributes() ?>>
</span>
<?php echo $article_comments_edit->_email->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($article_comments_edit->title->Visible) { // title ?>
	<div id="r_title" class="form-group row">
		<label id="elh_article_comments_title" for="x_title" class="<?php echo $article_comments_edit->LeftColumnClass ?>"><?php echo $article_comments_edit->title->caption() ?><?php echo $article_comments_edit->title->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
		<div class="<?php echo $article_comments_edit->RightColumnClass ?>"><div <?php echo $article_comments_edit->title->cellAttributes() ?>>
<span id="el_article_comments_title">
<input type="text" data-table="article_comments" data-field="x_title" name="x_title" id="x_title" size="30" maxlength="255" placeholder="<?php echo HtmlEncode($article_comments_edit->title->getPlaceHolder()) ?>" value="<?php echo $article_comments_edit->title->EditValue ?>"<?php echo $article_comments_edit->title->editAttributes() ?>>
</span>
<?php echo $article_comments_edit->title->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($article_comments_edit->comment_status->Visible) { // comment_status ?>
	<div id="r_comment_status" class="form-group row">
		<label id="elh_article_comments_comment_status" for="x_comment_status" class="<?php echo $article_comments_edit->LeftColumnClass ?>"><?php echo $article_comments_edit->comment_status->caption() ?><?php echo $article_comments_edit->comment_status->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
		<div class="<?php echo $article_comments_edit->RightColumnClass ?>"><div <?php echo $article_comments_edit->comment_status->cellAttributes() ?>>
<span id="el_article_comments_comment_status">
<div class="input-group">
	<select class="custom-select ew-custom-select" data-table="article_comments" data-field="x_comment_status" data-value-separator="<?php echo $article_comments_edit->comment_status->displayValueSeparatorAttribute() ?>" id="x_comment_status" name="x_comment_status"<?php echo $article_comments_edit->comment_status->editAttributes() ?>>
			<?php echo $article_comments_edit->comment_status->selectOptionListHtml("x_comment_status") ?>
		</select>
</div>
</span>
<?php echo $article_comments_edit->comment_status->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($article_comments_edit->comment_text->Visible) { // comment_text ?>
	<div id="r_comment_text" class="form-group row">
		<label id="elh_article_comments_comment_text" for="x_comment_text" class="<?php echo $article_comments_edit->LeftColumnClass ?>"><?php echo $article_comments_edit->comment_text->caption() ?><?php echo $article_comments_edit->comment_text->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
		<div class="<?php echo $article_comments_edit->RightColumnClass ?>"><div <?php echo $article_comments_edit->comment_text->cellAttributes() ?>>
<span id="el_article_comments_comment_text">
<textarea data-table="article_comments" data-field="x_comment_text" name="x_comment_text" id="x_comment_text" cols="35" rows="4" placeholder="<?php echo HtmlEncode($article_comments_edit->comment_text->getPlaceHolder()) ?>"<?php echo $article_comments_edit->comment_text->editAttributes() ?>><?php echo $article_comments_edit->comment_text->EditValue ?></textarea>
</span>
<?php echo $article_comments_edit->comment_text->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($article_comments_edit->comment_created->Visible) { // comment_created ?>
	<div id="r_comment_created" class="form-group row">
		<label id="elh_article_comments_comment_created" for="x_comment_created" class="<?php echo $article_comments_edit->LeftColumnClass ?>"><?php echo $article_comments_edit->comment_created->caption() ?><?php echo $article_comments_edit->comment_created->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
		<div class="<?php echo $article_comments_edit->RightColumnClass ?>"><div <?php echo $article_comments_edit->comment_created->cellAttributes() ?>>
<span id="el_article_comments_comment_created">
<input type="text" data-table="article_comments" data-field="x_comment_created" name="x_comment_created" id="x_comment_created" maxlength="19" placeholder="<?php echo HtmlEncode($article_comments_edit->comment_created->getPlaceHolder()) ?>" value="<?php echo $article_comments_edit->comment_created->EditValue ?>"<?php echo $article_comments_edit->comment_created->editAttributes() ?>>
<?php if (!$article_comments_edit->comment_created->ReadOnly && !$article_comments_edit->comment_created->Disabled && !isset($article_comments_edit->comment_created->EditAttrs["readonly"]) && !isset($article_comments_edit->comment_created->EditAttrs["disabled"])) { ?>
<script>
loadjs.ready(["farticle_commentsedit", "datetimepicker"], function() {
	ew.createDateTimePicker("farticle_commentsedit", "x_comment_created", {"ignoreReadonly":true,"useCurrent":false,"format":0});
});
</script>
<?php } ?>
</span>
<?php echo $article_comments_edit->comment_created->CustomMsg ?></div></div>
	</div>
<?php } ?>
</div><!-- /page* -->
	<input type="hidden" data-table="article_comments" data-field="x_comment_id" name="x_comment_id" id="x_comment_id" value="<?php echo HtmlEncode($article_comments_edit->comment_id->CurrentValue) ?>">
<?php if (!$article_comments_edit->IsModal) { ?>
<div class="form-group row"><!-- buttons .form-group -->
	<div class="<?php echo $article_comments_edit->OffsetColumnClass ?>"><!-- buttons offset -->
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit"><?php echo $Language->phrase("SaveBtn") ?></button>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" data-href="<?php echo $article_comments_edit->getReturnUrl() ?>"><?php echo $Language->phrase("CancelBtn") ?></button>
	</div><!-- /buttons offset -->
</div><!-- /buttons .form-group -->
<?php } ?>
</form>
<?php
$article_comments_edit->showPageFooter();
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
$article_comments_edit->terminate();
?>