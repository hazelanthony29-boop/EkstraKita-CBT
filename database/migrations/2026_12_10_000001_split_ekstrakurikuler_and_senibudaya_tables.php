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
        $this->dropTriggers();

        Schema::create('senibudaya', function (Blueprint $table) {
            $table->id();
            $table->string('nama_senibudaya', 100);
            $table->text('deskripsi')->nullable();
            $table->foreignId('pembina_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('ruangan_id')->nullable()->constrained('ruangan')->nullOnDelete();
            $table->string('logo', 255)->nullable();
            $table->timestamps();
        });

        Schema::table('pendaftaran', function (Blueprint $table) {
            $table->unsignedBigInteger('ekskul_id')->nullable()->change();
            $table->foreignId('senibudaya_id')->nullable()->after('ekskul_id')->constrained('senibudaya')->cascadeOnDelete();
        });

        Schema::table('jadwal', function (Blueprint $table) {
            $table->unsignedBigInteger('ekskul_id')->nullable()->change();
            $table->foreignId('senibudaya_id')->nullable()->after('ekskul_id')->constrained('senibudaya')->cascadeOnDelete();
        });

        Schema::table('pengumuman', function (Blueprint $table) {
            $table->foreignId('senibudaya_id')->nullable()->after('ekskul_id')->constrained('senibudaya')->nullOnDelete();
        });

        Schema::table('log_pendaftaran', function (Blueprint $table) {
            $table->unsignedBigInteger('ekskul_id')->nullable()->change();
            $table->unsignedBigInteger('senibudaya_id')->nullable()->after('ekskul_id');
        });

        // Pindahkan data kategori 'Seni & Budaya' dari ekstrakurikuler ke senibudaya
        DB::transaction(function () {
            $seniRows = DB::table('ekstrakurikuler')
                ->where('kategori', 'Seni & Budaya')
                ->orderBy('id')
                ->get();

            foreach ($seniRows as $row) {
                $newId = DB::table('senibudaya')->insertGetId([
                    'nama_senibudaya' => $row->nama_ekskul,
                    'deskripsi' => $row->deskripsi,
                    'pembina_id' => $row->pembina_id,
                    'ruangan_id' => $row->ruangan_id,
                    'logo' => $row->logo,
                    'created_at' => $row->created_at,
                    'updated_at' => $row->updated_at,
                ]);

                DB::table('pendaftaran')
                    ->where('ekskul_id', $row->id)
                    ->update(['senibudaya_id' => $newId, 'ekskul_id' => null]);

                DB::table('jadwal')
                    ->where('ekskul_id', $row->id)
                    ->update(['senibudaya_id' => $newId, 'ekskul_id' => null]);

                DB::table('pengumuman')
                    ->where('ekskul_id', $row->id)
                    ->update(['senibudaya_id' => $newId, 'ekskul_id' => null]);

                DB::table('log_pendaftaran')
                    ->where('ekskul_id', $row->id)
                    ->update(['senibudaya_id' => $newId, 'ekskul_id' => null]);
            }

            if ($seniRows->isNotEmpty()) {
                DB::table('ekstrakurikuler')
                    ->whereIn('id', $seniRows->pluck('id'))
                    ->delete();
            }
        });

        Schema::table('ekstrakurikuler', function (Blueprint $table) {
            $table->dropColumn('kategori');
        });

        $this->createTriggers(includeSeniBudaya: true);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $this->dropTriggers();

        Schema::table('ekstrakurikuler', function (Blueprint $table) {
            $table->enum('kategori', ['Ekstrakurikuler', 'Seni & Budaya'])
                ->default('Ekstrakurikuler')
                ->after('nama_ekskul');
        });

        DB::transaction(function () {
            $seniRows = DB::table('senibudaya')->orderBy('id')->get();

            foreach ($seniRows as $row) {
                $newId = DB::table('ekstrakurikuler')->insertGetId([
                    'nama_ekskul' => $row->nama_senibudaya,
                    'kategori' => 'Seni & Budaya',
                    'deskripsi' => $row->deskripsi,
                    'pembina_id' => $row->pembina_id,
                    'ruangan_id' => $row->ruangan_id,
                    'logo' => $row->logo,
                    'created_at' => $row->created_at,
                    'updated_at' => $row->updated_at,
                ]);

                DB::table('pendaftaran')
                    ->where('senibudaya_id', $row->id)
                    ->update(['ekskul_id' => $newId, 'senibudaya_id' => null]);

                DB::table('jadwal')
                    ->where('senibudaya_id', $row->id)
                    ->update(['ekskul_id' => $newId, 'senibudaya_id' => null]);

                DB::table('pengumuman')
                    ->where('senibudaya_id', $row->id)
                    ->update(['ekskul_id' => $newId, 'senibudaya_id' => null]);

                DB::table('log_pendaftaran')
                    ->where('senibudaya_id', $row->id)
                    ->update(['ekskul_id' => $newId, 'senibudaya_id' => null]);
            }
        });

        Schema::table('pendaftaran', function (Blueprint $table) {
            $table->dropConstrainedForeignId('senibudaya_id');
        });

        Schema::table('jadwal', function (Blueprint $table) {
            $table->dropConstrainedForeignId('senibudaya_id');
        });

        Schema::table('pengumuman', function (Blueprint $table) {
            $table->dropConstrainedForeignId('senibudaya_id');
        });

        Schema::table('log_pendaftaran', function (Blueprint $table) {
            $table->dropColumn('senibudaya_id');
        });

        Schema::dropIfExists('senibudaya');

        $this->createTriggers(includeSeniBudaya: false);
    }

    private function createTriggers(bool $includeSeniBudaya): void
    {
        $this->dropTriggers();

        $driver = DB::getDriverName();
        if (!in_array($driver, ['mysql', 'mariadb', 'sqlite'], true)) {
            return;
        }

        if ($includeSeniBudaya) {
            DB::unprepared(<<<'SQL'
CREATE TRIGGER trg_pendaftaran_after_insert
AFTER INSERT ON pendaftaran
FOR EACH ROW
BEGIN
    INSERT INTO log_pendaftaran (pendaftaran_id, siswa_id, ekskul_id, senibudaya_id, aksi, status_lama, status_baru, created_at)
    VALUES (NEW.id, NEW.siswa_id, NEW.ekskul_id, NEW.senibudaya_id, 'INSERT', NULL, NEW.status, CURRENT_TIMESTAMP);
END;
SQL);

            DB::unprepared(<<<'SQL'
CREATE TRIGGER trg_pendaftaran_after_update
AFTER UPDATE ON pendaftaran
FOR EACH ROW
BEGIN
    INSERT INTO log_pendaftaran (pendaftaran_id, siswa_id, ekskul_id, senibudaya_id, aksi, status_lama, status_baru, created_at)
    VALUES (NEW.id, NEW.siswa_id, NEW.ekskul_id, NEW.senibudaya_id, 'UPDATE', OLD.status, NEW.status, CURRENT_TIMESTAMP);
END;
SQL);

            DB::unprepared(<<<'SQL'
CREATE TRIGGER trg_pendaftaran_after_delete
AFTER DELETE ON pendaftaran
FOR EACH ROW
BEGIN
    INSERT INTO log_pendaftaran (pendaftaran_id, siswa_id, ekskul_id, senibudaya_id, aksi, status_lama, status_baru, created_at)
    VALUES (OLD.id, OLD.siswa_id, OLD.ekskul_id, OLD.senibudaya_id, 'DELETE', OLD.status, NULL, CURRENT_TIMESTAMP);
END;
SQL);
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
