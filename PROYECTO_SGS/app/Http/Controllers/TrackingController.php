<?php

namespace App\Http\Controllers;

use App\Http\Requests\TrackingSearchRequest;
use App\Models\ServiceRequest;

class TrackingController extends Controller
{
    public function form()
    {
        return view('public.tracking');
    }

    public function search(TrackingSearchRequest $request)
    {
        $data = $request->validated();

       
        $serviceRequest = ServiceRequest::with(['category', 'productType', 'histories'])
            ->where('tracking_code', $data['tracking_code'])
            ->where('identification', $data['identification'])
            ->first();

        if (! $serviceRequest) {
            
            return back()
                ->withInput($request->only('tracking_code'))
                ->withErrors(['tracking_code' => 'No encontramos una solicitud con esos datos.']);
        }

        return view('public.tracking', ['serviceRequest' => $serviceRequest]);
    }
}