<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('forms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('slug')->unique();
            $table->enum('style', ['google', 'typeform'])->default('google');
            $table->string('cover_image')->nullable();
            $table->string('bg_color', 20)->default('#ffffff');
            $table->string('text_color', 20)->default('#111827');
            $table->string('accent_color', 20)->default('#6366f1');
            $table->string('button_color', 20)->default('#6366f1');
            $table->boolean('is_active')->default(true);
            $table->boolean('accept_responses')->default(true);
            $table->string('confirmation_message')->nullable()->default('Terima kasih! Jawaban Anda telah diterima.');
            $table->timestamps();
        });

        Schema::create('form_fields', function (Blueprint $table) {
            $table->id();
            $table->foreignId('form_id')->constrained()->onDelete('cascade');
            $table->enum('type', [
                'text', 'number', 'email', 'textarea', 'select',
                'radio', 'checkbox', 'file', 'quote', 'cover', 'ending'
            ]);
            $table->string('label');
            $table->text('description')->nullable();
            $table->text('placeholder')->nullable();
            $table->boolean('required')->default(false);
            $table->integer('order')->default(0);
            $table->json('options')->nullable(); // for select/radio/checkbox
            $table->json('settings')->nullable(); // extra config
            $table->timestamps();
        });

        Schema::create('form_responses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('form_id')->constrained()->onDelete('cascade');
            $table->string('respondent_name')->nullable();
            $table->string('respondent_email')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent')->nullable();
            $table->timestamps();
        });

        Schema::create('form_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('form_response_id')->constrained()->onDelete('cascade');
            $table->foreignId('form_field_id')->constrained()->onDelete('cascade');
            $table->text('value')->nullable();
            $table->string('file_path')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('form_answers');
        Schema::dropIfExists('form_responses');
        Schema::dropIfExists('form_fields');
        Schema::dropIfExists('forms');
    }
};
