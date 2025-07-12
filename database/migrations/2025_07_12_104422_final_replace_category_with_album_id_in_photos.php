<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class FinalReplaceCategoryWithAlbumIdInPhotos extends Migration
{
    public function up()
    {
        // 1. First check if we need to do anything
        if (Schema::hasColumn('photos', 'category_id')) {
            
            // 2. Add the new album_id column if it doesn't exist
            if (!Schema::hasColumn('photos', 'album_id')) {
                Schema::table('photos', function (Blueprint $table) {
                    $table->unsignedBigInteger('album_id')->nullable()->after('category_id');
                });
            }

            // 3. Remove foreign key constraint first if it exists
            Schema::table('photos', function (Blueprint $table) {
                $table->dropForeign(['category_id']);
            });

            // 4. Get or create default album
            $defaultAlbum = DB::table('albums')->first();
            if (!$defaultAlbum) {
                $defaultAlbumId = DB::table('albums')->insertGetId([
                    'title' => 'Default Album',
                    'description' => 'Migrated photos',
                    'date' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                    'image' => null
                ]);
            } else {
                $defaultAlbumId = $defaultAlbum->id;
            }

            // 5. Set all photos to default album
            DB::table('photos')->update(['album_id' => $defaultAlbumId]);

            // 6. Now we can safely remove the old column
            Schema::table('photos', function (Blueprint $table) {
                $table->dropColumn('category_id');
            });

            // 7. Add the new foreign key constraint
            Schema::table('photos', function (Blueprint $table) {
                $table->unsignedBigInteger('album_id')->nullable(false)->change();
                $table->foreign('album_id')
                    ->references('id')
                    ->on('albums')
                    ->onDelete('cascade');
            });
        }
    }

    public function down()
    {
        // Only run if album_id exists
        if (Schema::hasColumn('photos', 'album_id')) {
            // 1. Add back category_id
            Schema::table('photos', function (Blueprint $table) {
                $table->unsignedBigInteger('category_id')->nullable()->after('album_id');
            });

            // 2. Remove album_id foreign key
            Schema::table('photos', function (Blueprint $table) {
                $table->dropForeign(['album_id']);
            });

            // 3. Set category_id values (you may need to adjust this)
            DB::table('photos')->update(['category_id' => DB::raw('album_id')]);

            // 4. Remove album_id
            Schema::table('photos', function (Blueprint $table) {
                $table->dropColumn('album_id');
            });

            // 5. Add back category foreign key if needed
            // Schema::table('photos', function (Blueprint $table) {
            //     $table->foreign('category_id')
            //           ->references('id')
            //           ->on('categories')
            //           ->onDelete('cascade');
            // });
        }
    }
}