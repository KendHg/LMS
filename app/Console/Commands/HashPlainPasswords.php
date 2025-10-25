<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\tbl_user;
use Illuminate\Support\Facades\Hash;

class HashPlainPasswords extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'users:hash-passwords';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Hash plain-text passwords in tbl_user (one-time)';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Starting password hashing process...');
        $count = 0;
        foreach (tbl_user::cursor() as $u) {
            $pw = $u->password ?? '';
            if ($pw && !preg_match('/^(\$2y\$|\$2a\$|\$argon2)/', $pw)) {
                $u->password = Hash::make($pw);
                $u->save();
                $count++;
            }
        }

        $this->info("Done. Hashed passwords for {$count} users.");
        return 0;
    }
}
