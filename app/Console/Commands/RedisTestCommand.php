<?php

    namespace App\Console\Commands;

    use App\Models\Post;
    use Illuminate\Console\Command;
    use Illuminate\Support\Facades\Cache;

    class RedisTestCommand extends Command
    {
        /**
         * The name and signature of the console command.
         *
         * @var string
         */
        protected $signature = 'redis:go';

        /**
         * The console command description.
         *
         * @var string
         */
        protected $description = 'Command description';

        /**
         * Execute the console command.
         */
        public function handle()
        {
            $before = microtime(true);
//            $posts = Post::factory()->count(10000)->make();
//            Cache::put('posts', $posts, 60);

//            Post::factory()->count(10000)->create();

            $after = microtime(true);

            dd($after - $before);
        }
    }
