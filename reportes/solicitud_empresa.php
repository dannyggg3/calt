<?php

$id_solicitud=$_GET['id'];

if($id_solicitud > 0){

    require_once '../vendor/autoload.php';
$mpdf = new \Mpdf\Mpdf();

require_once "../modelos/Solicitud_empresa.php";
$solicitud=new Solicitud_empresa();
$rspta=$solicitud->cabeceraSolicitud($id_solicitud);
$reg=$rspta->fetch_object();

//cabecera
$numero_solicitud=$reg->numero_solicitud;
$codigo_cliente=$reg->codigo_empresa;
$fecha_solicitud=$reg->fecha_solicitud;
$numero_orden_trabajo=$reg->numero_orden_trabajo_solicitud;
$tipo_cliente=$reg->tipo_cliente_solicitud;

//datos delsolicitante
$empresa_empresa=$reg->nombre_empresa;
$nombre_empresa=$reg->nombre_empresa;
$ciudad_empresa=$reg->ciudad_empresa;
$telefono_empresa=$reg->telefono_empresa;
$direccion_empresa=$reg->direccion_empresa;
$cargo_empresa='GERENCIA';
$email_empresa=$reg->email_empresa;

//datos facturacion
$ruc_empresa=$reg->ruc_empresa;
$forma_pago=$reg->forma_de_pago;
$observaciones=$reg->observaciones;

//usuario
$nombre_usuario=$reg->nombre_usuario;



//delegado la solicitud
$rspta=$solicitud->select_delegado($id_solicitud);
$reg=$rspta->fetch_object();
$delegado_soliciud=$reg->nombre_usuario;

$html='
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
<HTML>
<HEAD>
	<META HTTP-EQUIV="CONTENT-TYPE" CONTENT="text/html; charset=utf-8">
	<TITLE></TITLE>
	<META NAME="GENERATOR" CONTENT="LibreOffice 4.1.6.2 (Linux)">
	<META NAME="CREATED" CONTENT="20190314;133900000000000">
	<META NAME="CHANGED" CONTENT="20190415;35300000000000">
	<META NAME="AppVersion" CONTENT="16.0000">
	<META NAME="DocSecurity" CONTENT="0">
	<META NAME="HyperlinksChanged" CONTENT="false">
	<META NAME="LinksUpToDate" CONTENT="false">
	<META NAME="ScaleCrop" CONTENT="false">
	<META NAME="ShareDoc" CONTENT="false">
	<STYLE TYPE="text/css">
	<!--
		@page { margin-left: 1.18in; margin-right: 1.18in; margin-top: 0.49in; margin-bottom: 0.69in }
		P { margin-bottom: 0.08in; direction: ltr; widows: 2; orphans: 2 }
		A:link { color: #6b9f25; so-language: zxx }
	-->
	</STYLE>
</HEAD>
<BODY LANG="es-ES" LINK="#6b9f25" DIR="LTR">
<P STYLE="margin-bottom: 0.11in">
</P>
<TABLE WIDTH=737 CELLPADDING=7 CELLSPACING=0>
	<COL WIDTH=122>
	<COL WIDTH=340>
	<COL WIDTH=166>
	<COL WIDTH=51>
	<TR VALIGN=TOP>
		<TD  ALIGN=CENTER WIDTH=122 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P><IMG SRC="img/ensayo_caltu_html_8554105f.jpg" NAME="Imagen 5" ALIGN=BOTTOM WIDTH=116 HEIGHT=48 BORDER=0></P>
		</TD>
		<TD  ALIGN=CENTER WIDTH=340 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><FONT FACE="Times New Roman, serif"><FONT SIZE=5><B>SOLICITUD
			DE PRUEBAS</B></FONT></FONT></P>
		</TD>
		<TD  ALIGN=CENTER WIDTH=166 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P STYLE="margin-bottom: 0in"><FONT FACE="Times New Roman, serif"><FONT SIZE=2><B>Código:
			CLB-SRV-RGS-01</B></FONT></FONT></P>
			<P STYLE="margin-bottom: 0in"><FONT FACE="Times New Roman, serif"><FONT SIZE=2><B>Versión:
			1.0</B></FONT></FONT></P>
			<P><FONT FACE="Times New Roman, serif"><FONT SIZE=2><B>Revisión:
			2018-01-03</B></FONT></FONT></P>
		</TD>
		<TD  ALIGN=CENTER WIDTH=51 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><IMG SRC="img/ensayo_caltu_html_5d5061ef.jpg" NAME="Imagen 6" ALIGN=BOTTOM WIDTH=39 HEIGHT=45 BORDER=0></P>
		</TD>
	</TR>
</TABLE>
<BR>
<TABLE WIDTH=737 CELLPADDING=7 CELLSPACING=0>
	<COL WIDTH=108>
	<COL WIDTH=4369>
	<COL WIDTH=95>
	<COL WIDTH=109>
	<COL WIDTH=4368>
	<COL WIDTH=96>
	<COL WIDTH=35>
	<COL WIDTH=60>
	<COL WIDTH=108>
	<TR VALIGN=TOP>
		<TD WIDTH=108 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P><FONT FACE="Times New Roman, serif">Nº:</FONT></P>
		</TD>
		<TD COLSPAN=2 WIDTH=109 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><FONT COLOR="#ff0000"><FONT FACE="Times New Roman, serif"><B>'.$numero_solicitud.'</B></FONT></FONT></P>
		</TD>
		<TD WIDTH=109 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P><FONT FACE="Times New Roman, serif">Código del cliente:</FONT></P>
		</TD>
		<TD COLSPAN=2 WIDTH=109 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><FONT FACE="Times New Roman, serif"><B>'.$codigo_cliente.'</B></FONT></P>
		</TD>
		<TD COLSPAN=2 WIDTH=109 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P><FONT FACE="Times New Roman, serif">Fecha:</FONT></P>
		</TD>
		<TD WIDTH=108 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><FONT FACE="Times New Roman, serif"><B>'.$fecha_solicitud.'</B></FONT></P>
		</TD>
	</TR>
	<TR VALIGN=TOP>
		<TD COLSPAN=2 WIDTH=122 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P><FONT FACE="Times New Roman, serif">Nº Orden de trabajo:</FONT></P>
		</TD>
		<TD COLSPAN=3 WIDTH=230 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><FONT FACE="Times New Roman, serif"><B>'.$numero_orden_trabajo.'</B></FONT></P>
		</TD>
		<TD COLSPAN=2 WIDTH=145 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P><FONT FACE="Times New Roman, serif">Tipo de cliente:</FONT></P>
		</TD>
		<TD COLSPAN=2 WIDTH=182 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><FONT FACE="Times New Roman, serif"><B>'.$tipo_cliente.'</B></FONT></P>
		</TD>
	</TR>
</TABLE>

<BR>

<TABLE WIDTH=737 CELLPADDING=7 CELLSPACING=0>
	<COL WIDTH=107>
	<COL WIDTH=245>
	<COL WIDTH=66>
	<COL WIDTH=261>
	<TR>
		<TD  ALIGN=CENTER COLSPAN=4 WIDTH=721 VALIGN=TOP BGCOLOR="#d9d9d9" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><FONT FACE="Times New Roman, serif"><B>DATOS DEL
			SOLICITANTE</B></FONT></P>
		</TD>
	</TR>
	<TR VALIGN=TOP>
		<TD WIDTH=107 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P><FONT FACE="Times New Roman, serif">Entidad/Empresa:</FONT></P>
		</TD>
		<TD WIDTH=245 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><FONT FACE="Times New Roman, serif"><B>'.$nombre_empresa.'</B></FONT></P>
		</TD>
		<TD ROWSPAN=2 WIDTH=66 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><FONT FACE="Times New Roman, serif">Dirección:</FONT></P>
		</TD>
		<TD ROWSPAN=2 WIDTH=261 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><FONT FACE="Times New Roman, serif"><B>'.$direccion_empresa.'</B></FONT></P>
		</TD>
	</TR>
	<TR VALIGN=TOP>
		<TD WIDTH=107 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P><FONT FACE="Times New Roman, serif">Nombre:</FONT></P>
		</TD>
		<TD WIDTH=245 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><FONT FACE="Times New Roman, serif"><B>'.$nombre_empresa.'</B></FONT></P>
		</TD>
	</TR>
	<TR VALIGN=TOP>
		<TD WIDTH=107 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P><FONT FACE="Times New Roman, serif">Ciudad:</FONT></P>
		</TD>
		<TD WIDTH=245 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><FONT FACE="Times New Roman, serif"><B>'.$ciudad_empresa.'</B></FONT></P>
		</TD>
		<TD WIDTH=66 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><FONT FACE="Times New Roman, serif">Cargo:</FONT></P>
		</TD>
		<TD WIDTH=261 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><FONT FACE="Times New Roman, serif"><B>'.$cargo_empresa.'</B></FONT></P>
		</TD>
	</TR>
	<TR VALIGN=TOP>
		<TD WIDTH=107 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P><FONT FACE="Times New Roman, serif">Teléfono:</FONT></P>
		</TD>
		<TD WIDTH=245 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><FONT FACE="Times New Roman, serif"><B>'.$telefono_empresa.'</B></FONT></P>
		</TD>
		<TD WIDTH=66 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><FONT FACE="Times New Roman, serif">Email:</FONT></P>
		</TD>
		<TD WIDTH=261 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><FONT FACE="Times New Roman, serif"><B>'.$email_empresa.'</B></FONT></P>
		</TD>
	</TR>
</TABLE>
<BR>
<TABLE WIDTH=737 CELLPADDING=7 CELLSPACING=0>
	<COL WIDTH=122>
	<COL WIDTH=357>
	<COL WIDTH=93>
	<COL WIDTH=107>
	<TR>
		<TD  ALIGN=CENTER  COLSPAN=4 WIDTH=721 VALIGN=TOP BGCOLOR="#d9d9d9" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><FONT FACE="Times New Roman, serif"><B>DATOS PARA
			FACTURACIÓN</B></FONT></P>
		</TD>
	</TR>
	<TR VALIGN=TOP>
		<TD WIDTH=122 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P><FONT FACE="Times New Roman, serif">A:</FONT></P>
		</TD>
		<TD WIDTH=357 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><FONT FACE="Times New Roman, serif"><B>'.$nombre_empresa.'</B></FONT></P>
		</TD>
		<TD WIDTH=93 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P><FONT FACE="Times New Roman, serif">CI/RUC:</FONT></P>
		</TD>
		<TD WIDTH=107 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><FONT FACE="Times New Roman, serif"><B>'.$ruc_empresa.'</B></FONT></P>
		</TD>
	</TR>
	<TR VALIGN=TOP>
		<TD WIDTH=122 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P><FONT FACE="Times New Roman, serif">Dirección:</FONT></P>
		</TD>
		<TD WIDTH=357 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><FONT FACE="Times New Roman, serif"><B>'.$direccion_empresa.'</B></FONT></P>
		</TD>
		<TD WIDTH=93 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P><FONT FACE="Times New Roman, serif">Teléfono:</FONT></P>
		</TD>
		<TD WIDTH=107 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><FONT FACE="Times New Roman, serif"><B>'.$telefono_empresa.'</B></FONT></P>
		</TD>
	</TR>
	<TR VALIGN=TOP>
		<TD WIDTH=122 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P><FONT FACE="Times New Roman, serif">Forma de pago:</FONT></P>
		</TD>
		<TD COLSPAN=3 WIDTH=585 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><FONT FACE="Times New Roman, serif"><B>'.$forma_pago.'</B></FONT></P>
		</TD>
	</TR>
	<TR VALIGN=TOP>
		<TD WIDTH=122 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P><FONT FACE="Times New Roman, serif">Observaciones:</FONT></P>
		</TD>
		<TD COLSPAN=3 WIDTH=585 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><FONT FACE="Times New Roman, serif"><B>'.$observaciones.'</B></FONT>
			</P>
		</TD>
	</TR>
</TABLE>
<BR>
<TABLE WIDTH=737 CELLPADDING=7 CELLSPACING=0>
	<COL WIDTH=188>
	<COL WIDTH=181>
	<COL WIDTH=157>
	<COL WIDTH=152>
	<TR>
		<TD  ALIGN=CENTER COLSPAN=4 WIDTH=721 VALIGN=TOP BGCOLOR="#d9d9d9" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><FONT FACE="Times New Roman, serif"><B>DESCRIPCION
			DEL PEDIDO</B></FONT></P>
		</TD>
	</TR>
	<TR VALIGN=TOP>
		<TD  ALIGN=CENTER WIDTH=188 BGCOLOR="#f2f2f2" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><FONT FACE="Times New Roman, serif"><B>ENSAYO
			SOLICITADO</B></FONT></P>
		</TD>
		<TD  ALIGN=CENTER WIDTH=181 BGCOLOR="#f2f2f2" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><FONT FACE="Times New Roman, serif"><B>DESCRIPCION
			DE LA MUESTRA</B></FONT></P>
		</TD>
		<TD  ALIGN=CENTER WIDTH=157 BGCOLOR="#f2f2f2" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><FONT FACE="Times New Roman, serif"><B>MARCA</B></FONT></P>
		</TD>
		<TD  ALIGN=CENTER WIDTH=152 BGCOLOR="#f2f2f2" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER STYLE="margin-bottom: 0in"><FONT FACE="Times New Roman, serif"><B>CANTIDAD</B></FONT></P>
			<P ALIGN=CENTER><FONT FACE="Times New Roman, serif"><B>(UNIDADES)</B></FONT></P>
		</TD>
	</TR>
	<TR VALIGN=TOP>
		<TD WIDTH=188 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><FONT FACE="Times New Roman, serif"><B>ENSAYO 1</B></FONT></P>
		</TD>
		<TD WIDTH=181 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><FONT FACE="Times New Roman, serif"><B>YGYGNY GNYG
			GNY GYNG YGNY GYNG </B></FONT>
			</P>
		</TD>
		<TD WIDTH=157 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><FONT FACE="Times New Roman, serif"><B>YGNYGNYNG
			YN</B></FONT></P>
		</TD>
		<TD WIDTH=152 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><FONT FACE="Times New Roman, serif"><B>56767</B></FONT></P>
		</TD>
	</TR>
	<TR VALIGN=TOP>
		<TD WIDTH=188 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><BR>
			</P>
		</TD>
		<TD WIDTH=181 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><BR>
			</P>
		</TD>
		<TD WIDTH=157 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><BR>
			</P>
		</TD>
		<TD WIDTH=152 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><BR>
			</P>
		</TD>
	</TR>
	<TR VALIGN=TOP>
		<TD WIDTH=188 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><BR>
			</P>
		</TD>
		<TD WIDTH=181 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><BR>
			</P>
		</TD>
		<TD WIDTH=157 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><BR>
			</P>
		</TD>
		<TD WIDTH=152 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><BR>
			</P>
		</TD>
	</TR>
	<TR VALIGN=TOP>
		<TD WIDTH=188 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><BR>
			</P>
		</TD>
		<TD WIDTH=181 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><BR>
			</P>
		</TD>
		<TD WIDTH=157 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><BR>
			</P>
		</TD>
		<TD WIDTH=152 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><BR>
			</P>
		</TD>
	</TR>
	<TR VALIGN=TOP>
		<TD WIDTH=188 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><BR>
			</P>
		</TD>
		<TD WIDTH=181 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><BR>
			</P>
		</TD>
		<TD WIDTH=157 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><BR>
			</P>
		</TD>
		<TD WIDTH=152 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><BR>
			</P>
		</TD>
	</TR>
	<TR VALIGN=TOP>
		<TD WIDTH=188 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><BR>
			</P>
		</TD>
		<TD WIDTH=181 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><BR>
			</P>
		</TD>
		<TD WIDTH=157 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><BR>
			</P>
		</TD>
		<TD WIDTH=152 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><BR>
			</P>
		</TD>
	</TR>
	<TR VALIGN=TOP>
		<TD WIDTH=188 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><BR>
			</P>
		</TD>
		<TD WIDTH=181 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><BR>
			</P>
		</TD>
		<TD WIDTH=157 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><BR>
			</P>
		</TD>
		<TD WIDTH=152 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><BR>
			</P>
		</TD>
	</TR>
	<TR VALIGN=TOP>
		<TD ALIGN=RIGHT COLSPAN=3 WIDTH=555 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ><FONT FACE="Times New Roman, serif"><B>TOTAL:  </B></FONT>
			</P>
		</TD>
		<TD ALIGN=CENTER WIDTH=152 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><FONT FACE="Times New Roman, serif"><B>676875</B></FONT></P>
		</TD>
	</TR>
</TABLE>
<BR>
<TABLE WIDTH=737 CELLPADDING=7 CELLSPACING=0 STYLE="page-break-before: always">
	<COL WIDTH=242>
	<COL WIDTH=119>
	<COL WIDTH=200>
	<COL WIDTH=117>
	<TR>
		<TD COLSPAN=4 WIDTH=721 VALIGN=TOP BGCOLOR="#d9d9d9" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><FONT FACE="Times New Roman, serif"><B>REVISION Y
			ASIGNACION DEL TRABAJO</B></FONT></P>
		</TD>
	</TR>
	<TR VALIGN=TOP>
		<TD WIDTH=242 BGCOLOR="#f2f2f2" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><FONT FACE="Times New Roman, serif"><B>REVISADO
			POR:</B></FONT></P>
		</TD>
		<TD WIDTH=119 BGCOLOR="#f2f2f2" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><FONT FACE="Times New Roman, serif"><B>FIRMA:</B></FONT></P>
		</TD>
		<TD WIDTH=200 BGCOLOR="#f2f2f2" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><FONT FACE="Times New Roman, serif"><B>DELEGADO A:</B></FONT></P>
		</TD>
		<TD WIDTH=117 BGCOLOR="#f2f2f2" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><FONT FACE="Times New Roman, serif"><B>FIRMA:</B></FONT></P>
		</TD>
	</TR>
	<TR VALIGN=TOP>
		<TD WIDTH=242 STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><FONT FACE="Times New Roman, serif"><B>'.$nombre_usuario.'</B></FONT></P>
		</TD>
		<TD WIDTH=119 STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P STYLE="margin-bottom: 0in"><BR>
			</P>
			<P ALIGN=CENTER STYLE="margin-bottom: 0in"><BR>
			</P>
			<P><BR>
			</P>
		</TD>
		<TD WIDTH=200 STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><FONT FACE="Times New Roman, serif"><B>'.$delegado_soliciud.'</B></FONT></P>
		</TD>
		<TD WIDTH=117 STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P STYLE="margin-bottom: 0in"><BR>
			</P>
			<P STYLE="margin-bottom: 0in"><BR>
			</P>
			<P ALIGN=CENTER STYLE="margin-bottom: 0in"><BR>
			</P>
			<P><BR>
			</P>
		</TD>
	</TR>
</TABLE>


<TABLE WIDTH=737 CELLPADDING=7 CELLSPACING=0>
	<COL WIDTH=242>
	<COL WIDTH=119>
	<COL WIDTH=57>
	<COL WIDTH=123>
	<COL WIDTH=124>
	<TR VALIGN=TOP>
		<TD WIDTH=242 STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P><FONT FACE="Times New Roman, serif">Fecha de recepción:</FONT></P>
		</TD>
		<TD WIDTH=119 STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><FONT FACE="Times New Roman, serif"><B>1999/09/09</B></FONT></P>
		</TD>
		<TD COLSPAN=2 WIDTH=193 STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P><FONT FACE="Times New Roman, serif">Fecha de recepción:</FONT></P>
		</TD>
		<TD WIDTH=124 STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><FONT FACE="Times New Roman, serif"><B>1999/09/09</B></FONT></P>
		</TD>
	</TR>
	<TR VALIGN=TOP>
		<TD COLSPAN=3 WIDTH=446 STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P><FONT FACE="Times New Roman, serif">Fecha estimada de entrega
			del informe de resultados:</FONT></P>
		</TD>
		<TD COLSPAN=2 WIDTH=261 STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><FONT FACE="Times New Roman, serif"><B>1999/09/09</B></FONT></P>
		</TD>
	</TR>
</TABLE>
<BR>

<TABLE WIDTH=737 CELLPADDING=7 CELLSPACING=0>
	<COL WIDTH=721>
	<TR>
		<TD  ALIGN=CENTER WIDTH=721 VALIGN=TOP BGCOLOR="#d9d9d9" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><FONT FACE="Times New Roman, serif"><B>ACUERDO DEL
			CLIENTE</B></FONT></P>
		</TD>
	</TR>
	<TR>
		<TD WIDTH=721 HEIGHT=41 VALIGN=TOP BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P STYLE="margin-bottom: 0in"><FONT FACE="Times New Roman, serif">Estoy
			de acuerdo con todos los términos establecidos en la presente
			SOLICITUD DE PRUEBAS, para constancia de lo expuesto, fimo el
			presente documento.</FONT></P>
			<P STYLE="margin-bottom: 0in"><FONT FACE="Times New Roman, serif"><B>OBSERVACIONES:
			sdjhsf uh nhn gygn ygny gy gy ng ygn y ng yn gy ng</B></FONT></P>
			<P ALIGN=CENTER><BR>
			</P>
		</TD>
	</TR>
</TABLE>
<BR>
<TABLE WIDTH=737 CELLPADDING=7 CELLSPACING=0>
	<COL WIDTH=231>
	<COL WIDTH=232>
	<COL WIDTH=231>
	<TR VALIGN=TOP>
		<TD  ALIGN=CENTER WIDTH=231 BGCOLOR="#f2f2f2" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER STYLE="margin-bottom: 0in"><FONT FACE="Times New Roman, serif">CONFORME:</FONT></P>
			<P ALIGN=CENTER STYLE="margin-bottom: 0in"><BR>
			</P>
			<P ALIGN=CENTER STYLE="margin-bottom: 0in"><BR>
			</P>
			<P ALIGN=CENTER STYLE="margin-bottom: 0in"><BR>
			</P>
			<P ALIGN=CENTER STYLE="margin-bottom: 0in"><BR>
			</P>
			<P ALIGN=CENTER STYLE="margin-bottom: 0in"><FONT FACE="Times New Roman, serif">--------------------------------</FONT></P>
			<P ALIGN=CENTER STYLE="margin-bottom: 0in"><FONT FACE="Times New Roman, serif">CLIENTE</FONT></P>
			<P ALIGN=CENTER><BR>
			</P>
		</TD>
		<TD  ALIGN=CENTER WIDTH=232 BGCOLOR="#f2f2f2" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER STYLE="margin-bottom: 0in"><FONT FACE="Times New Roman, serif">APROBADO
			POR:</FONT></P>
			<P ALIGN=CENTER STYLE="margin-bottom: 0in"><BR>
			</P>
			<P ALIGN=CENTER STYLE="margin-bottom: 0in"><BR>
			</P>
			<P ALIGN=CENTER STYLE="margin-bottom: 0in"><BR>
			</P>
			<P ALIGN=CENTER STYLE="margin-bottom: 0in"><BR>
			</P>
			<P ALIGN=CENTER STYLE="margin-bottom: 0in"><FONT FACE="Times New Roman, serif">-----------------------------------------</FONT></P>
			<P ALIGN=CENTER><FONT FACE="Times New Roman, serif">LABORATORIO</FONT></P>
		</TD>
		<TD  ALIGN=CENTER WIDTH=231 BGCOLOR="#f2f2f2" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER STYLE="margin-bottom: 0in"><FONT FACE="Times New Roman, serif">APROBADO
			POR:</FONT></P>
			<P ALIGN=CENTER STYLE="margin-bottom: 0in"><BR>
			</P>
			<P ALIGN=CENTER STYLE="margin-bottom: 0in"><BR>
			</P>
			<P ALIGN=CENTER STYLE="margin-bottom: 0in"><BR>
			</P>
			<P ALIGN=CENTER STYLE="margin-bottom: 0in"><BR>
			</P>
			<P ALIGN=CENTER STYLE="margin-bottom: 0in"><FONT FACE="Times New Roman, serif">----------------------------------</FONT></P>
			<P ALIGN=CENTER><FONT FACE="Times New Roman, serif">FACTURACION</FONT></P>
		</TD>
	</TR>
</TABLE>
<P  ALIGN=CENTER STYLE="margin-bottom: 0in; line-height: 100%"><FONT SIZE=2>Copia
Controlada LAORATORIO (Original) FACTURACION (1º Copia) CLIENTE (2º
copias) TECNICO (3º copia)</FONT></P>
</BODY>
</HTML>
';




$mpdf->WriteHTML($html);
$mpdf->Output();

}
else
{
    echo 'ERROR';
}





?>