<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CourierDetails;
use App\Models\Expencess;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportDataController extends Controller
{
    // Download CSV for a given type
    public function download($type)
    {
        $allowed = ['couriers', 'expencess'];
        if (!in_array($type, $allowed)) {
            return redirect()->back()->with('error', 'Invalid type selected.');
        }

        $filename = $type . '_data_' . date('Y-m-d_H-i-s') . '.csv';

        $response = new StreamedResponse(function () use ($type) {
            $handle = fopen('php://output', 'w');

            if ($type === 'couriers') {
                $columns = [
                    'ID', 'Date', 'Name', 'Mobile No.', 'Courier', 'Track No.', 'Item', 'Address'
                ];
                fputcsv($handle, $columns);

                $rows = CourierDetails::all();
                foreach ($rows as $row) {
                    fputcsv($handle, [
                        $row->id,
                        $row->date,
                        $row->name,
                        $row->contact_number,
                        $row->courier_type,
                        $row->track_no,
                        $row->item,
                        $row->courier_address,
                    ]);
                }
            }

            if ($type === 'expencess') {
                $columns = ['ID', 'Date', 'Narration', 'Credit Amount', 'Debit Amount'];
                fputcsv($handle, $columns);

                $rows = Expencess::all();
                foreach ($rows as $row) {
                    fputcsv($handle, [
                        $row->id,
                        $row->naration_date,
                        $row->naration,
                        $row->credit_amt,
                        $row->debit_amt,
                    ]);
                }

                // --- ✅ Add summary rows at the end ---
                $totalCredit = $rows->sum('credit_amt');
                $totalDebit  = $rows->sum('debit_amt');

                if ($totalCredit == $totalDebit) {
                    $status = 'Balanced';
                    $difference = 0;
                } elseif ($totalCredit > $totalDebit) {
                    $status = 'Profit';
                    $difference = $totalCredit - $totalDebit;
                } else {
                    $status = 'Loss';
                    $difference = $totalDebit - $totalCredit;
                }

                // Empty line for spacing
                fputcsv($handle, []);

                // Add summary heading row
                fputcsv($handle, ['Total Expencess', '', '', number_format($totalCredit, 2), number_format($totalDebit, 2)]);

                // Add status and difference row
                fputcsv($handle, ['', 'Status', $status, 'Difference', number_format($difference, 2)]);
            }


            fclose($handle);
        });

        $response->headers->set('Content-Type', 'text/csv');
        $response->headers->set('Content-Disposition', "attachment; filename=\"$filename\"");

        return $response;
    }
}
