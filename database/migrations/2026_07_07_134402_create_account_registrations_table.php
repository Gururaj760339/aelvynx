<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('account_registrations', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('date_of_birth');
            $table->tinyInteger('gender'); // 0=Male, 1=Female, 2=Other
            $table->string('national_id_passport_number');
            $table->string('present_address');
            $table->string('permanent_address');
            $table->string('phone_number')->unique();
            $table->string('email')->unique();
            $table->string('emergency_contact');
            $table->string('user_nid_front');
            $table->string('user_nid_back');
            $table->string('user_photo');
            $table->string('occupation');
            $table->string('business_name')->nullable();
            $table->string('income_range');
            $table->enum('source_of_funds', ['salary', 'business', 'saving', 'other']);
            $table->string('bank_name')->nullable();
            $table->string('account_number')->nullable();
            $table->string('routing_number')->nullable();
            $table->decimal('investment_amount', 15, 2);
            $table->enum('investment_goal', ['growth', 'income', 'preservation']);
            $table->boolean('is_portfolios');
            $table->enum('risk_profile_assessment', ['low_risk', 'medium_risk', 'high_risk']);
            $table->enum('payment_method', ['bkash']);
            $table->string('bkash_number');
            $table->string('transaction_id');
            $table->string('payment_proof_url');
            $table->boolean('has_read_risk_disclosure');
            $table->boolean('acknowledged_financial_risk');
            $table->boolean('confirmed_legal_funds');
            $table->boolean('agreed_to_terms');
            $table->string('digital_signature_url');
            $table->string('agreement_date');
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->enum('payment_status', ['pending', 'paid', 'failed']) ->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('account_registrations');
    }
};
