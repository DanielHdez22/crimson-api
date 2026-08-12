<?php

namespace Database\Seeders\Demo;

use App\Models\LibraryItem;
use App\Models\Watchlist;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WatchlistSeeder extends Seeder
{
    public function run(): void
    {
        $userId = DB::table('users')->where('email', 'admin@example.com')->value('id');
        $profileId = DB::table('profiles')->where('user_id', $userId)->where('name', 'Daniel')->value('id');

        foreach ($this->items() as $item) {
            $libraryItem = $this->getOrCreateLibraryItem($item['libraryItem']);

            if (!$libraryItem) {
                continue;
            }

            Watchlist::firstOrCreate(
                [
                    'profile_id'       => $profileId,
                    'tmdb_id'          => $item['tmdb_id'],
                    'media_type'       => $item['media_type'],
                    'library_items_id' => $libraryItem->id,
                ],
                [
                    'status' => $item['status'],
                ]
            );
        }
    }

    private function getOrCreateLibraryItem(array $data): ?LibraryItem
    {
        return LibraryItem::where('tmdb_id', $data['tmdb_id'])
            ->where('media_type', $data['media_type'])
            ->first();
    }

    private function items(): array
    {
        return [
            ['tmdb_id' => 67043, 'media_type' => 'tv', 'status' => 'watch_later', 'libraryItem' => ['tmdb_id' => 67043, 'media_type' => 'tv', 'title' => '91 Days', 'poster_path' => '/zrSxmvaHLvr6nqUOQ3R0uPl12v4.jpg', 'genre_names' => json_encode([16, 80, 18])]],
            ['tmdb_id' => 46004, 'media_type' => 'tv', 'status' => 'watch_later', 'libraryItem' => ['tmdb_id' => 46004, 'media_type' => 'tv', 'title' => 'Date A Live', 'poster_path' => '/xEwKIg7m8TzjFTY5T4Yj3beR7rH.jpg', 'genre_names' => json_encode([16, 10765, 35, 10759])]],
            ['tmdb_id' => 13916, 'media_type' => 'tv', 'status' => 'watch_later', 'libraryItem' => ['tmdb_id' => 13916, 'media_type' => 'tv', 'title' => 'Death Note', 'poster_path' => '/tCZFfYTIwrR7n94J6G14Y4hAFU6.jpg', 'genre_names' => json_encode([16, 9648, 10765])]],
            ['tmdb_id' => 83100, 'media_type' => 'tv', 'status' => 'watch_later', 'libraryItem' => ['tmdb_id' => 83100, 'media_type' => 'tv', 'title' => 'Dororo', 'poster_path' => '/mLSJO9lj2RMHdzHJMNMoksmwlbv.jpg', 'genre_names' => json_encode([16, 10759])]],
            ['tmdb_id' => 104711, 'media_type' => 'tv', 'status' => 'watch_later', 'libraryItem' => ['tmdb_id' => 104711, 'media_type' => 'tv', 'title' => 'EDENS ZERO', 'poster_path' => '/nfkn7IVG5aY2fyjHBIF3A98rMcl.jpg', 'genre_names' => json_encode([16, 35, 10759, 10765])]],
            ['tmdb_id' => 1097, 'media_type' => 'tv', 'status' => 'watch_later', 'libraryItem' => ['tmdb_id' => 1097, 'media_type' => 'tv', 'title' => 'Ergo Proxy', 'poster_path' => '/tHcce6PKnhNBneSMbadI4jynHpY.jpg', 'genre_names' => json_encode([16, 9648, 10765])]],
            ['tmdb_id' => 82591, 'media_type' => 'tv', 'status' => 'watch_later', 'libraryItem' => ['tmdb_id' => 82591, 'media_type' => 'tv', 'title' => 'Goblin Slayer', 'poster_path' => '/x8ZQyxAFjz9jtCGivbOMYUC4Tp3.jpg', 'genre_names' => json_encode([16, 10759, 10765])]],
            ['tmdb_id' => 62773, 'media_type' => 'tv', 'status' => 'watch_later', 'libraryItem' => ['tmdb_id' => 62773, 'media_type' => 'tv', 'title' => 'God Eater', 'poster_path' => '/5H2XJUqkuLdhoYAxUOpa3NYLo8T.jpg', 'genre_names' => json_encode([16, 10765])]],
            ['tmdb_id' => 76125, 'media_type' => 'tv', 'status' => 'watch_later', 'libraryItem' => ['tmdb_id' => 76125, 'media_type' => 'tv', 'title' => 'Record of Grancrest War', 'poster_path' => '/tECUAfNnSrNp7IS1HwXboLvg1FQ.jpg', 'genre_names' => json_encode([16, 10759, 10765, 10768])]],
            ['tmdb_id' => 43125, 'media_type' => 'tv', 'status' => 'watch_later', 'libraryItem' => ['tmdb_id' => 43125, 'media_type' => 'tv', 'title' => 'Guilty Crown', 'poster_path' => '/sMUzeL5G8NkNpNhgPZPpauS7CYD.jpg', 'genre_names' => json_encode([16, 10765, 10759])]],
            ['tmdb_id' => 45950, 'media_type' => 'tv', 'status' => 'watch_later', 'libraryItem' => ['tmdb_id' => 45950, 'media_type' => 'tv', 'title' => 'High School DxD', 'poster_path' => '/5a9vaaLDAZTYjgfWIw7ZYhL1m1A.jpg', 'genre_names' => json_encode([16, 10759, 35, 10765])]],
            ['tmdb_id' => 117465, 'media_type' => 'tv', 'status' => 'watch_later', 'libraryItem' => ['tmdb_id' => 117465, 'media_type' => 'tv', 'title' => 'Hell\'s Paradise', 'poster_path' => '/1V9I7SvZbYoMbSvdtnlkkq9SB1k.jpg', 'genre_names' => json_encode([16, 10759, 10765])]],
            ['tmdb_id' => 119495, 'media_type' => 'tv', 'status' => 'watch_later', 'libraryItem' => ['tmdb_id' => 119495, 'media_type' => 'tv', 'title' => 'The Eminence in Shadow', 'poster_path' => '/7JKYmtLydAwo9ZsEmAknZiO4U8g.jpg', 'genre_names' => json_encode([16, 35, 10765, 10759])]],
            ['tmdb_id' => 97860, 'media_type' => 'tv', 'status' => 'watch_later', 'libraryItem' => ['tmdb_id' => 97860, 'media_type' => 'tv', 'title' => 'Tower of God', 'poster_path' => '/9QXO4C0AwAuBa15nuDLZU2MyktB.jpg', 'genre_names' => json_encode([16, 10759, 9648, 10765])]],
            ['tmdb_id' => 101972, 'media_type' => 'tv', 'status' => 'watch_later', 'libraryItem' => ['tmdb_id' => 101972, 'media_type' => 'tv', 'title' => 'Our Last Crusade or the Rise of a New World', 'poster_path' => '/1VtaTXsHTRfh8m49OVJfMb4JVuh.jpg', 'genre_names' => json_encode([16, 10759, 10765, 10768])]],
            ['tmdb_id' => 204832, 'media_type' => 'tv', 'status' => 'watch_later', 'libraryItem' => ['tmdb_id' => 204832, 'media_type' => 'tv', 'title' => 'MASHLE: MAGIC AND MUSCLES', 'poster_path' => '/hfSh6ISwUvtvihITPMK6TPOWarK.jpg', 'genre_names' => json_encode([16, 35, 10759, 10765])]],
            ['tmdb_id' => 94664, 'media_type' => 'tv', 'status' => 'watch_later', 'libraryItem' => ['tmdb_id' => 94664, 'media_type' => 'tv', 'title' => 'Mushoku Tensei: Jobless Reincarnation', 'poster_path' => '/gLKOYIMyKlUHW0SVdskhgf9C0yy.jpg', 'genre_names' => json_encode([10759, 16, 10765])]],
            ['tmdb_id' => 158373, 'media_type' => 'tv', 'status' => 'watch_later', 'libraryItem' => ['tmdb_id' => 158373, 'media_type' => 'tv', 'title' => 'NieR:Automata Ver1.1a', 'poster_path' => '/qHSCYOXHV3EKXKkMxUvC9rGx4Av.jpg', 'genre_names' => json_encode([16, 10759, 10765])]],
            ['tmdb_id' => 91270, 'media_type' => 'tv', 'status' => 'watch_later', 'libraryItem' => ['tmdb_id' => 91270, 'media_type' => 'tv', 'title' => 'No Guns Life', 'poster_path' => '/hmhp2Uvx1EvwZxQN2DfT8Pw1PGg.jpg', 'genre_names' => json_encode([16, 10759, 10765])]],
            ['tmdb_id' => 115911, 'media_type' => 'tv', 'status' => 'watch_later', 'libraryItem' => ['tmdb_id' => 115911, 'media_type' => 'tv', 'title' => 'Orient', 'poster_path' => '/jE5cgpooUbp8XJK7tPlJxjz5kp5.jpg', 'genre_names' => json_encode([16, 10759, 10765])]],
            ['tmdb_id' => 62255, 'media_type' => 'tv', 'status' => 'watch_later', 'libraryItem' => ['tmdb_id' => 62255, 'media_type' => 'tv', 'title' => 'Seraph of the End', 'poster_path' => '/5IlxL2PfQ8CyY4TLRru9TcU56b3.jpg', 'genre_names' => json_encode([16, 10759, 10765])]],
            ['tmdb_id' => 82879, 'media_type' => 'tv', 'status' => 'watch_later', 'libraryItem' => ['tmdb_id' => 82879, 'media_type' => 'tv', 'title' => 'RADIANT', 'poster_path' => '/yPeqnwD63wf23ZHlzEFeQLnZD3K.jpg', 'genre_names' => json_encode([10759, 16, 35, 10765])]],
            ['tmdb_id' => 195459, 'media_type' => 'tv', 'status' => 'watch_later', 'libraryItem' => ['tmdb_id' => 195459, 'media_type' => 'tv', 'title' => 'Ragna Crimson', 'poster_path' => '/oGmNWwV3wgp1DZXTOLSAYZZgh3X.jpg', 'genre_names' => json_encode([16, 10759, 10765])]],
            ['tmdb_id' => 65942, 'media_type' => 'tv', 'status' => 'watch_later', 'libraryItem' => ['tmdb_id' => 65942, 'media_type' => 'tv', 'title' => 'Re:ZERO -Starting Life in Another World-', 'poster_path' => '/5MrRCj7z92YLWMXHeWKp19eJPYv.jpg', 'genre_names' => json_encode([16, 10759, 10765, 18, 9648])]],
            ['tmdb_id' => 210879, 'media_type' => 'tv', 'status' => 'watch_later', 'libraryItem' => ['tmdb_id' => 210879, 'media_type' => 'tv', 'title' => 'Rurouni Kenshin', 'poster_path' => '/zT77Y6iQGmYGBqbhQi0ySD60o9i.jpg', 'genre_names' => json_encode([16, 10759])]],
            ['tmdb_id' => 113808, 'media_type' => 'tv', 'status' => 'watch_later', 'libraryItem' => ['tmdb_id' => 113808, 'media_type' => 'tv', 'title' => 'Seirei Gensouki: Spirit Chronicles', 'poster_path' => '/dNki26bfC3ad6mRQZOxY8ysosrb.jpg', 'genre_names' => json_encode([16, 18, 10759, 10765])]],
            ['tmdb_id' => 127532, 'media_type' => 'tv', 'status' => 'watch_later', 'libraryItem' => ['tmdb_id' => 127532, 'media_type' => 'tv', 'title' => 'Solo Leveling', 'poster_path' => '/geCRueV3ElhRTr0xtJuEWJt6dJ1.jpg', 'genre_names' => json_encode([16, 10759, 10765])]],
            ['tmdb_id' => 117933, 'media_type' => 'tv', 'status' => 'watch_later', 'libraryItem' => ['tmdb_id' => 117933, 'media_type' => 'tv', 'title' => 'Summer Time Rendering', 'poster_path' => '/m9e7chRW8Q8Go1Dv00RCUHbMoNe.jpg', 'genre_names' => json_encode([16, 18, 9648])]],
            ['tmdb_id' => 82684, 'media_type' => 'tv', 'status' => 'watch_later', 'libraryItem' => ['tmdb_id' => 82684, 'media_type' => 'tv', 'title' => 'That Time I Got Reincarnated as a Slime', 'poster_path' => '/pzujcdPAoH361NObVrtbA7zACE7.jpg', 'genre_names' => json_encode([10759, 16, 10765, 35])]],
            ['tmdb_id' => 111819, 'media_type' => 'tv', 'status' => 'watch_later', 'libraryItem' => ['tmdb_id' => 111819, 'media_type' => 'tv', 'title' => 'TSUKIMICHI -Moonlit Fantasy-', 'poster_path' => '/7XQ2dMEARAdUZQscnIJFPI54q3r.jpg', 'genre_names' => json_encode([16, 10765, 10759, 35])]],
            ['tmdb_id' => 209077, 'media_type' => 'tv', 'status' => 'watch_later', 'libraryItem' => ['tmdb_id' => 209077, 'media_type' => 'tv', 'title' => 'Undead Unluck', 'poster_path' => '/pJYOYFlu4Vayz5xXJJuP7ViwHnT.jpg', 'genre_names' => json_encode([16, 35, 10765, 10759])]],
            ['tmdb_id' => 121964, 'media_type' => 'tv', 'status' => 'watch_later', 'libraryItem' => ['tmdb_id' => 121964, 'media_type' => 'tv', 'title' => 'The Case Study of Vanitas', 'poster_path' => '/hk9joSlfsrVTmcoYzQ7rFg028Fq.jpg', 'genre_names' => json_encode([16, 10759, 9648, 10765])]],
            ['tmdb_id' => 88803, 'media_type' => 'tv', 'status' => 'watch_later', 'libraryItem' => ['tmdb_id' => 88803, 'media_type' => 'tv', 'title' => 'Vinland Saga', 'poster_path' => '/vUHlpA5c1NXkds59reY3HMb4Abs.jpg', 'genre_names' => json_encode([16, 10768, 10759, 18])]],
            ['tmdb_id' => 61223, 'media_type' => 'tv', 'status' => 'watch_later', 'libraryItem' => ['tmdb_id' => 61223, 'media_type' => 'tv', 'title' => 'Akame ga Kill!', 'poster_path' => '/rMpvMbSlPbm5QYfFem9fx2Jnttq.jpg', 'genre_names' => json_encode([16, 18, 10759])]],
            ['tmdb_id' => 30984, 'media_type' => 'tv', 'status' => 'watch_later', 'libraryItem' => ['tmdb_id' => 30984, 'media_type' => 'tv', 'title' => 'Bleach', 'poster_path' => '/5iVUUnE2tgBPypACYNobCKHagfV.jpg', 'genre_names' => json_encode([10759, 16, 10765])]],
            ['tmdb_id' => 65930, 'media_type' => 'tv', 'status' => 'watch_later', 'libraryItem' => ['tmdb_id' => 65930, 'media_type' => 'tv', 'title' => 'My Hero Academia', 'poster_path' => '/phuYuzqWW9ru8EA3HVjE9W2Rr3M.jpg', 'genre_names' => json_encode([10759, 16, 10765])]],
            ['tmdb_id' => 65931, 'media_type' => 'tv', 'status' => 'watch_later', 'libraryItem' => ['tmdb_id' => 65931, 'media_type' => 'tv', 'title' => 'Bungo Stray Dogs', 'poster_path' => '/6AQmGhkYwAqW2OevjXbsh7tZnNO.jpg', 'genre_names' => json_encode([16, 10759, 9648, 10765, 80])]],
            ['tmdb_id' => 114410, 'media_type' => 'tv', 'status' => 'watch_later', 'libraryItem' => ['tmdb_id' => 114410, 'media_type' => 'tv', 'title' => 'Chainsaw Man', 'poster_path' => '/yVtx7Xn9UxNJqvG2BkvhCcmed9S.jpg', 'genre_names' => json_encode([16, 10759, 10765, 35])]],
            ['tmdb_id' => 240411, 'media_type' => 'tv', 'status' => 'watch_later', 'libraryItem' => ['tmdb_id' => 240411, 'media_type' => 'tv', 'title' => 'Dan Da Dan', 'poster_path' => '/6qfZAOEUFIrbUH3JvePclx1nXzz.jpg', 'genre_names' => json_encode([16, 10759, 35, 10765])]],
            ['tmdb_id' => 62745, 'media_type' => 'tv', 'status' => 'watch_later', 'libraryItem' => ['tmdb_id' => 62745, 'media_type' => 'tv', 'title' => 'Is It Wrong to Try to Pick Up Girls in a Dungeon?', 'poster_path' => '/hR4zYTRJZiSYooocDRPW7P3PCTF.jpg', 'genre_names' => json_encode([16, 10765, 35, 10759])]],
            ['tmdb_id' => 88046, 'media_type' => 'tv', 'status' => 'watch_later', 'libraryItem' => ['tmdb_id' => 88046, 'media_type' => 'tv', 'title' => 'Fire Force', 'poster_path' => '/96jrp8XIEPKC7xHhbkpWLD15oYW.jpg', 'genre_names' => json_encode([16, 10759, 10765, 35])]],
            ['tmdb_id' => 45845, 'media_type' => 'tv', 'status' => 'watch_later', 'libraryItem' => ['tmdb_id' => 45845, 'media_type' => 'tv', 'title' => 'Fate/Zero', 'poster_path' => '/chUbHBiMX7buj8TzOEIjHHPCJfF.jpg', 'genre_names' => json_encode([10759, 16, 10765])]],
            ['tmdb_id' => 61415, 'media_type' => 'tv', 'status' => 'watch_later', 'libraryItem' => ['tmdb_id' => 61415, 'media_type' => 'tv', 'title' => 'Fate/stay night [Unlimited Blade Works]', 'poster_path' => '/jyqi5BkDoKKIA2WAoz3HBtRHteV.jpg', 'genre_names' => json_encode([10759, 16, 18, 10765])]],
            ['tmdb_id' => 283984, 'media_type' => 'movie', 'status' => 'watch_later', 'libraryItem' => ['tmdb_id' => 283984, 'media_type' => 'movie', 'title' => 'Fate/stay night: Heaven\'s Feel I. Presage Flower', 'poster_path' => '/6nEtmBg07DA5BWjcrmD49rxHsVQ.jpg', 'genre_names' => json_encode([28, 16, 18, 14, 10749])]],
            ['tmdb_id' => 390634, 'media_type' => 'movie', 'status' => 'watch_later', 'libraryItem' => ['tmdb_id' => 390634, 'media_type' => 'movie', 'title' => 'Fate/stay night: Heaven\'s Feel II. Lost Butterfly', 'poster_path' => '/4tS0iyKQBDFqVpVcH21MSJwXZdq.jpg', 'genre_names' => json_encode([16, 28, 14, 18, 10749])]],
            ['tmdb_id' => 390635, 'media_type' => 'movie', 'status' => 'watch_later', 'libraryItem' => ['tmdb_id' => 390635, 'media_type' => 'movie', 'title' => 'Fate/stay night: Heaven\'s Feel III. Spring Song', 'poster_path' => '/hIK5kEdFwOHnHTa06ntTVSfG9im.jpg', 'genre_names' => json_encode([16, 10749, 14, 28, 18])]],
            ['tmdb_id' => 31911, 'media_type' => 'tv', 'status' => 'watch_later', 'libraryItem' => ['tmdb_id' => 31911, 'media_type' => 'tv', 'title' => 'Fullmetal Alchemist: Brotherhood', 'poster_path' => '/5ZFUEOULaVml7pQuXxhpR2SmVUw.jpg', 'genre_names' => json_encode([16, 10759, 10765, 18])]],
            ['tmdb_id' => 57041, 'media_type' => 'tv', 'status' => 'watch_later', 'libraryItem' => ['tmdb_id' => 57041, 'media_type' => 'tv', 'title' => 'Gintama', 'poster_path' => '/f7vK8pzZIqhyA8sYmBpWmp9Ae7.jpg', 'genre_names' => json_encode([16, 10759, 10765])]],
            ['tmdb_id' => 61752, 'media_type' => 'tv', 'status' => 'watch_later', 'libraryItem' => ['tmdb_id' => 61752, 'media_type' => 'tv', 'title' => 'Hellsing Ultimate', 'poster_path' => '/fum0tvBuVVeofFoHI0IXHgrzKEa.jpg', 'genre_names' => json_encode([16, 18, 10765])]],
            ['tmdb_id' => 95479, 'media_type' => 'tv', 'status' => 'watch_later', 'libraryItem' => ['tmdb_id' => 95479, 'media_type' => 'tv', 'title' => 'JUJUTSU KAISEN', 'poster_path' => '/fHpKWq9ayzSk8nSwqRuaAUemRKh.jpg', 'genre_names' => json_encode([16, 10759, 10765])]],
            ['tmdb_id' => 207468, 'media_type' => 'tv', 'status' => 'watch_later', 'libraryItem' => ['tmdb_id' => 207468, 'media_type' => 'tv', 'title' => 'Kaiju No. 8', 'poster_path' => '/bJxGs0w5RAhaX4fIUQu511rvm0S.jpg', 'genre_names' => json_encode([16, 10759, 10765])]],
            ['tmdb_id' => 85937, 'media_type' => 'tv', 'status' => 'watch_later', 'libraryItem' => ['tmdb_id' => 85937, 'media_type' => 'tv', 'title' => 'Demon Slayer: Kimetsu no Yaiba', 'poster_path' => '/xUfRZu2mi8jH6SzQEJGP6tjBuYj.jpg', 'genre_names' => json_encode([16, 10759, 10765])]],
            ['tmdb_id' => 67075, 'media_type' => 'tv', 'status' => 'watch_later', 'libraryItem' => ['tmdb_id' => 67075, 'media_type' => 'tv', 'title' => 'Mob Psycho 100', 'poster_path' => '/vR7hwaGQ0ySRoq1WobiNRaPs4WO.jpg', 'genre_names' => json_encode([16, 10759, 35, 10765])]],
            ['tmdb_id' => 30981, 'media_type' => 'tv', 'status' => 'watch_later', 'libraryItem' => ['tmdb_id' => 30981, 'media_type' => 'tv', 'title' => 'Monster', 'poster_path' => '/n5XNKXnoXpoXyfiCtXHOf8q8PFM.jpg', 'genre_names' => json_encode([16, 18, 9648, 80])]],
            ['tmdb_id' => 46260, 'media_type' => 'tv', 'status' => 'watch_later', 'libraryItem' => ['tmdb_id' => 46260, 'media_type' => 'tv', 'title' => 'Naruto', 'poster_path' => '/xppeysfvDKVx775MFuH8Z9BlpMk.jpg', 'genre_names' => json_encode([16, 10759, 10765])]],
            ['tmdb_id' => 64710, 'media_type' => 'tv', 'status' => 'watch_later', 'libraryItem' => ['tmdb_id' => 64710, 'media_type' => 'tv', 'title' => 'Noragami', 'poster_path' => '/7pL2wGmy92v31ceYvCVIg4ilwLr.jpg', 'genre_names' => json_encode([16, 10759, 10765])]],
            ['tmdb_id' => 63926, 'media_type' => 'tv', 'status' => 'watch_later', 'libraryItem' => ['tmdb_id' => 63926, 'media_type' => 'tv', 'title' => 'One-Punch Man', 'poster_path' => '/dT10AxJIXVvRwFAew4tt2RhzJrD.jpg', 'genre_names' => json_encode([16, 35, 10759, 10765])]],
            ['tmdb_id' => 64196, 'media_type' => 'tv', 'status' => 'watch_later', 'libraryItem' => ['tmdb_id' => 64196, 'media_type' => 'tv', 'title' => 'Overlord', 'poster_path' => '/K8ZUjxaj9F0t3AwJDz8ypzBynM.jpg', 'genre_names' => json_encode([16, 10765, 10759])]],
            ['tmdb_id' => 43865, 'media_type' => 'tv', 'status' => 'watch_later', 'libraryItem' => ['tmdb_id' => 43865, 'media_type' => 'tv', 'title' => 'Psycho-Pass', 'poster_path' => '/uWnP6qTcc4imPJ9ZHaXlPQlcYnB.jpg', 'genre_names' => json_encode([16, 80, 10765, 10759])]],
            ['tmdb_id' => 1429, 'media_type' => 'tv', 'status' => 'watch_later', 'libraryItem' => ['tmdb_id' => 1429, 'media_type' => 'tv', 'title' => 'Attack on Titan', 'poster_path' => '/hTP1DtLGFamjfu8WqjnuQdP1n4i.jpg', 'genre_names' => json_encode([16, 10765, 10759])]],
            ['tmdb_id' => 42509, 'media_type' => 'tv', 'status' => 'watch_later', 'libraryItem' => ['tmdb_id' => 42509, 'media_type' => 'tv', 'title' => 'Steins;Gate', 'poster_path' => '/bj9lZLRey7ZTWNbA9o3L0tW0HfW.jpg', 'genre_names' => json_encode([16, 10765, 9648, 35])]],
            ['tmdb_id' => 45782, 'media_type' => 'tv', 'status' => 'watch_later', 'libraryItem' => ['tmdb_id' => 45782, 'media_type' => 'tv', 'title' => 'Sword Art Online', 'poster_path' => '/9m8bFIXPg26taNrFSXGwEORVACD.jpg', 'genre_names' => json_encode([16, 10765, 10759])]],
            ['tmdb_id' => 83095, 'media_type' => 'tv', 'status' => 'watch_later', 'libraryItem' => ['tmdb_id' => 83095, 'media_type' => 'tv', 'title' => 'The Rising of the Shield Hero', 'poster_path' => '/yjq2n0agGJfmZQ9NpbYIhuBofcq.jpg', 'genre_names' => json_encode([16, 10759, 10765, 18])]],
        ];
    }
}
