<?php

namespace Database\Seeders;

use App\Models\Utilidade;
use Illuminate\Database\Seeder;

class UtilidadeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $aplicativos = [
            ['titulo' => 'Ibo Player', 'url' => 'https://iboplayer.com/device/login', 'tipo' => Utilidade::TIPO_APLICATIVO],
            ['titulo' => 'Ibo Player Pro', 'url' => 'https://iboplayer.pro/manage-playlists/login/?callback_url=%2Fmanage-playlists%2Flist', 'tipo' => Utilidade::TIPO_APLICATIVO],
            ['titulo' => 'Vu Player Pro', 'url' => 'https://vuplayer.pro/pt-BR/login?type=list', 'tipo' => Utilidade::TIPO_APLICATIVO],
            ['titulo' => 'BOB Player', 'url' => 'https://bobplayer.com/login', 'tipo' => Utilidade::TIPO_APLICATIVO],
            ['titulo' => 'SmartOne', 'url' => 'https://smartone-iptv.com/plugin/smart_one/main_generate', 'tipo' => Utilidade::TIPO_APLICATIVO],
            ['titulo' => 'Quick Player', 'url' => 'https://quickplayer.app/#/upload-playlist', 'tipo' => Utilidade::TIPO_APLICATIVO],
            ['titulo' => 'IPTV Playerio', 'url' => 'https://iptvplayer.io/pt-br/upload-playlist', 'tipo' => Utilidade::TIPO_APLICATIVO],
            ['titulo' => 'IPTV OTT Player', 'url' => 'https://simpletv.live/pt-br/upload-playlist', 'tipo' => Utilidade::TIPO_APLICATIVO],
            ['titulo' => 'Clouddy', 'url' => 'https://console.clouddy.online/user/auth/login', 'tipo' => Utilidade::TIPO_APLICATIVO],
            ['titulo' => 'Super Play', 'url' => 'https://super-play.io/#/upload-playlist', 'tipo' => Utilidade::TIPO_APLICATIVO],
            ['titulo' => 'Fun Play', 'url' => 'https://funplays.app/#/upload-playlist', 'tipo' => Utilidade::TIPO_APLICATIVO],
            ['titulo' => 'Lazer Player', 'url' => 'https://appacesso.com/#/upload-playlist', 'tipo' => Utilidade::TIPO_APLICATIVO],
            ['titulo' => 'Playsim', 'url' => 'https://appplaysim.com/#/upload-playlist', 'tipo' => Utilidade::TIPO_APLICATIVO],
            ['titulo' => 'Assist Plus', 'url' => 'https://exclusivovip.org/#/upload-playlist', 'tipo' => Utilidade::TIPO_APLICATIVO],
            ['titulo' => 'Duplecast', 'url' => 'https://duplecast.com/plugin/duplecast/device_login/', 'tipo' => Utilidade::TIPO_APLICATIVO],
            ['titulo' => 'IPTV 4K', 'url' => 'https://iptv-4k.live/pt-br/upload-playlist', 'tipo' => Utilidade::TIPO_APLICATIVO],
            ['titulo' => 'Tivi Player IPTV', 'url' => 'https://tiviplayer.io/pt-br/upload-playlist', 'tipo' => Utilidade::TIPO_APLICATIVO],
            ['titulo' => 'IPTV PLAYER', 'url' => 'https://i-player.live/pt-br/upload-playlist', 'tipo' => Utilidade::TIPO_APLICATIVO],
            ['titulo' => 'IPTV Plus', 'url' => 'https://iptvpluseplayer.live/pt-br/upload-playlist', 'tipo' => Utilidade::TIPO_APLICATIVO],
            ['titulo' => 'IPTV Pro', 'url' => 'https://iptvproplayer.live/pt-br/upload-playlist', 'tipo' => Utilidade::TIPO_APLICATIVO],
            ['titulo' => 'IPTV Star', 'url' => 'https://iptv-star.live/pt-br/upload-playlist', 'tipo' => Utilidade::TIPO_APLICATIVO],
            ['titulo' => 'Bay Tv', 'url' => 'https://cms.bayip.tv/user/manage/playlist', 'tipo' => Utilidade::TIPO_APLICATIVO],
            ['titulo' => 'CAP Player', 'url' => 'https://capplayer.com/login', 'tipo' => Utilidade::TIPO_APLICATIVO],
            ['titulo' => 'Dream TV', 'url' => 'https://dreamtv.life/#/upload-playlist', 'tipo' => Utilidade::TIPO_APLICATIVO],
            ['titulo' => 'HD Player', 'url' => 'https://hdplayer.live/#/upload-playlist', 'tipo' => Utilidade::TIPO_APLICATIVO],
            ['titulo' => 'Epic Play', 'url' => 'https://epic-play.cc/upload-playlist', 'tipo' => Utilidade::TIPO_APLICATIVO],
            ['titulo' => 'Enzo Player', 'url' => 'https://enzoplayer.com/login', 'tipo' => Utilidade::TIPO_APLICATIVO],
            ['titulo' => 'CR7 Player', 'url' => 'https://cr7player.com/device/login', 'tipo' => Utilidade::TIPO_APLICATIVO],
            ['titulo' => 'Core Player', 'url' => 'https://coreplayer.io/#/upload-playlist', 'tipo' => Utilidade::TIPO_APLICATIVO],
            ['titulo' => 'ABE Player', 'url' => 'https://abeplayertv.com/login', 'tipo' => Utilidade::TIPO_APLICATIVO],
            ['titulo' => 'Easy Player', 'url' => 'https://easyplayer.io/#/upload-playlist', 'tipo' => Utilidade::TIPO_APLICATIVO],
            ['titulo' => 'IPTV SMART 4K Player', 'url' => 'https://iptvsmart4kplayer.com/manage/login/', 'tipo' => Utilidade::TIPO_APLICATIVO],
            ['titulo' => 'MiroPlayer', 'url' => 'https://miroplayer.com/#/playlist', 'tipo' => Utilidade::TIPO_APLICATIVO],
            ['titulo' => 'Magic Player', 'url' => 'https://magicplayerclientes.com/#/upload-playlist', 'tipo' => Utilidade::TIPO_APLICATIVO],
            ['titulo' => 'Lumina Player', 'url' => 'https://luminaplayer.com/#/upload-playlist', 'tipo' => Utilidade::TIPO_APLICATIVO],
            ['titulo' => 'KNT Play', 'url' => 'https://ktntvplayer.com/login', 'tipo' => Utilidade::TIPO_APLICATIVO],
            ['titulo' => '9Xtream 4K Player', 'url' => 'https://9xtream4k.com/manage/login/', 'tipo' => Utilidade::TIPO_APLICATIVO],
            ['titulo' => 'Meta Player', 'url' => 'https://meta-player.app/activation', 'tipo' => Utilidade::TIPO_APLICATIVO],
            ['titulo' => 'HOT IPTV', 'url' => 'https://hotplayer.app/upload', 'tipo' => Utilidade::TIPO_APLICATIVO],
        ];

        $ordem = 1;
        foreach ($aplicativos as $app) {
            Utilidade::updateOrCreate(
                ['titulo' => $app['titulo']],
                [
                    'url' => $app['url'],
                    'tipo' => $app['tipo'],
                    'status' => Utilidade::STATUS_ATIVO,
                    'ordem' => $ordem++,
                ]
            );
        }
    }
}
