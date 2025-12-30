<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BookingController extends Controller
{
    /**
     * Armazena um novo agendamento no banco de dados.
     */
    public function store(Request $request)
    {
        // 1. Validação dos dados vindos do React
        $validator = Validator::make($request->all(), [
            'service_id'     => 'required|exists:services,id',
            'customer_name'  => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'required|string|max:20',
            'address_zip'    => 'required|string|max:9',
            'address_content'=> 'required|string',
            'scheduled_date' => 'required|date|after_or_equal:today',
            'period'         => 'required|in:manha,tarde,noite',
            'description'    => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422);
        }

        // 2. Criação do agendamento usando o Model Booking
        try {
            $booking = Booking::create($request->all());

            return response()->json([
                'status'  => 'success',
                'message' => 'Agendamento realizado com sucesso!',
                'data'    => $booking
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Erro ao processar agendamento: ' . $e->getMessage()
            ], 500);
        }
    }
}