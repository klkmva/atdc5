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
        CREATE TRIGGER create_bevent
        AFTER INSERT
        ON bulletin_event FOR EACH row
        begin
	        insert into `bevents` set
		        `event_id`=new.`event_id`,
		        `bull_id`=new.`bulletin_id`,
		        `info`=(select `info` from `events` where `id`=new.`event_id`);
        end;
        ');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::unprepared('DROP TRIGGER `create_bevent`');
    }
};
