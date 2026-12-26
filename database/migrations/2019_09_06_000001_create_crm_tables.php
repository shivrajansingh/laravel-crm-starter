<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCrmTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('category', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name')->nullable();
            $table->string('slug')->nullable();
            $table->boolean('reminder')->default(0);
            $table->string('frequency')->nullable();
        });

        Schema::create('client_category', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name')->nullable();
            $table->string('slug')->nullable();
            $table->boolean('reminder')->default(0);
            $table->string('frequency')->nullable();
        });

        Schema::create('files', function (Blueprint $table) {
            $table->increments('id');
            $table->string('file_name')->nullable();
            $table->string('file_type')->nullable();
            $table->date('issue_date')->nullable();
            $table->date('expiry_date')->nullable();
            $table->text('path')->nullable();
            $table->text('url')->nullable();
            $table->unsignedInteger('user_id')->nullable();
            $table->timestamps();
            $table->string('file_size')->nullable();
            $table->text('thumb')->nullable();
            $table->text('description')->nullable();
            $table->float('file_size_byte')->nullable();
            $table->string('status')->default('temp');
            $table->unsignedInteger('document_id')->nullable();
        });

        Schema::create('client_files', function (Blueprint $table) {
            $table->increments('id');
            $table->string('file_name')->nullable();
            $table->string('file_type')->nullable();
            $table->date('issue_date')->nullable();
            $table->date('expiry_date')->nullable();
            $table->text('path')->nullable();
            $table->text('url')->nullable();
            $table->unsignedInteger('client_id')->nullable();
            $table->timestamps();
            $table->string('file_size')->nullable();
            $table->text('thumb')->nullable();
            $table->text('description')->nullable();
            $table->float('file_size_byte')->nullable();
            $table->string('status')->default('temp');
            $table->unsignedInteger('document_id')->nullable();
            $table->unsignedInteger('uploaded_by')->nullable();
        });

        Schema::create('documents', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id');
            $table->text('subject')->nullable();
            $table->text('description')->nullable();
            $table->unsignedInteger('category_id')->nullable();
            $table->text('file_id')->nullable();
            $table->date('issue_date')->nullable();
            $table->date('expiry_date')->nullable();
            $table->timestamps();
            $table->unsignedInteger('uploaded_by')->nullable();
            $table->string('reminder_status')->default('on');
        });

        Schema::create('client_documents', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('client_id');
            $table->text('subject')->nullable();
            $table->text('description')->nullable();
            $table->unsignedInteger('category_id')->nullable();
            $table->text('file_id')->nullable();
            $table->date('issue_date')->nullable();
            $table->date('expiry_date')->nullable();
            $table->timestamps();
            $table->unsignedInteger('uploaded_by')->nullable();
            $table->string('reminder_status')->default('off');
        });

        Schema::create('form_data', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id')->nullable();
            $table->text('Salutation')->nullable();
            $table->text('FirstName')->nullable();
            $table->text('LastName')->nullable();
            $table->text('Phone')->nullable();
            $table->text('Mobile')->nullable();
            $table->text('Email')->nullable();
            $table->text('AdditionalEmails')->nullable();
            $table->text('DOB')->nullable();
            $table->text('ServiceRegion')->nullable();
            $table->text('PlanStartDate')->nullable();
            $table->text('PlanEndDate')->nullable();
            $table->text('NDISNumber')->nullable();
            $table->text('ServiceType')->nullable();
            $table->text('Note')->nullable();
            $table->text('Address1')->nullable();
            $table->text('Address2')->nullable();
            $table->text('Suburb')->nullable();
            $table->text('State')->nullable();
            $table->text('Postcode')->nullable();
            $table->text('MonthlyStatementOptOut')->nullable();
            $table->longText('file_id')->nullable();
            $table->timestamps();
            $table->dateTime('deleted_at')->nullable();
            $table->unsignedInteger('category_id')->nullable();
            $table->date('reminder_date')->nullable();
            $table->integer('reminder_sent_times')->default(0);
            $table->string('reminder_status')->default('off');
            $table->text('AccountFile')->nullable();
            $table->text('AccountCode')->nullable();
            $table->text('AllInvoicesAutoApproved')->nullable();
            $table->text('ClientID')->nullable();
            $table->text('ExitOrDeceasedDate')->nullable();
            $table->text('AgreementSignedDate')->nullable();
            $table->text('PlanManagementCurrentRate')->nullable();
            $table->string('Status')->nullable();
        });

        Schema::create('crondata', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id');
            $table->date('issue_date')->nullable();
            $table->date('expiry_date')->nullable();
            $table->integer('expiring_in')->nullable();
            $table->text('file_name')->nullable();
            $table->text('file_url')->nullable();
            $table->text('type')->nullable();
            $table->text('alert')->nullable();
            $table->timestamps();
            $table->string('status')->default('not_sent');
            $table->unsignedInteger('category_id')->nullable();
            $table->text('category_name')->nullable();
            $table->text('subject')->nullable();
            $table->text('description')->nullable();
            $table->string('frequency')->nullable();
            $table->text('name')->nullable();
            $table->string('email')->nullable();
            $table->dateTime('to_be_send')->nullable();
            $table->dateTime('next_send_date')->nullable();
        });

        Schema::create('cronlogs', function (Blueprint $table) {
            $table->increments('id');
            $table->longText('data')->nullable();
            $table->string('type')->nullable();
            $table->timestamps();
        });

        Schema::create('sentinel', function (Blueprint $table) {
            $table->increments('id');
            $table->text('name')->nullable();
            $table->text('type')->nullable();
            $table->text('alert')->nullable();
            $table->timestamps();
            $table->string('alert_repeat')->nullable();
            $table->string('status')->nullable();
            $table->integer('reminder_times')->nullable();
            $table->unsignedInteger('user_id')->nullable();
            $table->string('frequency')->nullable();
            $table->date('expiry_date')->nullable();
            $table->unsignedInteger('category_id')->nullable();
        });

        Schema::create('client_sentinel', function (Blueprint $table) {
            $table->increments('id');
            $table->text('name');
            $table->text('client_name');
            $table->text('expiring_in');
            $table->text('alert');
            $table->longText('html');
            $table->timestamps();
        });

        Schema::create('client_crondata', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('client_id');
            $table->unsignedInteger('user_id');
            $table->unsignedInteger('client_file_id');
            $table->unsignedInteger('document_id');
            $table->timestamps();
            $table->text('name')->nullable();
            $table->text('client_name')->nullable();
            $table->text('expiring_in')->nullable();
            $table->text('alert')->nullable();
            $table->longText('html')->nullable();
        });

        Schema::create('performance_records', function (Blueprint $table) {
            $table->increments('id');
            $table->text('employee_name')->nullable();
            $table->text('date_of_review')->nullable();
            $table->text('position')->nullable();
            $table->text('date_of_last_review')->nullable();
            $table->text('has_position_description')->nullable();
            $table->text('do_you_carry_out')->nullable();
            $table->text('have_you_experienced')->nullable();
            $table->text('list_what_you_consider')->nullable();
            $table->text('describe_contributions')->nullable();
            $table->text('describe_any_changes')->nullable();
            $table->text('list_of_coaching')->nullable();
            $table->text('list_any_traning')->nullable();
            $table->text('professional_development')->nullable();
            $table->text('other_comments')->nullable();
            $table->text('user_id')->nullable();
            $table->timestamps();
            $table->unsignedInteger('revised_by')->nullable();
        });

        Schema::create('reference', function (Blueprint $table) {
            $table->increments('id');
            $table->text('name')->nullable();
            $table->text('date')->nullable();
            $table->text('post_applied_for')->nullable();
            $table->text('referees_name')->nullable();
            $table->text('company_name')->nullable();
            $table->text('position')->nullable();
            $table->text('phone')->nullable();
            $table->text('email')->nullable();
            $table->text('reference_check_conducted_by')->nullable();
            $table->text('date2')->nullable();
            $table->text('are_you_prepared_to_provide_a_reference')->nullable();
            $table->text('call_back_proceed')->nullable();
            $table->text('permission_to_proceed')->nullable();
            $table->text('how_long_have_you_known_him')->nullable();
            $table->text('nature_of_relationship')->nullable();
            $table->text('in_what_capacity_is')->nullable();
            $table->text('what_were_the_dates_of_their_employment')->nullable();
            $table->text('what_duties_and_responsibilities_does')->nullable();
            $table->text('what_was_the_applicants_reason_for_leaving')->nullable();
            $table->text('how_would_you_describe_the_applicants_overall_work_performance')->nullable();
            $table->text('what_would_you_say_are_the_applicants_strengths')->nullable();
            $table->text('what_would_you_say_are_the_applicants_development_area')->nullable();
            $table->text('have_you_had_any_concerns_with_their_performance')->nullable();
            $table->text('can_you_comment_on_the_applicants')->nullable();
            $table->text('would_you_reemploy_the_applicant')->nullable();
            $table->text('do_you_have_any_final_comments')->nullable();
            $table->text('user_id')->nullable();
            $table->timestamps();
            $table->unsignedInteger('revised_by')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('reference');
        Schema::dropIfExists('performance_records');
        Schema::dropIfExists('client_crondata');
        Schema::dropIfExists('client_sentinel');
        Schema::dropIfExists('sentinel');
        Schema::dropIfExists('cronlogs');
        Schema::dropIfExists('crondata');
        Schema::dropIfExists('form_data');
        Schema::dropIfExists('client_documents');
        Schema::dropIfExists('documents');
        Schema::dropIfExists('client_files');
        Schema::dropIfExists('files');
        Schema::dropIfExists('client_category');
        Schema::dropIfExists('category');
    }
}
