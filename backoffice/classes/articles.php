<?php namespace PHPMaker2020\wachatradefinal; ?>
<?php

/**
 * Table class for articles
 */
class articles extends DbTable
{
	protected $SqlFrom = "";
	protected $SqlSelect = "";
	protected $SqlSelectList = "";
	protected $SqlWhere = "";
	protected $SqlGroupBy = "";
	protected $SqlHaving = "";
	protected $SqlOrderBy = "";
	public $UseSessionForListSql = TRUE;

	// Column CSS classes
	public $LeftColumnClass = "col-sm-2 col-form-label ew-label";
	public $RightColumnClass = "col-sm-10";
	public $OffsetColumnClass = "col-sm-10 offset-sm-2";
	public $TableLeftColumnClass = "w-col-2";

	// Export
	public $ExportDoc;

	// Fields
	public $article_id;
	public $meta_title;
	public $meta_keyword;
	public $meta_description;
	public $source;
	public $category_id;
	public $sub_category_id;
	public $title;
	public $short_description;
	public $description;
	public $feature_img;
	public $created_at;
	public $slug;
	public $status;

	// Constructor
	public function __construct()
	{
		global $Language, $CurrentLanguage;
		parent::__construct();

		// Language object
		if (!isset($Language))
			$Language = new Language();
		$this->TableVar = 'articles';
		$this->TableName = 'articles';
		$this->TableType = 'TABLE';

		// Update Table
		$this->UpdateTable = "`articles`";
		$this->Dbid = 'DB';
		$this->ExportAll = TRUE;
		$this->ExportPageBreakCount = 0; // Page break per every n record (PDF only)
		$this->ExportPageOrientation = "portrait"; // Page orientation (PDF only)
		$this->ExportPageSize = "a4"; // Page size (PDF only)
		$this->ExportExcelPageOrientation = ""; // Page orientation (PhpSpreadsheet only)
		$this->ExportExcelPageSize = ""; // Page size (PhpSpreadsheet only)
		$this->ExportWordPageOrientation = "portrait"; // Page orientation (PHPWord only)
		$this->ExportWordColumnWidth = NULL; // Cell width (PHPWord only)
		$this->DetailAdd = FALSE; // Allow detail add
		$this->DetailEdit = FALSE; // Allow detail edit
		$this->DetailView = FALSE; // Allow detail view
		$this->ShowMultipleDetails = FALSE; // Show multiple details
		$this->GridAddRowCount = 5;
		$this->AllowAddDeleteRow = TRUE; // Allow add/delete row
		$this->UserIDAllowSecurity = Config("DEFAULT_USER_ID_ALLOW_SECURITY"); // Default User ID allowed permissions
		$this->BasicSearch = new BasicSearch($this->TableVar);

		// article_id
		$this->article_id = new DbField('articles', 'articles', 'x_article_id', 'article_id', '`article_id`', '`article_id`', 3, 11, -1, FALSE, '`article_id`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'NO');
		$this->article_id->IsAutoIncrement = TRUE; // Autoincrement field
		$this->article_id->IsPrimaryKey = TRUE; // Primary key field
		$this->article_id->Sortable = TRUE; // Allow sort
		$this->article_id->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
		$this->fields['article_id'] = &$this->article_id;

		// meta_title
		$this->meta_title = new DbField('articles', 'articles', 'x_meta_title', 'meta_title', '`meta_title`', '`meta_title`', 201, 65535, -1, FALSE, '`meta_title`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'TEXTAREA');
		$this->meta_title->Sortable = TRUE; // Allow sort
		$this->fields['meta_title'] = &$this->meta_title;

		// meta_keyword
		$this->meta_keyword = new DbField('articles', 'articles', 'x_meta_keyword', 'meta_keyword', '`meta_keyword`', '`meta_keyword`', 201, 65535, -1, FALSE, '`meta_keyword`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'TEXTAREA');
		$this->meta_keyword->Sortable = TRUE; // Allow sort
		$this->fields['meta_keyword'] = &$this->meta_keyword;

		// meta_description
		$this->meta_description = new DbField('articles', 'articles', 'x_meta_description', 'meta_description', '`meta_description`', '`meta_description`', 201, 65535, -1, FALSE, '`meta_description`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'TEXTAREA');
		$this->meta_description->Sortable = TRUE; // Allow sort
		$this->fields['meta_description'] = &$this->meta_description;

		// source
		$this->source = new DbField('articles', 'articles', 'x_source', 'source', '`source`', '`source`', 201, 65535, -1, FALSE, '`source`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'TEXT');
		$this->source->Sortable = TRUE; // Allow sort
		$this->fields['source'] = &$this->source;

		// category_id
		$this->category_id = new DbField('articles', 'articles', 'x_category_id', 'category_id', '`category_id`', '`category_id`', 3, 11, -1, FALSE, '`category_id`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'SELECT');
		$this->category_id->Nullable = FALSE; // NOT NULL field
		$this->category_id->Required = TRUE; // Required field
		$this->category_id->Sortable = TRUE; // Allow sort
		$this->category_id->UsePleaseSelect = TRUE; // Use PleaseSelect by default
		$this->category_id->PleaseSelectText = $Language->phrase("PleaseSelect"); // "PleaseSelect" text
		$this->category_id->Lookup = new Lookup('category_id', 'category', FALSE, 'category_id', ["category_name","","",""], [], ["x_sub_category_id"], [], [], [], [], '', '');
		$this->category_id->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
		$this->fields['category_id'] = &$this->category_id;

		// sub_category_id
		$this->sub_category_id = new DbField('articles', 'articles', 'x_sub_category_id', 'sub_category_id', '`sub_category_id`', '`sub_category_id`', 3, 11, -1, FALSE, '`sub_category_id`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'SELECT');
		$this->sub_category_id->Sortable = TRUE; // Allow sort
		$this->sub_category_id->UsePleaseSelect = TRUE; // Use PleaseSelect by default
		$this->sub_category_id->PleaseSelectText = $Language->phrase("PleaseSelect"); // "PleaseSelect" text
		$this->sub_category_id->Lookup = new Lookup('sub_category_id', 'sub_category', FALSE, 'sub_category_id', ["sub_category_name","","",""], ["x_category_id"], [], ["category_id"], ["x_category_id"], [], [], '', '');
		$this->sub_category_id->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
		$this->fields['sub_category_id'] = &$this->sub_category_id;

		// title
		$this->title = new DbField('articles', 'articles', 'x_title', 'title', '`title`', '`title`', 200, 255, -1, FALSE, '`title`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'TEXT');
		$this->title->Nullable = FALSE; // NOT NULL field
		$this->title->Required = TRUE; // Required field
		$this->title->Sortable = TRUE; // Allow sort
		$this->fields['title'] = &$this->title;

		// short_description
		$this->short_description = new DbField('articles', 'articles', 'x_short_description', 'short_description', '`short_description`', '`short_description`', 201, 65535, -1, FALSE, '`short_description`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'TEXTAREA');
		$this->short_description->Nullable = FALSE; // NOT NULL field
		$this->short_description->Required = TRUE; // Required field
		$this->short_description->Sortable = TRUE; // Allow sort
		$this->fields['short_description'] = &$this->short_description;

		// description
		$this->description = new DbField('articles', 'articles', 'x_description', 'description', '`description`', '`description`', 201, 65535, -1, FALSE, '`description`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'TEXTAREA');
		$this->description->Required = TRUE; // Required field
		$this->description->Sortable = TRUE; // Allow sort
		$this->fields['description'] = &$this->description;

		// feature_img
		$this->feature_img = new DbField('articles', 'articles', 'x_feature_img', 'feature_img', '`feature_img`', '`feature_img`', 201, 65535, -1, TRUE, '`feature_img`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'FILE');
		$this->feature_img->Required = TRUE; // Required field
		$this->feature_img->Sortable = TRUE; // Allow sort
		$this->fields['feature_img'] = &$this->feature_img;

		// created_at
		$this->created_at = new DbField('articles', 'articles', 'x_created_at', 'created_at', '`created_at`', CastDateFieldForLike("`created_at`", 5, "DB"), 135, 19, 5, FALSE, '`created_at`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'TEXT');
		$this->created_at->Required = TRUE; // Required field
		$this->created_at->Sortable = TRUE; // Allow sort
		$this->created_at->DefaultErrorMessage = str_replace("%s", $GLOBALS["DATE_SEPARATOR"], $Language->phrase("IncorrectDateYMD"));
		$this->fields['created_at'] = &$this->created_at;

		// slug
		$this->slug = new DbField('articles', 'articles', 'x_slug', 'slug', '`slug`', '`slug`', 200, 255, -1, FALSE, '`slug`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'TEXT');
		$this->slug->Sortable = FALSE; // Allow sort
		$this->fields['slug'] = &$this->slug;

		// status
		$this->status = new DbField('articles', 'articles', 'x_status', 'status', '`status`', '`status`', 3, 11, -1, FALSE, '`status`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'SELECT');
		$this->status->Nullable = FALSE; // NOT NULL field
		$this->status->Sortable = TRUE; // Allow sort
		$this->status->UsePleaseSelect = TRUE; // Use PleaseSelect by default
		$this->status->PleaseSelectText = $Language->phrase("PleaseSelect"); // "PleaseSelect" text
		$this->status->Lookup = new Lookup('status', 'articles', FALSE, '', ["","","",""], [], [], [], [], [], [], '', '');
		$this->status->OptionCount = 2;
		$this->status->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
		$this->fields['status'] = &$this->status;
	}

	// Field Visibility
	public function getFieldVisibility($fldParm)
	{
		global $Security;
		return $this->$fldParm->Visible; // Returns original value
	}

	// Set left column class (must be predefined col-*-* classes of Bootstrap grid system)
	function setLeftColumnClass($class)
	{
		if (preg_match('/^col\-(\w+)\-(\d+)$/', $class, $match)) {
			$this->LeftColumnClass = $class . " col-form-label ew-label";
			$this->RightColumnClass = "col-" . $match[1] . "-" . strval(12 - (int)$match[2]);
			$this->OffsetColumnClass = $this->RightColumnClass . " " . str_replace("col-", "offset-", $class);
			$this->TableLeftColumnClass = preg_replace('/^col-\w+-(\d+)$/', "w-col-$1", $class); // Change to w-col-*
		}
	}

	// Single column sort
	public function updateSort(&$fld)
	{
		if ($this->CurrentOrder == $fld->Name) {
			$sortField = $fld->Expression;
			$lastSort = $fld->getSort();
			if ($this->CurrentOrderType == "ASC" || $this->CurrentOrderType == "DESC") {
				$thisSort = $this->CurrentOrderType;
			} else {
				$thisSort = ($lastSort == "ASC") ? "DESC" : "ASC";
			}
			$fld->setSort($thisSort);
			$this->setSessionOrderBy($sortField . " " . $thisSort); // Save to Session
		} else {
			$fld->setSort("");
		}
	}

	// Table level SQL
	public function getSqlFrom() // From
	{
		return ($this->SqlFrom != "") ? $this->SqlFrom : "`articles`";
	}
	public function sqlFrom() // For backward compatibility
	{
		return $this->getSqlFrom();
	}
	public function setSqlFrom($v)
	{
		$this->SqlFrom = $v;
	}
	public function getSqlSelect() // Select
	{
		return ($this->SqlSelect != "") ? $this->SqlSelect : "SELECT * FROM " . $this->getSqlFrom();
	}
	public function sqlSelect() // For backward compatibility
	{
		return $this->getSqlSelect();
	}
	public function setSqlSelect($v)
	{
		$this->SqlSelect = $v;
	}
	public function getSqlWhere() // Where
	{
		$where = ($this->SqlWhere != "") ? $this->SqlWhere : "";
		$this->TableFilter = "";
		AddFilter($where, $this->TableFilter);
		return $where;
	}
	public function sqlWhere() // For backward compatibility
	{
		return $this->getSqlWhere();
	}
	public function setSqlWhere($v)
	{
		$this->SqlWhere = $v;
	}
	public function getSqlGroupBy() // Group By
	{
		return ($this->SqlGroupBy != "") ? $this->SqlGroupBy : "";
	}
	public function sqlGroupBy() // For backward compatibility
	{
		return $this->getSqlGroupBy();
	}
	public function setSqlGroupBy($v)
	{
		$this->SqlGroupBy = $v;
	}
	public function getSqlHaving() // Having
	{
		return ($this->SqlHaving != "") ? $this->SqlHaving : "";
	}
	public function sqlHaving() // For backward compatibility
	{
		return $this->getSqlHaving();
	}
	public function setSqlHaving($v)
	{
		$this->SqlHaving = $v;
	}
	public function getSqlOrderBy() // Order By
	{
		return ($this->SqlOrderBy != "") ? $this->SqlOrderBy : "";
	}
	public function sqlOrderBy() // For backward compatibility
	{
		return $this->getSqlOrderBy();
	}
	public function setSqlOrderBy($v)
	{
		$this->SqlOrderBy = $v;
	}

	// Apply User ID filters
	public function applyUserIDFilters($filter, $id = "")
	{
		return $filter;
	}

	// Check if User ID security allows view all
	public function userIDAllow($id = "")
	{
		$allow = $this->UserIDAllowSecurity;
		switch ($id) {
			case "add":
			case "copy":
			case "gridadd":
			case "register":
			case "addopt":
				return (($allow & 1) == 1);
			case "edit":
			case "gridedit":
			case "update":
			case "changepwd":
			case "forgotpwd":
				return (($allow & 4) == 4);
			case "delete":
				return (($allow & 2) == 2);
			case "view":
				return (($allow & 32) == 32);
			case "search":
				return (($allow & 64) == 64);
			case "lookup":
				return (($allow & 256) == 256);
			default:
				return (($allow & 8) == 8);
		}
	}

	// Get recordset
	public function getRecordset($sql, $rowcnt = -1, $offset = -1)
	{
		$conn = $this->getConnection();
		$conn->raiseErrorFn = Config("ERROR_FUNC");
		$rs = $conn->selectLimit($sql, $rowcnt, $offset);
		$conn->raiseErrorFn = "";
		return $rs;
	}

	// Get record count
	public function getRecordCount($sql, $c = NULL)
	{
		$cnt = -1;
		$rs = NULL;
		$sql = preg_replace('/\/\*BeginOrderBy\*\/[\s\S]+\/\*EndOrderBy\*\//', "", $sql); // Remove ORDER BY clause (MSSQL)
		$pattern = '/^SELECT\s([\s\S]+)\sFROM\s/i';

		// Skip Custom View / SubQuery / SELECT DISTINCT / ORDER BY
		if (($this->TableType == 'TABLE' || $this->TableType == 'VIEW' || $this->TableType == 'LINKTABLE') &&
			preg_match($pattern, $sql) && !preg_match('/\(\s*(SELECT[^)]+)\)/i', $sql) &&
			!preg_match('/^\s*select\s+distinct\s+/i', $sql) && !preg_match('/\s+order\s+by\s+/i', $sql)) {
			$sqlwrk = "SELECT COUNT(*) FROM " . preg_replace($pattern, "", $sql);
		} else {
			$sqlwrk = "SELECT COUNT(*) FROM (" . $sql . ") COUNT_TABLE";
		}
		$conn = $c ?: $this->getConnection();
		if ($rs = $conn->execute($sqlwrk)) {
			if (!$rs->EOF && $rs->FieldCount() > 0) {
				$cnt = $rs->fields[0];
				$rs->close();
			}
			return (int)$cnt;
		}

		// Unable to get count, get record count directly
		if ($rs = $conn->execute($sql)) {
			$cnt = $rs->RecordCount();
			$rs->close();
			return (int)$cnt;
		}
		return $cnt;
	}

	// Get SQL
	public function getSql($where, $orderBy = "")
	{
		return BuildSelectSql($this->getSqlSelect(), $this->getSqlWhere(),
			$this->getSqlGroupBy(), $this->getSqlHaving(), $this->getSqlOrderBy(),
			$where, $orderBy);
	}

	// Table SQL
	public function getCurrentSql()
	{
		$filter = $this->CurrentFilter;
		$filter = $this->applyUserIDFilters($filter);
		$sort = $this->getSessionOrderBy();
		return $this->getSql($filter, $sort);
	}

	// Table SQL with List page filter
	public function getListSql()
	{
		$filter = $this->UseSessionForListSql ? $this->getSessionWhere() : "";
		AddFilter($filter, $this->CurrentFilter);
		$filter = $this->applyUserIDFilters($filter);
		$this->Recordset_Selecting($filter);
		$select = $this->getSqlSelect();
		$sort = $this->UseSessionForListSql ? $this->getSessionOrderBy() : "";
		return BuildSelectSql($select, $this->getSqlWhere(), $this->getSqlGroupBy(),
			$this->getSqlHaving(), $this->getSqlOrderBy(), $filter, $sort);
	}

	// Get ORDER BY clause
	public function getOrderBy()
	{
		$sort = $this->getSessionOrderBy();
		return BuildSelectSql("", "", "", "", $this->getSqlOrderBy(), "", $sort);
	}

	// Get record count based on filter (for detail record count in master table pages)
	public function loadRecordCount($filter)
	{
		$origFilter = $this->CurrentFilter;
		$this->CurrentFilter = $filter;
		$this->Recordset_Selecting($this->CurrentFilter);
		$select = $this->TableType == 'CUSTOMVIEW' ? $this->getSqlSelect() : "SELECT * FROM " . $this->getSqlFrom();
		$groupBy = $this->TableType == 'CUSTOMVIEW' ? $this->getSqlGroupBy() : "";
		$having = $this->TableType == 'CUSTOMVIEW' ? $this->getSqlHaving() : "";
		$sql = BuildSelectSql($select, $this->getSqlWhere(), $groupBy, $having, "", $this->CurrentFilter, "");
		$cnt = $this->getRecordCount($sql);
		$this->CurrentFilter = $origFilter;
		return $cnt;
	}

	// Get record count (for current List page)
	public function listRecordCount()
	{
		$filter = $this->getSessionWhere();
		AddFilter($filter, $this->CurrentFilter);
		$filter = $this->applyUserIDFilters($filter);
		$this->Recordset_Selecting($filter);
		$select = $this->TableType == 'CUSTOMVIEW' ? $this->getSqlSelect() : "SELECT * FROM " . $this->getSqlFrom();
		$groupBy = $this->TableType == 'CUSTOMVIEW' ? $this->getSqlGroupBy() : "";
		$having = $this->TableType == 'CUSTOMVIEW' ? $this->getSqlHaving() : "";
		$sql = BuildSelectSql($select, $this->getSqlWhere(), $groupBy, $having, "", $filter, "");
		$cnt = $this->getRecordCount($sql);
		return $cnt;
	}

	// INSERT statement
	protected function insertSql(&$rs)
	{
		$names = "";
		$values = "";
		foreach ($rs as $name => $value) {
			if (!isset($this->fields[$name]) || $this->fields[$name]->IsCustom)
				continue;
			$names .= $this->fields[$name]->Expression . ",";
			$values .= QuotedValue($value, $this->fields[$name]->DataType, $this->Dbid) . ",";
		}
		$names = preg_replace('/,+$/', "", $names);
		$values = preg_replace('/,+$/', "", $values);
		return "INSERT INTO " . $this->UpdateTable . " (" . $names . ") VALUES (" . $values . ")";
	}

	// Insert
	public function insert(&$rs)
	{
		$conn = $this->getConnection();
		$success = $conn->execute($this->insertSql($rs));
		if ($success) {

			// Get insert id if necessary
			$this->article_id->setDbValue($conn->insert_ID());
			$rs['article_id'] = $this->article_id->DbValue;
		}
		return $success;
	}

	// UPDATE statement
	protected function updateSql(&$rs, $where = "", $curfilter = TRUE)
	{
		$sql = "UPDATE " . $this->UpdateTable . " SET ";
		foreach ($rs as $name => $value) {
			if (!isset($this->fields[$name]) || $this->fields[$name]->IsCustom || $this->fields[$name]->IsAutoIncrement)
				continue;
			$sql .= $this->fields[$name]->Expression . "=";
			$sql .= QuotedValue($value, $this->fields[$name]->DataType, $this->Dbid) . ",";
		}
		$sql = preg_replace('/,+$/', "", $sql);
		$filter = ($curfilter) ? $this->CurrentFilter : "";
		if (is_array($where))
			$where = $this->arrayToFilter($where);
		AddFilter($filter, $where);
		if ($filter != "")
			$sql .= " WHERE " . $filter;
		return $sql;
	}

	// Update
	public function update(&$rs, $where = "", $rsold = NULL, $curfilter = TRUE)
	{
		$conn = $this->getConnection();
		$success = $conn->execute($this->updateSql($rs, $where, $curfilter));
		return $success;
	}

	// DELETE statement
	protected function deleteSql(&$rs, $where = "", $curfilter = TRUE)
	{
		$sql = "DELETE FROM " . $this->UpdateTable . " WHERE ";
		if (is_array($where))
			$where = $this->arrayToFilter($where);
		if ($rs) {
			if (array_key_exists('article_id', $rs))
				AddFilter($where, QuotedName('article_id', $this->Dbid) . '=' . QuotedValue($rs['article_id'], $this->article_id->DataType, $this->Dbid));
		}
		$filter = ($curfilter) ? $this->CurrentFilter : "";
		AddFilter($filter, $where);
		if ($filter != "")
			$sql .= $filter;
		else
			$sql .= "0=1"; // Avoid delete
		return $sql;
	}

	// Delete
	public function delete(&$rs, $where = "", $curfilter = FALSE)
	{
		$success = TRUE;
		$conn = $this->getConnection();
		if ($success)
			$success = $conn->execute($this->deleteSql($rs, $where, $curfilter));
		return $success;
	}

	// Load DbValue from recordset or array
	protected function loadDbValues(&$rs)
	{
		if (!$rs || !is_array($rs) && $rs->EOF)
			return;
		$row = is_array($rs) ? $rs : $rs->fields;
		$this->article_id->DbValue = $row['article_id'];
		$this->meta_title->DbValue = $row['meta_title'];
		$this->meta_keyword->DbValue = $row['meta_keyword'];
		$this->meta_description->DbValue = $row['meta_description'];
		$this->source->DbValue = $row['source'];
		$this->category_id->DbValue = $row['category_id'];
		$this->sub_category_id->DbValue = $row['sub_category_id'];
		$this->title->DbValue = $row['title'];
		$this->short_description->DbValue = $row['short_description'];
		$this->description->DbValue = $row['description'];
		$this->feature_img->Upload->DbValue = $row['feature_img'];
		$this->created_at->DbValue = $row['created_at'];
		$this->slug->DbValue = $row['slug'];
		$this->status->DbValue = $row['status'];
	}

	// Delete uploaded files
	public function deleteUploadedFiles($row)
	{
		$this->loadDbValues($row);
		$this->feature_img->OldUploadPath = "../img/articleimg/";
		$oldFiles = EmptyValue($row['feature_img']) ? [] : [$row['feature_img']];
		foreach ($oldFiles as $oldFile) {
			if (file_exists($this->feature_img->oldPhysicalUploadPath() . $oldFile))
				@unlink($this->feature_img->oldPhysicalUploadPath() . $oldFile);
		}
	}

	// Record filter WHERE clause
	protected function sqlKeyFilter()
	{
		return "`article_id` = @article_id@";
	}

	// Get record filter
	public function getRecordFilter($row = NULL)
	{
		$keyFilter = $this->sqlKeyFilter();
		if (is_array($row))
			$val = array_key_exists('article_id', $row) ? $row['article_id'] : NULL;
		else
			$val = $this->article_id->OldValue !== NULL ? $this->article_id->OldValue : $this->article_id->CurrentValue;
		if (!is_numeric($val))
			return "0=1"; // Invalid key
		if ($val == NULL)
			return "0=1"; // Invalid key
		else
			$keyFilter = str_replace("@article_id@", AdjustSql($val, $this->Dbid), $keyFilter); // Replace key value
		return $keyFilter;
	}

	// Return page URL
	public function getReturnUrl()
	{
		$name = PROJECT_NAME . "_" . $this->TableVar . "_" . Config("TABLE_RETURN_URL");

		// Get referer URL automatically
		if (ServerVar("HTTP_REFERER") != "" && ReferPageName() != CurrentPageName() && ReferPageName() != "login.php") // Referer not same page or login page
			$_SESSION[$name] = ServerVar("HTTP_REFERER"); // Save to Session
		if (@$_SESSION[$name] != "") {
			return $_SESSION[$name];
		} else {
			return "articleslist.php";
		}
	}
	public function setReturnUrl($v)
	{
		$_SESSION[PROJECT_NAME . "_" . $this->TableVar . "_" . Config("TABLE_RETURN_URL")] = $v;
	}

	// Get modal caption
	public function getModalCaption($pageName)
	{
		global $Language;
		if ($pageName == "articlesview.php")
			return $Language->phrase("View");
		elseif ($pageName == "articlesedit.php")
			return $Language->phrase("Edit");
		elseif ($pageName == "articlesadd.php")
			return $Language->phrase("Add");
		else
			return "";
	}

	// List URL
	public function getListUrl()
	{
		return "articleslist.php";
	}

	// View URL
	public function getViewUrl($parm = "")
	{
		if ($parm != "")
			$url = $this->keyUrl("articlesview.php", $this->getUrlParm($parm));
		else
			$url = $this->keyUrl("articlesview.php", $this->getUrlParm(Config("TABLE_SHOW_DETAIL") . "="));
		return $this->addMasterUrl($url);
	}

	// Add URL
	public function getAddUrl($parm = "")
	{
		if ($parm != "")
			$url = "articlesadd.php?" . $this->getUrlParm($parm);
		else
			$url = "articlesadd.php";
		return $this->addMasterUrl($url);
	}

	// Edit URL
	public function getEditUrl($parm = "")
	{
		$url = $this->keyUrl("articlesedit.php", $this->getUrlParm($parm));
		return $this->addMasterUrl($url);
	}

	// Inline edit URL
	public function getInlineEditUrl()
	{
		$url = $this->keyUrl(CurrentPageName(), $this->getUrlParm("action=edit"));
		return $this->addMasterUrl($url);
	}

	// Copy URL
	public function getCopyUrl($parm = "")
	{
		$url = $this->keyUrl("articlesadd.php", $this->getUrlParm($parm));
		return $this->addMasterUrl($url);
	}

	// Inline copy URL
	public function getInlineCopyUrl()
	{
		$url = $this->keyUrl(CurrentPageName(), $this->getUrlParm("action=copy"));
		return $this->addMasterUrl($url);
	}

	// Delete URL
	public function getDeleteUrl()
	{
		return $this->keyUrl("articlesdelete.php", $this->getUrlParm());
	}

	// Add master url
	public function addMasterUrl($url)
	{
		return $url;
	}
	public function keyToJson($htmlEncode = FALSE)
	{
		$json = "";
		$json .= "article_id:" . JsonEncode($this->article_id->CurrentValue, "number");
		$json = "{" . $json . "}";
		if ($htmlEncode)
			$json = HtmlEncode($json);
		return $json;
	}

	// Add key value to URL
	public function keyUrl($url, $parm = "")
	{
		$url = $url . "?";
		if ($parm != "")
			$url .= $parm . "&";
		if ($this->article_id->CurrentValue != NULL) {
			$url .= "article_id=" . urlencode($this->article_id->CurrentValue);
		} else {
			return "javascript:ew.alert(ew.language.phrase('InvalidRecord'));";
		}
		return $url;
	}

	// Sort URL
	public function sortUrl(&$fld)
	{
		if ($this->CurrentAction || $this->isExport() ||
			in_array($fld->Type, [128, 204, 205])) { // Unsortable data type
				return "";
		} elseif ($fld->Sortable) {
			$urlParm = $this->getUrlParm("order=" . urlencode($fld->Name) . "&amp;ordertype=" . $fld->reverseSort());
			return $this->addMasterUrl(CurrentPageName() . "?" . $urlParm);
		} else {
			return "";
		}
	}

	// Get record keys from Post/Get/Session
	public function getRecordKeys()
	{
		$arKeys = [];
		$arKey = [];
		if (Param("key_m") !== NULL) {
			$arKeys = Param("key_m");
			$cnt = count($arKeys);
		} else {
			if (Param("article_id") !== NULL)
				$arKeys[] = Param("article_id");
			elseif (IsApi() && Key(0) !== NULL)
				$arKeys[] = Key(0);
			elseif (IsApi() && Route(2) !== NULL)
				$arKeys[] = Route(2);
			else
				$arKeys = NULL; // Do not setup

			//return $arKeys; // Do not return yet, so the values will also be checked by the following code
		}

		// Check keys
		$ar = [];
		if (is_array($arKeys)) {
			foreach ($arKeys as $key) {
				if (!is_numeric($key))
					continue;
				$ar[] = $key;
			}
		}
		return $ar;
	}

	// Get filter from record keys
	public function getFilterFromRecordKeys($setCurrent = TRUE)
	{
		$arKeys = $this->getRecordKeys();
		$keyFilter = "";
		foreach ($arKeys as $key) {
			if ($keyFilter != "") $keyFilter .= " OR ";
			if ($setCurrent)
				$this->article_id->CurrentValue = $key;
			else
				$this->article_id->OldValue = $key;
			$keyFilter .= "(" . $this->getRecordFilter() . ")";
		}
		return $keyFilter;
	}

	// Load rows based on filter
	public function &loadRs($filter)
	{

		// Set up filter (WHERE Clause)
		$sql = $this->getSql($filter);
		$conn = $this->getConnection();
		$rs = $conn->execute($sql);
		return $rs;
	}

	// Load row values from recordset
	public function loadListRowValues(&$rs)
	{
		$this->article_id->setDbValue($rs->fields('article_id'));
		$this->meta_title->setDbValue($rs->fields('meta_title'));
		$this->meta_keyword->setDbValue($rs->fields('meta_keyword'));
		$this->meta_description->setDbValue($rs->fields('meta_description'));
		$this->source->setDbValue($rs->fields('source'));
		$this->category_id->setDbValue($rs->fields('category_id'));
		$this->sub_category_id->setDbValue($rs->fields('sub_category_id'));
		$this->title->setDbValue($rs->fields('title'));
		$this->short_description->setDbValue($rs->fields('short_description'));
		$this->description->setDbValue($rs->fields('description'));
		$this->feature_img->Upload->DbValue = $rs->fields('feature_img');
		$this->created_at->setDbValue($rs->fields('created_at'));
		$this->slug->setDbValue($rs->fields('slug'));
		$this->status->setDbValue($rs->fields('status'));
	}

	// Render list row values
	public function renderListRow()
	{
		global $Security, $CurrentLanguage, $Language;

		// Call Row Rendering event
		$this->Row_Rendering();

		// Common render codes
		// article_id
		// meta_title
		// meta_keyword
		// meta_description
		// source
		// category_id
		// sub_category_id
		// title
		// short_description
		// description
		// feature_img
		// created_at
		// slug

		$this->slug->CellCssStyle = "white-space: nowrap;";

		// status
		// article_id

		$this->article_id->ViewValue = $this->article_id->CurrentValue;
		$this->article_id->ViewCustomAttributes = "";

		// meta_title
		$this->meta_title->ViewValue = $this->meta_title->CurrentValue;
		$this->meta_title->ViewCustomAttributes = "";

		// meta_keyword
		$this->meta_keyword->ViewValue = $this->meta_keyword->CurrentValue;
		$this->meta_keyword->ViewCustomAttributes = "";

		// meta_description
		$this->meta_description->ViewValue = $this->meta_description->CurrentValue;
		$this->meta_description->ViewCustomAttributes = "";

		// source
		$this->source->ViewValue = $this->source->CurrentValue;
		$this->source->ViewCustomAttributes = "";

		// category_id
		$curVal = strval($this->category_id->CurrentValue);
		if ($curVal != "") {
			$this->category_id->ViewValue = $this->category_id->lookupCacheOption($curVal);
			if ($this->category_id->ViewValue === NULL) { // Lookup from database
				$filterWrk = "`category_id`" . SearchString("=", $curVal, DATATYPE_NUMBER, "");
				$sqlWrk = $this->category_id->Lookup->getSql(FALSE, $filterWrk, '', $this);
				$rswrk = Conn()->execute($sqlWrk);
				if ($rswrk && !$rswrk->EOF) { // Lookup values found
					$arwrk = [];
					$arwrk[1] = $rswrk->fields('df');
					$this->category_id->ViewValue = $this->category_id->displayValue($arwrk);
					$rswrk->Close();
				} else {
					$this->category_id->ViewValue = $this->category_id->CurrentValue;
				}
			}
		} else {
			$this->category_id->ViewValue = NULL;
		}
		$this->category_id->ViewCustomAttributes = "";

		// sub_category_id
		$curVal = strval($this->sub_category_id->CurrentValue);
		if ($curVal != "") {
			$this->sub_category_id->ViewValue = $this->sub_category_id->lookupCacheOption($curVal);
			if ($this->sub_category_id->ViewValue === NULL) { // Lookup from database
				$filterWrk = "`sub_category_id`" . SearchString("=", $curVal, DATATYPE_NUMBER, "");
				$sqlWrk = $this->sub_category_id->Lookup->getSql(FALSE, $filterWrk, '', $this);
				$rswrk = Conn()->execute($sqlWrk);
				if ($rswrk && !$rswrk->EOF) { // Lookup values found
					$arwrk = [];
					$arwrk[1] = $rswrk->fields('df');
					$this->sub_category_id->ViewValue = $this->sub_category_id->displayValue($arwrk);
					$rswrk->Close();
				} else {
					$this->sub_category_id->ViewValue = $this->sub_category_id->CurrentValue;
				}
			}
		} else {
			$this->sub_category_id->ViewValue = NULL;
		}
		$this->sub_category_id->ViewCustomAttributes = "";

		// title
		$this->title->ViewValue = $this->title->CurrentValue;
		$this->title->ViewCustomAttributes = "";

		// short_description
		$this->short_description->ViewValue = $this->short_description->CurrentValue;
		$this->short_description->ViewCustomAttributes = "";

		// description
		$this->description->ViewValue = $this->description->CurrentValue;
		$this->description->ViewCustomAttributes = "";

		// feature_img
		$this->feature_img->UploadPath = "../img/articleimg/";
		if (!EmptyValue($this->feature_img->Upload->DbValue)) {
			$this->feature_img->ViewValue = $this->feature_img->Upload->DbValue;
		} else {
			$this->feature_img->ViewValue = "";
		}
		$this->feature_img->ViewCustomAttributes = "";

		// created_at
		$this->created_at->ViewValue = $this->created_at->CurrentValue;
		$this->created_at->ViewValue = FormatDateTime($this->created_at->ViewValue, 5);
		$this->created_at->ViewCustomAttributes = "";

		// slug
		$this->slug->ViewValue = $this->slug->CurrentValue;
		$this->slug->ViewCustomAttributes = "";

		// status
		if (strval($this->status->CurrentValue) != "") {
			$this->status->ViewValue = $this->status->optionCaption($this->status->CurrentValue);
		} else {
			$this->status->ViewValue = NULL;
		}
		$this->status->ViewCustomAttributes = "";

		// article_id
		$this->article_id->LinkCustomAttributes = "";
		$this->article_id->HrefValue = "";
		$this->article_id->TooltipValue = "";

		// meta_title
		$this->meta_title->LinkCustomAttributes = "";
		$this->meta_title->HrefValue = "";
		$this->meta_title->TooltipValue = "";

		// meta_keyword
		$this->meta_keyword->LinkCustomAttributes = "";
		$this->meta_keyword->HrefValue = "";
		$this->meta_keyword->TooltipValue = "";

		// meta_description
		$this->meta_description->LinkCustomAttributes = "";
		$this->meta_description->HrefValue = "";
		$this->meta_description->TooltipValue = "";

		// source
		$this->source->LinkCustomAttributes = "";
		$this->source->HrefValue = "";
		$this->source->TooltipValue = "";

		// category_id
		$this->category_id->LinkCustomAttributes = "";
		$this->category_id->HrefValue = "";
		$this->category_id->TooltipValue = "";

		// sub_category_id
		$this->sub_category_id->LinkCustomAttributes = "";
		$this->sub_category_id->HrefValue = "";
		$this->sub_category_id->TooltipValue = "";

		// title
		$this->title->LinkCustomAttributes = "";
		$this->title->HrefValue = "";
		$this->title->TooltipValue = "";

		// short_description
		$this->short_description->LinkCustomAttributes = "";
		$this->short_description->HrefValue = "";
		$this->short_description->TooltipValue = "";

		// description
		$this->description->LinkCustomAttributes = "";
		$this->description->HrefValue = "";
		$this->description->TooltipValue = "";

		// feature_img
		$this->feature_img->LinkCustomAttributes = "";
		$this->feature_img->HrefValue = "";
		$this->feature_img->ExportHrefValue = $this->feature_img->UploadPath . $this->feature_img->Upload->DbValue;
		$this->feature_img->TooltipValue = "";

		// created_at
		$this->created_at->LinkCustomAttributes = "";
		$this->created_at->HrefValue = "";
		$this->created_at->TooltipValue = "";

		// slug
		$this->slug->LinkCustomAttributes = "";
		$this->slug->HrefValue = "";
		$this->slug->TooltipValue = "";

		// status
		$this->status->LinkCustomAttributes = "";
		$this->status->HrefValue = "";
		$this->status->TooltipValue = "";

		// Call Row Rendered event
		$this->Row_Rendered();

		// Save data for Custom Template
		$this->Rows[] = $this->customTemplateFieldValues();
	}

	// Render edit row values
	public function renderEditRow()
	{
		global $Security, $CurrentLanguage, $Language;

		// Call Row Rendering event
		$this->Row_Rendering();

		// article_id
		$this->article_id->EditAttrs["class"] = "form-control";
		$this->article_id->EditCustomAttributes = "";
		$this->article_id->EditValue = $this->article_id->CurrentValue;
		$this->article_id->ViewCustomAttributes = "";

		// meta_title
		$this->meta_title->EditAttrs["class"] = "form-control";
		$this->meta_title->EditCustomAttributes = "";
		$this->meta_title->EditValue = $this->meta_title->CurrentValue;
		$this->meta_title->PlaceHolder = RemoveHtml($this->meta_title->caption());

		// meta_keyword
		$this->meta_keyword->EditAttrs["class"] = "form-control";
		$this->meta_keyword->EditCustomAttributes = "";
		$this->meta_keyword->EditValue = $this->meta_keyword->CurrentValue;
		$this->meta_keyword->PlaceHolder = RemoveHtml($this->meta_keyword->caption());

		// meta_description
		$this->meta_description->EditAttrs["class"] = "form-control";
		$this->meta_description->EditCustomAttributes = "";
		$this->meta_description->EditValue = $this->meta_description->CurrentValue;
		$this->meta_description->PlaceHolder = RemoveHtml($this->meta_description->caption());

		// source
		$this->source->EditAttrs["class"] = "form-control";
		$this->source->EditCustomAttributes = "";
		if (!$this->source->Raw)
			$this->source->CurrentValue = HtmlDecode($this->source->CurrentValue);
		$this->source->EditValue = $this->source->CurrentValue;
		$this->source->PlaceHolder = RemoveHtml($this->source->caption());

		// category_id
		$this->category_id->EditAttrs["class"] = "form-control";
		$this->category_id->EditCustomAttributes = "";

		// sub_category_id
		$this->sub_category_id->EditAttrs["class"] = "form-control";
		$this->sub_category_id->EditCustomAttributes = "";

		// title
		$this->title->EditAttrs["class"] = "form-control";
		$this->title->EditCustomAttributes = "";
		if (!$this->title->Raw)
			$this->title->CurrentValue = HtmlDecode($this->title->CurrentValue);
		$this->title->EditValue = $this->title->CurrentValue;
		$this->title->PlaceHolder = RemoveHtml($this->title->caption());

		// short_description
		$this->short_description->EditAttrs["class"] = "form-control";
		$this->short_description->EditCustomAttributes = "maxlength=200";
		$this->short_description->EditValue = $this->short_description->CurrentValue;
		$this->short_description->PlaceHolder = RemoveHtml($this->short_description->caption());

		// description
		$this->description->EditAttrs["class"] = "form-control";
		$this->description->EditCustomAttributes = "";
		$this->description->EditValue = $this->description->CurrentValue;
		$this->description->PlaceHolder = RemoveHtml($this->description->caption());

		// feature_img
		$this->feature_img->EditAttrs["class"] = "form-control";
		$this->feature_img->EditCustomAttributes = "";
		$this->feature_img->UploadPath = "../img/articleimg/";
		if (!EmptyValue($this->feature_img->Upload->DbValue)) {
			$this->feature_img->EditValue = $this->feature_img->Upload->DbValue;
		} else {
			$this->feature_img->EditValue = "";
		}
		if (!EmptyValue($this->feature_img->CurrentValue))
				$this->feature_img->Upload->FileName = $this->feature_img->CurrentValue;

		// created_at
		$this->created_at->EditAttrs["class"] = "form-control";
		$this->created_at->EditCustomAttributes = "";
		$this->created_at->EditValue = FormatDateTime($this->created_at->CurrentValue, 5);
		$this->created_at->PlaceHolder = RemoveHtml($this->created_at->caption());

		// slug
		$this->slug->EditAttrs["class"] = "form-control";
		$this->slug->EditCustomAttributes = "";
		if (!$this->slug->Raw)
			$this->slug->CurrentValue = HtmlDecode($this->slug->CurrentValue);
		$this->slug->EditValue = $this->slug->CurrentValue;
		$this->slug->PlaceHolder = RemoveHtml($this->slug->caption());

		// status
		$this->status->EditAttrs["class"] = "form-control";
		$this->status->EditCustomAttributes = "";
		$this->status->EditValue = $this->status->options(TRUE);

		// Call Row Rendered event
		$this->Row_Rendered();
	}

	// Aggregate list row values
	public function aggregateListRowValues()
	{
	}

	// Aggregate list row (for rendering)
	public function aggregateListRow()
	{

		// Call Row Rendered event
		$this->Row_Rendered();
	}

	// Export data in HTML/CSV/Word/Excel/Email/PDF format
	public function exportDocument($doc, $recordset, $startRec = 1, $stopRec = 1, $exportPageType = "")
	{
		if (!$recordset || !$doc)
			return;
		if (!$doc->ExportCustom) {

			// Write header
			$doc->exportTableHeader();
			if ($doc->Horizontal) { // Horizontal format, write header
				$doc->beginExportRow();
				if ($exportPageType == "view") {
					$doc->exportCaption($this->article_id);
					$doc->exportCaption($this->meta_title);
					$doc->exportCaption($this->meta_keyword);
					$doc->exportCaption($this->meta_description);
					$doc->exportCaption($this->source);
					$doc->exportCaption($this->category_id);
					$doc->exportCaption($this->sub_category_id);
					$doc->exportCaption($this->title);
					$doc->exportCaption($this->short_description);
					$doc->exportCaption($this->description);
					$doc->exportCaption($this->feature_img);
					$doc->exportCaption($this->created_at);
					$doc->exportCaption($this->status);
				} else {
					$doc->exportCaption($this->article_id);
					$doc->exportCaption($this->category_id);
					$doc->exportCaption($this->sub_category_id);
					$doc->exportCaption($this->title);
					$doc->exportCaption($this->created_at);
					$doc->exportCaption($this->status);
				}
				$doc->endExportRow();
			}
		}

		// Move to first record
		$recCnt = $startRec - 1;
		if (!$recordset->EOF) {
			$recordset->moveFirst();
			if ($startRec > 1)
				$recordset->move($startRec - 1);
		}
		while (!$recordset->EOF && $recCnt < $stopRec) {
			$recCnt++;
			if ($recCnt >= $startRec) {
				$rowCnt = $recCnt - $startRec + 1;

				// Page break
				if ($this->ExportPageBreakCount > 0) {
					if ($rowCnt > 1 && ($rowCnt - 1) % $this->ExportPageBreakCount == 0)
						$doc->exportPageBreak();
				}
				$this->loadListRowValues($recordset);

				// Render row
				$this->RowType = ROWTYPE_VIEW; // Render view
				$this->resetAttributes();
				$this->renderListRow();
				if (!$doc->ExportCustom) {
					$doc->beginExportRow($rowCnt); // Allow CSS styles if enabled
					if ($exportPageType == "view") {
						$doc->exportField($this->article_id);
						$doc->exportField($this->meta_title);
						$doc->exportField($this->meta_keyword);
						$doc->exportField($this->meta_description);
						$doc->exportField($this->source);
						$doc->exportField($this->category_id);
						$doc->exportField($this->sub_category_id);
						$doc->exportField($this->title);
						$doc->exportField($this->short_description);
						$doc->exportField($this->description);
						$doc->exportField($this->feature_img);
						$doc->exportField($this->created_at);
						$doc->exportField($this->status);
					} else {
						$doc->exportField($this->article_id);
						$doc->exportField($this->category_id);
						$doc->exportField($this->sub_category_id);
						$doc->exportField($this->title);
						$doc->exportField($this->created_at);
						$doc->exportField($this->status);
					}
					$doc->endExportRow($rowCnt);
				}
			}

			// Call Row Export server event
			if ($doc->ExportCustom)
				$this->Row_Export($recordset->fields);
			$recordset->moveNext();
		}
		if (!$doc->ExportCustom) {
			$doc->exportTableFooter();
		}
	}

	// Get file data
	public function getFileData($fldparm, $key, $resize, $width = 0, $height = 0)
	{
		$width = ($width > 0) ? $width : Config("THUMBNAIL_DEFAULT_WIDTH");
		$height = ($height > 0) ? $height : Config("THUMBNAIL_DEFAULT_HEIGHT");

		// Set up field name / file name field / file type field
		$fldName = "";
		$fileNameFld = "";
		$fileTypeFld = "";
		if ($fldparm == 'feature_img') {
			$fldName = "feature_img";
			$fileNameFld = "feature_img";
		} else {
			return FALSE; // Incorrect field
		}

		// Set up key values
		$ar = explode(Config("COMPOSITE_KEY_SEPARATOR"), $key);
		if (count($ar) == 1) {
			$this->article_id->CurrentValue = $ar[0];
		} else {
			return FALSE; // Incorrect key
		}

		// Set up filter (WHERE Clause)
		$filter = $this->getRecordFilter();
		$this->CurrentFilter = $filter;
		$sql = $this->getCurrentSql();
		$conn = $this->getConnection();
		$dbtype = GetConnectionType($this->Dbid);
		if (($rs = $conn->execute($sql)) && !$rs->EOF) {
			$val = $rs->fields($fldName);
			if (!EmptyValue($val)) {
				$fld = $this->fields[$fldName];

				// Binary data
				if ($fld->DataType == DATATYPE_BLOB) {
					if ($dbtype != "MYSQL") {
						if (is_array($val) || is_object($val)) // Byte array
							$val = BytesToString($val);
					}
					if ($resize)
						ResizeBinary($val, $width, $height);

					// Write file type
					if ($fileTypeFld != "" && !EmptyValue($rs->fields($fileTypeFld))) {
						AddHeader("Content-type", $rs->fields($fileTypeFld));
					} else {
						AddHeader("Content-type", ContentType($val));
					}

					// Write file name
					$downloadPdf = !Config("EMBED_PDF") && Config("DOWNLOAD_PDF_FILE");
					if ($fileNameFld != "" && !EmptyValue($rs->fields($fileNameFld))) {
						$fileName = $rs->fields($fileNameFld);
						$pathinfo = pathinfo($fileName);
						$ext = strtolower(@$pathinfo["extension"]);
						$isPdf = SameText($ext, "pdf");
						if ($downloadPdf || !$isPdf) // Skip header if not download PDF
							AddHeader("Content-Disposition", "attachment; filename=\"" . $fileName . "\"");
					} else {
						$ext = ContentExtension($val);
						$isPdf = SameText($ext, ".pdf");
						if ($isPdf && $downloadPdf) // Add header if download PDF
							AddHeader("Content-Disposition", "attachment; filename=\"" . $fileName . "\"");
					}

					// Write file data
					if (StartsString("PK", $val) && ContainsString($val, "[Content_Types].xml") &&
						ContainsString($val, "_rels") && ContainsString($val, "docProps")) { // Fix Office 2007 documents
						if (!EndsString("\0\0\0", $val)) // Not ends with 3 or 4 \0
							$val .= "\0\0\0\0";
					}

					// Clear any debug message
					if (ob_get_length())
						ob_end_clean();

					// Write binary data
					Write($val);

				// Upload to folder
				} else {
					if ($fld->UploadMultiple)
						$files = explode(Config("MULTIPLE_UPLOAD_SEPARATOR"), $val);
					else
						$files = [$val];
					$data = [];
					$ar = [];
					foreach ($files as $file) {
						if (!EmptyValue($file))
							$ar[$file] = FullUrl($fld->hrefPath() . $file);
					}
					$data[$fld->Param] = $ar;
					WriteJson($data);
				}
			}
			$rs->close();
			return TRUE;
		}
		return FALSE;
	}

	// Table level events
	// Recordset Selecting event
	function Recordset_Selecting(&$filter) {

		// Enter your code here
	}

	// Recordset Selected event
	function Recordset_Selected(&$rs) {

		//echo "Recordset Selected";
	}

	// Recordset Search Validated event
	function Recordset_SearchValidated() {

		// Example:
		//$this->MyField1->AdvancedSearch->SearchValue = "your search criteria"; // Search value

	}

	// Recordset Searching event
	function Recordset_Searching(&$filter) {

		// Enter your code here
	}

	// Row_Selecting event
	function Row_Selecting(&$filter) {

		// Enter your code here
	}

	// Row Selected event
	function Row_Selected(&$rs) {

		//echo "Row Selected";
	}

	// Row Inserting event
	function Row_Inserting($rsold, &$rsnew) {

		// Enter your code here
		// To cancel, set return value to FALSE

		return TRUE;
	}

	// Row Inserted event
	function Row_Inserted($rsold, &$rsnew) {

		//echo "Row Inserted"
	}

	// Row Updating event
	function Row_Updating($rsold, &$rsnew) {

		// Enter your code here
		// To cancel, set return value to FALSE

		return TRUE;
	}

	// Row Updated event
	function Row_Updated($rsold, &$rsnew) {

		//echo "Row Updated";
	}

	// Row Update Conflict event
	function Row_UpdateConflict($rsold, &$rsnew) {

		// Enter your code here
		// To ignore conflict, set return value to FALSE

		return TRUE;
	}

	// Grid Inserting event
	function Grid_Inserting() {

		// Enter your code here
		// To reject grid insert, set return value to FALSE

		return TRUE;
	}

	// Grid Inserted event
	function Grid_Inserted($rsnew) {

		//echo "Grid Inserted";
	}

	// Grid Updating event
	function Grid_Updating($rsold) {

		// Enter your code here
		// To reject grid update, set return value to FALSE

		return TRUE;
	}

	// Grid Updated event
	function Grid_Updated($rsold, $rsnew) {

		//echo "Grid Updated";
	}

	// Row Deleting event
	function Row_Deleting(&$rs) {

		// Enter your code here
		// To cancel, set return value to False

		return TRUE;
	}

	// Row Deleted event
	function Row_Deleted(&$rs) {

		//echo "Row Deleted";
	}

	// Email Sending event
	function Email_Sending($email, &$args) {

		//var_dump($email); var_dump($args); exit();
		return TRUE;
	}

	// Lookup Selecting event
	function Lookup_Selecting($fld, &$filter) {

		//var_dump($fld->Name, $fld->Lookup, $filter); // Uncomment to view the filter
		// Enter your code here

	}

	// Row Rendering event
	function Row_Rendering() {

		// Enter your code here
	}

	// Row Rendered event
	function Row_Rendered() {

		// To view properties of field class, use:
		//var_dump($this-><FieldName>);

	}

	// User ID Filtering event
	function UserID_Filtering(&$filter) {

		// Enter your code here
	}
}
?>