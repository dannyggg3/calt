<!DOCTYPE html>
<html lang="en">
	<head>
		<!-- Meta tags -->
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
		<meta http-equiv="x-ua-compatible" content="ie=edge">
		<meta name="description" content="">
		<meta name="author" content="">

		<!-- Title -->
		<title>CALTU</title>

		<!-- Vendor CSS -->
		<link rel="stylesheet" href="../public/vendor/bootstrap/css/bootstrap.min.css">
		<link rel="stylesheet" href="../public/vendor/themify-icons/themify-icons.css">
		<link rel="stylesheet" href="../public/vendor/font-awesome/css/font-awesome.min.css">
		<link rel="stylesheet" href="../public/vendor/animate.css/animate.min.css">
		<link rel="stylesheet" href="../public/vendor/jscrollpane/jquery.jscrollpane.css">
		<link rel="stylesheet" href="../public/vendor/waves/waves.min.css">
		<link rel="stylesheet" href="../public/vendor/chartist/chartist.min.css">
		<link rel="stylesheet" href="../public/vendor/switchery/dist/switchery.min.css">
		<link rel="stylesheet" href="../public/vendor/morris/morris.css">
		<link rel="stylesheet" href="../public/vendor/jvectormap/jquery-jvectormap-2.0.3.css">
		<link rel="stylesheet" href="../public/css/core.css">	

		<link rel="stylesheet" href="../public/vendor/DataTables/css/dataTables.bootstrap4.min.css">
		<link rel="stylesheet" href="../public/vendor/DataTables/Responsive/css/responsive.bootstrap4.min.css">
		<link rel="stylesheet" href="../public/vendor/DataTables/Buttons/css/buttons.dataTables.min.css">
		<link rel="stylesheet" href="../public/vendor/DataTables/Buttons/css/buttons.bootstrap4.min.css">
		<link rel="stylesheet" href="../public/vendor/bootstrap-select/bootstrap-select.min.css">

		

		<link rel="stylesheet" href="../public/vendor/sweetalert2/sweetalert2.min.css">

	</head>
	<body class="large-sidebar fixed-sidebar fixed-header content-appear">
		<div class="wrapper">

			<!-- Sidebar -->
			<div class="site-sidebar-overlay"></div>
			<div class="site-sidebar">
				<a class="logo" href="index.html">
					<span class="l-text">Neptune</span>
					<span class="l-icon"></span>
				</a>
				<div class="custom-scroll custom-scroll-light">
					<ul class="sidebar-menu">
						
						<li class="with-sub">
							<a href="calendar.html" class="waves-effect  waves-light">
								<span class="s-icon"><i class="ti-calendar"></i></span>
								<span class="s-text">Escritorio</span>
							</a>
						</li>
						<li class="menu-title m-t-0-5">Mantenimiento</li>
						<li class="with-sub">
							<a href="#" class="waves-effect  waves-light">
								<span class="s-caret"><i class="fa fa-angle-down"></i></span>
								<span class="s-icon"><i class="ti-package"></i></span>
								<span class="s-text">Solicitantes</span>
							</a>
							<ul>
								<li><a href="cliente.php">Clientes</a></li>
								<li><a href="empresa.php">Empresas</a></li>
							</ul>
						</li>
						
						<li class="with-sub">
							<a href="#" class="waves-effect  waves-light">
								<span class="s-caret"><i class="fa fa-angle-down"></i></span>
								<span class="s-icon"><i class="ti-paint-bucket"></i></span>
								<span class="s-text">Ensayos</span>
							</a>
							<ul>
								<li><a href="servicios.php">Ensayos</a></li>
								<li><a href="laboratorio.php">Laboratorios</a></li>
								<li><a href="unidad.php">Unidades</a></li>
								<li><a href="metodo_ensayo.php">Metodos</a></li>
								<li><a href="norma_requisito.php">Normas</a></li>
								<li><a href="tiempo_entrega.php">Tiempo de entrega</a></li>
								<li><a href="tipo_muestra.php">Numero de muestra</a></li>
								<li><a href="precio_muestra.php">Precio</a></li>
							</ul>
						</li>
						<li class="with-sub">
							<a href="#" class="waves-effect  waves-light">
								<span class="s-caret"><i class="fa fa-angle-down"></i></span>
								<span class="s-icon"><i class="ti-pencil-alt"></i></span>
								<span class="s-text">Ventas</span>
							</a>
							<ul>
								<li><a href="forms-basic.html">Ventas</a></li>
								<li><a href="forms-editors.html">Clientes</a></li>
							</ul>
						</li>
						<li class="with-sub">
							<a href="#" class="waves-effect  waves-light">
								<span class="s-caret"><i class="fa fa-angle-down"></i></span>
								<span class="s-icon"><i class="ti-menu-alt"></i></span>
								<span class="s-text">Acceso</span>
							</a>
							<ul>
								<li><a href="tables-basic.html">Usuarios</a></li>
								<li><a href="tables-datatable.html">Roles</a></li>
							</ul>
						</li>
						<li class="with-sub">
							<a href="#" class="waves-effect  waves-light">
								<span class="s-caret"><i class="fa fa-angle-down"></i></span>
								<span class="tag tag-success">3</span>
								<span class="s-icon"><i class="ti-gallery"></i></span>
								<span class="s-text">Reportes</span>
							</a>
							<ul>
								<li><a href="pages-blank.html">Reporte de ingresos</a></li>
								<li><a href="pages-403.html">Reporte de ventas</a></li>
							</ul>
						</li>
						<li class="menu-title compact-hide">Tags</li>
						<li class="compact-hide">
							<a href="javascript: void(0);" class="waves-effect  waves-light">
								<span class="s-icon"><i class="fa fa-circle-o text-danger"></i></span>
								<span class="s-text">Ayuda</span>
							</a>
						</li>
						<li class="compact-hide">
							<a href="javascript: void(0);" class="waves-effect  waves-light">
								<span class="s-icon"><i class="fa fa-circle-o text-warning"></i></span>
								<span class="s-text">Acera de</span>
							</a>
						</li>
					</ul>
				</div>
			</div>
			
			<!-- Header -->
			<div class="site-header">
				<nav class="navbar navbar-light">
					<ul class="nav navbar-nav">
						<li class="nav-item m-r-1 hidden-lg-up">
							<a class="nav-link collapse-button" href="#">
								<i class="ti-menu"></i>
							</a>
						</li>
					</ul>
					<ul class="nav navbar-nav pull-xs-right">
						
						<li class="nav-item dropdown">
							<a class="nav-link" href="#" data-toggle="dropdown" aria-expanded="false">
								<i class="ti-bell"></i>
								<span class="tag tag-danger top">12</span>
							</a>
							<div class="dropdown-messages dropdown-tasks dropdown-menu dropdown-menu-right animated slideInUp">
								<div class="m-item">
									<div class="mi-icon bg-info"><i class="ti-comment"></i></div>
									<div class="mi-text"><a class="text-black" href="#">John Doe</a> <span class="text-muted">commented post</span> <a class="text-black" href="#">Lorem ipsum dolor</a></div>
									<div class="mi-time">5 min ago</div>
								</div>
								<div class="m-item">
									<div class="mi-icon bg-danger"><i class="ti-heart"></i></div>
									<div class="mi-text"><a class="text-black" href="#">John Doe</a> <span class="text-muted">liked post</span> <a class="text-black" href="#">Lorem ipsum dolor</a></div>
									<div class="mi-time">15:07</div>
								</div>
								<div class="m-item">
									<div class="mi-icon bg-purple"><i class="ti-user"></i></div>
									<div class="mi-text"><a class="text-black" href="#">John Doe</a> <span class="text-muted">followed</span> <a class="text-black" href="#">Kate Doe</a></div>
									<div class="mi-time">yesterday</div>
								</div>
								<div class="m-item">
									<div class="mi-icon bg-danger"><i class="ti-heart"></i></div>
									<div class="mi-text"><a class="text-black" href="#">John Doe</a> <span class="text-muted">liked post</span> <a class="text-black" href="#">Lorem ipsum dolor</a></div>
									<div class="mi-time">3 days ago</div>
								</div>
								<a class="t-item text-black text-xs-center" href="#">
									<strong>View all notifications</strong>
								</a>
							</div>
						</li>
						<li class="nav-item dropdown">
							<a class="nav-link" href="#" data-toggle="dropdown" aria-expanded="false">
								<div class="avatar box-32">
									<img src="../public/img/avatars/1.jpg" alt="">
								</div>
							</a>
							<div class="dropdown-menu dropdown-menu-right animated flipInY">
								<a class="dropdown-item" href="#">
									<i class="ti-email m-r-0-5"></i> Inbox
								</a>
								<a class="dropdown-item" href="#">
									<i class="ti-user m-r-0-5"></i> Profile
								</a>
								<a class="dropdown-item" href="#">
									<i class="ti-settings m-r-0-5"></i> Settings
								</a>
							</div>
						</li>
					</ul>
				</nav>
			</div>

			<div class="site-content">
				<!-- Content -->
				<div class="content-area p-y-1">
					<div class="container-fluid">