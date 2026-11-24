
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('songs', function (Blueprint $table) {
            $table->string('artist')->nullable()->after('title');

            $table->string('checksum_sha256', 64)
                ->unique()
                ->after('file_path');

            $table->unsignedInteger('duration_seconds')
                ->nullable()
                ->after('checksum_sha256');

            $table->string('mime_type')->nullable()
                ->after('duration_seconds');

            $table->unsignedBigInteger('file_size')->nullable()
                ->after('mime_type');

            $table->renameColumn('is_enabled', 'is_active');
        });
    }

    public function down(): void
    {
        Schema::table('songs', function (Blueprint $table) {
            $table->renameColumn('is_active', 'is_enabled');
        });

        Schema::table('songs', function (Blueprint $table) {
            $table->dropUnique(['checksum_sha256']);

            $table->dropColumn([
                'artist',
                'checksum_sha256',
                'duration_seconds',
                'mime_type',
                'file_size',
            ]);
        });
    }
};
