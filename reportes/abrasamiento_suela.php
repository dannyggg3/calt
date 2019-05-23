<?php

require_once '../vendor/autoload.php';
$mpdf = new \Mpdf\Mpdf();

$html='
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
<HTML>
<HEAD>
	<META HTTP-EQUIV="CONTENT-TYPE" CONTENT="text/html; charset=utf-8">
	<TITLE></TITLE>
	<META NAME="GENERATOR" CONTENT="LibreOffice 4.1.6.2 (Linux)">
	<META NAME="AUTHOR" CONTENT="danny gustavo garcia galarza">
	<META NAME="CREATED" CONTENT="20190416;65900000000000">
	<META NAME="CHANGEDBY" CONTENT="danny gustavo garcia galarza">
	<META NAME="CHANGED" CONTENT="20190417;13500000000000">
	<META NAME="AppVersion" CONTENT="16.0000">
	<META NAME="DocSecurity" CONTENT="0">
	<META NAME="HyperlinksChanged" CONTENT="false">
	<META NAME="LinksUpToDate" CONTENT="false">
	<META NAME="ScaleCrop" CONTENT="false">
	<META NAME="ShareDoc" CONTENT="false">
	<STYLE TYPE="text/css">
	<!--
		@page { margin-left: 1.18in; margin-right: 1.18in; margin-top: 0.2in; margin-bottom: 0.2in }
		P { margin-bottom: 0.08in; direction: ltr; widows: 2; orphans: 2 }
		A:link { color: #0563c1; so-language: zxx }
	-->
	</STYLE>
</HEAD>
<BODY LANG="es-ES" LINK="#0563c1" DIR="LTR">
<TABLE WIDTH=767 CELLPADDING=5 CELLSPACING=0 STYLE="page-break-before: always">
	<COL WIDTH=175>
	<COL WIDTH=214>
	<COL WIDTH=257>
	<COL WIDTH=78>
	<TR VALIGN=TOP>
		<TD ALIGN=CENTER WIDTH=175 HEIGHT=63 STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.05in; padding-right: 0.05in">
			<P ALIGN=CENTER><IMG SRC="img/calt_html_d0ff0860.jpg" NAME="Imagen 2" ALIGN=BOTTOM WIDTH=167 HEIGHT=69 BORDER=0></P>
		</TD>
		<TD ALIGN=CENTER WIDTH=214 STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.05in; padding-right: 0.05in">
			<P ALIGN=CENTER><IMG SRC="img/calt_html_f5987f9d.jpg" NAME="9 Imagen" ALIGN=BOTTOM WIDTH=200 HEIGHT=80 BORDER=0></P>
		</TD>
		<TD ALIGN=CENTER WIDTH=257 STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.05in; padding-right: 0.05in">
			<P STYLE="margin-bottom: 0in"><FONT FACE="Times New Roman, serif"><FONT SIZE=2>Calle
			Europa y Avenida Indoamérica </FONT></FONT>
			</P>
			<P STYLE="margin-bottom: 0in"><FONT FACE="Times New Roman, serif"><FONT SIZE=2>Sector
			Ingaurco bajo</FONT></FONT></P>
			<P STYLE="margin-bottom: 0in"><FONT FACE="Times New Roman, serif"><FONT SIZE=2>(03)
			2 522-282</FONT></FONT></P>
			<P STYLE="margin-bottom: 0in"><A HREF="mailto:laboratoriocaltuecuador@hotmail.com"><FONT COLOR="#00000a"><FONT FACE="Times New Roman, serif"><FONT SIZE=2><SPAN STYLE="text-decoration: none">laboratoriocaltuecuador@hotmail.com</SPAN></FONT></FONT></FONT></A><FONT FACE="Times New Roman, serif"><FONT SIZE=2>
			</FONT></FONT>
			</P>
			<P><FONT FACE="Times New Roman, serif"><FONT SIZE=2>Ambato -
			Ecuador</FONT></FONT></P>
		</TD>
		<TD ALIGN=CENTER WIDTH=78 STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.05in; padding-right: 0.05in">
			<P ALIGN=CENTER><IMG SRC="img/calt_html_5c96e80a.jpg" NAME="Imagen 3" ALIGN=BOTTOM WIDTH=73 HEIGHT=73 BORDER=0></P>
		</TD>
	</TR>
</TABLE>
<BR>
<TABLE WIDTH=755 CELLPADDING=5 CELLSPACING=0>
	<COL WIDTH=743>
	<TR>
		<TD ALIGN=CENTER WIDTH=743 HEIGHT=10 BGCOLOR="#a6a6a6" STYLE="border: 1px solid #00000a; padding: 0in 0.05in">
			<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><SPAN LANG="es-EC"><B>INFORME
			DE ENSAYO RESISTENCIA A LA ABRASIÓN</B></SPAN></FONT></FONT></FONT></P>
		</TD>
	</TR>
</TABLE>
<TABLE WIDTH=756 CELLPADDING=5 CELLSPACING=0>
	<COL WIDTH=178>
	<COL WIDTH=3>
	<COL WIDTH=204>
	<COL WIDTH=132>
	<COL WIDTH=188>
	<TR>
		<TD ALIGN=CENTER WIDTH=178 HEIGHT=16 BGCOLOR="#a6a6a6" STYLE="border: 1px solid #00000a; padding: 0in 0.05in">
			<P><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><SPAN LANG="es-EC"><B>INFORME
			ENSAYO No.</B></SPAN></FONT></FONT></FONT></P>
		</TD>
		<TD ALIGN=CENTER COLSPAN=4 WIDTH=556 BGCOLOR="#a6a6a6" STYLE="border-top: 1px solid #00000a; border-bottom: 1px solid #00000a; border-left: none; border-right: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0in; padding-right: 0.05in">
			<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><SPAN LANG="es-EC"><B>887</B></SPAN></FONT></FONT></FONT></P>
		</TD>
	</TR>
	<TR>
		<TD ALIGN=CENTER COLSPAN=2 WIDTH=191 HEIGHT=9 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.05in">
			<P><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><SPAN LANG="es-EC">Solicitado
			por:</SPAN></FONT></FONT></FONT></P>
		</TD>
		<TD ALIGN=CENTER WIDTH=204 BGCOLOR="#ffffff" STYLE="border-top: 1px solid #00000a; border-bottom: 1px solid #00000a; border-left: none; border-right: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0in; padding-right: 0.05in">
			<P><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><SPAN LANG="es-EC"><B>CALTU</B></SPAN></FONT></FONT></FONT></P>
		</TD>
		<TD ALIGN=CENTER WIDTH=132 VALIGN=BOTTOM BGCOLOR="#ffffff" STYLE="border-top: none; border-bottom: 1px solid #00000a; border-left: none; border-right: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0in; padding-right: 0.05in">
			<P><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><SPAN LANG="es-EC">Código
			cliente:</SPAN></FONT></FONT></FONT></P>
		</TD>
		<TD ALIGN=CENTER WIDTH=188 VALIGN=BOTTOM BGCOLOR="#ffffff" STYLE="border-top: 1px solid #00000a; border-bottom: 1px solid #00000a; border-left: none; border-right: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0in; padding-right: 0.05in">
			<P><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><SPAN LANG="es-EC"><B>28</B></SPAN></FONT></FONT></FONT></P>
		</TD>
	</TR>
	<TR>
		<TD ALIGN=CENTER COLSPAN=2 WIDTH=191 HEIGHT=20 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.05in">
			<P><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><SPAN LANG="es-EC">Equipo
			utilizado en la prueba:</SPAN></FONT></FONT></FONT></P>
		</TD>
		<TD ALIGN=CENTER WIDTH=204 BGCOLOR="#ffffff" STYLE="border-top: 1px solid #00000a; border-bottom: 1px solid #00000a; border-left: none; border-right: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0in; padding-right: 0.05in">
			<P><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><SPAN LANG="es-EC"><B>Abrasimetro
			de suelas </B></SPAN></FONT></FONT></FONT>
			</P>
		</TD>
		<TD ALIGN=CENTER WIDTH=132 BGCOLOR="#ffffff" STYLE="border-top: none; border-bottom: 1px solid #00000a; border-left: none; border-right: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0in; padding-right: 0.05in">
			<P><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><SPAN LANG="es-EC">No.
			de solicitud:</SPAN></FONT></FONT></FONT></P>
		</TD>
		<TD ALIGN=CENTER WIDTH=188 BGCOLOR="#ffffff" STYLE="border-top: 1px solid #00000a; border-bottom: 1px solid #00000a; border-left: none; border-right: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0in; padding-right: 0.05in">
			<P><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><SPAN LANG="es-EC"><B>106</B></SPAN></FONT></FONT></FONT></P>
		</TD>
	</TR>
	<TR>
		<TD ALIGN=CENTER COLSPAN=2 WIDTH=191 HEIGHT=29 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.05in">
			<P><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><SPAN LANG="es-EC">Responsable
			Técnico:</SPAN></FONT></FONT></FONT></P>
		</TD>
		<TD ALIGN=CENTER WIDTH=204 BGCOLOR="#ffffff" STYLE="border-top: 1px solid #00000a; border-bottom: 1px solid #00000a; border-left: none; border-right: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0in; padding-right: 0.05in">
			<P><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><SPAN LANG="es-EC"><B>Ing.
			Javier Bautista</B></SPAN></FONT></FONT></FONT></P>
		</TD>
		<TD ALIGN=CENTER WIDTH=132 BGCOLOR="#ffffff" STYLE="border-top: none; border-bottom: 1px solid #00000a; border-left: none; border-right: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0in; padding-right: 0.05in">
			<P><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><SPAN LANG="es-EC">Fecha
			de ejecución:</SPAN></FONT></FONT></FONT></P>
		</TD>
		<TD ALIGN=CENTER WIDTH=188 BGCOLOR="#ffffff" STYLE="border-top: 1px solid #00000a; border-bottom: 1px solid #00000a; border-left: none; border-right: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0in; padding-right: 0.05in">
			<P><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><SPAN LANG="es-EC"><B>07/03/2019</B></SPAN></FONT></FONT></FONT></P>
		</TD>
	</TR>
	<TR>
		<TD ALIGN=CENTER COLSPAN=2 WIDTH=191 HEIGHT=24 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.05in">
			<P><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><SPAN LANG="es-EC">Fecha
			de recepción:</SPAN></FONT></FONT></FONT></P>
		</TD>
		<TD ALIGN=CENTER WIDTH=204 BGCOLOR="#ffffff" STYLE="border-top: 1px solid #00000a; border-bottom: 1px solid #00000a; border-left: none; border-right: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0in; padding-right: 0.05in">
			<P><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><SPAN LANG="es-EC"><B>19/02/2019</B></SPAN></FONT></FONT></FONT></P>
		</TD>
		<TD ALIGN=CENTER WIDTH=132 BGCOLOR="#ffffff" STYLE="border-top: none; border-bottom: 1px solid #00000a; border-left: none; border-right: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0in; padding-right: 0.05in">
			<P><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><SPAN LANG="es-EC">Método
			de ensayo:</SPAN></FONT></FONT></FONT></P>
		</TD>
		<TD ALIGN=CENTER WIDTH=188 BGCOLOR="#ffffff" STYLE="border-top: 1px solid #00000a; border-bottom: 1px solid #00000a; border-left: none; border-right: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0in; padding-right: 0.05in">
			<P><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><SPAN LANG="es-EC"><B>NTE
			INEN ISO 20871;2001</B></SPAN></FONT></FONT></FONT></P>
		</TD>
	</TR>
	<TR>
		<TD ALIGN=CENTER COLSPAN=2 WIDTH=191 HEIGHT=23 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.05in">
			<P><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><SPAN LANG="es-EC">Fecha
			Impresión - entrega:</SPAN></FONT></FONT></FONT></P>
		</TD>
		<TD ALIGN=CENTER WIDTH=204 BGCOLOR="#ffffff" STYLE="border-top: 1px solid #00000a; border-bottom: 1px solid #00000a; border-left: none; border-right: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0in; padding-right: 0.05in">
			<P><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><SPAN LANG="es-EC"><B>16/04/2019
			1:59</B></SPAN></FONT></FONT></FONT></P>
		</TD>
		<TD ALIGN=CENTER WIDTH=132 BGCOLOR="#ffffff" STYLE="border-top: none; border-bottom: 1px solid #00000a; border-left: none; border-right: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0in; padding-right: 0.05in">
			<P><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><SPAN LANG="es-EC">Dirección
			cliente:</SPAN></FONT></FONT></FONT></P>
		</TD>
		<TD ALIGN=CENTER WIDTH=188 BGCOLOR="#ffffff" STYLE="border-top: 1px solid #00000a; border-bottom: 1px solid #00000a; border-left: none; border-right: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0in; padding-right: 0.05in">
			<P><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><SPAN LANG="es-EC"><B>IMBABURA
			Y ESPARZA - AMBATO</B></SPAN></FONT></FONT></FONT></P>
		</TD>
	</TR>
	<TR>
		<TD ALIGN=CENTER COLSPAN=2 WIDTH=191 HEIGHT=17 BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding: 0in 0.05in">
			<P><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><SPAN LANG="es-EC">Resolución
			N:</SPAN></FONT></FONT></FONT></P>
		</TD>
		<TD ALIGN=CENTER COLSPAN=3 WIDTH=543 BGCOLOR="#ffffff" STYLE="border-top: 1px solid #00000a; border-bottom: 1px solid #00000a; border-left: none; border-right: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0in; padding-right: 0.05in">
			<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><SPAN LANG="es-EC"><B>18233</B></SPAN></FONT></FONT></FONT></P>
		</TD>
	</TR>
</TABLE>
<P LANG="es-EC" STYLE="margin-bottom: 0.11in"><BR><BR>
</P>
<TABLE WIDTH=756 CELLPADDING=7 CELLSPACING=0>
	<COL WIDTH=740>
	<TR>
		<TD ALIGN=CENTER WIDTH=740 HEIGHT=3 VALIGN=TOP BGCOLOR="#a6a6a6" STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
			<P><FONT FACE="Times New Roman, serif"><FONT SIZE=3><SPAN LANG="es-EC"><B>ANTECEDENTES</B></SPAN></FONT></FONT></P>
		</TD>
	</TR>
	<TR>
		<TD ALIGN=CENTER WIDTH=740 HEIGHT=19 VALIGN=TOP STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
			<P><FONT FACE="Times New Roman, serif"><FONT SIZE=3><SPAN LANG="es-EC">En
			el Laboratorio de pruebas   Físico- Mecánicas de la Cámara
			Nacional de Calzado se recibe   una suela material poliuretano
			doble densidad</SPAN></FONT></FONT></P>
		</TD>
	</TR>
</TABLE>
<P LANG="es-EC" STYLE="margin-bottom: 0.11in"><BR><BR>
</P>
<CENTER>
	<TABLE WIDTH=753 CELLPADDING=7 CELLSPACING=0>
		<COL WIDTH=737>
		<TR>
			<TD ALIGN=CENTER WIDTH=737 HEIGHT=6 VALIGN=TOP BGCOLOR="#a6a6a6" STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
				<P><FONT FACE="Times New Roman, serif"><FONT SIZE=3><SPAN LANG="es-EC"><B>IDENTIFICACION
				DE LAS PROBETAS</B></SPAN></FONT></FONT></P>
			</TD>
		</TR>
	</TABLE>
</CENTER>
<P LANG="es-EC" STYLE="margin-bottom: 0.11in"><BR><BR>
</P>
<TABLE WIDTH=749 CELLPADDING=7 CELLSPACING=0>
	<COL WIDTH=360>
	<COL WIDTH=360>
	<TR>
		<TD ALIGN=CENTER WIDTH=360 HEIGHT=2 BGCOLOR="#a6a6a6" STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
			<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><B>Nombre</B></FONT></FONT></FONT></P>
		</TD>
		<TD ALIGN=CENTER WIDTH=360 BGCOLOR="#a6a6a6" STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
			<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><B>Identificación
			de probeta</B></FONT></FONT></FONT></P>
		</TD>
	</TR>
	<TR>
		<TD ALIGN=CENTER ROWSPAN=3 WIDTH=360 HEIGHT=3 STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
			<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><B>SUELA
			POLIURETANO INYECTADO DOBLE DENSIDAD</B></FONT></FONT></FONT></P>
		</TD>
		<TD ALIGN=CENTER WIDTH=360 STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
			<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3>A-1</FONT></FONT></FONT></P>
		</TD>
	</TR>
	<TR>
		<TD ALIGN=CENTER WIDTH=360 STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
			<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3>A-2</FONT></FONT></FONT></P>
		</TD>
	</TR>
	<TR>
		<TD ALIGN=CENTER WIDTH=360 STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
			<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3>A-3</FONT></FONT></FONT></P>
		</TD>
	</TR>
</TABLE>
<P LANG="es-EC" STYLE="margin-bottom: 0.11in"><BR><BR>
</P>
<TABLE WIDTH=732 CELLPADDING=7 CELLSPACING=0>
	<COL WIDTH=716>
	<TR>
		<TD ALIGN=CENTER WIDTH=716 HEIGHT=1 VALIGN=TOP BGCOLOR="#a6a6a6" STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
			<P><FONT FACE="Times New Roman, serif"><FONT SIZE=3><SPAN LANG="es-EC"><B>RESULTADOS</B></SPAN></FONT></FONT></P>
		</TD>
	</TR>
</TABLE>
<TABLE WIDTH=735 CELLPADDING=7 CELLSPACING=0>
	<COL WIDTH=169>
	<COL WIDTH=170>
	<COL WIDTH=353>
	<TR VALIGN=TOP>
		<TD ALIGN=CENTER COLSPAN=2 WIDTH=353 HEIGHT=4 STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P><FONT FACE="Times New Roman, serif"><FONT SIZE=3><SPAN LANG="es-EC">TEMPERATURA</SPAN></FONT></FONT></P>
		</TD>
		<TD ALIGN=CENTER WIDTH=353 STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P LANG="es-EC"><BR>
			</P>
		</TD>
	</TR>
	<TR VALIGN=TOP>
		<TD ALIGN=CENTER WIDTH=169 HEIGHT=4 STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P><FONT FACE="Times New Roman, serif"><FONT SIZE=3><SPAN LANG="es-EC">HOJA
			TECNICA</SPAN></FONT></FONT></P>
		</TD>
		<TD ALIGN=CENTER COLSPAN=2 WIDTH=537 STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P LANG="es-EC"><BR>
			</P>
		</TD>
	</TR>
	<TR VALIGN=TOP>
		<TD ALIGN=CENTER WIDTH=169 HEIGHT=3 STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P><FONT FACE="Times New Roman, serif"><FONT SIZE=3><SPAN LANG="es-EC">HUMEDAD
			RELATIVA</SPAN></FONT></FONT></P>
		</TD>
		<TD ALIGN=CENTER COLSPAN=2 WIDTH=537 STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P LANG="es-EC"><BR>
			</P>
		</TD>
	</TR>
</TABLE>
<P LANG="es-EC" STYLE="margin-bottom: 0.11in"><BR><BR>
</P>
<P LANG="es-EC" STYLE="margin-bottom: 0.11in"><BR><BR>
</P>
<TABLE WIDTH=732 CELLPADDING=7 CELLSPACING=0>
	<COL WIDTH=716>
	<TR>
		<TD ALIGN=CENTER WIDTH=716 HEIGHT=6 VALIGN=TOP BGCOLOR="#a6a6a6" STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
			<P><FONT FACE="Times New Roman, serif"><FONT SIZE=3><SPAN LANG="es-EC"><B>DATOS
			DE LAS PROBETAS ANTES DEL ENSAYO DE ABRASION</B></SPAN></FONT></FONT></P>
		</TD>
	</TR>
</TABLE>
<P LANG="es-EC" STYLE="margin-bottom: 0.11in"><BR><BR>
</P>
<TABLE WIDTH=732 CELLPADDING=7 CELLSPACING=0>
	<COL WIDTH=168>
	<COL WIDTH=169>
	<COL WIDTH=169>
	<COL WIDTH=168>
	<TR>
		<TD ALIGN=CENTER WIDTH=168 HEIGHT=15 BGCOLOR="#a6a6a6" STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
			<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><B>IDENTIFICACIÓN
			DE MATERIALES</B></FONT></FONT></FONT></P>
		</TD>
		<TD ALIGN=CENTER WIDTH=169 BGCOLOR="#a6a6a6" STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
			<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><B>MUESTRA
			</B></FONT></FONT></FONT>
			</P>
		</TD>
		<TD ALIGN=CENTER WIDTH=169 BGCOLOR="#a6a6a6" STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
			<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><B>DIÁMETRO
			INICIAL (mm)</B></FONT></FONT></FONT></P>
		</TD>
		<TD ALIGN=CENTER WIDTH=168 BGCOLOR="#a6a6a6" STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
			<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><B>MASA
			INICIAL (mgr)</B></FONT></FONT></FONT></P>
		</TD>
	</TR>
	<TR>
		<TD ALIGN=CENTER WIDTH=168 HEIGHT=40 STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
			<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><B>SUELA
			POLIURETANO INYECTADO DOBLE DENSIDAD</B></FONT></FONT></FONT></P>
		</TD>
		<TD ALIGN=CENTER WIDTH=169 STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
			<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3>A-1</FONT></FONT></FONT></P>
		</TD>
		<TD ALIGN=CENTER WIDTH=169 STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
			<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3>16</FONT></FONT></FONT></P>
		</TD>
		<TD ALIGN=CENTER WIDTH=168 STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
			<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3>902</FONT></FONT></FONT></P>
		</TD>
	</TR>
	<TR>
		<TD ALIGN=CENTER WIDTH=168 HEIGHT=40 STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
			<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><B>SUELA
			POLIURETANO INYECTADO DOBLE DENSIDAD</B></FONT></FONT></FONT></P>
		</TD>
		<TD ALIGN=CENTER WIDTH=169 STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
			<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3>A-2</FONT></FONT></FONT></P>
		</TD>
		<TD ALIGN=CENTER WIDTH=169 STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
			<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3>16</FONT></FONT></FONT></P>
		</TD>
		<TD ALIGN=CENTER WIDTH=168 STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
			<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3>930</FONT></FONT></FONT></P>
		</TD>
	</TR>
	<TR>
		<TD ALIGN=CENTER WIDTH=168 HEIGHT=39 STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
			<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><B>SUELA
			POLIURETANO INYECTADO DOBLE DENSIDAD</B></FONT></FONT></FONT></P>
		</TD>
		<TD ALIGN=CENTER WIDTH=169 STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
			<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3>A-1</FONT></FONT></FONT></P>
		</TD>
		<TD ALIGN=CENTER WIDTH=169 STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
			<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3>16</FONT></FONT></FONT></P>
		</TD>
		<TD ALIGN=CENTER WIDTH=168 STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
			<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3>902</FONT></FONT></FONT></P>
		</TD>
	</TR>
</TABLE>
<P LANG="es-EC" STYLE="margin-bottom: 0.11in"><BR><BR>
</P>
<TABLE WIDTH=745 CELLPADDING=7 CELLSPACING=0>
	<COL WIDTH=729>
	<TR>
		<TD ALIGN=CENTER WIDTH=729 HEIGHT=2 VALIGN=TOP BGCOLOR="#a6a6a6" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P><FONT FACE="Times New Roman, serif"><FONT SIZE=3><SPAN LANG="es-EC"><B>DATOS
			DE LA PROBETA DESPUES DEL ENSAYO</B></SPAN></FONT></FONT></P>
		</TD>
	</TR>
</TABLE>
<P LANG="es-EC" STYLE="margin-bottom: 0.11in"><BR><BR>
</P>
<TABLE WIDTH=701 CELLPADDING=7 CELLSPACING=0>
	<COL WIDTH=127>
	<COL WIDTH=74>
	<COL WIDTH=83>
	<COL WIDTH=91>
	<COL WIDTH=83>
	<COL WIDTH=98>
	<COL WIDTH=45>
	<TR>
		<TD ALIGN=CENTER WIDTH=127 HEIGHT=85 BGCOLOR="#a6a6a6" STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
			<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><B>IDENTIFICACIÓN
			DEL MATERIAL</B></FONT></FONT></FONT></P>
		</TD>
		<TD ALIGN=CENTER WIDTH=74 BGCOLOR="#a6a6a6" STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
			<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><B>MUESTRA</B></FONT></FONT></FONT></P>
		</TD>
		<TD ALIGN=CENTER WIDTH=83 BGCOLOR="#a6a6a6" STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
			<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><B>DIÁMETRO
			INICIAL<BR>mm3</B></FONT></FONT></FONT></P>
		</TD>
		<TD ALIGN=CENTER WIDTH=91 BGCOLOR="#a6a6a6" STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
			<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><B>DENSIDAD
			INDIVIDUAL<BR>(mgr/mm3)</B></FONT></FONT></FONT></P>
		</TD>
		<TD ALIGN=CENTER WIDTH=83 BGCOLOR="#a6a6a6" STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
			<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><B>DENSIDAD
			PROMEDIO<BR>(mgr/mm3)</B></FONT></FONT></FONT></P>
		</TD>
		<TD ALIGN=CENTER WIDTH=98 VALIGN=BOTTOM BGCOLOR="#a6a6a6" STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
			<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><B>DENSIDAD
			COMPUESTO DE REFERENCIA<BR>(mgr/mm3)<BR> <BR></B></FONT></FONT></FONT><BR>
			</P>
		</TD>
		<TD ALIGN=CENTER WIDTH=45 BGCOLOR="#a6a6a6" STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
			<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><B>MASA<BR>FINAL<BR>(mgr)</B></FONT></FONT></FONT></P>
		</TD>
	</TR>
	<TR>
		<TD ALIGN=CENTER WIDTH=127 STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
			<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><B>SUELA
			POLIURETANO INYECTADO DOBLE DENSIDAD</B></FONT></FONT></FONT></P>
		</TD>
		<TD ALIGN=CENTER WIDTH=74 STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
			<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3>A-1</FONT></FONT></FONT></P>
		</TD>
		<TD ALIGN=CENTER WIDTH=83 STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
			<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3>16</FONT></FONT></FONT></P>
		</TD>
		<TD ALIGN=CENTER WIDTH=91 STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
			<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3>0,998</FONT></FONT></FONT></P>
		</TD>
		<TD ALIGN=CENTER ROWSPAN=3 WIDTH=83 STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
			<P ALIGN=CENTER STYLE="margin-bottom: 0in"><BR>
			</P>
			<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3>0,999</FONT></FONT></FONT></P>
		</TD>
		<TD ALIGN=CENTER ROWSPAN=3 WIDTH=98 STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
			<P ALIGN=CENTER STYLE="margin-bottom: 0in"><BR>
			</P>
			<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3>1</FONT></FONT></FONT></P>
		</TD>
		<TD ALIGN=CENTER WIDTH=45 STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
			<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><B>824</B></FONT></FONT></FONT></P>
		</TD>
	</TR>
	<TR>
		<TD ALIGN=CENTER WIDTH=127 HEIGHT=37 STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
			<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><B>SUELA
			POLIURETANO INYECTADO DOBLE DENSIDAD</B></FONT></FONT></FONT></P>
		</TD>
		<TD ALIGN=CENTER WIDTH=74 STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
			<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3>A-1</FONT></FONT></FONT></P>
		</TD>
		<TD ALIGN=CENTER WIDTH=83 STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
			<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3>16</FONT></FONT></FONT></P>
		</TD>
		<TD ALIGN=CENTER WIDTH=91 STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
			<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3>0,998</FONT></FONT></FONT></P>
		</TD>
		<TD ALIGN=CENTER WIDTH=45 STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
			<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3>824</FONT></FONT></FONT></P>
		</TD>
	</TR>
	<TR>
		<TD ALIGN=CENTER WIDTH=127 HEIGHT=35 STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
			<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><B>SUELA
			POLIURETANO INYECTADO DOBLE DENSIDAD</B></FONT></FONT></FONT></P>
		</TD>
		<TD ALIGN=CENTER WIDTH=74 STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
			<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3>A-2</FONT></FONT></FONT></P>
		</TD>
		<TD ALIGN=CENTER WIDTH=83 STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
			<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3>16</FONT></FONT></FONT></P>
		</TD>
		<TD ALIGN=CENTER WIDTH=91 STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
			<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3>0,999</FONT></FONT></FONT></P>
		</TD>
		<TD ALIGN=CENTER WIDTH=45 STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
			<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3>845</FONT></FONT></FONT></P>
		</TD>
	</TR>
</TABLE>
<TABLE WIDTH=743 CELLPADDING=7 CELLSPACING=0 BGCOLOR="#a6a6a6">
	<COL WIDTH=727>
	<TR>
		<TD ALIGN=CENTER WIDTH=727 HEIGHT=6 VALIGN=TOP BGCOLOR="#a6a6a6" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P><FONT FACE="Times New Roman, serif"><FONT SIZE=3><SPAN LANG="es-EC"><B>DETERMINACIÓN
			DE LA RESISTENCIA A LA ABRASIÓN</B></SPAN></FONT></FONT></P>
		</TD>
	</TR>
</TABLE>
<P LANG="es-EC" STYLE="margin-bottom: 0.11in"><BR><BR>
</P>
<P LANG="es-EC" STYLE="margin-bottom: 0.11in"><A NAME="_GoBack"></A><BR><BR>
</P>
<CENTER>
	<TABLE WIDTH=743 CELLPADDING=7 CELLSPACING=0>
		<COL WIDTH=104>
		<COL WIDTH=225>
		<COL WIDTH=106>
		<COL WIDTH=119>
		<COL WIDTH=118>
		<TR>
			<TD ALIGN=CENTER WIDTH=104 HEIGHT=86 BGCOLOR="#a6a6a6" STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
				<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><B>NOMBRE</B></FONT></FONT></FONT></P>
			</TD>
			<TD ALIGN=CENTER WIDTH=225 BGCOLOR="#a6a6a6" STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
				<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><B>FÓRMULA
				UTILIZADA</B></FONT></FONT></FONT></P>
			</TD>
			<TD ALIGN=CENTER WIDTH=106 BGCOLOR="#a6a6a6" STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
				<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><B>MUESTRA</B></FONT></FONT></FONT></P>
			</TD>
			<TD ALIGN=CENTER WIDTH=119 BGCOLOR="#a6a6a6" STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
				<P ALIGN=CENTER STYLE="margin-bottom: 0in"><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><B>MUESTRAS</B></FONT></FONT></FONT></P>
				<P ALIGN=CENTER STYLE="margin-bottom: 0in"><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><B>INDIVIDUALES</B></FONT></FONT></FONT></P>
				<P ALIGN=CENTER STYLE="margin-bottom: 0in"><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><B>Perdida
				volumen relativo</B></FONT></FONT></FONT></P>
				<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><B>(mm3)</B></FONT></FONT></FONT></P>
			</TD>
			<TD ALIGN=CENTER WIDTH=118 BGCOLOR="#a6a6a6" STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
				<P ALIGN=CENTER STYLE="margin-bottom: 0in"><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><B>MUESTRAS</B></FONT></FONT></FONT></P>
				<P ALIGN=CENTER STYLE="margin-bottom: 0in"><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><B>INDIVIDUALES</B></FONT></FONT></FONT></P>
				<P ALIGN=CENTER STYLE="margin-bottom: 0in"><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><B>Índice
				de la Res. A la abrasión </B></FONT></FONT></FONT>
				</P>
				<P ALIGN=CENTER STYLE="margin-bottom: 0in"><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><B>(%)</B></FONT></FONT></FONT></P>
				<P ALIGN=CENTER><BR>
				</P>
			</TD>
		</TR>
		<TR>
			<TD ALIGN=CENTER ROWSPAN=3 WIDTH=104 HEIGHT=41 VALIGN=TOP STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
				<P LANG="es-EC" ALIGN=CENTER STYLE="margin-bottom: 0in"><BR>
				</P>
				<P LANG="es-EC" ALIGN=CENTER STYLE="margin-bottom: 0in"><BR>
				</P>
				<P LANG="es-EC" ALIGN=CENTER STYLE="margin-bottom: 0in"><BR>
				</P>
				<P ALIGN=CENTER><FONT FACE="Times New Roman, serif"><FONT SIZE=3><SPAN LANG="es-EC"><B>SUELA
				NITRILO CON NATURAL / CAFÉ VERDE - AKITA</B></SPAN></FONT></FONT></P>
			</TD>
			<TD ALIGN=CENTER ROWSPAN=3 WIDTH=225 VALIGN=TOP STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
				<P STYLE="margin-bottom: 0in"><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><SPAN LANG="es-EC"><B>Pérdida
				de volumen relativa</B></SPAN></FONT></FONT></FONT></P>
				<P ALIGN=CENTER STYLE="margin-bottom: 0in"><IMG SRC="img/calt_html_8b0616eb.png" NAME="Imagen 1" ALIGN=BOTTOM WIDTH=167 HEIGHT=54 BORDER=0></P>
				<P LANG="es-EC" STYLE="margin-bottom: 0in"><BR>
				</P>
				<P STYLE="margin-bottom: 0in"><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><SPAN LANG="es-EC"><B>Índice
				de resistencia a la abrasión</B></SPAN></FONT></FONT></FONT></P>
				<P STYLE="margin-bottom: 0in"><BR>
				</P>
				<P ALIGN=CENTER><IMG SRC="img/calt_html_c13c44a7.png" NAME="Imagen 5" ALIGN=BOTTOM WIDTH=129 HEIGHT=58 BORDER=0></P>
			</TD>
			<TD ALIGN=CENTER WIDTH=106 STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
				<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3>A-1</FONT></FONT></FONT></P>
			</TD>
			<TD ALIGN=CENTER WIDTH=119 STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
				<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3>84,953</FONT></FONT></FONT></P>
			</TD>
			<TD ALIGN=CENTER WIDTH=118 STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
				<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3>235,425</FONT></FONT></FONT></P>
			</TD>
		</TR>
		<TR>
			<TD ALIGN=CENTER WIDTH=106 STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
				<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3>A-2</FONT></FONT></FONT></P>
			</TD>
			<TD ALIGN=CENTER WIDTH=119 STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
				<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3>92,484</FONT></FONT></FONT></P>
			</TD>
			<TD ALIGN=CENTER WIDTH=118 STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
				<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3>216,254</FONT></FONT></FONT></P>
			</TD>
		</TR>
		<TR>
			<TD ALIGN=CENTER WIDTH=106 STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
				<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3>A-3</FONT></FONT></FONT></P>
			</TD>
			<TD ALIGN=CENTER WIDTH=119 STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
				<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3>99,900</FONT></FONT></FONT></P>
			</TD>
			<TD ALIGN=CENTER WIDTH=118 STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
				<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3>200,2</FONT></FONT></FONT></P>
			</TD>
		</TR>
		<TR>
			<TD ALIGN=CENTER COLSPAN=3 WIDTH=463 HEIGHT=18 VALIGN=TOP STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
				<P ALIGN=CENTER><FONT FACE="Times New Roman, serif"><FONT SIZE=3><SPAN LANG="es-EC"><B>MEDIA
				ARITMÉTICA O VALOR MEDIO</B></SPAN></FONT></FONT></P>
			</TD>
			<TD ALIGN=CENTER WIDTH=119 STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
				<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><B>92,446</B></FONT></FONT></FONT></P>
			</TD>
			<TD ALIGN=CENTER WIDTH=118 STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
				<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><B>217,29</B></FONT></FONT></FONT></P>
			</TD>
		</TR>
	</TABLE>
</CENTER>
<P LANG="es-EC" STYLE="margin-bottom: 0.11in"><BR><BR>
</P>
<TABLE WIDTH=745 CELLPADDING=7 CELLSPACING=0>
	<COL WIDTH=66>
	<COL WIDTH=649>
	<TR>
		<TD ALIGN=CENTER COLSPAN=2 WIDTH=729 HEIGHT=2 VALIGN=TOP BGCOLOR="#bfbfbf" STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
			<P ALIGN=CENTER><FONT FACE="Times New Roman, serif"><FONT SIZE=3><SPAN LANG="es-EC"><B>DONDE
			LA PERDIDA DE VOLUMEN RELATIVA</B></SPAN></FONT></FONT></P>
		</TD>
	</TR>
	<TR>
		<TD ALIGN=CENTER WIDTH=66 HEIGHT=3 VALIGN=TOP STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
			<P><IMG SRC="img/calt_html_f021c4d9.png" NAME="Imagen 6" ALIGN=BOTTOM WIDTH=33 HEIGHT=27 BORDER=0></P>
		</TD>
		<TD ALIGN=CENTER WIDTH=649 STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
			<P><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><SPAN LANG="es-EC">es
			la pérdida de masa, en miligramos, de la probeta del caucho.</SPAN></FONT></FONT></FONT></P>
		</TD>
	</TR>
	<TR VALIGN=TOP>
		<TD ALIGN=CENTER WIDTH=66 HEIGHT=4 STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
			<P><IMG SRC="img/calt_html_ddda9b8f.png" NAME="Imagen 14" ALIGN=BOTTOM WIDTH=65 HEIGHT=27 BORDER=0></P>
		</TD>
		<TD ALIGN=CENTER WIDTH=649 STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
			<P><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><SPAN LANG="es-EC">es
			el valor definido de la pérdida de masa, en miligramos, de la
			probeta del compuesto de referencia.</SPAN></FONT></FONT></FONT></P>
		</TD>
	</TR>
	<TR>
		<TD ALIGN=CENTER WIDTH=66 HEIGHT=3 VALIGN=TOP STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
			<P><IMG SRC="img/calt_html_587c4433.png" NAME="Imagen 16" ALIGN=BOTTOM WIDTH=20 HEIGHT=26 BORDER=0></P>
		</TD>
		<TD ALIGN=CENTER WIDTH=649 STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
			<P><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><SPAN LANG="es-EC">es
			la densidad, en miligramos por milímetro cúbico, del caucho de
			ensayo</SPAN></FONT></FONT></FONT></P>
		</TD>
	</TR>
	<TR VALIGN=TOP>
		<TD ALIGN=CENTER WIDTH=66 HEIGHT=2 STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
			<P><IMG SRC="img/calt_html_54159361.png" NAME="Imagen 17" ALIGN=BOTTOM WIDTH=38 HEIGHT=20 BORDER=0></P>
		</TD>
		<TD ALIGN=CENTER WIDTH=649 STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
			<P><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><SPAN LANG="es-EC">es
			la pérdida de masa, en miligramos, de la probeta del compuesto.</SPAN></FONT></FONT></FONT></P>
		</TD>
	</TR>
</TABLE>
<TABLE WIDTH=745 CELLPADDING=7 CELLSPACING=0>
	<COL WIDTH=59>
	<COL WIDTH=656>
	<TR>
		<TD ALIGN=CENTER COLSPAN=2 WIDTH=729 VALIGN=TOP BGCOLOR="#bfbfbf" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><SPAN LANG="es-EC"><B>DONDE
			EL ÍNDICE DE RESISTENCIA A LA ABRASIÓN</B></SPAN></FONT></FONT></FONT></P>
		</TD>
	</TR>
	<TR VALIGN=TOP>
		<TD ALIGN=CENTER WIDTH=59 HEIGHT=11 STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P><IMG SRC="img/calt_html_acc52b5a.png" NAME="Imagen 18" ALIGN=BOTTOM WIDTH=32 HEIGHT=23 BORDER=0></P>
		</TD>
		<TD ALIGN=CENTER WIDTH=656 STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><SPAN LANG="es-EC">es
			la densidad, en miligramos por milímetro cúbico, del compuesto
			de referencia</SPAN></FONT></FONT></FONT></P>
		</TD>
	</TR>
</TABLE>
<P LANG="es-EC" STYLE="margin-bottom: 0.11in"><BR><BR>
</P>
<P LANG="es-EC" STYLE="margin-bottom: 0.11in"><BR><BR>
</P>
<P LANG="es-EC" STYLE="margin-bottom: 0.11in"><BR><BR>
</P>
<TABLE WIDTH=740 CELLPADDING=7 CELLSPACING=0>
	<COL WIDTH=724>
	<TR>
		<TD ALIGN=CENTER WIDTH=724 HEIGHT=2 VALIGN=TOP BGCOLOR="#a6a6a6" STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
			<P><FONT FACE="Times New Roman, serif"><FONT SIZE=3><SPAN LANG="es-EC"><B>ANALISIS
			DE RESULTADOS</B></SPAN></FONT></FONT></P>
		</TD>
	</TR>
	<TR>
		<TD ALIGN=CENTER WIDTH=724 HEIGHT=2 VALIGN=TOP BGCOLOR="#ffffff" STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
			<P STYLE="margin-bottom: 0in"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><SPAN LANG="es-EC">En
			las tablas de RESULTADOS DEL ENSAYO se puede observar la pérdida
			de volumen de cada probeta después del ensayo (Delta Volumen).</SPAN></FONT></FONT></P>
			<P LANG="es-EC" STYLE="margin-bottom: 0in"><BR>
			</P>
			<P><FONT FACE="Times New Roman, serif"><FONT SIZE=3><SPAN LANG="es-EC">Según
			estos datos se observa que la suela de calzado al someterse a la
			norma NTE INEN-ISO 4649, presenta en promedio la siguiente
			resistencia a la abrasión:</SPAN></FONT></FONT></P>
		</TD>
	</TR>
</TABLE>
<P LANG="es-EC" STYLE="margin-bottom: 0.11in"><BR><BR>
</P>
<TABLE WIDTH=738 CELLPADDING=7 CELLSPACING=0>
	<COL WIDTH=169>
	<COL WIDTH=170>
	<COL WIDTH=171>
	<COL WIDTH=170>
	<TR>
		<TD ALIGN=CENTER WIDTH=169 HEIGHT=13 BGCOLOR="#a6a6a6" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><B>Nombre</B></FONT></FONT></FONT></P>
		</TD>
		<TD ALIGN=CENTER WIDTH=170 BGCOLOR="#a6a6a6" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><B>Identificación</B></FONT></FONT></FONT></P>
		</TD>
		<TD ALIGN=CENTER WIDTH=171 BGCOLOR="#a6a6a6" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><B>Resistencia
			a la abrasión (mm3)</B></FONT></FONT></FONT></P>
		</TD>
		<TD ALIGN=CENTER WIDTH=170 BGCOLOR="#a6a6a6" STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><B>Requisito
			(mm3)</B></FONT></FONT></FONT></P>
		</TD>
	</TR>
	<TR>
		<TD ALIGN=CENTER WIDTH=169 HEIGHT=34 STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><B>SUELA
			POLIURETANO INYECTADO DOBLE DENSIDAD</B></FONT></FONT></FONT></P>
		</TD>
		<TD ALIGN=CENTER WIDTH=170 STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><B>A</B></FONT></FONT></FONT></P>
		</TD>
		<TD ALIGN=CENTER WIDTH=171 STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><B>92,446</B></FONT></FONT></FONT></P>
		</TD>
		<TD ALIGN=CENTER WIDTH=170 STYLE="border: 1px solid #00000a; padding: 0in 0.08in">
			<P ALIGN=CENTER><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><B>MAX
			250</B></FONT></FONT></FONT></P>
		</TD>
	</TR>
</TABLE>
<P LANG="es-EC" STYLE="margin-bottom: 0.11in"><BR><BR>
</P>
<TABLE WIDTH=720 CELLPADDING=7 CELLSPACING=0>
	<COL WIDTH=706>
	<TR>
		<TD ALIGN=CENTER WIDTH=706 HEIGHT=33 VALIGN=TOP STYLE="border: none; padding: 0in">
			<P><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><SPAN LANG="es-EC">Las
			muestras identificadas como A-1, A-2, A-3 de la suela presenta
			valores con un valor promedio de resistencia a la abrasión
			inferior a 150 mm3 que es lo que indica la norma.</SPAN></FONT></FONT></FONT></P>
		</TD>
	</TR>
</TABLE>
<P LANG="es-EC" STYLE="margin-bottom: 0.11in"><BR><BR>
</P>
<P LANG="es-EC" STYLE="margin-bottom: 0.11in"><BR><BR>
</P>
<P LANG="es-EC" STYLE="margin-bottom: 0.11in"><BR><BR>
</P>
<P LANG="es-EC" STYLE="margin-bottom: 0.11in"><BR><BR>
</P>
<P LANG="es-EC" STYLE="margin-bottom: 0.11in"><BR><BR>
</P>
<P LANG="es-EC" STYLE="margin-bottom: 0.11in"><BR><BR>
</P>
<P LANG="es-EC" STYLE="margin-bottom: 0.11in"><BR><BR>
</P>
<P LANG="es-EC" STYLE="margin-bottom: 0.11in"><BR><BR>
</P>
<P LANG="es-EC" STYLE="margin-bottom: 0.11in"><BR><BR>
</P>
<P LANG="es-EC" STYLE="margin-bottom: 0.11in"><BR><BR>
</P>
<P LANG="es-EC" STYLE="margin-bottom: 0.11in"><BR><BR>
</P>
<CENTER>
	<TABLE WIDTH=566 CELLPADDING=7 CELLSPACING=0>
		<COL WIDTH=269>
		<COL WIDTH=269>
		<TR VALIGN=TOP>
			<TD ALIGN=CENTER WIDTH=269 STYLE="border: none; padding: 0in">
				<P ALIGN=CENTER><FONT FACE="Times New Roman, serif"><FONT SIZE=3><SPAN LANG="es-EC">Ing.
				Javier Bautista</SPAN></FONT></FONT></P>
			</TD>
			<TD ALIGN=CENTER WIDTH=269 STYLE="border: none; padding: 0in">
				<P ALIGN=CENTER><FONT FACE="Times New Roman, serif"><FONT SIZE=3><SPAN LANG="es-EC">Ing.
				Luis Montero</SPAN></FONT></FONT></P>
			</TD>
		</TR>
		<TR VALIGN=TOP>
			<TD ALIGN=CENTER WIDTH=269 STYLE="border: none; padding: 0in">
				<P ALIGN=CENTER><FONT FACE="Times New Roman, serif"><FONT SIZE=3><SPAN LANG="es-EC">Técnico
				Laboratorista</SPAN></FONT></FONT></P>
			</TD>
			<TD ALIGN=CENTER WIDTH=269 STYLE="border: none; padding: 0in">
				<P ALIGN=CENTER><FONT FACE="Times New Roman, serif"><FONT SIZE=3><SPAN LANG="es-EC">Responsable
				de calidad (E.)</SPAN></FONT></FONT></P>
			</TD>
		</TR>
	</TABLE>
</CENTER>
<P LANG="es-EC" STYLE="margin-bottom: 0.11in"><BR><BR>
</P>
<P LANG="es-EC" STYLE="margin-bottom: 0.11in"><BR><BR>
</P>
<TABLE WIDTH=747 CELLPADDING=7 CELLSPACING=0>
	<COL WIDTH=731>
	<TR>
		<TD ALIGN=CENTER WIDTH=731 HEIGHT=42 VALIGN=TOP BGCOLOR="#bfbfbf" STYLE="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
			<P ALIGN=JUSTIFY><FONT COLOR="#000000"><FONT FACE="Times New Roman, serif"><FONT SIZE=3><SPAN LANG="es-EC"><B>ESTE
			INFORME NO SIGNIFICA CERTIFICACIÒN DE CALIDAD, NO DEBE SER
			UTILIZADO CON FINES PUBLICITARIOS Y NO DEBE SER REPRODUCIDO TOTAL
			NI PARCIALMENTE SIN AUTORIZACIÒN ESCRITA Y CERTIFICADA DEL ENTE
			EMISOR</B></SPAN></FONT></FONT></FONT></P>
		</TD>
	</TR>
</TABLE>
<P STYLE="margin-bottom: 0.11in"><BR><BR>
</P>
</BODY>
</HTML>

';


$mpdf->WriteHTML($html);
$mpdf->Output();
?>