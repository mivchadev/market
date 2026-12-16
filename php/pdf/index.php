<?php

require_once __DIR__.'/../vendor/autoload.php';
require_once __DIR__.'/../config/config.php';

class createPDF extends Connection {
    private $pdf;
    private $pdf_template;
    private $pdf_content;
    protected $conn;
    private $PDF_ID;

    public function __construct() {
        $this->conn = parent::conexion();
        $this->pdf = new Dompdf\Dompdf();
        $this->PDF_ID = $this->createID();
    }

    public function createContent($content) {
        
        $numberInvoice =  $this->getNumberInvoice();
        $pdf_file_name = $this->createID().'.pdf';
        $pdf_id = $this->createID();
        $pdf_date = $this->createDate();
        
        $this->pdf_content = array(
            'invoice' => [
                'id' => $pdf_id,
                'name'=> $pdf_file_name,
                'number'=> $numberInvoice,
                'date'=> $pdf_date,
            ],
            'client' => $content["CLIENT"],
            'product' => $content["CLIENT_PRODUCT"],
        );
    }

    private function getNumberInvoice(): string {
        $sql = $this->conn->prepare("SELECT * FROM client_pdf");
        $sql->execute();
        $fetch = $sql->fetchAll(PDO::FETCH_ASSOC);
        $numberInvoice = count($fetch);
        $zerosLeft = '';

        if($numberInvoice > 999) {
            $zerosLeft .= '';
        } else if(99 < $numberInvoice && $numberInvoice < 1000) {
            $zerosLeft .= '0';
        } else if($numberInvoice > 9) {
            $zerosLeft .= '00';
        } else if($numberInvoice < 10) {
            $zerosLeft .= '000';
        }

        $numberInvoice = $zerosLeft.$numberInvoice;

        return $numberInvoice;
    }

    private function createDate() {
        $date = getdate();
        $year = $date["year"]; // Año
        $mday = $date["mday"]; // Días
        $mon = $date["mon"];

        $mday = $mday < 10 ? '0'.$mday : $mday;
        $mon = $mon < 10 ? '0'.$mon : $mon;

        return $mday.'/'.$mon.'/'.$year.'/';
    }

    private function createID(): string {
        $may = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
        $min = "abcdefghijklmnopqrstuvwxyz";
        $num = "0123456789";

        $md5 = md5($may.$min.$num.random_int(10, 999999));
        
        return substr($md5, 0, 999999);
    }

    public function requestTemplate() {
        ob_start();
        $content = (object)$this->pdf_content;
        include __DIR__."/template/index.php";
        $template = ob_get_clean();

        return $template;
    }
}

session_start();

$content = $_SESSION;

$pdf = new createPDF();

$pdf->createContent($content);

echo $pdf->requestTemplate();