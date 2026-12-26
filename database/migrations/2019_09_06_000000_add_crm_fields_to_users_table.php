<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCrmFieldsToUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('date_of_birth')->nullable();
            $table->string('gender')->nullable();
            $table->string('phone')->nullable();
            $table->text('home_address')->nullable();
            $table->text('next_of_kin')->nullable();
            $table->text('emergency_contact')->nullable();
            $table->string('start_date')->nullable();
            $table->string('termination_date')->nullable();
            $table->string('status')->default('ACTIVE');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'date_of_birth',
                'gender',
                'phone',
                'home_address',
                'next_of_kin',
                'emergency_contact',
                'start_date',
                'termination_date',
                'status',
            ]);
        });
    }
}
