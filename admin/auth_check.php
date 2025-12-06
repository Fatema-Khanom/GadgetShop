<?php
// Admin authentication middleware
// Include this at the top of every admin page (except login.php)
session_start();
if(empty($_SESSION['admin_id'])){
  header('Location: /gadgetshop/admin/login.php');
  exit;
}

// Helper to check role
function isSuper(){
  return ($_SESSION['admin_role'] ?? '') === 'superadmin';
}

function requireSuper(){
  if(!isSuper()){
    die('Access denied. Super Admin only.');
  }
}
