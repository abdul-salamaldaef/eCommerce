<?php
/*
================================================
== Template Page
================================================
*/
ob_start();

session_start();

$pageTitle = '';

if (isset($_SESSION['Username'])) {

    include 'init.php';

    $do = isset($_GET['do']) ? $_GET['do'] : 'Manage';

    // ------------------ Manage Page ------------------
    if ($do == 'Manage') { 

    }

    // ------------------ Add Page ------------------
    elseif ($do == 'Add') {
    
    } 
    // ------------------ Insert Page ------------------
    elseif ($do == 'Insert') {
        
    }

    // ------------------ Edit Page ------------------
    elseif ($do == 'Edit') {

    } 
    // ------------------ Update Page ------------------
    elseif ($do == 'Update') {
        
    }
    // ------------------ Delete Page ------------------
    elseif ($do == 'Delete') {

    }
    // ------------------ Pending Members Page ------------------
    elseif ($do == 'Pending') { 

    } 
    // ------------------ Activate Member ------------------
    elseif ($do == 'Activate') {
    
    }
    include $tpl . 'footer.php';

}   
else {
    header('Location: index.php');
    exit();
}
ob_end_flush();
?>
