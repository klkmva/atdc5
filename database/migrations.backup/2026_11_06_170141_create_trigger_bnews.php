<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::unprepared('
        CREATE TRIGGER create_bnews
        AFTER INSERT
        ON bulletin_news FOR EACH row
        begin
	        insert into `bnews` set
		        `news_id`=new.`news_id`,
		        `bull_id`=new.`bulletin_id`,
		        `info`=(select `info` from `news` where `id`=new.`news_id`);
        end;
        ');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::unprepared('DROP TRIGGER `create_bnews`');
    }
};
