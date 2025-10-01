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
        Schema::table('documents', function (Blueprint $table) {
            if(Schema::hasColumn('documents', 'file_name')){
                $table->string('file_path')->after('file_name');
            }
            else {
            // If file_name doesn't exist, add file_path at the end
            $table->string('file_path');
        }
            if(Schema::hasColumn('documents', 'file_siza')){
                $table->renameColumn('file_siza', 'file_size');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            //
        });
    }
};
