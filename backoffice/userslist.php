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
$users_list = new users_list();

// Run the page
$users_list->run();

// Setup login status
SetupLoginStatus();
SetClientVar("login", LoginStatus());

// Global Page Rendering event (in userfn*.php)
Page_Rendering();

// Page Rendering event
$users_list->Page_Render();
?>
<?php include_once "header.php"; ?>
<?php if (!$users_list->isExport()) { ?>
<script>
var fuserslist, currentPageID;
loadjs.ready("head", function() {

	// Form object
	currentPageID = ew.PAGE_ID = "list";
	fuserslist = currentForm = new ew.Form("fuserslist", "list");
	fuserslist.formKeyCountName = '<?php echo $users_list->FormKeyCountName ?>';
	loadjs.done("fuserslist");
});
var fuserslistsrch;
loadjs.ready("head", function() {

	// Form object for search
	fuserslistsrch = currentSearchForm = new ew.Form("fuserslistsrch");

	// Dynamic selection lists
	// Filters

	fuserslistsrch.filterList = <?php echo $users_list->getFilterList() ?>;
	loadjs.done("fuserslistsrch");
});
</script>
<script>
loadjs.ready("head", function() {

	// Client script
	// Write your client script here, no need to add script tags.

});
</script>
<?php } ?>
<?php if (!$users_list->isExport()) { ?>
<div class="btn-toolbar ew-toolbar">
<?php if ($users_list->TotalRecords > 0 && $users_list->ExportOptions->visible()) { ?>
<?php $users_list->ExportOptions->render("body") ?>
<?php } ?>
<?php if ($users_list->ImportOptions->visible()) { ?>
<?php $users_list->ImportOptions->render("body") ?>
<?php } ?>
<?php if ($users_list->SearchOptions->visible()) { ?>
<?php $users_list->SearchOptions->render("body") ?>
<?php } ?>
<?php if ($users_list->FilterOptions->visible()) { ?>
<?php $users_list->FilterOptions->render("body") ?>
<?php } ?>
<div class="clearfix"></div>
</div>
<?php } ?>
<?php
$users_list->renderOtherOptions();
?>
<?php if ($Security->CanSearch()) { ?>
<?php if (!$users_list->isExport() && !$users->CurrentAction) { ?>
<form name="fuserslistsrch" id="fuserslistsrch" class="form-inline ew-form ew-ext-search-form" action="<?php echo CurrentPageName() ?>">
<div id="fuserslistsrch-search-panel" class="<?php echo $users_list->SearchPanelClass ?>">
<input type="hidden" name="cmd" value="search">
<input type="hidden" name="t" value="users">
	<div class="ew-extended-search">
<div id="xsr_<?php echo $users_list->SearchRowCount + 1 ?>" class="ew-row d-sm-flex">
	<div class="ew-quick-search input-group">
		<input type="text" name="<?php echo Config("TABLE_BASIC_SEARCH") ?>" id="<?php echo Config("TABLE_BASIC_SEARCH") ?>" class="form-control" value="<?php echo HtmlEncode($users_list->BasicSearch->getKeyword()) ?>" placeholder="<?php echo HtmlEncode($Language->phrase("Search")) ?>">
		<input type="hidden" name="<?php echo Config("TABLE_BASIC_SEARCH_TYPE") ?>" id="<?php echo Config("TABLE_BASIC_SEARCH_TYPE") ?>" value="<?php echo HtmlEncode($users_list->BasicSearch->getType()) ?>">
		<div class="input-group-append">
			<button class="btn btn-primary" name="btn-submit" id="btn-submit" type="submit"><?php echo $Language->phrase("SearchBtn") ?></button>
			<button type="button" data-toggle="dropdown" class="btn btn-primary dropdown-toggle dropdown-toggle-split" aria-haspopup="true" aria-expanded="false"><span id="searchtype"><?php echo $users_list->BasicSearch->getTypeNameShort() ?></span></button>
			<div class="dropdown-menu dropdown-menu-right">
				<a class="dropdown-item<?php if ($users_list->BasicSearch->getType() == "") { ?> active<?php } ?>" href="#" onclick="return ew.setSearchType(this);"><?php echo $Language->phrase("QuickSearchAuto") ?></a>
				<a class="dropdown-item<?php if ($users_list->BasicSearch->getType() == "=") { ?> active<?php } ?>" href="#" onclick="return ew.setSearchType(this, '=');"><?php echo $Language->phrase("QuickSearchExact") ?></a>
				<a class="dropdown-item<?php if ($users_list->BasicSearch->getType() == "AND") { ?> active<?php } ?>" href="#" onclick="return ew.setSearchType(this, 'AND');"><?php echo $Language->phrase("QuickSearchAll") ?></a>
				<a class="dropdown-item<?php if ($users_list->BasicSearch->getType() == "OR") { ?> active<?php } ?>" href="#" onclick="return ew.setSearchType(this, 'OR');"><?php echo $Language->phrase("QuickSearchAny") ?></a>
			</div>
		</div>
	</div>
</div>
	</div><!-- /.ew-extended-search -->
</div><!-- /.ew-search-panel -->
</form>
<?php } ?>
<?php } ?>
<?php $users_list->showPageHeader(); ?>
<?php
$users_list->showMessage();
?>
<?php if ($users_list->TotalRecords > 0 || $users->CurrentAction) { ?>
<div class="card ew-card ew-grid<?php if ($users_list->isAddOrEdit()) { ?> ew-grid-add-edit<?php } ?> users">
<?php if (!$users_list->isExport()) { ?>
<div class="card-header ew-grid-upper-panel">
<?php if (!$users_list->isGridAdd()) { ?>
<form name="ew-pager-form" class="form-inline ew-form ew-pager-form" action="<?php echo CurrentPageName() ?>">
<?php echo $users_list->Pager->render() ?>
</form>
<?php } ?>
<div class="ew-list-other-options">
<?php $users_list->OtherOptions->render("body") ?>
</div>
<div class="clearfix"></div>
</div>
<?php } ?>
<form name="fuserslist" id="fuserslist" class="form-inline ew-form ew-list-form" action="<?php echo CurrentPageName() ?>" method="post">
<?php if ($Page->CheckToken) { ?>
<input type="hidden" name="<?php echo Config("TOKEN_NAME") ?>" value="<?php echo $Page->Token ?>">
<?php } ?>
<input type="hidden" name="t" value="users">
<div id="gmp_users" class="<?php echo ResponsiveTableClass() ?>card-body ew-grid-middle-panel">
<?php if ($users_list->TotalRecords > 0 || $users_list->isGridEdit()) { ?>
<table id="tbl_userslist" class="table ew-table"><!-- .ew-table -->
<thead>
	<tr class="ew-table-header">
<?php

// Header row
$users->RowType = ROWTYPE_HEADER;

// Render list options
$users_list->renderListOptions();

// Render list options (header, left)
$users_list->ListOptions->render("header", "left");
?>
<?php if ($users_list->first_name->Visible) { // first_name ?>
	<?php if ($users_list->SortUrl($users_list->first_name) == "") { ?>
		<th data-name="first_name" class="<?php echo $users_list->first_name->headerCellClass() ?>"><div id="elh_users_first_name" class="users_first_name"><div class="ew-table-header-caption"><?php echo $users_list->first_name->caption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="first_name" class="<?php echo $users_list->first_name->headerCellClass() ?>"><div class="ew-pointer" onclick="ew.sort(event, '<?php echo $users_list->SortUrl($users_list->first_name) ?>', 1);"><div id="elh_users_first_name" class="users_first_name">
			<div class="ew-table-header-btn"><span class="ew-table-header-caption"><?php echo $users_list->first_name->caption() ?><?php echo $Language->phrase("SrchLegend") ?></span><span class="ew-table-header-sort"><?php if ($users_list->first_name->getSort() == "ASC") { ?><i class="fas fa-sort-up"></i><?php } elseif ($users_list->first_name->getSort() == "DESC") { ?><i class="fas fa-sort-down"></i><?php } ?></span></div>
		</div></div></th>
	<?php } ?>
<?php } ?>
<?php if ($users_list->last_name->Visible) { // last_name ?>
	<?php if ($users_list->SortUrl($users_list->last_name) == "") { ?>
		<th data-name="last_name" class="<?php echo $users_list->last_name->headerCellClass() ?>"><div id="elh_users_last_name" class="users_last_name"><div class="ew-table-header-caption"><?php echo $users_list->last_name->caption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="last_name" class="<?php echo $users_list->last_name->headerCellClass() ?>"><div class="ew-pointer" onclick="ew.sort(event, '<?php echo $users_list->SortUrl($users_list->last_name) ?>', 1);"><div id="elh_users_last_name" class="users_last_name">
			<div class="ew-table-header-btn"><span class="ew-table-header-caption"><?php echo $users_list->last_name->caption() ?><?php echo $Language->phrase("SrchLegend") ?></span><span class="ew-table-header-sort"><?php if ($users_list->last_name->getSort() == "ASC") { ?><i class="fas fa-sort-up"></i><?php } elseif ($users_list->last_name->getSort() == "DESC") { ?><i class="fas fa-sort-down"></i><?php } ?></span></div>
		</div></div></th>
	<?php } ?>
<?php } ?>
<?php if ($users_list->user_alias->Visible) { // user_alias ?>
	<?php if ($users_list->SortUrl($users_list->user_alias) == "") { ?>
		<th data-name="user_alias" class="<?php echo $users_list->user_alias->headerCellClass() ?>"><div id="elh_users_user_alias" class="users_user_alias"><div class="ew-table-header-caption"><?php echo $users_list->user_alias->caption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="user_alias" class="<?php echo $users_list->user_alias->headerCellClass() ?>"><div class="ew-pointer" onclick="ew.sort(event, '<?php echo $users_list->SortUrl($users_list->user_alias) ?>', 1);"><div id="elh_users_user_alias" class="users_user_alias">
			<div class="ew-table-header-btn"><span class="ew-table-header-caption"><?php echo $users_list->user_alias->caption() ?><?php echo $Language->phrase("SrchLegend") ?></span><span class="ew-table-header-sort"><?php if ($users_list->user_alias->getSort() == "ASC") { ?><i class="fas fa-sort-up"></i><?php } elseif ($users_list->user_alias->getSort() == "DESC") { ?><i class="fas fa-sort-down"></i><?php } ?></span></div>
		</div></div></th>
	<?php } ?>
<?php } ?>
<?php if ($users_list->user_email->Visible) { // user_email ?>
	<?php if ($users_list->SortUrl($users_list->user_email) == "") { ?>
		<th data-name="user_email" class="<?php echo $users_list->user_email->headerCellClass() ?>"><div id="elh_users_user_email" class="users_user_email"><div class="ew-table-header-caption"><?php echo $users_list->user_email->caption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="user_email" class="<?php echo $users_list->user_email->headerCellClass() ?>"><div class="ew-pointer" onclick="ew.sort(event, '<?php echo $users_list->SortUrl($users_list->user_email) ?>', 1);"><div id="elh_users_user_email" class="users_user_email">
			<div class="ew-table-header-btn"><span class="ew-table-header-caption"><?php echo $users_list->user_email->caption() ?><?php echo $Language->phrase("SrchLegend") ?></span><span class="ew-table-header-sort"><?php if ($users_list->user_email->getSort() == "ASC") { ?><i class="fas fa-sort-up"></i><?php } elseif ($users_list->user_email->getSort() == "DESC") { ?><i class="fas fa-sort-down"></i><?php } ?></span></div>
		</div></div></th>
	<?php } ?>
<?php } ?>
<?php if ($users_list->password->Visible) { // password ?>
	<?php if ($users_list->SortUrl($users_list->password) == "") { ?>
		<th data-name="password" class="<?php echo $users_list->password->headerCellClass() ?>"><div id="elh_users_password" class="users_password"><div class="ew-table-header-caption"><?php echo $users_list->password->caption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="password" class="<?php echo $users_list->password->headerCellClass() ?>"><div class="ew-pointer" onclick="ew.sort(event, '<?php echo $users_list->SortUrl($users_list->password) ?>', 1);"><div id="elh_users_password" class="users_password">
			<div class="ew-table-header-btn"><span class="ew-table-header-caption"><?php echo $users_list->password->caption() ?><?php echo $Language->phrase("SrchLegend") ?></span><span class="ew-table-header-sort"><?php if ($users_list->password->getSort() == "ASC") { ?><i class="fas fa-sort-up"></i><?php } elseif ($users_list->password->getSort() == "DESC") { ?><i class="fas fa-sort-down"></i><?php } ?></span></div>
		</div></div></th>
	<?php } ?>
<?php } ?>
<?php

// Render list options (header, right)
$users_list->ListOptions->render("header", "right");
?>
	</tr>
</thead>
<tbody>
<?php
if ($users_list->ExportAll && $users_list->isExport()) {
	$users_list->StopRecord = $users_list->TotalRecords;
} else {

	// Set the last record to display
	if ($users_list->TotalRecords > $users_list->StartRecord + $users_list->DisplayRecords - 1)
		$users_list->StopRecord = $users_list->StartRecord + $users_list->DisplayRecords - 1;
	else
		$users_list->StopRecord = $users_list->TotalRecords;
}
$users_list->RecordCount = $users_list->StartRecord - 1;
if ($users_list->Recordset && !$users_list->Recordset->EOF) {
	$users_list->Recordset->moveFirst();
	$selectLimit = $users_list->UseSelectLimit;
	if (!$selectLimit && $users_list->StartRecord > 1)
		$users_list->Recordset->move($users_list->StartRecord - 1);
} elseif (!$users->AllowAddDeleteRow && $users_list->StopRecord == 0) {
	$users_list->StopRecord = $users->GridAddRowCount;
}

// Initialize aggregate
$users->RowType = ROWTYPE_AGGREGATEINIT;
$users->resetAttributes();
$users_list->renderRow();
while ($users_list->RecordCount < $users_list->StopRecord) {
	$users_list->RecordCount++;
	if ($users_list->RecordCount >= $users_list->StartRecord) {
		$users_list->RowCount++;

		// Set up key count
		$users_list->KeyCount = $users_list->RowIndex;

		// Init row class and style
		$users->resetAttributes();
		$users->CssClass = "";
		if ($users_list->isGridAdd()) {
		} else {
			$users_list->loadRowValues($users_list->Recordset); // Load row values
		}
		$users->RowType = ROWTYPE_VIEW; // Render view

		// Set up row id / data-rowindex
		$users->RowAttrs->merge(["data-rowindex" => $users_list->RowCount, "id" => "r" . $users_list->RowCount . "_users", "data-rowtype" => $users->RowType]);

		// Render row
		$users_list->renderRow();

		// Render list options
		$users_list->renderListOptions();
?>
	<tr <?php echo $users->rowAttributes() ?>>
<?php

// Render list options (body, left)
$users_list->ListOptions->render("body", "left", $users_list->RowCount);
?>
	<?php if ($users_list->first_name->Visible) { // first_name ?>
		<td data-name="first_name" <?php echo $users_list->first_name->cellAttributes() ?>>
<span id="el<?php echo $users_list->RowCount ?>_users_first_name">
<span<?php echo $users_list->first_name->viewAttributes() ?>><?php echo $users_list->first_name->getViewValue() ?></span>
</span>
</td>
	<?php } ?>
	<?php if ($users_list->last_name->Visible) { // last_name ?>
		<td data-name="last_name" <?php echo $users_list->last_name->cellAttributes() ?>>
<span id="el<?php echo $users_list->RowCount ?>_users_last_name">
<span<?php echo $users_list->last_name->viewAttributes() ?>><?php echo $users_list->last_name->getViewValue() ?></span>
</span>
</td>
	<?php } ?>
	<?php if ($users_list->user_alias->Visible) { // user_alias ?>
		<td data-name="user_alias" <?php echo $users_list->user_alias->cellAttributes() ?>>
<span id="el<?php echo $users_list->RowCount ?>_users_user_alias">
<span<?php echo $users_list->user_alias->viewAttributes() ?>><?php echo $users_list->user_alias->getViewValue() ?></span>
</span>
</td>
	<?php } ?>
	<?php if ($users_list->user_email->Visible) { // user_email ?>
		<td data-name="user_email" <?php echo $users_list->user_email->cellAttributes() ?>>
<span id="el<?php echo $users_list->RowCount ?>_users_user_email">
<span<?php echo $users_list->user_email->viewAttributes() ?>><?php echo $users_list->user_email->getViewValue() ?></span>
</span>
</td>
	<?php } ?>
	<?php if ($users_list->password->Visible) { // password ?>
		<td data-name="password" <?php echo $users_list->password->cellAttributes() ?>>
<span id="el<?php echo $users_list->RowCount ?>_users_password">
<span<?php echo $users_list->password->viewAttributes() ?>><?php echo $users_list->password->getViewValue() ?></span>
</span>
</td>
	<?php } ?>
<?php

// Render list options (body, right)
$users_list->ListOptions->render("body", "right", $users_list->RowCount);
?>
	</tr>
<?php
	}
	if (!$users_list->isGridAdd())
		$users_list->Recordset->moveNext();
}
?>
</tbody>
</table><!-- /.ew-table -->
<?php } ?>
</div><!-- /.ew-grid-middle-panel -->
<?php if (!$users->CurrentAction) { ?>
<input type="hidden" name="action" id="action" value="">
<?php } ?>
</form><!-- /.ew-list-form -->
<?php

// Close recordset
if ($users_list->Recordset)
	$users_list->Recordset->Close();
?>
<?php if (!$users_list->isExport()) { ?>
<div class="card-footer ew-grid-lower-panel">
<?php if (!$users_list->isGridAdd()) { ?>
<form name="ew-pager-form" class="form-inline ew-form ew-pager-form" action="<?php echo CurrentPageName() ?>">
<?php echo $users_list->Pager->render() ?>
</form>
<?php } ?>
<div class="ew-list-other-options">
<?php $users_list->OtherOptions->render("body", "bottom") ?>
</div>
<div class="clearfix"></div>
</div>
<?php } ?>
</div><!-- /.ew-grid -->
<?php } ?>
<?php if ($users_list->TotalRecords == 0 && !$users->CurrentAction) { // Show other options ?>
<div class="ew-list-other-options">
<?php $users_list->OtherOptions->render("body") ?>
</div>
<div class="clearfix"></div>
<?php } ?>
<?php
$users_list->showPageFooter();
if (Config("DEBUG"))
	echo GetDebugMessage();
?>
<?php if (!$users_list->isExport()) { ?>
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
$users_list->terminate();
?>