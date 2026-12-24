<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('settings', function (Blueprint $t) {
            $t->id(); $t->string('key')->unique(); $t->text('value')->nullable(); $t->timestamps();
        });
        Schema::create('services', function (Blueprint $t) {
            $t->id(); $t->string('title'); $t->string('slug')->unique(); $t->string('icon')->nullable();
            $t->text('description')->nullable(); $t->json('features')->nullable();
            $t->unsignedInteger('price_bdt')->nullable(); $t->unsignedInteger('price_usd')->nullable();
            $t->integer('sort')->default(0); $t->boolean('is_active')->default(true); $t->timestamps();
        });
        Schema::create('pricing_plans', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->unsignedInteger('price_bdt')->nullable();
            $t->unsignedInteger('price_usd')->nullable(); $t->string('period')->nullable();
            $t->json('features')->nullable(); $t->boolean('is_popular')->default(false);
            $t->integer('sort')->default(0); $t->timestamps();
        });
        Schema::create('projects', function (Blueprint $t) {
            $t->id(); $t->string('title'); $t->string('slug')->unique(); $t->string('category')->nullable()->index();
            $t->text('summary')->nullable(); $t->longText('description')->nullable();
            $t->text('problem')->nullable(); $t->text('process')->nullable();
            $t->text('solution')->nullable(); $t->text('result')->nullable();
            $t->json('technologies')->nullable(); $t->string('image')->nullable(); $t->json('gallery')->nullable();
            $t->string('live_url')->nullable(); $t->boolean('is_concept')->default(false);
            $t->boolean('is_featured')->default(false); $t->integer('sort')->default(0); $t->timestamps();
        });
        Schema::create('blog_posts', function (Blueprint $t) {
            $t->id(); $t->string('title'); $t->string('slug')->unique(); $t->text('excerpt')->nullable();
            $t->longText('body')->nullable(); $t->string('category')->nullable()->index();
            $t->json('tags')->nullable(); $t->string('image')->nullable();
            $t->string('meta_title')->nullable(); $t->text('meta_description')->nullable();
            $t->string('focus_keyword')->nullable(); $t->boolean('is_published')->default(false);
            $t->timestamp('published_at')->nullable(); $t->timestamps();
        });
        Schema::create('testimonials', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->string('role')->nullable(); $t->string('company')->nullable();
            $t->text('quote'); $t->unsignedTinyInteger('rating')->default(5);
            $t->boolean('is_sample')->default(false); $t->boolean('is_active')->default(true); $t->timestamps();
        });
        Schema::create('faqs', function (Blueprint $t) {
            $t->id(); $t->string('question'); $t->text('answer');
            $t->integer('sort')->default(0); $t->boolean('is_active')->default(true); $t->timestamps();
        });
        Schema::create('messages', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->string('email'); $t->string('subject')->nullable();
            $t->text('body'); $t->boolean('is_read')->default(false); $t->timestamps();
        });
        Schema::create('leads', function (Blueprint $t) {
            $t->id(); $t->string('type')->index(); // quote|audit|newsletter|booking|lead_magnet
            $t->string('name')->nullable(); $t->string('email')->nullable(); $t->string('phone')->nullable();
            $t->json('data')->nullable(); $t->boolean('is_read')->default(false); $t->timestamps();
        });
        Schema::create('client_projects', function (Blueprint $t) {
            $t->id(); $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('title'); $t->text('description')->nullable();
            $t->unsignedTinyInteger('progress')->default(0); $t->string('status')->default('in_progress');
            $t->timestamps();
        });
        Schema::create('milestones', function (Blueprint $t) {
            $t->id(); $t->foreignId('client_project_id')->constrained()->cascadeOnDelete();
            $t->string('title'); $t->boolean('is_done')->default(false); $t->integer('sort')->default(0); $t->timestamps();
        });
        Schema::create('portal_files', function (Blueprint $t) {
            $t->id(); $t->foreignId('client_project_id')->constrained()->cascadeOnDelete();
            $t->string('name'); $t->string('path'); $t->timestamps();
        });
        Schema::create('portal_messages', function (Blueprint $t) {
            $t->id(); $t->foreignId('client_project_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete(); $t->text('body'); $t->timestamps();
        });
        Schema::create('chatbot_answers', function (Blueprint $t) {
            $t->id(); $t->string('keyword'); $t->text('answer');
            $t->integer('sort')->default(0); $t->boolean('is_active')->default(true); $t->timestamps();
        });
        Schema::create('media', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->string('path'); $t->string('mime')->nullable(); $t->timestamps();
        });
    }
    public function down(): void {
        foreach (['media','chatbot_answers','portal_messages','portal_files','milestones','client_projects','leads','messages','faqs','testimonials','blog_posts','projects','pricing_plans','services','settings'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
