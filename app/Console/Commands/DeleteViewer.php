<?php

namespace App\Console\Commands;

use App\Models\App;
use App\Models\Viewer;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

#[Signature('viewer:delete {slug : Uygulamanın slug değeri} {email : İzleyicinin e-posta adresi}')]
#[Description('E-postayla gelen talep üzerine izleyici hesabını siler')]
class DeleteViewer extends Command
{
    public function handle(): int
    {
        $app = App::where('slug', $this->argument('slug'))->first();

        if (! $app) {
            $this->error('Uygulama bulunamadı.');

            return self::FAILURE;
        }

        // Konsolda geçerli uygulama olmadığı için app_id elle filtrelenir.
        $viewer = Viewer::where('app_id', $app->id)
            ->where('email', Str::lower(trim($this->argument('email'))))
            ->first();

        if (! $viewer) {
            $this->error('Bu uygulamada bu e-postayla kayıtlı hesap yok.');

            return self::FAILURE;
        }

        $this->line("Uygulama: {$app->name}");
        $this->line("E-posta: {$viewer->email}");
        $this->line("Kayıt tarihi: {$viewer->created_at}");
        $this->line("Puan bakiyesi: {$viewer->pointBalance()}");

        if (! $this->confirm('Bu hesap kalıcı olarak silinsin mi?')) {
            $this->line('İşlem iptal edildi.');

            return self::SUCCESS;
        }

        // Puan, bölüm açma, liste ve abonelik kayıtları veritabanında birlikte silinir.
        DB::transaction(function () use ($viewer) {
            $viewer->tokens()->delete();
            $viewer->delete();
        });

        $this->info('Hesap silindi.');

        return self::SUCCESS;
    }
}
