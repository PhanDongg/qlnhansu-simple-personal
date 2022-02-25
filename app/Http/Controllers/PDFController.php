<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\PDF;
use Dompdf\Dompdf;
class PDFController extends Controller
{
    protected $PDF;
    public function __construct(PDF $PDF)
    {
        $this->PDF = $PDF;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('pdf-view');
    }
}
