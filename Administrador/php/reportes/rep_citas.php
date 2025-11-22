<?php 
session_start();
require_once('../../../assets/plugins/fpdf186/fpdf.php');
require_once("../../../clases/class_citas.php");


$conexion = new Citas();

$fecha = $_POST["fecha"];

$resultado = $conexion->reporteCitas($fecha);
$conteoCitasConfirmadas = $conexion->conteoCitasConfirmadas($fecha);


class PDF extends FPDF
{

function Header()
{


     // Logo
    //$this->Image('logo\logoagro.png',10,8,50);
    // Arial bold 15
    $this->SetFont('Arial','B',13);
    
    // Movernos a la derecha
    $this->Cell(0,5,'REPORTE DE CITAS CONFIRMADAS',0,0,'C');
    
    // Título
    
    // Salto de línea
    $this->Ln(20);   
    
}

}

    
$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetAutoPageBreak(true, 20);
$pdf->SetTopMargin(500);
$pdf->SetLeftMargin(10);
$pdf->SetRightMargin(10);

$pdf->SetFont('Arial','',10);
$pdf->Cell(30, 10,'FECHA: '.utf8_decode($fecha),0,1);
$pdf->Ln(5);

$pdf->SetX(15);
$pdf->SetFillColor(0,0,0);
$pdf->SetTextColor(255,255,255);
$pdf->SetDrawColor(255, 255, 255);
// Cell(ancho , alto,texto,borde(0/1),salto(0/1),alineacion(L,C,R),rellenar(0/1)


$pdf->SetFont('Arial','',10);
$pdf->Cell(20, 12, utf8_decode('TICKET'),1,0,'C',1);
$pdf->Cell(70, 12, utf8_decode('Nombre'),1,0,'C',1);
$pdf->Cell(30, 12, utf8_decode('Fecha'),1,0,'C',1);
$pdf->Cell(30, 12, utf8_decode('Hora'),1,0,'C',1);
$pdf->Cell(30, 12, utf8_decode('Estado'),1,1,'C',1);

if($resultado){

	foreach ($resultado as $fila) {

        $pdf->SetX(15);
        $pdf->SetFillColor(255,255,255);
        $pdf->SetTextColor(0,0,0);
        $pdf->SetDrawColor(65, 61, 61);
        $pdf->Cell(20, 8, utf8_decode($fila["id_ticket"]),'B',0,'C',1);
        $pdf->Cell(70, 8, utf8_decode($fila["nombre"]." ".$fila["apellido"]),'B',0,'C',1);
        $pdf->Cell(30, 8, utf8_decode($fila["fecha"]),'B',0,'C',1);
        $pdf->Cell(30, 8, utf8_decode($fila["hora"]),'B',0,'C',1);
        $pdf->Cell(30, 8, utf8_decode($fila["estado"]),'B',1,'C',1);


	}

}

$pdf->Ln(10);

foreach ($conteoCitasConfirmadas as $fila) {
    $confirmadas = $fila["num_citas_confirmadas"];
}

$pdf->Cell(30, 10,'TOTAL DE CITAS CONFIRMADAS: '.utf8_decode($confirmadas),0,1);


$pdf->Output();


?>
