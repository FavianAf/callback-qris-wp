<?php

namespace App\Http\Controllers;

use App\Http\Requests\CallbackQrisRequest;
use App\Models\CallbackQrisModel;
use App\Exceptions\CallbackQrisException;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Log;


class CallbackQrisController extends Controller
{
    public function __invoke(CallbackQrisRequest $request)
    {
        Log::info('Start Process Callback Qris');
        $data = $request->validated();

        try {
            if (CallbackQrisModel::where('reference_no', $data['originalReferenceNo'])->exists()) {
                throw new CallbackQrisException('Data Transaksi Sudah Ada');
            }

            $insertData = [
                'reference_no'          => $data['originalReferenceNo'],
                'partner_reference_no'  => $data['originalPartnerReferenceNo'],
                'transaction_status'    => $data['latestTransactionStatus'],
                'amount'                => $data['amount']['value'],
                'currency'              => $data['amount']['currency'],
                'channel'               => $data['additionalInfo']['channel'],
                'contractId'            => $data['additionalInfo']['contractId'],
                'brandName'             => $data['additionalInfo']['brandName'],
                'rrn'                   => $data['additionalInfo']['rrn'],
                'buyerRef'              => $data['additionalInfo']['buyerRef'],
                'terminalId'            => $data['additionalInfo']['terminalId'],
                'raw_payload'           => $request->all(),
            ];

            CallbackQrisModel::create($insertData);

            Log::info('Process Callback Qris Success');
            return response()->json([
                'responseCode'      => '2005200',
                'responseMessage'   => "success"
            ]);
        } catch (CallbackQrisException $th) {
            $response = [
                'message' => $th->getMessage()
            ];
            Log::warning("Error 400 Ciiiik", $response);

            return response()->json([
                'responseCode'      => '4000000',
                'responseMessage'   => "Bad Request"
            ],Response::HTTP_BAD_REQUEST);
        } catch (\Throwable $th) {
            $response = [
                'message' => $th->getMessage(),
                'line' => $th->getLine(),
                'file' => $th->getFile()
            ];
            Log::error("Error 500 Ciiiik", $response);

            return response()->json([
                'responseCode'      => '5000000',
                'responseMessage'   => 'General Error'
            ],Response::HTTP_SERVICE_UNAVAILABLE);
        }
    }
}
