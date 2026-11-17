<?php

namespace App\Http\Controllers;

use App\Enums\Permission;
use App\Models\Payment;
use App\Models\Setting;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class ReceiptPrintController extends Controller
{
    public function __invoke(int $id): Response
    {
        Gate::authorize(Permission::FinanceView->value);

        $payment = Payment::with([
            'bill.feeType',
            'bill.academicYear',
            'student',
            'receiver',
        ])->findOrFail($id);

        $schoolData = collect(Setting::SCHOOL_PROFILE)
            ->mapWithKeys(fn ($label, $key) => [$key => Setting::get($key)])
            ->all();

        $pdf = Pdf::loadView('pdf.receipt', [
            'payment' => $payment,
            'school' => $schoolData,
        ])->setPaper([0, 0, 595, 280], 'landscape'); // half A4 landscape ≈ kuitansi

        $filename = 'kuitansi-'.$payment->receipt_number.'.pdf';

        return $pdf->stream($filename);
    }
}
