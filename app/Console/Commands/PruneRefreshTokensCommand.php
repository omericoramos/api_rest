<?php

namespace App\Console\Commands;

use App\Models\RefreshToken;
use Illuminate\Console\Command;

class PruneRefreshTokensCommand extends Command
{
    protected $signature = 'refresh-tokens:prune {--days=30 : Also delete revoked tokens older than N days}';
    protected $description = 'Delete expired refresh tokens and optionally old revoked tokens';

    public function handle(): int
    {
        $expired = RefreshToken::query()
            ->where('expires_at', '<=', now())
            ->delete();

        $days = (int) $this->option('days');

        $revokedOld = RefreshToken::query()
            ->whereNotNull('revoked_at')
            ->where('revoked_at', '<=', now()->subDays($days))
            ->delete();

        $this->info("Expired deleted: {$expired}. Old revoked deleted: {$revokedOld}.");

        return self::SUCCESS;
    }
}
