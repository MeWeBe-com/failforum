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
$article_comments_list = new article_comments_list();

// Run the page
$article_comments_list->run();

// Setup login status
SetupLoginStatus();
SetClientVar("login", LoginStatus());

// Global Page Rendering event (in userfn*.php)
Page_Rendering();

// Page Rendering event
$article_comments_list->Page_Render();
?>
<?php include_once "header.php"; ?>
<?php if (!$article_comments_list->isExport()) { ?>
<script>
var farticle_commentslist, currentPageID;
loadjs.ready("head", function() {

	// Form object
	currentPageID = ew.PAGE_ID = "list";
	farticle_commentslist = currentForm = new ew.Form("farticle_commentslist", "list");
	farticle_commentslist.formKeyCountName = '<?php echo $article_comments_list->FormKeyCountName ?>';
	loadjs.done("farticle_commentslist");
});
var farticle_commentslistsrch;
loadjs.ready("head", function() {

	// Form object for search
	farticle_commentslistsrch = currentSearchForm = new ew.Form("farticle_commentslistsrch");

	// Dynamic selection lists
	// Filters

	farticle_commentslistsrch.filterList = <?php echo $article_comments_list->getFilterList() ?>;
	loadjs.done("farticle_commentslistsrch");
});
</script>
<script>
loadjs.ready("head", function() {

	// Client script
	// Write your client script here, no need to add script tags.

});
</script>
<?php } ?>
<?php if (!$article_comments_list->isExport()) { ?>
<div class="btn-toolbar ew-toolbar">
<?php if ($article_comments_list->TotalRecords > 0 && $article_comments_list->ExportOptions->visible()) { ?>
<?php $article_comments_list->ExportOptions->render("body") ?>
<?php } ?>
<?php if ($article_comments_list->ImportOptions->visible()) { ?>
<?php $article_comments_list->ImportOptions->render("body") ?>
<?php } ?>
<?php if ($article_comments_list->SearchOptions->visible()) { ?>
<?php $article_comments_list->SearchOptions->render("body") ?>
<?php } ?>
<?php if ($article_comments_list->FilterOptions->visible()) { ?>
<?php $article_comments_list->FilterOptions->render("body") ?>
<?php } ?>
<div class="clearfix"></div>
</div>
<?php } ?>
<?php
$article_comments_list->renderOtherOptions();
?>
<?php if ($Security->CanSearch()) { ?>
<?php if (!$article_comments_list->isExport() && !$article_comments->CurrentAction) { ?>
<form name="farticle_commentslistsrch" id="farticle_commentslistsrch" class="form-inline ew-form ew-ext-search-form" action="<?php echo CurrentPageName() ?>">
<div id="farticle_commentslistsrch-search-panel" class="<?php echo $article_comments_list->SearchPanelClass ?>">
<input type="hidden" name="cmd" value="search">
<input type="hidden" name="t" value="article_comments">
	<div class="ew-extended-search">
<div id="xsr_<?php echo $article_comments_list->SearchRowCount + 1 ?>" class="ew-row d-sm-flex">
	<div class="ew-quick-search input-group">
		<input type="text" name="<?php echo Config("TABLE_BASIC_SEARCH") ?>" id="<?php echo Config("TABLE_BASIC_SEARCH") ?>" class="form-control" value="<?php echo HtmlEncode($article_comments_list->BasicSearch->getKeyword()) ?>" placeholder="<?php echo HtmlEncode($Language->phrase("Search")) ?>">
		<input type="hidden" name="<?php echo Config("TABLE_BASIC_SEARCH_TYPE") ?>" id="<?php echo Config("TABLE_BASIC_SEARCH_TYPE") ?>" value="<?php echo HtmlEncode($article_comments_list->BasicSearch->getType()) ?>">
		<div class="input-group-append">
			<button class="btn btn-primary" name="btn-submit" id="btn-submit" type="submit"><?php echo $Language->phrase("SearchBtn") ?></button>
			<button type="button" data-toggle="dropdown" class="btn btn-primary dropdown-toggle dropdown-toggle-split" aria-haspopup="true" aria-expanded="false"><span id="searchtype"><?php echo $article_comments_list->BasicSearch->getTypeNameShort() ?></span></button>
			<div class="dropdown-menu dropdown-menu-right">
				<a class="dropdown-item<?php if ($article_comments_list->BasicSearch->getType() == "") { ?> active<?php } ?>" href="#" onclick="return ew.setSearchType(this);"><?php echo $Language->phrase("QuickSearchAuto") ?></a>
				<a class="dropdown-item<?php if ($article_comments_list->BasicSearch->getType() == "=") { ?> active<?php } ?>" href="#" onclick="return ew.setSearchType(this, '=');"><?php echo $Language->phrase("QuickSearchExact") ?></a>
				<a class="dropdown-item<?php if ($article_comments_list->BasicSearch->getType() == "AND") { ?> active<?php } ?>" href="#" onclick="return ew.setSearchType(this, 'AND');"><?php echo $Language->phrase("QuickSearchAll") ?></a>
				<a class="dropdown-item<?php if ($article_comments_list->BasicSearch->getType() == "OR") { ?> active<?php } ?>" href="#" onclick="return ew.setSearchType(this, 'OR');"><?php echo $Language->phrase("QuickSearchAny") ?></a>
			</div>
		</div>
	</div>
</div>
	</div><!-- /.ew-extended-search -->
</div><!-- /.ew-search-panel -->
</form>
<?php } ?>
<?php } ?>
<?php $article_comments_list->showPageHeader(); ?>
<?php
$article_comments_list->showMessage();
?>
<?php if ($article_comments_list->TotalRecords > 0 || $article_comments->CurrentAction) { ?>
<div class="card ew-card ew-grid<?php if ($article_comments_list->isAddOrEdit()) { ?> ew-grid-add-edit<?php } ?> article_comments">
<?php if (!$article_comments_list->isExport()) { ?>
<div class="card-header ew-grid-upper-panel">
<?php if (!$article_comments_list->isGridAdd()) { ?>
<form name="ew-pager-form" class="form-inline ew-form ew-pager-form" action="<?php echo CurrentPageName() ?>">
<?php echo $article_comments_list->Pager->render() ?>
</form>
<?php } ?>
<div class="ew-list-other-options">
<?php $article_comments_list->OtherOptions->render("body") ?>
</div>
<div class="clearfix"></div>
</div>
<?php } ?>
<form name="farticle_commentslist" id="farticle_commentslist" class="form-inline ew-form ew-list-form" action="<?php echo CurrentPageName() ?>" method="post">
<?php if ($Page->CheckToken) { ?>
<input type="hidden" name="<?php echo Config("TOKEN_NAME") ?>" value="<?php echo $Page->Token ?>">
<?php } ?>
<input type="hidden" name="t" value="article_comments">
<div id="gmp_article_comments" class="<?php echo ResponsiveTableClass() ?>card-body ew-grid-middle-panel">
<?php if ($article_comments_list->TotalRecords > 0 || $article_comments_list->isGridEdit()) { ?>
<table id="tbl_article_commentslist" class="table ew-table"><!-- .ew-table -->
<thead>
	<tr class="ew-table-header">
<?php

// Header row
$article_comments->RowType = ROWTYPE_HEADER;

// Render list options
$article_comments_list->renderListOptions();

// Render list options (header, left)
$article_comments_list->ListOptions->render("header", "left");
?>
<?php if ($article_comments_list->category_id->Visible) { // category_id ?>
	<?php if ($article_comments_list->SortUrl($article_comments_list->category_id) == "") { ?>
		<th data-name="category_id" class="<?php echo $article_comments_list->category_id->headerCellClass() ?>"><div id="elh_article_comments_category_id" class="article_comments_category_id"><div class="ew-table-header-caption"><?php echo $article_comments_list->category_id->caption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="category_id" class="<?php echo $article_comments_list->category_id->headerCellClass() ?>"><div class="ew-pointer" onclick="ew.sort(event, '<?php echo $article_comments_list->SortUrl($article_comments_list->category_id) ?>', 1);"><div id="elh_article_comments_category_id" class="article_comments_category_id">
			<div class="ew-table-header-btn"><span class="ew-table-header-caption"><?php echo $article_comments_list->category_id->caption() ?></span><span class="ew-table-header-sort"><?php if ($article_comments_list->category_id->getSort() == "ASC") { ?><i class="fas fa-sort-up"></i><?php } elseif ($article_comments_list->category_id->getSort() == "DESC") { ?><i class="fas fa-sort-down"></i><?php } ?></span></div>
		</div></div></th>
	<?php } ?>
<?php } ?>
<?php if ($article_comments_list->name->Visible) { // name ?>
	<?php if ($article_comments_list->SortUrl($article_comments_list->name) == "") { ?>
		<th data-name="name" class="<?php echo $article_comments_list->name->headerCellClass() ?>"><div id="elh_article_comments_name" class="article_comments_name"><div class="ew-table-header-caption"><?php echo $article_comments_list->name->caption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="name" class="<?php echo $article_comments_list->name->headerCellClass() ?>"><div class="ew-pointer" onclick="ew.sort(event, '<?php echo $article_comments_list->SortUrl($article_comments_list->name) ?>', 1);"><div id="elh_article_comments_name" class="article_comments_name">
			<div class="ew-table-header-btn"><span class="ew-table-header-caption"><?php echo $article_comments_list->name->caption() ?><?php echo $Language->phrase("SrchLegend") ?></span><span class="ew-table-header-sort"><?php if ($article_comments_list->name->getSort() == "ASC") { ?><i class="fas fa-sort-up"></i><?php } elseif ($article_comments_list->name->getSort() == "DESC") { ?><i class="fas fa-sort-down"></i><?php } ?></span></div>
		</div></div></th>
	<?php } ?>
<?php } ?>
<?php if ($article_comments_list->title->Visible) { // title ?>
	<?php if ($article_comments_list->SortUrl($article_comments_list->title) == "") { ?>
		<th data-name="title" class="<?php echo $article_comments_list->title->headerCellClass() ?>"><div id="elh_article_comments_title" class="article_comments_title"><div class="ew-table-header-caption"><?php echo $article_comments_list->title->caption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="title" class="<?php echo $article_comments_list->title->headerCellClass() ?>"><div class="ew-pointer" onclick="ew.sort(event, '<?php echo $article_comments_list->SortUrl($article_comments_list->title) ?>', 1);"><div id="elh_article_comments_title" class="article_comments_title">
			<div class="ew-table-header-btn"><span class="ew-table-header-caption"><?php echo $article_comments_list->title->caption() ?><?php echo $Language->phrase("SrchLegend") ?></span><span class="ew-table-header-sort"><?php if ($article_comments_list->title->getSort() == "ASC") { ?><i class="fas fa-sort-up"></i><?php } elseif ($article_comments_list->title->getSort() == "DESC") { ?><i class="fas fa-sort-down"></i><?php } ?></span></div>
		</div></div></th>
	<?php } ?>
<?php } ?>
<?php if ($article_comments_list->comment_status->Visible) { // comment_status ?>
	<?php if ($article_comments_list->SortUrl($article_comments_list->comment_status) == "") { ?>
		<th data-name="comment_status" class="<?php echo $article_comments_list->comment_status->headerCellClass() ?>"><div id="elh_article_comments_comment_status" class="article_comments_comment_status"><div class="ew-table-header-caption"><?php echo $article_comments_list->comment_status->caption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="comment_status" class="<?php echo $article_comments_list->comment_status->headerCellClass() ?>"><div class="ew-pointer" onclick="ew.sort(event, '<?php echo $article_comments_list->SortUrl($article_comments_list->comment_status) ?>', 1);"><div id="elh_article_comments_comment_status" class="article_comments_comment_status">
			<div class="ew-table-header-btn"><span class="ew-table-header-caption"><?php echo $article_comments_list->comment_status->caption() ?></span><span class="ew-table-header-sort"><?php if ($article_comments_list->comment_status->getSort() == "ASC") { ?><i class="fas fa-sort-up"></i><?php } elseif ($article_comments_list->comment_status->getSort() == "DESC") { ?><i class="fas fa-sort-down"></i><?php } ?></span></div>
		</div></div></th>
	<?php } ?>
<?php } ?>
<?php if ($article_comments_list->comment_created->Visible) { // comment_created ?>
	<?php if ($article_comments_list->SortUrl($article_comments_list->comment_created) == "") { ?>
		<th data-name="comment_created" class="<?php echo $article_comments_list->comment_created->headerCellClass() ?>"><div id="elh_article_comments_comment_created" class="article_comments_comment_created"><div class="ew-table-header-caption"><?php echo $article_comments_list->comment_created->caption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="comment_created" class="<?php echo $article_comments_list->comment_created->headerCellClass() ?>"><div class="ew-pointer" onclick="ew.sort(event, '<?php echo $article_comments_list->SortUrl($article_comments_list->comment_created) ?>', 1);"><div id="elh_article_comments_comment_created" class="article_comments_comment_created">
			<div class="ew-table-header-btn"><span class="ew-table-header-caption"><?php echo $article_comments_list->comment_created->caption() ?></span><span class="ew-table-header-sort"><?php if ($article_comments_list->comment_created->getSort() == "ASC") { ?><i class="fas fa-sort-up"></i><?php } elseif ($article_comments_list->comment_created->getSort() == "DESC") { ?><i class="fas fa-sort-down"></i><?php } ?></span></div>
		</div></div></th>
	<?php } ?>
<?php } ?>
<?php

// Render list options (header, right)
$article_comments_list->ListOptions->render("header", "right");
?>
	</tr>
</thead>
<tbody>
<?php
if ($article_comments_list->ExportAll && $article_comments_list->isExport()) {
	$article_comments_list->StopRecord = $article_comments_list->TotalRecords;
} else {

	// Set the last record to display
	if ($article_comments_list->TotalRecords > $article_comments_list->StartRecord + $article_comments_list->DisplayRecords - 1)
		$article_comments_list->StopRecord = $article_comments_list->StartRecord + $article_comments_list->DisplayRecords - 1;
	else
		$article_comments_list->StopRecord = $article_comments_list->TotalRecords;
}
$article_comments_list->RecordCount = $article_comments_list->StartRecord - 1;
if ($article_comments_list->Recordset && !$article_comments_list->Recordset->EOF) {
	$article_comments_list->Recordset->moveFirst();
	$selectLimit = $article_comments_list->UseSelectLimit;
	if (!$selectLimit && $article_comments_list->StartRecord > 1)
		$article_comments_list->Recordset->move($article_comments_list->StartRecord - 1);
} elseif (!$article_comments->AllowAddDeleteRow && $article_comments_list->StopRecord == 0) {
	$article_comments_list->StopRecord = $article_comments->GridAddRowCount;
}

// Initialize aggregate
$article_comments->RowType = ROWTYPE_AGGREGATEINIT;
$article_comments->resetAttributes();
$article_comments_list->renderRow();
while ($article_comments_list->RecordCount < $article_comments_list->StopRecord) {
	$article_comments_list->RecordCount++;
	if ($article_comments_list->RecordCount >= $article_comments_list->StartRecord) {
		$article_comments_list->RowCount++;

		// Set up key count
		$article_comments_list->KeyCount = $article_comments_list->RowIndex;

		// Init row class and style
		$article_comments->resetAttributes();
		$article_comments->CssClass = "";
		if ($article_comments_list->isGridAdd()) {
		} else {
			$article_comments_list->loadRowValues($article_comments_list->Recordset); // Load row values
		}
		$article_comments->RowType = ROWTYPE_VIEW; // Render view

		// Set up row id / data-rowindex
		$article_comments->RowAttrs->merge(["data-rowindex" => $article_comments_list->RowCount, "id" => "r" . $article_comments_list->RowCount . "_article_comments", "data-rowtype" => $article_comments->RowType]);

		// Render row
		$article_comments_list->renderRow();

		// Render list options
		$article_comments_list->renderListOptions();
?>
	<tr <?php echo $article_comments->rowAttributes() ?>>
<?php

// Render list options (body, left)
$article_comments_list->ListOptions->render("body", "left", $article_comments_list->RowCount);
?>
	<?php if ($article_comments_list->category_id->Visible) { // category_id ?>
		<td data-name="category_id" <?php echo $article_comments_list->category_id->cellAttributes() ?>>
<span id="el<?php echo $article_comments_list->RowCount ?>_article_comments_category_id">
<span<?php echo $article_comments_list->category_id->viewAttributes() ?>><?php echo $article_comments_list->category_id->getViewValue() ?></span>
</span>
</td>
	<?php } ?>
	<?php if ($article_comments_list->name->Visible) { // name ?>
		<td data-name="name" <?php echo $article_comments_list->name->cellAttributes() ?>>
<span id="el<?php echo $article_comments_list->RowCount ?>_article_comments_name">
<span<?php echo $article_comments_list->name->viewAttributes() ?>><?php echo $article_comments_list->name->getViewValue() ?></span>
</span>
</td>
	<?php } ?>
	<?php if ($article_comments_list->title->Visible) { // title ?>
		<td data-name="title" <?php echo $article_comments_list->title->cellAttributes() ?>>
<span id="el<?php echo $article_comments_list->RowCount ?>_article_comments_title">
<span<?php echo $article_comments_list->title->viewAttributes() ?>><?php echo $article_comments_list->title->getViewValue() ?></span>
</span>
</td>
	<?php } ?>
	<?php if ($article_comments_list->comment_status->Visible) { // comment_status ?>
		<td data-name="comment_status" <?php echo $article_comments_list->comment_status->cellAttributes() ?>>
<span id="el<?php echo $article_comments_list->RowCount ?>_article_comments_comment_status">
<span<?php echo $article_comments_list->comment_status->viewAttributes() ?>><?php echo $article_comments_list->comment_status->getViewValue() ?></span>
</span>
</td>
	<?php } ?>
	<?php if ($article_comments_list->comment_created->Visible) { // comment_created ?>
		<td data-name="comment_created" <?php echo $article_comments_list->comment_created->cellAttributes() ?>>
<span id="el<?php echo $article_comments_list->RowCount ?>_article_comments_comment_created">
<span<?php echo $article_comments_list->comment_created->viewAttributes() ?>><?php echo $article_comments_list->comment_created->getViewValue() ?></span>
</span>
</td>
	<?php } ?>
<?php

// Render list options (body, right)
$article_comments_list->ListOptions->render("body", "right", $article_comments_list->RowCount);
?>
	</tr>
<?php
	}
	if (!$article_comments_list->isGridAdd())
		$article_comments_list->Recordset->moveNext();
}
?>
</tbody>
</table><!-- /.ew-table -->
<?php } ?>
</div><!-- /.ew-grid-middle-panel -->
<?php if (!$article_comments->CurrentAction) { ?>
<input type="hidden" name="action" id="action" value="">
<?php } ?>
</form><!-- /.ew-list-form -->
<?php

// Close recordset
if ($article_comments_list->Recordset)
	$article_comments_list->Recordset->Close();
?>
<?php if (!$article_comments_list->isExport()) { ?>
<div class="card-footer ew-grid-lower-panel">
<?php if (!$article_comments_list->isGridAdd()) { ?>
<form name="ew-pager-form" class="form-inline ew-form ew-pager-form" action="<?php echo CurrentPageName() ?>">
<?php echo $article_comments_list->Pager->render() ?>
</form>
<?php } ?>
<div class="ew-list-other-options">
<?php $article_comments_list->OtherOptions->render("body", "bottom") ?>
</div>
<div class="clearfix"></div>
</div>
<?php } ?>
</div><!-- /.ew-grid -->
<?php } ?>
<?php if ($article_comments_list->TotalRecords == 0 && !$article_comments->CurrentAction) { // Show other options ?>
<div class="ew-list-other-options">
<?php $article_comments_list->OtherOptions->render("body") ?>
</div>
<div class="clearfix"></div>
<?php } ?>
<?php
$article_comments_list->showPageFooter();
if (Config("DEBUG"))
	echo GetDebugMessage();
?>
<?php if (!$article_comments_list->isExport()) { ?>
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
$article_comments_list->terminate();
?>