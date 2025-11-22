<?php 
session_start();
require_once('../../../assets/plugins/fpdf/fpdf.php');
require_once("../../../clases/class_citas.php");


$conexion = new Citas();

$id_Usuario = $_SESSION["id_usuario"];

$resultado = $conexion->detalleCitas($id_Usuario);

foreach ($resultado as $fila) {
    $id_Ticket = $fila["id_Ticket"];
    $nombre = $fila["nombre"];
    $apellido = $fila["apellido"];
    $fecha = $fila["fecha"];
    $hora = $fila["hora"];

}


class PDF extends FPDF
{

function Header()
{


     // Logo
    //$this->Image('logo\logoagro.png',10,8,50);
    // Arial bold 15
    $this->SetFont('Arial','B',14);
    
    // Movernos a la derecha
    $this->Cell(0,5,'TICKET DE CITA',0,0,'C');
    // Título
    

        // Salto de línea
    $this->Ln(20);

    
      
    
}



}

    
$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial','B',12);



$pdf->SetFillColor(0,0,0);
$pdf->SetTextColor(255,255,255);
$pdf->Cell(0,10,'DETALLES DE LA CITA',1,1,'',1);

$pdf->Ln();

$pdf->SetTextColor(0,0,0);
$pdf->Cell(30, 10,'NUM TICKET: '.utf8_decode($id_Ticket),0,1);
$pdf->Cell(30, 10,'NOMBRE: '.utf8_decode($nombre." ".$apellido),0,1);
$pdf->Cell(0,10,'FECHA: '.utf8_decode($fecha),0,1);
$pdf->Cell(0,10,'HORA: '.utf8_decode($hora),0,1);


$pdf->Ln(10);

$pdf->SetFillColor(0,0,0);
$pdf->SetTextColor(255,255,255);
$pdf->Cell(0,10,'IMPORTANTE',1,1,'',1);
$pdf->Ln();

$pdf->SetTextColor(0,0,0);
$pdf->Cell(0,5,utf8_decode("1. Debe presentarse a la cita el dia registrado."));
$pdf->Ln();
$pdf->Cell(0,5,utf8_decode("2. De no presentarse su cita será cancelada y deberá realizar una nueva."));


$pdf->Output();


?>
