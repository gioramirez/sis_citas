<?php 
session_start();
require_once('../../../assets/plugins/fpdf186/fpdf.php');
require_once("../../../clases/class_revisador.php");


$conexion = new Revisador();

$resultado = $conexion->mostrarRevisadores();


class PDF extends FPDF
{

function Header()
{


     // Logo
    //$this->Image('logo\logoagro.png',10,8,50);
    // Arial bold 15
    $this->SetFont('Arial','B',13);
    
    // Movernos a la derecha
    $this->Cell(0,5,'REPORTE DE REVISADORES REGISTRADOS',0,0,'C');
    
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
$pdf->SetX(30);
$pdf->SetFillColor(0,0,0);
$pdf->SetTextColor(255,255,255);
$pdf->SetDrawColor(255, 255, 255);
// Cell(ancho , alto,texto,borde(0/1),salto(0/1),alineacion(L,C,R),rellenar(0/1)


$pdf->SetFont('Arial','',10);
$pdf->Cell(30, 12, utf8_decode('Usuario'),1,0,'C',1);
$pdf->Cell(120, 12, utf8_decode('Nombre Completo'),1,1,'C',1);

if($resultado){ //cambie esto 

	foreach ($resultado as $fila) {

        $pdf->SetX(30);
        $pdf->SetFillColor(255,255,255);
        $pdf->SetTextColor(0,0,0);
        $pdf->SetDrawColor(65, 61, 61);
        $pdf->Cell(30, 8, utf8_decode($fila["usuario"]),'B',0,'C',1);
        $pdf->Cell(120, 8, utf8_decode($fila["nombre"]." ".$fila["apellido"]),'B',1,'C',1);            

	}

}


$pdf->Output();


?>
