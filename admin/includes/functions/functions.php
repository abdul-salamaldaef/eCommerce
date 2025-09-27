<?php

	function getAllFrom($filed , $table , $where = NULL ,$and = NULL,  $orderfield , $ordering = 'DESC') {
		global $con;

		$getAll = $con->prepare("SELECT $filed FROM $table $where $and ORDER BY $orderfield $ordering");
		$getAll->execute();
		$items = $getAll->fetchAll();
		return $items;
	}
	/*
	** Title Function v1.0
	** Title Function That Echo The Page Title In Case The Page
	** Has The Variable $pageTitle And Echo Defult Title For Other Pages
	*/
	function getTitle() {

		global $pageTitle;

		if (isset($pageTitle)) {

			echo $pageTitle;

		} else {

			echo 'Default';

		}
	}
	/*
	** Home Redirect Function v2.0
	** This Function Accept Parameters
	** $theMsg = Echo The Message [ Error | Success | Warning ]
	** $url = The Link You Want To Redirect To
	** $seconds = Seconds Before Redirecting
	*/
	function RedirectHome($theMsg, $url = null, $second = 3) {

		// تحديد الرابط النهائي
		if ($url === null) {
			$url = "index.php";
			$link = "HomePage";
		} 
		elseif($url === 'back') {
			// الرجوع للصفحة السابقة إذا متوفرة
			if (isset($_SERVER['HTTP_REFERER']) && $_SERVER['HTTP_REFERER'] !== '') {
				$url = $_SERVER['HTTP_REFERER'];
				$link = "Previous Page";

			} 
			else {
				$url = "index.php";
				$link = "HomePage";
			}
		}
		else {
			$link = $url ; 
		}
		// عرض الرسالة
		echo $theMsg;
		echo "<div class='alert alert-info'>You Will Be Redirected to <strong>$link</strong> after <strong>$second</strong> seconds.</div>";
		// إعادة التوجيه
		header("refresh:$second;url=$url");
		exit();
	}

	function checkItem($select, $form, $value) {
		global $con;
		$statement = $con->prepare("SELECT $select FROM $form WHERE $select = ?");
		$statement->execute(array($value));
		$count = $statement->rowCount();
		return $count;
	}

	function CountItem($item , $table){
		global $con;
		$stmt2 = $con->prepare("SELECT COUNT($item) FROM $table");
		$stmt2->execute();
		return $stmt2->fetchColumn();
	}
	function GetLatest($table , $order , $limit = 5) {
		global $con;

		$stmt2 = $con->prepare("SELECT * FROM $table ORDER BY $order DESC LIMIT $limit");
		$stmt2->execute();
		$rows = $stmt2->fetchAll();
		return $rows;
	}