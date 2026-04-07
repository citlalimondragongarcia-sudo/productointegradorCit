<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Vali Admin</title>

<link rel="stylesheet" type="text/css" href="<?= base_url('public/css/main.css') ?>">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

</head>

<body class="app sidebar-mini">


<header class="app-header">

<a class="app-header__logo">Admin</a>

<a class="app-sidebar__toggle" href="#" data-toggle="sidebar"></a>

<ul class="app-nav">

<li class="app-search">
<input class="app-search__input" type="search" placeholder="Search">
<button class="app-search__button"><i class="bi bi-search"></i></button>
</li>

<li>
<a class="app-nav__item"><i class="bi bi-bell fs-5"></i></a>
</li>

<li>
<a class="app-nav__item"><i class="bi bi-person fs-4"></i></a>
</li>

</ul>

</header>



<div class="app-sidebar__overlay" data-toggle="sidebar"></div>

<aside class="app-sidebar">

<div class="app-sidebar__user">

<img class="app-sidebar__user-avatar" src="https://randomuser.me/api/portraits/men/1.jpg">

<div>
<p class="app-sidebar__user-name">C M G </p>
<p class="app-sidebar__user-designation">Frontend Developer</p>
</div>

</div>

<ul class="app-menu">

<li>
<a class="app-menu__item active">
<i class="app-menu__icon bi bi-speedometer"></i>
<span class="app-menu__label">Dashboard</span>
</a>
</li>

<li>
<a class="app-menu__item">
<i class="app-menu__icon bi bi-laptop"></i>
<span class="app-menu__label">UI Elements</span>
</a>
</li>

<li>
<a class="app-menu__item">
<i class="app-menu__icon bi bi-ui-checks"></i>
<span class="app-menu__label">Forms</span>
</a>
</li>

</ul>

</aside>



<main class="app-content">

<div class="app-title">

<div>
<h1><i class="bi bi-speedometer"></i> Dashboard</h1>
<p>Aqui Section de titulos</p>
</div>

<ul class="app-breadcrumb breadcrumb">
<li class="breadcrumb-item"><i class="bi bi-house-door"></i></li>
<li class="breadcrumb-item">Mailbox</li>
</ul>

</div>



<div class="row">


<div class="col-md-3">

<div class="tile">

<button class="btn btn-primary w-100 mb-3">
Compose Mail
</button>

<div class="tile-body">

<h5>Aqui Form</h5>

<ul class="list-group">

<li class="list-group-item d-flex justify-content-between align-items-center">
<span><i class="bi bi-inbox"></i> Inbox</span>
<span class="badge bg-primary">12</span>
</li>

<li class="list-group-item">
<i class="bi bi-envelope"></i> Sent
</li>

</ul>

</div>

</div>

</div>



<div class="col-md-9">

<div class="tile">

<div class="tile-title d-flex justify-content-between align-items-center">

<h3>Aqui la tabla</h3>

<button class="btn btn-primary">
<i class="bi bi-plus"></i>
</button>

</div>


<div class="tile-body">

<table class="table table-hover">

<thead>
<tr>
<th><input type="checkbox"></th>
</tr>
</thead>

<tbody>

</tbody>

</table>

</div>


<div class="tile-footer d-flex justify-content-between">

<span>Showing 1-15 out of 60</span>

<div>

<button class="btn btn-primary btn-sm">
<i class="bi bi-chevron-left"></i>
</button>

<button class="btn btn-primary btn-sm">
<i class="bi bi-chevron-right"></i>
</button>

</div>

</div>

</div>

</div>


</div>

</main>



<script src="<?= base_url('public/js/jquery-3.7.0.min.js') ?>"></script>
<script src="<?= base_url('public/js/bootstrap.min.js') ?>"></script>
<script src="<?= base_url('public/js/main.js') ?>"></script>

</body>
</html>