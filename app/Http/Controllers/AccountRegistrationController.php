<?php

namespace App\Http\Controllers;

use App\Models\AccountRegistration;
use Illuminate\Http\Request;

class AccountRegistrationController extends Controller
{
    public function accountRegistrations(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'date_of_birth' => 'required',
            'gender' => 'required|in:0,1,2',

            'national_id_passport_number' => 'required|string|max:100',

            'present_address' => 'required|string|max:255',
            'permanent_address' => 'required|string|max:255',

            'phone_number' => 'required|string|max:20|unique:account_registrations,phone_number',
            'email' => 'required|email|max:255|unique:account_registrations,email',

            'emergency_contact' => 'required|string|max:20',

            'user_nid_front' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'user_nid_back' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'user_photo' => 'required|image|mimes:jpg,jpeg,png|max:2048',

            'occupation' => 'required|string|max:255',
            'business_name' => 'nullable|string|max:255',

            'income_range' => 'required|string|max:100',

            'source_of_funds' => 'required|in:salary,business,saving,other',

            'bank_name' => 'nullable|string|max:255',
            'account_number' => 'nullable|string|max:100',
            'routing_number' => 'nullable|string|max:100',

            'investment_amount' => 'required|numeric|min:1',

            'investment_goal' => 'required|in:growth,income,preservation',

            'is_portfolios' => 'required|boolean',

            'risk_profile_assessment' => 'required|in:low_risk,medium_risk,high_risk',

            'payment_method' => 'required|in:bkash',

            'bkash_number' => 'required|string|max:20',

            'transaction_id' => 'required|string|max:100',

            'payment_proof_url' => 'required|image|mimes:jpg,jpeg,png,pdf|max:5120',

            'has_read_risk_disclosure' => 'required',
            'acknowledged_financial_risk' => 'required',
            'confirmed_legal_funds' => 'required',
            'agreed_to_terms' => 'required',

            'digital_signature_url' => 'required|image|mimes:jpg,jpeg,png|max:2048',

            'agreement_date' => 'required',
        ]);

        $nidFront = $request->file('user_nid_front')->store('account-registration/nid', 'public');
        $nidBack = $request->file('user_nid_back')->store('account-registration/nid', 'public');
        $userPhoto = $request->file('user_photo')->store('account-registration/photo', 'public');
        $paymentProof = $request->file('payment_proof_url')->store('account-registration/payment', 'public');
        $signature = $request->file('digital_signature_url')->store('account-registration/signature', 'public');

        try {
            AccountRegistration::create([
                'full_name' => $request->full_name,
                'date_of_birth' => $request->date_of_birth,
                'gender' => $request->gender,
                'national_id_passport_number' => $request->national_id_passport_number,
                'present_address' => $request->present_address,
                'permanent_address' => $request->permanent_address,
                'phone_number' => $request->phone_number,
                'email' => $request->email,
                'emergency_contact' => $request->emergency_contact,
                'user_nid_front' => $nidFront,
                'user_nid_back' => $nidBack,
                'user_photo' => $userPhoto,
                'occupation' => $request->occupation,
                'business_name' => $request->business_name,
                'income_range' => $request->income_range,
                'source_of_funds' => $request->source_of_funds,
                'bank_name' => $request->bank_name,
                'account_number' => $request->account_number,
                'routing_number' => $request->routing_number,
                'investment_amount' => $request->investment_amount,
                'investment_goal' => $request->investment_goal,
                'is_portfolios' => $request->is_portfolios,
                'risk_profile_assessment' => $request->risk_profile_assessment,
                'payment_method' => $request->payment_method,
                'bkash_number' => $request->bkash_number,
                'transaction_id' => $request->transaction_id,
                'payment_proof_url' => $paymentProof,
                'has_read_risk_disclosure' => $request->has_read_risk_disclosure,
                'acknowledged_financial_risk' => $request->acknowledged_financial_risk,
                'confirmed_legal_funds' => $request->confirmed_legal_funds,
                'agreed_to_terms' => $request->agreed_to_terms,
                'digital_signature_url' => $signature,
                'agreement_date' => $request->agreement_date
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Registration Successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }
}
