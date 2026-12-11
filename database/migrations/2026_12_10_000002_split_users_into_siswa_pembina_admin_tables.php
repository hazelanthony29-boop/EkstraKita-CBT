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

        Schema::create('siswa', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('nis', 50)->nullable();
            $table->string('rombel', 50)->nullable();
            $table->string('kelas', 20)->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('pembina', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('nip', 50)->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('admin', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('nip', 50)->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        // Lepas foreign key lama yang merujuk ke tabel users
        Schema::table('ekstrakurikuler', function (Blueprint $table) {
            $table->dropForeign(['pembina_id']);
        });
        Schema::table('senibudaya', function (Blueprint $table) {
            $table->dropForeign(['pembina_id']);
        });
        Schema::table('pendaftaran', function (Blueprint $table) {
            $table->dropForeign(['siswa_id']);
        });
        Schema::table('absensi', function (Blueprint $table) {
            $table->dropForeign(['siswa_id']);
        });
        Schema::table('pengumuman', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->unsignedBigInteger('admin_id')->nullable()->after('senibudaya_id');
            $table->unsignedBigInteger('pembina_id')->nullable()->after('admin_id');
        });

        // Pindahkan data dari users ke admin, pembina, dan siswa
        DB::transaction(function () {
            $adminMap = [];
            $pembinaMap = [];
            $siswaMap = [];

            $users = DB::table('users')->orderBy('id')->get();
            foreach ($users as $u) {
                if ($u->role === 'Admin') {
                    $newId = DB::table('admin')->insertGetId([
                        'name' => $u->name,
                        'email' => $u->email,
                        'email_verified_at' => $u->email_verified_at,
                        'password' => $u->password,
                        'nip' => $u->nip_nis,
                        'remember_token' => $u->remember_token,
                        'created_at' => $u->created_at,
                        'updated_at' => $u->updated_at,
                    ]);
                    $adminMap[$u->id] = $newId;
                } elseif ($u->role === 'Pembina') {
                    $newId = DB::table('pembina')->insertGetId([
                        'name' => $u->name,
                        'email' => $u->email,
                        'email_verified_at' => $u->email_verified_at,
                        'password' => $u->password,
                        'nip' => $u->nip_nis,
                        'remember_token' => $u->remember_token,
                        'created_at' => $u->created_at,
                        'updated_at' => $u->updated_at,
                    ]);
                    $pembinaMap[$u->id] = $newId;
                } else {
                    $newId = DB::table('siswa')->insertGetId([
                        'name' => $u->name,
                        'email' => $u->email,
                        'email_verified_at' => $u->email_verified_at,
                        'password' => $u->password,
                        'nis' => $u->nip_nis,
                        'rombel' => $u->rombel,
                        'kelas' => $u->kelas,
                        'remember_token' => $u->remember_token,
                        'created_at' => $u->created_at,
                        'updated_at' => $u->updated_at,
                    ]);
                    $siswaMap[$u->id] = $newId;
                }
            }

            foreach ($pembinaMap as $oldId => $newId) {
                DB::table('ekstrakurikuler')->where('pembina_id', $oldId)->update(['pembina_id' => $newId]);
                DB::table('senibudaya')->where('pembina_id', $oldId)->update(['pembina_id' => $newId]);
                DB::table('pengumuman')->where('user_id', $oldId)->update(['pembina_id' => $newId]);
            }

            foreach ($adminMap as $oldId => $newId) {
                DB::table('pengumuman')->where('user_id', $oldId)->update(['admin_id' => $newId]);
            }

            foreach ($siswaMap as $oldId => $newId) {
                DB::table('pendaftaran')->where('siswa_id', $oldId)->update(['siswa_id' => $newId]);
                DB::table('absensi')->where('siswa_id', $oldId)->update(['siswa_id' => $newId]);
                DB::table('log_pendaftaran')->where('siswa_id', $oldId)->update(['siswa_id' => $newId]);
            }
        });

        // Pasang foreign key baru ke tabel pembina, siswa, dan admin
        Schema::table('ekstrakurikuler', function (Blueprint $table) {
            $table->foreign('pembina_id')->references('id')->on('pembina')->nullOnDelete();
        });
        Schema::table('senibudaya', function (Blueprint $table) {
            $table->foreign('pembina_id')->references('id')->on('pembina')->nullOnDelete();
        });
        Schema::table('pendaftaran', function (Blueprint $table) {
            $table->foreign('siswa_id')->references('id')->on('siswa')->cascadeOnDelete();
        });
        Schema::table('absensi', function (Blueprint $table) {
            $table->foreign('siswa_id')->references('id')->on('siswa')->cascadeOnDelete();
        });
        Schema::table('pengumuman', function (Blueprint $table) {
            $table->dropColumn('user_id');
            $table->foreign('admin_id')->references('id')->on('admin')->nullOnDelete();
            $table->foreign('pembina_id')->references('id')->on('pembina')->nullOnDelete();
        });

        Schema::dropIfExists('users');

        $this->createTriggers();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $this->dropTriggers();

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->enum('role', ['Admin', 'Pembina', 'Siswa'])->default('Siswa');
            $table->string('nip_nis', 50)->nullable();
            $table->string('rombel', 50)->nullable();
            $table->string('kelas', 20)->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::table('ekstrakurikuler', function (Blueprint $table) {
            $table->dropForeign(['pembina_id']);
        });
        Schema::table('senibudaya', function (Blueprint $table) {
            $table->dropForeign(['pembina_id']);
        });
        Schema::table('pendaftaran', function (Blueprint $table) {
            $table->dropForeign(['siswa_id']);
        });
        Schema::table('absensi', function (Blueprint $table) {
            $table->dropForeign(['siswa_id']);
        });
        Schema::table('pengumuman', function (Blueprint $table) {
            $table->dropForeign(['admin_id']);
            $table->dropForeign(['pembina_id']);
            $table->unsignedBigInteger('user_id')->nullable()->after('senibudaya_id');
        });

        DB::transaction(function () {
            $adminMap = [];
            $pembinaMap = [];
            $siswaMap = [];

            foreach (DB::table('admin')->orderBy('id')->get() as $a) {
                $adminMap[$a->id] = DB::table('users')->insertGetId([
                    'name' => $a->name,
                    'email' => $a->email,
                    'email_verified_at' => $a->email_verified_at,
                    'password' => $a->password,
                    'role' => 'Admin',
                    'nip_nis' => $a->nip,
                    'remember_token' => $a->remember_token,
                    'created_at' => $a->created_at,
                    'updated_at' => $a->updated_at,
                ]);
            }

            foreach (DB::table('pembina')->orderBy('id')->get() as $p) {
                $pembinaMap[$p->id] = DB::table('users')->insertGetId([
                    'name' => $p->name,
                    'email' => $p->email,
                    'email_verified_at' => $p->email_verified_at,
                    'password' => $p->password,
                    'role' => 'Pembina',
                    'nip_nis' => $p->nip,
                    'remember_token' => $p->remember_token,
                    'created_at' => $p->created_at,
                    'updated_at' => $p->updated_at,
                ]);
            }

            foreach (DB::table('siswa')->orderBy('id')->get() as $s) {
                $siswaMap[$s->id] = DB::table('users')->insertGetId([
                    'name' => $s->name,
                    'email' => $s->email,
                    'email_verified_at' => $s->email_verified_at,
                    'password' => $s->password,
                    'role' => 'Siswa',
                    'nip_nis' => $s->nis,
                    'rombel' => $s->rombel,
                    'kelas' => $s->kelas,
                    'remember_token' => $s->remember_token,
                    'created_at' => $s->created_at,
                    'updated_at' => $s->updated_at,
                ]);
            }

            foreach ($pembinaMap as $oldId => $newId) {
                DB::table('ekstrakurikuler')->where('pembina_id', $oldId)->update(['pembina_id' => $newId]);
                DB::table('senibudaya')->where('pembina_id', $oldId)->update(['pembina_id' => $newId]);
                DB::table('pengumuman')->where('pembina_id', $oldId)->update(['user_id' => $newId]);
            }

            foreach ($adminMap as $oldId => $newId) {
                DB::table('pengumuman')->where('admin_id', $oldId)->update(['user_id' => $newId]);
            }

            foreach ($siswaMap as $oldId => $newId) {
                DB::table('pendaftaran')->where('siswa_id', $oldId)->update(['siswa_id' => $newId]);
                DB::table('absensi')->where('siswa_id', $oldId)->update(['siswa_id' => $newId]);
                DB::table('log_pendaftaran')->where('siswa_id', $oldId)->update(['siswa_id' => $newId]);
            }
        });

        Schema::table('ekstrakurikuler', function (Blueprint $table) {
            $table->foreign('pembina_id')->references('id')->on('users')->nullOnDelete();
        });
        Schema::table('senibudaya', function (Blueprint $table) {
            $table->foreign('pembina_id')->references('id')->on('users')->nullOnDelete();
        });
        Schema::table('pendaftaran', function (Blueprint $table) {
            $table->foreign('siswa_id')->references('id')->on('users')->cascadeOnDelete();
        });
        Schema::table('absensi', function (Blueprint $table) {
            $table->foreign('siswa_id')->references('id')->on('users')->cascadeOnDelete();
        });
        Schema::table('pengumuman', function (Blueprint $table) {
            $table->dropColumn(['admin_id', 'pembina_id']);
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
        });

        Schema::dropIfExists('siswa');
        Schema::dropIfExists('pembina');
        Schema::dropIfExists('admin');

        $this->createTriggers();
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
