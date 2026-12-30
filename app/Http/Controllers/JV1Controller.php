<?php

namespace App\Http\Controllers;

use App\Services\myPDF;
use App\Models\AC;
use App\Models\jv1_att;
use App\Models\jvsingel;
use App\Models\pdc;
use App\Models\unadjusted_sales_ageing_jv2;
use App\Models\unadjusted_purchase_ageing_jv2;
use App\Traits\SaveImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class JV1Controller extends Controller
{
    use SaveImage;

    private const FILE_RULE = 'file|mimes:pdf,png,jpg,jpeg,zip|max:10240';

    public function index()
    {
        $jv1 = jvsingel::where('jvsingel.status', 1)
                ->leftjoin('ac as d_ac', 'd_ac.ac_code', '=', 'jvsingel.ac_dr_sid')
                ->leftjoin('ac as c_ac', 'c_ac.ac_code', '=', 'jvsingel.ac_cr_sid')
                ->select('jvsingel.*', 
                'd_ac.ac_name as debit_account', 
                'c_ac.ac_name as credit_account')
                ->get();
        $acc = AC::where('status', 1)->orderBy('ac_name', 'asc')->get();

        $jv2_id_sale = unadjusted_sales_ageing_jv2::where('remaining_amount', '!=', 0)
            ->orderBy('jv2_id', 'asc')
        ->get();

        $jv2_id_pur = unadjusted_purchase_ageing_jv2::where('remaining_amount', '!=', 0)
            ->orderBy('jv2_id', 'asc')
        ->get();

        return view('jv1.jv1',compact('jv1','acc','jv2_id_sale','jv2_id_pur'));
    }

    public function show(string $id)
    {
        // Retrieve the record with joined debit and credit account details
        $jv1 = jvsingel::where('jvsingel.auto_lager', $id)
            ->join('ac as d_ac', 'd_ac.ac_code', '=', 'jvsingel.ac_dr_sid')
            ->join('ac as c_ac', 'c_ac.ac_code', '=', 'jvsingel.ac_cr_sid')
            ->select('jvsingel.*', 
            'd_ac.ac_name as debit_account', 
            'c_ac.ac_name as credit_account')
        ->firstOrFail();

        $acc = AC::where('status', 1)->orderBy('ac_name', 'asc')->get();

        $jv2_id_sale = unadjusted_sales_ageing_jv2::where('remaining_amount', '!=', 0)
            ->orderBy('jv2_id', 'asc')
        ->get();

        $jv2_id_pur = unadjusted_purchase_ageing_jv2::where('remaining_amount', '!=', 0)
            ->orderBy('jv2_id', 'asc')
        ->get();

        return view('jv1.jv1-show',compact('jv1','acc','jv2_id_sale','jv2_id_pur'));
    
    }
    
    public function store(Request $request)
    {
        $induced = $request->isInduced == 1;
        $dr = $induced ? 'ac_dr_sid_hidden' : 'ac_dr_sid';
        $cr = $induced ? 'ac_cr_sid_hidden' : 'ac_cr_sid';

        $request->validate([
            $dr => 'required',
            $cr => 'required',
            'amount' => 'required|numeric|min:0.01',
            'date' => 'required|date',
            'att.*' => self::FILE_RULE,
        ]);

        DB::transaction(function () use ($request, $induced, $dr, $cr) {
            if ($induced) {
                $pdc = pdc::where('pdc_id', $request->pdc_id)
                    ->whereNull('voch_id')
                    ->lockForUpdate()
                    ->first();

                abort_if(!$pdc, 422, 'PDC nahi mila ya pehle se use ho chuka hai.');
            }

            $jv1 = new jvsingel();
            $jv1->created_by  = session('user_id');
            $jv1->ac_dr_sid   = $request->input($dr);
            $jv1->ac_cr_sid   = $request->input($cr);
            $jv1->amount      = $request->amount;
            $jv1->date        = $request->date;
            $jv1->remarks     = $request->remarks;
            $jv1->jv2_id_sale = $request->jv2_id_sale;
            $jv1->jv2_id_pur  = $request->jv2_id_pur;
            $jv1->save();
            $jv1->refresh(); // prefix DB se load ho

            if ($induced) {
                pdc::where('pdc_id', $request->pdc_id)->update([
                    'voch_id' => $jv1->auto_lager,
                    'voch_prefix' => $jv1->prefix,
                ]);
            }

            $this->saveAttachments($request->file('att', []), $jv1->auto_lager);
        });

        return redirect()->route('all-jv1');
    }

    public function update(Request $request)
    {
        $request->validate([
            'update_auto_lager' => 'required',
            'update_ac_dr_sid' => 'required',
            'update_ac_cr_sid' => 'required',
            'update_amount' => 'required|numeric|min:0.01',
            'update_date' => 'required|date',
            'update_att.*' => self::FILE_RULE,
        ]);

        $jv1 = jvsingel::where('auto_lager', $request->update_auto_lager)->firstOrFail();

        DB::transaction(function () use ($request, $jv1) {
            jvsingel::where('auto_lager', $jv1->auto_lager)->update([
                'ac_dr_sid'   => $request->update_ac_dr_sid,
                'ac_cr_sid'   => $request->update_ac_cr_sid,
                'amount'      => $request->update_amount,
                'date'        => $request->update_date,
                'remarks'     => $request->update_remarks,
                'jv2_id_sale' => $request->update_jv2_id_sale,
                'jv2_id_pur'  => $request->update_jv2_id_pur,
                'updated_by'  => session('user_id'),
            ]);

            $this->saveAttachments($request->file('update_att', []), $jv1->auto_lager);
        });

        return redirect()->route('show-jv1', ['id' => $jv1->auto_lager]);
    }

    public function addAtt(Request $request)
    {
        $request->validate([
            'att_id' => 'required',
            'addAtt' => 'required|array',
            'addAtt.*' => self::FILE_RULE,
        ]);

        $jv1 = jvsingel::where('auto_lager', $request->att_id)->firstOrFail();
        $this->saveAttachments($request->file('addAtt'), $jv1->auto_lager);

        return redirect()->route('all-jv1');
    }

    private function saveAttachments(array $files, $jv1Id)
    {
        foreach ($files as $file) {
            $att = new jv1_att();
            $att->created_by = session('user_id');
            $att->jv1_id = $jv1Id;
            $att->att_path = $this->jv1Doc($file, $file->extension());
            $att->save();
        }
    }

    public function destroy(Request $request)
    {
        abort_unless(session('user_role') == 1, 403);

        DB::transaction(function () use ($request) {
            $jv1 = jvsingel::where('auto_lager', $request->delete_auto_lager)->firstOrFail();

            // PDC ko dobara list mein laane ke liye release karein
            pdc::where('voch_id', $jv1->auto_lager)
                ->where('voch_prefix', $jv1->prefix)
                ->update(['voch_id' => null, 'voch_prefix' => null]);

            jvsingel::where('auto_lager', $jv1->auto_lager)->update([
                'status' => '0',
                'updated_by' => session('user_id'),
            ]);
        });

        return redirect()->route('all-jv1');
    }

    public function getAttachements(Request $request)
    {
        $jv1_atts = jv1_att::where('jv1_id', $request->id)->get();
        return $jv1_atts;
    }

    public function getJVDetails(Request $request)
    {
        $jv1_details = jvsingel::where('auto_lager', $request->id)->firstOrFail();
        return $jv1_details;
    }

    public function view($id)
    {
        return Response::file($this->attachmentPath($id));
    }

    public function downloadAtt($id)
    {
        return Response::download($this->attachmentPath($id));
    }

    private function attachmentPath($id)
    {
        $doc = jv1_att::where('att_id', $id)->firstOrFail();
        $filePath = public_path($doc->att_path);
        abort_unless(File::exists($filePath), 404, 'File not found.');

        return $filePath;
    }

    public function deleteAtt($id)
    {
        $doc = jv1_att::where('att_id', $id)->firstOrFail();
        $filePath = public_path($doc->att_path);

        if (File::exists($filePath)) {
            File::delete($filePath);
        }
        jv1_att::where('att_id', $id)->delete();

        return response()->json(['message' => 'File deleted successfully.']);
    }

    public function getpdc()
    {
        $unclosed_inv = pdc::where('pdc.status', 1)
        ->whereNull('pdc.voch_id')
        ->leftjoin('ac as d_ac', 'd_ac.ac_code', '=', 'pdc.ac_dr_sid')
        ->leftjoin('ac as c_ac', 'c_ac.ac_code', '=', 'pdc.ac_cr_sid')
        ->select('pdc.*', 
        'd_ac.ac_name as debit_account', 
        'c_ac.ac_name as credit_account')
        ->orderBy('pdc.chqdate', 'asc') 
        ->orderBy('pdc.pdc_id', 'asc')
        ->get();

        return $unclosed_inv;
    }
    
    public function getItems($id)
    {
        try {
            \Log::info("Fetching PDC data for ID: " . $id); // Debugging log
    
            // Check if data exists
            $pdc = pdc::where('pdc_id', $id)->whereNull('voch_id')->first();
    
            if (!$pdc) {
                \Log::warning("No PDC record found for ID: " . $id);
                return response()->json(['error' => 'PDC ID not found'], 404);
            }
    
            \Log::info("PDC data found", ['data' => $pdc]);
    
            return response()->json(['pur2' => $pdc]);
    
        } catch (\Exception $e) {
            \Log::error("Error fetching PDC data: " . $e->getMessage());
            return response()->json(['error' => 'Server Error'], 500);
        }
    }
    
    
    

    public function print($id)
    {

        $jv1 = jvsingel::where('jvsingel.auto_lager', $id)
        ->join('ac as d_ac', 'd_ac.ac_code', '=', 'jvsingel.ac_dr_sid')
        ->join('ac as c_ac', 'c_ac.ac_code', '=', 'jvsingel.ac_cr_sid')
        ->select('jvsingel.*', 
        'd_ac.ac_name as debit_account', 
        'c_ac.ac_name as credit_account')
        ->firstOrFail();

        $pdf = new myPDF();

        // Set document information
        $pdf->SetCreator(PDF_CREATOR);
        $pdf->SetAuthor('MFI');
        $pdf->SetTitle('JV1 # '.$jv1['auto_lager']);
        $pdf->SetSubject('JV1 # '.$jv1['auto_lager']);
        $pdf->SetKeywords('Journal Voucher, TCPDF, PDF');
        $pdf->setPageOrientation('L');
               
        // Add a page
        $pdf->AddPage();
           
        $pdf->setCellPadding(1.2); // Set padding for all cells in the table

        $margin_top = '.margin-top {
            margin-top: 10px;
        }';
        // $pdf->writeHTML('<style>' . $margin_top . '</style>', true, false, true, false, '');

        // margin bottom
        $margin_bottom = '.margin-bottom {
            margin-bottom: 4px;
        }';
        // $pdf->writeHTML('<style>' . $margin_bottom . '</style>', true, false, true, false, '');

        $heading = '<h1 style="font-size:20px;text-align:center;font-style:italic;text-decoration:underline;color:#17365D">Journal Voucher 1</h1>';

        $pdf->writeHTML($heading, true, false, true, false, '');
        $pdf->writeHTML('<style>' . $margin_bottom . '</style>', true, false, true, false, '');

        $html = '<table style="margin-bottom:1rem">';
        $html .= '<tr>';
        $html .= '<td style="font-size:12px;font-weight:bold;color:#17365D;font-family:poppins"> Voucher No: <span style="text-decoration: underline;color:black;">'.$jv1['auto_lager'].'</span></td>';
        $html .= '<td style="font-size:12px;font-weight:bold;color:#17365D;font-family:poppins;text-align:right"> Date: <span style="color:black;font-weight:normal;">' . \Carbon\Carbon::parse($jv1['date'])->format('d-m-y') . '</span></td>';
        $html .= '</tr>';
        $html .= '</table>';

        $html .= '<table style="margin-bottom:1rem">';
       
        $html .= '<tr>';
        $html .= '<td width="10%" style="font-size:12px;font-weight:bold;color:#17365D;font-family:poppins">Remarks:</td>';
        $html .= '<td width="78%" style="color:black;font-weight:normal;">'.e($jv1['remarks']).'</td>';
        $html .= '</tr>';
        $html .= '</table>';

        // $pdf->writeHTML($html, true, false, true, false, '');

        $pdf->writeHTML($html, true, false, true, false, '');

        $html = '<table border="1" style="border-collapse: collapse;" >';
        $html .= '<tr>';
        $html .= '<th style="width:40%;color:#17365D;font-weight:bold;">Account Debit</th>';
        $html .= '<th style="width:40%;color:#17365D;font-weight:bold;">Account Credit</th>';
        $html .= '<th style="width:20%;color:#17365D;font-weight:bold;">Amount</th>';
        $html .= '</tr>';
        $html .= '</table>';
        
        // $pdf->writeHTML($html, true, false, true, false, '');

        $count=1;
        $total_credit=0;
        $total_debit=0;

        $html .= '<table cellspacing="0" cellpadding="5">';
        $html .= '<tr>';
        $html .= '<td style="width:40%;">'.e($jv1['debit_account']).'</td>';
        $html .= '<td style="width:40%;">'.e($jv1['credit_account']).'</td>';
        $html .= '<td style="width:20%;">' . number_format($jv1['amount'], 2) . '</td>';

        $html .= '</tr>';
        
        $html .= '</table>';
        $pdf->writeHTML($html, true, false, true, false, '');

        $pdf->writeHTML('<style>' . $margin_bottom . '</style>', true, false, true, false, '');
        $pdf->writeHTML('<style>' . $margin_bottom . '</style>', true, false, true, false, '');
        $pdf->writeHTML('<style>' . $margin_bottom . '</style>', true, false, true, false, '');

        // Column 3
        $roundedTotal= round($jv1['amount']);
        $num_to_words=$pdf->convertCurrencyToWords($roundedTotal);

        // $number = floor($jv1['amount']); // Remove decimals (round down)
        // $f = new NumberFormatter("en", NumberFormatter::SPELLOUT);
        // $numberText=$f->format($number);
        // $formattedWords = ucwords(strtolower($numberText));

        $words='<h1 style="text-decoration:underline;font-style:italic;color:#17365D">'.$num_to_words.'</h1>';
        $pdf->writeHTML($words, true, false, true, false, '');


        $currentY = $pdf->GetY();

        $style = array(
            'T' => array('width' => 0.75),  // Only top border with width 0.75
        );

        // Set text color
        $pdf->SetTextColor(23, 54, 93); // RGB values for #17365D
        // First Cell
        $pdf->SetXY(50, $currentY+50);
        $pdf->Cell(50, 0, "Accountant's Signature", $style, 1, 'C');

        // Second Cell
        $pdf->SetXY(200, $currentY+50);
        $pdf->Cell(50, 0, "Customer's Signature", $style, 1, 'C');

        $pdf->Output('jv1_'.$jv1['auto_lager'].'.pdf', 'I');
        exit;
        

    }

}