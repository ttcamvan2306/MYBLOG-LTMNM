<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ---- Người dùng ----
        $admin = User::create([
            'name' => 'Nguyễn Tuấn Anh', 'email' => 'admin@gmail.com', 'password' => 'password',
            'role' => User::ROLE_ADMIN, 'bio' => 'Quản trị viên & kỹ sư phần mềm. Yêu thích kiến trúc hệ thống, Laravel và chia sẻ kiến thức.',
        ]);
        $binh = User::create([
            'name' => 'Trần Bình', 'email' => 'binhtran@gmail.com', 'password' => 'password',
            'bio' => 'Backend developer, thích viết về Laravel, cơ sở dữ liệu và hiệu năng.',
        ]);
        $others = collect([
            ['Lê Minh Châu', 'chaule0110@gmail.com', 'Frontend engineer, đam mê UI/UX và hiệu năng web.'],
            ['Phạm Quốc Huy', 'huypham1001@gmail.com', 'DevOps, container và tự động hoá hạ tầng.'],
            ['Võ Thu Hà', 'ha@myblog.test', 'Sinh viên CNTT, ghi chép hành trình học lập trình.'],
            ['Đặng Gia Bảo', 'bao@myblog.test', 'Viết về đời sống, sách và thói quen làm việc hiệu quả.'],
        ])->map(fn ($u) => User::create(['name' => $u[0], 'email' => $u[1], 'password' => 'password', 'bio' => $u[2]]));
        $locked = User::create(['name' => 'Hoàng Văn Spam', 'email' => 'spam@myblog.test', 'password' => 'password', 'status' => User::STATUS_LOCKED]);

        $users = collect([$admin, $binh])->merge($others);

        // 10 tài khoản độc giả (chỉ đọc bài, bình luận, thích/lưu bài và theo dõi tác giả - không đăng bài)
        $readers = collect([
            ['Nguyễn Hoàng Nam', 'namnguyen@gmail.com', 'Độc giả yêu thích các bài viết về Backend và kiến trúc phần mềm.'],
            ['Trần Thị Mai Hương', 'huongtran1211@gmail.com', 'Sinh viên CNTT năm 3, thường đọc blog để học hỏi kinh nghiệm thực tế.'],
            ['Lê Quang Vinh', 'vinhle123.vn@gmail.com', 'Quan tâm đến DevOps, Docker và quy trình triển khai hệ thống.'],
            ['Phạm Ngọc Ánh', 'anhananh@gmail.com', 'Yêu thích chủ đề phát triển bản thân, sách kỹ thuật và kỹ năng học tập.'],
            ['Đỗ Minh Tuấn', 'tuanminhdo2005@gmail.com', 'Kỹ sư QA/Tester, hay theo dõi các bài viết về kiểm thử tự động.'],
            ['Bùi Thanh Thảo', 'thahthao11@gmail.com', 'UI/UX Designer thích đọc về Frontend và thiết kế giao diện web.'],
            ['Hoàng Đức Trọng', 'ductrong1708@gmail.com', 'Thực tập sinh lập trình web, đang tìm hiểu lộ trình PHP & Laravel.'],
            ['Vũ Khánh Linh', 'khanhlinhxinhgei@gmail.com', 'Thích đọc các bài chia sẻ về thói quen làm việc từ xa và năng suất.'],
            ['Ngô Gia Khiêm', 'giakhiem012@gmail', 'Độc giả thường xuyên theo dõi chuyên mục Công nghệ và Học tập.'],
            ['Đinh Phương Thảo', 'phuongthao@gmail.com', 'Đam mê đọc sách và ghi chép kiến thức theo phương pháp Zettelkasten.'],
        ])->map(fn ($u) => User::create(['name' => $u[0], 'email' => $u[1], 'password' => 'password', 'bio' => $u[2]]));

        $allActiveUsers = $users->merge($readers);

        // Theo dõi (cả tác giả và độc giả đều theo dõi các tác giả)
        foreach ($allActiveUsers as $u) {
            $u->following()->syncWithoutDetaching($users->where('id', '!=', $u->id)->random(min(3, $users->count() - 1))->pluck('id'));
        }

        // ---- Chuyên mục ----
        $cats = collect([
            ['Công nghệ', 'cong-nghe', 'Lập trình, kiến trúc phần mềm, DevOps và xu hướng công nghệ mới.'],
            ['Đời sống', 'doi-song', 'Thói quen, sách, sức khoẻ và cân bằng cuộc sống của người làm công nghệ.'],
            ['Học tập', 'hoc-tap', 'Phương pháp học, lộ trình, tài nguyên và kinh nghiệm cho người mới.'],
        ])->map(fn ($c) => Category::create(['name' => $c[0], 'slug' => $c[1], 'description' => $c[2]]));

        // ---- Ảnh mẫu ----
        $covers = collect(File::files(public_path('images')))
            ->filter(fn ($f) => $f->getSize() > 20000 && $f->getSize() < 400000)
            ->map(fn ($f) => 'images/'.$f->getFilename())->values();
        if ($covers->isEmpty()) {
            $covers = collect([null]);
        }

        // ---- Bài viết ----
        $topics = [
            ['Kiến trúc Microservices với Laravel: khi nào nên tách dịch vụ?', 0, ['laravel', 'microservices', 'kien-truc']],
            ['Clean Architecture trong dự án Laravel 11', 0, ['laravel-11', 'clean-architecture', 'php']],
            ['Tối ưu truy vấn Eloquent: tránh N+1 và dùng index đúng cách', 0, ['eloquent', 'mysql', 'hieu-nang']],
            ['Docker cho lập trình viên PHP: từ zero đến production', 0, ['docker', 'php', 'devops']],
            ['Tailwind CSS v4: những thay đổi đáng chú ý', 0, ['tailwindcss', 'css', 'frontend']],
            ['REST API đúng chuẩn: versioning, phân trang và xử lý lỗi', 0, ['api', 'rest', 'laravel']],
            ['Viết test tự động với Pest cho ứng dụng Laravel', 0, ['pest', 'testing', 'laravel']],
            ['Git workflow cho nhóm nhỏ: đơn giản mà hiệu quả', 0, ['git', 'workflow', 'team']],
            ['Làm việc từ xa hiệu quả: 7 thói quen mình duy trì', 1, ['remote', 'nang-suat']],
            ['Đọc sách kỹ thuật như thế nào để nhớ lâu?', 1, ['sach', 'hoc-tap']],
            ['Burnout ở người làm công nghệ và cách tự phục hồi', 1, ['suc-khoe', 'burnout']],
            ['Một ngày của lập trình viên tự do', 1, ['freelance', 'doi-song']],
            ['Lộ trình tự học lập trình web cho người mới bắt đầu', 2, ['lo-trinh', 'web', 'nguoi-moi']],
            ['Phương pháp Feynman: học nhanh bất kỳ khái niệm kỹ thuật nào', 2, ['feynman', 'phuong-phap-hoc']],
            ['Cách xây dựng portfolio gây ấn tượng với nhà tuyển dụng', 2, ['portfolio', 'su-nghiep']],
            ['Chuẩn bị phỏng vấn backend: các câu hỏi thường gặp', 2, ['phong-van', 'backend']],
            ['Hiểu về Queue và Job trong Laravel', 0, ['queue', 'laravel']],
            ['Bảo mật ứng dụng web: 10 lỗi phổ biến cần tránh', 0, ['bao-mat', 'owasp']],
            ['Pomodoro có thật sự hiệu quả với lập trình viên?', 1, ['pomodoro', 'tap-trung']],
            ['Ghi chú Zettelkasten cho người học lập trình', 2, ['zettelkasten', 'ghi-chu']],
        ];

        $posts = collect();
        $memberAuthors = collect([$binh])->merge($others);
        foreach ($topics as $i => [$title, $ci, $tags]) {
            $status = match (true) {
                $i < 14 => Post::PUBLISHED,
                $i < 17 => Post::PENDING,
                $i === 17 => Post::REJECTED,
                $i === 18 => Post::DRAFT,
                default => Post::PUBLISHED,
            };
            // Bài viết của Admin luôn ở trạng thái Đã đăng (không bao giờ ở Chờ duyệt hoặc Bị từ chối)
            $author = ($status === Post::PUBLISHED && $i % 5 === 0)
                ? $admin
                : ($i % 3 === 0 ? $binh : $memberAuthors->random());
            $published = $status === Post::PUBLISHED ? now()->subDays(rand(1, 60))->subHours(rand(0, 20)) : null;
            $post = Post::create([
                'user_id' => $author->id,
                'category_id' => $cats[$ci]->id,
                'title' => $title,
                'slug' => Post::uniqueSlug($title),
                'excerpt' => 'Phân tích thực tế, ví dụ cụ thể và những bài học rút ra sau nhiều dự án: '.Str::lower(Str::before($title, ':')).'.',
                'content' => $this->content($title, $tags),
                'cover_image' => $covers->random(),
                'tags' => implode(',', $tags),
                'status' => $status,
                'reject_reason' => $status === Post::REJECTED ? 'Nội dung còn sơ sài, thiếu ví dụ minh hoạ và nguồn tham khảo. Vui lòng bổ sung rồi gửi duyệt lại.' : null,
                'views' => $status === Post::PUBLISHED ? rand(40, 4800) : 0,
                'published_at' => $published,
                'created_at' => ($published ?? now()->subDays(rand(1, 10)))->copy()->subDay(),
            ]);
            $posts->push($post);
        }

        // ---- Bình luận, thích, lưu ----
        $samples = [
            'Bài viết rất hữu ích, cảm ơn bạn đã chia sẻ!',
            'Phần ví dụ mã nguồn dễ hiểu, mình đã áp dụng thử và chạy tốt.',
            'Mình có thắc mắc ở phần cuối, bạn có thể giải thích thêm không?',
            'Rất đồng ý với quan điểm trong bài. Mong bạn ra thêm phần tiếp theo.',
            'Cách tiếp cận này giúp team mình giảm đáng kể thời gian review.',
        ];
        foreach ($posts->where('status', Post::PUBLISHED) as $post) {
            $n = rand(1, 4);
            for ($k = 0; $k < $n; $k++) {
                $c = Comment::create([
                    'post_id' => $post->id, 'user_id' => $allActiveUsers->random()->id,
                    'content' => $samples[array_rand($samples)],
                    'created_at' => now()->subDays(rand(0, 20))->subMinutes(rand(0, 900)),
                ]);
                if (rand(0, 2) === 0) {
                    Comment::create([
                        'post_id' => $post->id, 'user_id' => $post->user_id, 'parent_id' => $c->id,
                        'content' => 'Cảm ơn bạn đã đọc và góp ý nhé!', 'created_at' => $c->created_at->copy()->addHours(2),
                    ]);
                }
            }
            $post->likes()->syncWithoutDetaching($allActiveUsers->random(rand(1, min(8, $allActiveUsers->count())))->pluck('id'));
            $post->bookmarks()->syncWithoutDetaching($allActiveUsers->random(rand(0, 4))->pluck('id'));
        }
        Comment::create(['post_id' => $posts[0]->id, 'user_id' => $locked->id, 'content' => 'Mua follow giá rẻ tại spam.example', 'status' => Comment::HIDDEN]);

        // 2 bình luận đang bị tác giả bài viết báo cáo chờ Admin kiểm tra
        $postOfBinh = $posts->first(fn ($p) => $p->user_id === $binh->id && $p->status === Post::PUBLISHED) ?? $posts[0];
        Comment::create([
            'post_id' => $postOfBinh->id,
            'user_id' => $others[0]->id,
            'content' => 'Nhấn vào link abc.xyz để nhận khóa học miễn phí ngay hôm nay!!!',
            'status' => Comment::VISIBLE,
            'is_reported' => true,
            'report_status' => Comment::REPORT_PENDING,
            'report_reason' => 'Bình luận chứa nội dung spam, quảng cáo liên kết không liên quan bài viết.',
            'reported_by' => $postOfBinh->user_id,
            'reported_at' => now()->subHours(2),
        ]);
        Comment::create([
            'post_id' => $posts[0]->id,
            'user_id' => $others[1]->id,
            'content' => 'Viết quá tệ, chả hiểu gì cả, xóa bài đi!',
            'status' => Comment::VISIBLE,
            'is_reported' => true,
            'report_status' => Comment::REPORT_PENDING,
            'report_reason' => 'Ngôn từ thiếu văn minh, công kích cá nhân tác giả.',
            'reported_by' => $posts[0]->user_id,
            'reported_at' => now()->subMinutes(45),
        ]);
    }

    private function content(string $title, array $tags): string
    {
        $t = e($title);
        $tag = $tags[0];

        return <<<HTML
<p>Trong bài viết này, chúng ta sẽ cùng tìm hiểu chủ đề <strong>{$t}</strong>. Đây là câu hỏi mình nhận được khá nhiều từ các bạn đồng nghiệp và người mới, nên mình quyết định tổng hợp lại thành một bài chia sẻ đầy đủ, có ví dụ thực tế.</p>
<h2>1. Bối cảnh và vấn đề</h2>
<p>Khi dự án còn nhỏ, mọi thứ thường rất đơn giản. Tuy nhiên khi số lượng tính năng và thành viên tăng lên, những quyết định ban đầu bắt đầu bộc lộ giới hạn: thời gian phát triển chậm lại, lỗi khó tái hiện và việc bảo trì trở nên tốn kém. Hiểu rõ nguyên nhân gốc rễ là bước đầu tiên để cải thiện.</p>
<blockquote>Giải pháp tốt nhất không phải là giải pháp phức tạp nhất, mà là giải pháp phù hợp với bài toán và đội ngũ của bạn.</blockquote>
<h2>2. Cách tiếp cận đề xuất</h2>
<p>Mình thường chia vấn đề thành các bước nhỏ, đo lường trước khi tối ưu và luôn ghi lại lý do của mỗi quyết định. Dưới đây là một ví dụ minh hoạ nhanh:</p>
<pre><code>// Ví dụ minh hoạ ({$tag})
\$items = Post::query()
    ->with('author')
    ->published()
    ->latest('published_at')
    ->paginate(10);

foreach (\$items as \$item) {
    echo \$item->title;
}</code></pre>
<p>Đoạn mã trên tuy ngắn nhưng thể hiện đúng nguyên tắc: nạp trước quan hệ cần dùng, tách điều kiện truy vấn thành scope và để framework lo phần phân trang.</p>
<h2>3. Những lưu ý khi triển khai</h2>
<ul>
<li>Bắt đầu từ phần nhỏ nhất có thể kiểm chứng được.</li>
<li>Viết kiểm thử trước khi thay đổi những phần quan trọng.</li>
<li>Ghi lại tài liệu ngắn gọn cho đồng đội và cho chính bạn trong tương lai.</li>
<li>Theo dõi số liệu thực tế thay vì cảm tính.</li>
</ul>
<h2>4. Kết luận</h2>
<p>Hy vọng bài viết giúp bạn có thêm góc nhìn thực tế về chủ đề này. Nếu bạn có kinh nghiệm khác, hãy chia sẻ ở phần bình luận bên dưới để cùng thảo luận nhé!</p>
HTML;
    }
}
