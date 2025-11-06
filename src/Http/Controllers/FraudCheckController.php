<?php

namespace Softrang\FraudCheck\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class FraudCheckController
{
    public function phone(Request $request)
    {
        $request->validate([
            'phone' => 'required|string',
        ]);

     $email = config('fraud-check.email');
     $password = config('fraud-check.password');

        $loginPage = Http::get('https://steadfast.com.bd/login');
        $initialCookies = [];

        foreach ($loginPage->cookies()->toArray() as $c) {
            if (isset($c['Name']) && isset($c['Value'])) {
                $initialCookies[$c['Name']] = $c['Value'];
            } elseif (isset($c['name']) && isset($c['value'])) {
                $initialCookies[$c['name']] = $c['value'];
            }
        }

        if (preg_match('/name=\"_token\"\s+value=\"([^\"]+)\"/', $loginPage->body(), $m)) {
            $token = $m[1];
        } else {
            return response()->json(['error' => 'CSRF token not found'], 500);
        }

        $loginResponse = Http::asForm()
            ->withCookies($initialCookies, 'steadfast.com.bd')
            ->withHeaders([
                'Referer' => 'https://steadfast.com.bd/login',
                'User-Agent' => 'Mozilla/5.0 (compatible; MyApp/1.0)',
            ])
            ->post('https://steadfast.com.bd/login', [
                '_token' => $token,
                'email' => $email,
                'password' => $password,
                'remember' => 'on',
            ]);

        if ($loginResponse->failed()) {
            return response()->json([
                'error' => 'Login failed',
                'status' => $loginResponse->status(),
                'body' => substr($loginResponse->body(), 0, 1000)
            ], 400);
        }

        $loginCookiesAssoc = [];
        foreach ($loginResponse->cookies()->toArray() as $c) {
            if (isset($c['Name']) && isset($c['Value'])) {
                $loginCookiesAssoc[$c['Name']] = $c['Value'];
            } elseif (isset($c['name']) && isset($c['value'])) {
                $loginCookiesAssoc[$c['name']] = $c['value'];
            }
        }

        $allCookies = array_merge($initialCookies, $loginCookiesAssoc);
        $getUrl = 'https://steadfast.com.bd/user/consignment/getbyphone/' . $request->phone;

        $dataResponse = Http::withCookies($allCookies, 'steadfast.com.bd')
            ->withHeaders([
                'Referer' => 'https://steadfast.com.bd/',
                'User-Agent' => 'Mozilla/5.0 (compatible; MyApp/1.0)',
                'Accept' => 'application/json, text/plain, */*'
            ])
            ->get($getUrl);

        if ($dataResponse->successful()) {
            try {
                $json = $dataResponse->json();
            } catch (\Throwable $e) {
                $json = null;
            }

            return response()->json([
                'status' => true,
                'data' => $json ?? $dataResponse->body(),
            ]);
        }

        return response()->json([
            'status' => false,
            'status_code' => $dataResponse->status(),
            'body' => substr($dataResponse->body(), 0, 1000),
        ], 400);
    }
}
