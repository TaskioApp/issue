<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIssuesTable extends Migration
{
    public function up()
    {
        Schema::create('issues', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');

            $table->unsignedBigInteger('assignee_id');
            $table->foreign('assignee_id')->references('id')->on('users');

            $table->unsignedBigInteger('project_id');
            $table->foreign('project_id')->references('id')->on('projects');

            $table->unsignedBigInteger('reporter_id');
            $table->foreign('reporter_id')->references('id')->on('users');

            $table->unsignedSmallInteger('comments_count')->default(0);

            $table->string('status');
            $table->string('type');
            $table->string('priority');
            $table->string('severity');

            $table->date('due_date')->nullable();
            $table->dateTime('assigned_at')->nullable();

            $table->dateTime('closed_at')->nullable();
            
            $table->unsignedSmallInteger('total_tracked_time')->default(0);

            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('issue_comments', function (Blueprint $table) {
            $table->id();
            $table->text('description');

            $table->unsignedBigInteger('issue_id');
            $table->foreign('issue_id')->references('id')->on('issues');

            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users');

            $table->unsignedBigInteger('parent_id')->nullable();

            $table->dateTime('edited_at')->nullable();

            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('issue_time_trackings', function (Blueprint $table) {
            $table->id();
            $table->dateTime('spent_time');
            $table->text('description')->nullable();

            $table->unsignedBigInteger('issue_id');
            $table->foreign('issue_id')->references('id')->on('issues');

            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('issues');
        Schema::dropIfExists('issue_comments');
        Schema::dropIfExists('issue_trackings');
    }
}
