<?php

$dir = __DIR__ . '/database/migrations/';
$files = scandir($dir);

$schemas = [
    'users' => <<<PHP
            \$table->id();
            \$table->string('name');
            \$table->string('email')->unique();
            \$table->timestamp('email_verified_at')->nullable();
            \$table->string('password');
            \$table->string('avatar')->nullable();
            \$table->string('role')->default('member');
            \$table->foreignId('team_id')->nullable();
            \$table->rememberToken();
            \$table->timestamps();
PHP,
    'teams' => <<<PHP
            \$table->id();
            \$table->string('name');
            \$table->foreignId('owner_id')->nullable();
            \$table->timestamps();
PHP,
    'contacts' => <<<PHP
            \$table->id();
            \$table->string('first_name');
            \$table->string('last_name')->nullable();
            \$table->string('email')->nullable();
            \$table->string('phone')->nullable();
            \$table->string('mobile')->nullable();
            \$table->string('job_title')->nullable();
            \$table->foreignId('company_id')->nullable();
            \$table->foreignId('owner_id')->nullable();
            \$table->string('lead_status')->nullable();
            \$table->string('lifecycle_stage')->default('lead');
            \$table->string('source')->nullable();
            \$table->string('country')->nullable();
            \$table->string('city')->nullable();
            \$table->text('address')->nullable();
            \$table->string('website')->nullable();
            \$table->softDeletes();
            \$table->timestamps();
PHP,
    'companies' => <<<PHP
            \$table->id();
            \$table->string('name');
            \$table->string('domain')->nullable();
            \$table->string('industry')->nullable();
            \$table->string('phone')->nullable();
            \$table->string('country')->nullable();
            \$table->string('city')->nullable();
            \$table->integer('employee_count')->nullable();
            \$table->decimal('annual_revenue', 15, 2)->nullable();
            \$table->text('description')->nullable();
            \$table->foreignId('owner_id')->nullable();
            \$table->softDeletes();
            \$table->timestamps();
PHP,
    'deals' => <<<PHP
            \$table->id();
            \$table->string('name');
            \$table->decimal('amount', 15, 2)->nullable();
            \$table->string('currency')->default('USD');
            \$table->date('close_date')->nullable();
            \$table->foreignId('pipeline_id')->nullable();
            \$table->foreignId('stage_id')->nullable();
            \$table->foreignId('contact_id')->nullable();
            \$table->foreignId('company_id')->nullable();
            \$table->foreignId('owner_id')->nullable();
            \$table->integer('probability')->nullable();
            \$table->string('status')->default('open');
            \$table->text('lost_reason')->nullable();
            \$table->softDeletes();
            \$table->timestamps();
PHP,
    'pipelines' => <<<PHP
            \$table->id();
            \$table->string('name');
            \$table->foreignId('team_id')->nullable();
            \$table->boolean('is_default')->default(false);
            \$table->integer('order')->default(0);
            \$table->timestamps();
PHP,
    'pipeline_stages' => <<<PHP
            \$table->id();
            \$table->foreignId('pipeline_id')->constrained()->cascadeOnDelete();
            \$table->string('name');
            \$table->integer('probability')->default(0);
            \$table->integer('order')->default(0);
            \$table->boolean('is_won')->default(false);
            \$table->boolean('is_lost')->default(false);
            \$table->string('color')->nullable();
            \$table->timestamps();
PHP,
    'activities' => <<<PHP
            \$table->id();
            \$table->string('type');
            \$table->string('subject');
            \$table->text('body')->nullable();
            \$table->dateTime('due_date')->nullable();
            \$table->dateTime('completed_at')->nullable();
            \$table->foreignId('contact_id')->nullable();
            \$table->foreignId('company_id')->nullable();
            \$table->foreignId('deal_id')->nullable();
            \$table->foreignId('owner_id')->nullable();
            \$table->timestamps();
PHP,
    'tags' => <<<PHP
            \$table->id();
            \$table->string('name');
            \$table->string('color')->nullable();
            \$table->foreignId('team_id')->nullable();
            \$table->timestamps();
PHP,
    'custom_fields' => <<<PHP
            \$table->id();
            \$table->foreignId('team_id')->nullable();
            \$table->string('entity_type');
            \$table->string('name');
            \$table->string('key');
            \$table->string('type');
            \$table->json('options')->nullable();
            \$table->boolean('is_required')->default(false);
            \$table->integer('order')->default(0);
            \$table->timestamps();
PHP,
    'custom_field_values' => <<<PHP
            \$table->id();
            \$table->foreignId('custom_field_id')->constrained()->cascadeOnDelete();
            \$table->unsignedBigInteger('entity_id');
            \$table->string('entity_type');
            \$table->text('value')->nullable();
            \$table->timestamps();
PHP,
    'email_logs' => <<<PHP
            \$table->id();
            \$table->string('from')->nullable();
            \$table->string('to')->nullable();
            \$table->string('subject')->nullable();
            \$table->text('body')->nullable();
            \$table->string('status')->nullable();
            \$table->foreignId('contact_id')->nullable();
            \$table->foreignId('owner_id')->nullable();
            \$table->dateTime('sent_at')->nullable();
            \$table->timestamps();
PHP,
];

foreach ($files as $file) {
    if (strpos($file, '.php') === false) continue;
    
    foreach ($schemas as $table => $schema) {
        if (strpos($file, 'create_' . $table . '_table') !== false) {
            $path = $dir . $file;
            $content = file_get_contents($path);
            
            // replace the inside of Schema::create
            $pattern = "/(Schema::create\('{$table}', function \(Blueprint \\\$table\) \{).*?(\}\);)/s";
            $replacement = "$1\n{$schema}\n        $2";
            $newContent = preg_replace($pattern, $replacement, $content);
            
            file_put_contents($path, $newContent);
            echo "Updated $file\n";
        }
    }
}
