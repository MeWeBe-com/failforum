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
$ads_list = new ads_list();

// Run the page
$ads_list->run();

// Setup login status
SetupLoginStatus();
SetClientVar("login", LoginStatus());

// Global Page Rendering event (in userfn*.php)
Page_Rendering();

// Page Rendering event
$ads_list->Page_Render();
?>
<?php include_once "header.php"; ?>
<?php if (!$ads_list->isExport()) { ?>
<script>
var fadslist, currentPageID;
loadjs.ready("head", function() {

	// Form object
	currentPageID = ew.PAGE_ID = "list";
	fadslist = currentForm = new ew.Form("fadslist", "list");
	fadslist.formKeyCountName = '<?php echo $ads_list->FormKeyCountName ?>';
	loadjs.done("fadslist");
});
</script>
<script>
loadjs.ready("head", function() {

	// Client script
	// Write your client script here, no need to add script tags.

});
</script>
<?php } ?>
<?php if (!$ads_list->isExport()) { ?>
<div class="btn-toolbar ew-toolbar">
<?php if ($ads_list->TotalRecords > 0 && $ads_list->ExportOptions->visible()) { ?>
<?php $ads_list->ExportOptions->render("body") ?>
<?php } ?>
<?php if ($ads_list->ImportOptions->visible()) { ?>
<?php $ads_list->ImportOptions->render("body") ?>
<?php } ?>
<div class="clearfix"></div>
</div>
<?php } ?>
<?php
$ads_list->renderOtherOptions();
?>
<?php $ads_list->showPageHeader(); ?>
<?php
$ads_list->showMessage();
?>
<?php if ($ads_list->TotalRecords > 0 || $ads->CurrentAction) { ?>
<div class="card ew-card ew-grid<?php if ($ads_list->isAddOrEdit()) { ?> ew-grid-add-edit<?php } ?> ads">
<?php if (!$ads_list->isExport()) { ?>
<div class="card-header ew-grid-upper-panel">
<?php if (!$ads_list->isGridAdd()) { ?>
<form name="ew-pager-form" class="form-inline ew-form ew-pager-form" action="<?php echo CurrentPageName() ?>">
<?php echo $ads_list->Pager->render() ?>
</form>
<?php } ?>
<div class="ew-list-other-options">
<?php $ads_list->OtherOptions->render("body") ?>
</div>
<div class="clearfix"></div>
</div>
<?php } ?>
<form name="fadslist" id="fadslist" class="form-inline ew-form ew-list-form" action="<?php echo CurrentPageName() ?>" method="post">
<?php if ($Page->CheckToken) { ?>
<input type="hidden" name="<?php echo Config("TOKEN_NAME") ?>" value="<?php echo $Page->Token ?>">
<?php } ?>
<input type="hidden" name="t" value="ads">
<div id="gmp_ads" class="<?php echo ResponsiveTableClass() ?>card-body ew-grid-middle-panel">
<?php if ($ads_list->TotalRecords > 0 || $ads_list->isGridEdit()) { ?>
<table id="tbl_adslist" class="table ew-table"><!-- .ew-table -->
<thead>
	<tr class="ew-table-header">
<?php

// Header row
$ads->RowType = ROWTYPE_HEADER;

// Render list options
$ads_list->renderListOptions();

// Render list options (header, left)
$ads_list->ListOptions->render("header", "left");
?>
<?php if ($ads_list->id->Visible) { // id ?>
	<?php if ($ads_list->SortUrl($ads_list->id) == "") { ?>
		<th data-name="id" class="<?php echo $ads_list->id->headerCellClass() ?>"><div id="elh_ads_id" class="ads_id"><div class="ew-table-header-caption"><?php echo $ads_list->id->caption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="id" class="<?php echo $ads_list->id->headerCellClass() ?>"><div class="ew-pointer" onclick="ew.sort(event, '<?php echo $ads_list->SortUrl($ads_list->id) ?>', 1);"><div id="elh_ads_id" class="ads_id">
			<div class="ew-table-header-btn"><span class="ew-table-header-caption"><?php echo $ads_list->id->caption() ?></span><span class="ew-table-header-sort"><?php if ($ads_list->id->getSort() == "ASC") { ?><i class="fas fa-sort-up"></i><?php } elseif ($ads_list->id->getSort() == "DESC") { ?><i class="fas fa-sort-down"></i><?php } ?></span></div>
		</div></div></th>
	<?php } ?>
<?php } ?>
<?php

// Render list options (header, right)
$ads_list->ListOptions->render("header", "right");
?>
	</tr>
</thead>
<tbody>
<?php
if ($ads_list->ExportAll && $ads_list->isExport()) {
	$ads_list->StopRecord = $ads_list->TotalRecords;
} else {

	// Set the last record to display
	if ($ads_list->TotalRecords > $ads_list->StartRecord + $ads_list->DisplayRecords - 1)
		$ads_list->StopRecord = $ads_list->StartRecord + $ads_list->DisplayRecords - 1;
	else
		$ads_list->StopRecord = $ads_list->TotalRecords;
}
$ads_list->RecordCount = $ads_list->StartRecord - 1;
if ($ads_list->Recordset && !$ads_list->Recordset->EOF) {
	$ads_list->Recordset->moveFirst();
	$selectLimit = $ads_list->UseSelectLimit;
	if (!$selectLimit && $ads_list->StartRecord > 1)
		$ads_list->Recordset->move($ads_list->StartRecord - 1);
} elseif (!$ads->AllowAddDeleteRow && $ads_list->StopRecord == 0) {
	$ads_list->StopRecord = $ads->GridAddRowCount;
}

// Initialize aggregate
$ads->RowType = ROWTYPE_AGGREGATEINIT;
$ads->resetAttributes();
$ads_list->renderRow();
while ($ads_list->RecordCount < $ads_list->StopRecord) {
	$ads_list->RecordCount++;
	if ($ads_list->RecordCount >= $ads_list->StartRecord) {
		$ads_list->RowCount++;

		// Set up key count
		$ads_list->KeyCount = $ads_list->RowIndex;

		// Init row class and style
		$ads->resetAttributes();
		$ads->CssClass = "";
		if ($ads_list->isGridAdd()) {
		} else {
			$ads_list->loadRowValues($ads_list->Recordset); // Load row values
		}
		$ads->RowType = ROWTYPE_VIEW; // Render view

		// Set up row id / data-rowindex
		$ads->RowAttrs->merge(["data-rowindex" => $ads_list->RowCount, "id" => "r" . $ads_list->RowCount . "_ads", "data-rowtype" => $ads->RowType]);

		// Render row
		$ads_list->renderRow();

		// Render list options
		$ads_list->renderListOptions();
?>
	<tr <?php echo $ads->rowAttributes() ?>>
<?php

// Render list options (body, left)
$ads_list->ListOptions->render("body", "left", $ads_list->RowCount);
?>
	<?php if ($ads_list->id->Visible) { // id ?>
		<td data-name="id" <?php echo $ads_list->id->cellAttributes() ?>>
<span id="el<?php echo $ads_list->RowCount ?>_ads_id">
<span<?php echo $ads_list->id->viewAttributes() ?>><?php echo $ads_list->id->getViewValue() ?></span>
</span>
</td>
	<?php } ?>
<?php

// Render list options (body, right)
$ads_list->ListOptions->render("body", "right", $ads_list->RowCount);
?>
	</tr>
<?php
	}
	if (!$ads_list->isGridAdd())
		$ads_list->Recordset->moveNext();
}
?>
</tbody>
</table><!-- /.ew-table -->
<?php } ?>
</div><!-- /.ew-grid-middle-panel -->
<?php if (!$ads->CurrentAction) { ?>
<input type="hidden" name="action" id="action" value="">
<?php } ?>
</form><!-- /.ew-list-form -->
<?php

// Close recordset
if ($ads_list->Recordset)
	$ads_list->Recordset->Close();
?>
<?php if (!$ads_list->isExport()) { ?>
<div class="card-footer ew-grid-lower-panel">
<?php if (!$ads_list->isGridAdd()) { ?>
<form name="ew-pager-form" class="form-inline ew-form ew-pager-form" action="<?php echo CurrentPageName() ?>">
<?php echo $ads_list->Pager->render() ?>
</form>
<?php } ?>
<div class="ew-list-other-options">
<?php $ads_list->OtherOptions->render("body", "bottom") ?>
</div>
<div class="clearfix"></div>
</div>
<?php } ?>
</div><!-- /.ew-grid -->
<?php } ?>
<?php if ($ads_list->TotalRecords == 0 && !$ads->CurrentAction) { // Show other options ?>
<div class="ew-list-other-options">
<?php $ads_list->OtherOptions->render("body") ?>
</div>
<div class="clearfix"></div>
<?php } ?>
<?php
$ads_list->showPageFooter();
if (Config("DEBUG"))
	echo GetDebugMessage();
?>
<?php if (!$ads_list->isExport()) { ?>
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
$ads_list->terminate();
?>