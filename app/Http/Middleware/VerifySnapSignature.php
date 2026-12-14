<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifySnapSignature
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        foreach (['X-TIMESTAMP', 'X-SIGNATURE', 'X-PARTNER-ID', 'X-EXTERNAL-ID'] as $header) {
            $value = $request->header($header);
            if (!is_string($value) || trim($value) === '') {
                return response()->json([
                'responseCode'      => '4000100',
                'responseMessage'   => 'Header Invalid'
                ], Response::HTTP_UNAUTHORIZED);
            }
        }

        $keyPath = config('Qris.winpay.public_key_path');
        $pub = is_string($keyPath) && trim($keyPath) !== '' ? @file_get_contents($keyPath) : false;
        $publicKey = $pub ? openssl_pkey_get_public($pub): false;
        $keyDetails = $publicKey !== false ?  openssl_pkey_get_details($publicKey) : false;
        
        if ($pub === false || $publicKey === false || $keyDetails == false || $keyDetails['type'] !== OPENSSL_KEYTYPE_RSA) {
            return response()->json([
                'responseCode'      => '4000200',
                'responseMessage'   => 'Header Invalid'
            ], Response::HTTP_UNAUTHORIZED);
        }

        $path           = '/' . $request->path();
        $timestamp      = $request->header('X-TIMESTAMP');
        $signature      = $request->header('X-SIGNATURE');
        $httpMethod     = $request->method();
        $body           = $request->getContent();

        $payload = json_encode(json_decode($body, true), JSON_UNESCAPED_SLASHES);
        
        $stringToSignArr = [
            $httpMethod,
            $path,
            strtolower(bin2hex(hash('sha256', $payload, true))),
            $timestamp
        ];

        $stringToSign = implode(':', $stringToSignArr);

        // Verifikasi
        $verify = @openssl_verify($stringToSign, base64_decode($signature, true), $publicKey, OPENSSL_ALGO_SHA256);
        if ($verify !== 1){
            return response()->json([
                'responseCode'      => '4000300',
                'responseMessage'   => 'Invalid Siganture'
            ], Response::HTTP_UNAUTHORIZED);
        }
        
        return $next($request);
    }
}
