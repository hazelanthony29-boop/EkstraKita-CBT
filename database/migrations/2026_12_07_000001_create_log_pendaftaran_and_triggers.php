<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('log_pendaftaran', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pendaftaran_id');
            $table->unsignedBigInteger('siswa_id');
            $table->unsignedBigInteger('ekskul_id');
            $table->string('aksi', 10);
            $table->string('status_lama', 20)->nullable();
            $table->string('status_baru', 20)->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        $this->createTriggers();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $this->dropTriggers();
        Schema::dropIfExists('log_pendaftaran');
    }

    private function createTriggers(): void
    {
        $this->dropTriggers();

        $driver = DB::getDriverName();
        if (!in_array($driver, ['mysql', 'mariadb', 'sqlite'], true)) {
            return;
        }

        DB::unprepared(<<<'SQL'
CREATE TRIGGER trg_pendaftaran_after_insert
AFTER INSERT ON pendaftaran
FOR EACH ROW
BEGIN
    INSERT INTO log_pendaftaran (pendaftaran_id, siswa_id, ekskul_id, aksi, status_lama, status_baru, created_at)
    VALUES (NEW.id, NEW.siswa_id, NEW.ekskul_id, 'INSERT', NULL, NEW.status, CURRENT_TIMESTAMP);
END;
SQL);

        DB::unprepared(<<<'SQL'
CREATE TRIGGER trg_pendaftaran_after_update
AFTER UPDATE ON pendaftaran
FOR EACH ROW
BEGIN
    INSERT INTO log_pendaftaran (pendaftaran_id, siswa_id, ekskul_id, aksi, status_lama, status_baru, created_at)
    VALUES (NEW.id, NEW.siswa_id, NEW.ekskul_id, 'UPDATE', OLD.status, NEW.status, CURRENT_TIMESTAMP);
END;
SQL);

        DB::unprepared(<<<'SQL'
CREATE TRIGGER trg_pendaftaran_after_delete
AFTER DELETE ON pendaftaran
FOR EACH ROW
BEGIN
    INSERT INTO log_pendaftaran (pendaftaran_id, siswa_id, ekskul_id, aksi, status_lama, status_baru, created_at)
    VALUES (OLD.id, OLD.siswa_id, OLD.ekskul_id, 'DELETE', OLD.status, NULL, CURRENT_TIMESTAMP);
END;
SQL);
    }

    private function dropTriggers(): void
    {
        $driver = DB::getDriverName();
        if (!in_array($driver, ['mysql', 'mariadb', 'sqlite'], true)) {
            return;
        }

        DB::unprepared('DROP TRIGGER IF EXISTS trg_pendaftaran_after_insert;');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_pendaftaran_after_update;');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_pendaftaran_after_delete;');
    }
};
