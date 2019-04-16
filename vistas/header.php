<!DOCTYPE html>
<html lang="en">
<head>
	<meta http-equiv="X-UA-Compatible" content="IE=edge">

	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<meta name="description" content="Neon Admin Panel" />
	<meta name="author" content="" />

	<link rel="icon" href="../public/assets/images/favicon.ico">

	<title>Neon | Blank Page</title>

	<link rel="stylesheet" href="../public/assets/js/jquery-ui/css/no-theme/jquery-ui-1.10.3.custom.min.css">
	<link rel="stylesheet" href="../public/assets/css/font-icons/entypo/css/entypo.css">
	<link rel="stylesheet" href="//fonts.googleapis.com/css?family=Noto+Sans:400,700,400italic">
	<link rel="stylesheet" href="../public/assets/css/bootstrap.css">
	<link rel="stylesheet" href="../public/assets/css/neon-core.css">
	<link rel="stylesheet" href="../public/assets/css/neon-theme.css">
	<link rel="stylesheet" href="../public/assets/css/neon-forms.css">
	<link rel="stylesheet" href="../public/assets/css/custom.css">
	<link rel="stylesheet" href="../public/assets/js/sweetalert/sweetalert.css">
	<link rel="stylesheet" href="../public/assets/js/bootstrap-select/bootstrap-select.min.css">

	

	<link rel="stylesheet" href="../public/assets/js/datatables/datatables.min.css">


	<script src="../public/assets/js/jquery-1.11.3.min.js"></script>

	<!--[if lt IE 9]><script src="assets/js/ie8-responsive-file-warning.js"></script><![endif]-->
	
	<!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
	<!--[if lt IE 9]>
		<script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
		<script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
	<![endif]-->


</head>
<body class="page-body" data-url="http://neon.dev">

<div class="page-container sidebar-collapsed"><!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
	
	<div class="sidebar-menu">

		<div class="sidebar-menu-inner">
			
			<header class="logo-env">

				<!-- logo -->
				<div class="logo">
					<a href="index.html">
						<img src="../public/assets/images/logo@2x.png" width="120" alt="" />
					</a>
				</div>

				<!-- logo collapse icon -->
				<div class="sidebar-collapse">
					<a href="#" class="sidebar-collapse-icon"><!-- add class "with-animation" if you want sidebar to have animation during expanding/collapsing transition -->
						<i class="entypo-menu"></i>
					</a>
				</div>

								
				<!-- open/close menu icon (do not remove if you want to enable menu on mobile devices) -->
				<div class="sidebar-mobile-menu visible-xs">
					<a href="#" class="with-animation"><!-- add class "with-animation" to support animation -->
						<i class="entypo-menu"></i>
					</a>
				</div>

			</header>



			<!--  -->
			<div class="sidebar-user-info">

<div class="sui-normal">
	<a href="#" class="user-link">
		<img src="../files/usuarios/<?php echo $_SESSION['imagen']; ?>" width="75" alt="" class="img-circle" />
		<span>Bienvenido</span>
		<span><?php echo $_SESSION['login']; ?></span>
		<span><?php echo $_SESSION['nombre']; ?></span>
	</a>
</div>

<div class="sui-hover inline-links animate-in">
	<a href="usuario.php">
		<i class="entypo-pencil"></i>
		Perfil
	</a>
	<a href="../ajax/usuario.php?op=salir">
		<i class="entypo-lock"></i>
		Desconectar
	</a>
	<span class="close-sui-popup">&times;</span><!-- this is mandatory -->				
</div>
</div>

			<!--  -->
			
									
			<ul id="main-menu" class="main-menu">
				<!-- add class "multiple-expanded" to allow multiple submenus to open -->
				<!-- class "auto-inherit-active-class" will automatically add "active" class for parent elements who are marked already with class "active" -->
				<li>
					<a href="index.html">
						<i class="entypo-monitor"></i>
						<span class="title">Escritorio</span>
					</a>
				</li>
				
				<li class="has-sub">
					<a href="#">
						<i class="entypo-gauge"></i>
						<span class="title">Servicios</span>
					</a>
					<ul>
						<li>
							<a href="servicios.php">
								<span class="title">Servicios</span>
							</a>
						</li>
					
						<li class="has-sub">
							<a href="#">
								<span class="title">Configuración</span>
							</a>
							<ul>
								<li>
									<a href="laboratorio.php">
										<span class="title">Laboratorios</span>
									</a>
								</li>
								<li>
									<a href="unidad.php">
										<span class="title">Unidades</span>
									</a>
								</li>
								<li>
									<a href="precio_muestra.php">
										<span class="title">Precio dela muestra</span>
									</a>
								</li>
								<li>
									<a href="tiempo_entrega.php">
										<span class="title">Tiempo de entrega</span>
									</a>
								</li>
								<li>
									<a href="tipo_muestra.php">
										<span class="title">Tipo de muestra</span>
									</a>
								</li>
								<li>
									<a href="metodo_ensayo.php">
										<span class="title">Método de ensayo</span>
									</a>
								</li>
								<li>
									<a href="norma_requisito.php">
										<span class="title">Normas de requisitos</span>
									</a>
								</li>
							</ul>
						</li>
					</ul>
				</li>
			
				<li class="has-sub">
					<a href="#">
						<i class="entypo-mail"></i>
						<span class="title">Clientes</span>
						<!-- <span class="badge badge-secondary">8</span> -->
					</a>
					<ul>
						<li>
							<a href="cliente.php">
								<i class="entypo-inbox"></i>
								<span class="title">Clientes</span>
							</a>
						</li>
						<li>
							<a href="empresa.php">
								<i class="entypo-pencil"></i>
								<span class="title">Empresas</span>
							</a>
						</li>
					</ul>
				</li>
				
				<li class="has-sub">
					<a href="#">
						<i class="entypo-window"></i>
						<span class="title">Solicitudes</span>
					</a>
					<ul>
						<li>
							<a href="solicitud_empresa.php">
								<span class="title">Solicitudes Empresa</span>
							</a>
						</li>
						<li>
							<a href="solicitud.php">
								<span class="title">Solicitudes Clientes</span>
							</a>
						</li>
						<li>
							<a href="delagar_solicitud.php">
								<span class="title">Delegar Solicitud</span>
							</a>
						</li>
					</ul>
				</li>


				<li class="has-sub">
					<a href="#">
						<i class="entypo-window"></i>
						<span class="title">Ensayos</span>
					</a>
					<ul>
						<li>
							<a href="abraramiento_suela.php">
								<span class="title">Abraramiento de suela</span>
							</a>
						</li>
					</ul>
				</li>


				<li class="has-sub">
					<a href="#">
						<i class="entypo-window"></i>
						<span class="title">Configuración</span>
					</a>
					<ul>
						<li>
							<a href="usuario.php">
								<span class="title">Usuarios</span>
							</a>
						</li>
						
					</ul>
				</li>
				
				

			</ul>
			
		</div>

	</div>