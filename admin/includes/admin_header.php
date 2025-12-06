<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo $pageTitle ?? 'Admin Panel - GadgetShop'; ?></title>
  <!-- MDBootstrap -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.0/mdb.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  
  <style>
    .admin-sidebar {
      position: fixed;
      top: 0;
      left: 0;
      height: 100vh;
      width: 260px;
      background: linear-gradient(180deg, #1a1a2e 0%, #16213e 100%);
      z-index: 1000;
      overflow-y: auto;
      transition: all 0.3s ease;
    }
    
    .sidebar-brand {
      padding: 1.5rem;
      border-bottom: 1px solid rgba(255,255,255,0.1);
      color: #fff;
    }
    
    .sidebar-brand h4 {
      margin: 0;
      font-weight: 700;
      font-size: 1.4rem;
    }
    
    .sidebar-brand small {
      color: rgba(255,255,255,0.6);
      font-size: 0.75rem;
    }
    
    .admin-profile {
      padding: 1.5rem;
      border-bottom: 1px solid rgba(255,255,255,0.1);
      color: #fff;
    }
    
    .admin-avatar {
      width: 50px;
      height: 50px;
      border-radius: 50%;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.5rem;
      font-weight: 700;
      color: #fff;
      margin-bottom: 0.75rem;
    }
    
    .admin-avatar-sm {
      width: 35px;
      height: 35px;
      border-radius: 50%;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1rem;
      font-weight: 700;
      color: #fff;
    }
    
    .admin-profile h6 {
      margin: 0;
      font-weight: 600;
      font-size: 0.95rem;
    }
    
    .admin-profile small {
      color: rgba(255,255,255,0.6);
      font-size: 0.75rem;
    }
    
    .sidebar-nav {
      padding: 1rem 0;
    }
    
    .nav-section-title {
      padding: 0.75rem 1.5rem 0.5rem;
      font-size: 0.7rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 1px;
      color: rgba(255,255,255,0.4);
    }
    
    .sidebar-nav-link {
      display: flex;
      align-items: center;
      padding: 0.75rem 1.5rem;
      color: rgba(255,255,255,0.8);
      text-decoration: none;
      transition: all 0.2s ease;
      position: relative;
    }
    
    .sidebar-nav-link:hover {
      background: rgba(255,255,255,0.05);
      color: #fff;
      padding-left: 2rem;
    }
    
    .sidebar-nav-link.active {
      background: rgba(255,255,255,0.1);
      color: #fff;
      border-left: 3px solid #667eea;
    }
    
    .sidebar-nav-link i {
      width: 24px;
      margin-right: 0.75rem;
      font-size: 1rem;
    }
    
    .badge-notify {
      margin-left: auto;
      font-size: 0.7rem;
    }
    
    .main-content {
      margin-left: 260px;
      padding: 2rem;
      min-height: 100vh;
      background: #f8f9fa;
    }
    
    .top-bar {
      background: #fff;
      padding: 1rem 2rem;
      margin: -2rem -2rem 2rem -2rem;
      box-shadow: 0 2px 4px rgba(0,0,0,0.04);
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    
    .admin-navbar-profile {
      display: flex;
      align-items: center;
      gap: 0.75rem;
      padding: 0.5rem 1rem;
      background: #f8f9fa;
      border-radius: 50px;
      cursor: pointer;
      transition: all 0.2s;
    }
    
    .admin-navbar-profile:hover {
      background: #e9ecef;
    }
    
    .admin-info {
      text-align: right;
      line-height: 1.2;
    }
    
    .admin-info strong {
      display: block;
      font-size: 0.9rem;
    }
    
    .admin-info small {
      font-size: 0.75rem;
      color: #6c757d;
    }
    
    @media (max-width: 991px) {
      .admin-sidebar {
        transform: translateX(-260px);
      }
      .main-content {
        margin-left: 0;
      }
      .admin-sidebar.show {
        transform: translateX(0);
      }
    }
  </style>
</head>
<body>
