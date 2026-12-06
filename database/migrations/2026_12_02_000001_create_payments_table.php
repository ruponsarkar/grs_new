<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePaymentsTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('payments')) {
            Schema::table('payments', function (Blueprint $table) {
                if (!Schema::hasColumn('payments', 'provider')) $table->string('provider', 30)->default('paypal');
                if (!Schema::hasColumn('payments', 'payment_id')) $table->string('payment_id')->nullable()->index();
                if (!Schema::hasColumn('payments', 'payer_name')) $table->string('payer_name')->nullable();
                if (!Schema::hasColumn('payments', 'payer_email')) $table->string('payer_email')->nullable();
                if (!Schema::hasColumn('payments', 'manuscript_id')) $table->string('manuscript_id')->nullable();
                if (!Schema::hasColumn('payments', 'amount')) $table->decimal('amount', 12, 2)->nullable();
                if (!Schema::hasColumn('payments', 'currency')) $table->string('currency', 8)->nullable();
                if (!Schema::hasColumn('payments', 'proof_path')) $table->string('proof_path')->nullable();
            });
            return;
        }
        Schema::create('payments', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('provider', 30)->default('manual');
            $table->string('order_id')->nullable()->index();
            $table->string('payment_id')->nullable()->index();
            $table->string('payer_name')->nullable();
            $table->string('payer_email')->nullable();
            $table->string('manuscript_id')->nullable();
            $table->decimal('amount', 12, 2)->nullable();
            $table->string('currency', 8)->nullable();
            $table->string('status', 30)->default('pending')->index();
            $table->text('message')->nullable();
            $table->longText('data')->nullable();
            $table->string('proof_path')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('payments');
    }
}
