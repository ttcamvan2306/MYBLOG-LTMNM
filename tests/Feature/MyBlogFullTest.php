<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use App\Support\HtmlSanitizer;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MyBlogFullTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_public_pages_render_with_database_data(): void
    {
        $post = Post::published()->latest('published_at')->firstOrFail();
        $author = $post->author;
        $cat = $post->category;

        $this->get('/')->assertOk()->assertSee($post->title);
        $this->get('/?category='.$cat->slug.'&sort=popular')->assertOk();
        $this->get('/tim-kiem')->assertOk()->assertSee($post->title);
        $this->get('/tim-kiem?q=laravel&category='.$cat->slug)->assertOk();
        $this->get('/tim-kiem?q=khong-ton-tai-xyz-999')->assertOk()->assertSee('Không tìm thấy bài viết nào phù hợp');

        $initialViews = $post->views;
        $this->get(route('posts.show', $post))->assertOk()->assertSee($post->title);
        $this->assertEquals($initialViews + 1, $post->fresh()->views);
        // Same session does not double-count
        $this->get(route('posts.show', $post))->assertOk();
        $this->assertEquals($initialViews + 1, $post->fresh()->views);

        $this->get(route('authors.show', $author))->assertOk()->assertSee($author->name);

        // Locked user author profile returns 404
        $locked = User::where('status', User::STATUS_LOCKED)->firstOrFail();
        $this->get(route('authors.show', $locked))->assertNotFound();

        // Draft post hidden from guests
        $draft = Post::where('status', Post::DRAFT)->firstOrFail();
        $this->get(route('posts.show', $draft))->assertNotFound();
    }

    public function test_authentication_register_login_locked_and_logout(): void
    {
        $this->get(route('login'))->assertOk();
        $this->get(route('register'))->assertOk();

        // Register
        $this->post(route('register'), [
            'name' => 'Người Dùng Mới',
            'email' => 'newuser@myblog.test',
            'password' => 'Secret1234',
            'password_confirmation' => 'Secret1234',
            'terms' => '1',
        ])->assertRedirect(route('home'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'newuser@myblog.test', 'role' => 'user']);

        // Logout
        $this->post(route('logout'))->assertRedirect(route('home'));
        $this->assertGuest();

        // Locked user cannot login
        $this->post(route('login'), [
            'email' => 'spam@myblog.test',
            'password' => 'password',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();

        // Admin login redirects to admin dashboard
        $this->post(route('login'), [
            'email' => 'admin@gmail.com',
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();
    }

    public function test_member_post_lifecycle_interactions_and_profile(): void
    {
        $binh = User::where('email', 'binhtran@gmail.com')->firstOrFail();
        $admin = User::where('email', 'admin@gmail.com')->firstOrFail();
        $cat = Category::firstOrFail();

        $this->actingAs($binh);

        // Create page + store draft with XSS attempt
        $this->get(route('posts.create'))->assertOk();
        $this->post(route('posts.store'), [
            'title' => 'Bài viết kiểm thử tự động Laravel 12',
            'category_id' => $cat->id,
            'excerpt' => 'Tóm tắt ngắn cho bài kiểm thử',
            'tags' => 'Laravel, Testing, PHP',
            'content' => '<h2>Mục 1</h2><p>Nội dung an toàn cho bài viết kiểm thử.</p><script>alert(1)</script>',
            'action' => 'draft',
        ])->assertRedirect(route('my.posts'));

        $created = Post::where('title', 'Bài viết kiểm thử tự động Laravel 12')->firstOrFail();
        $this->assertEquals(Post::DRAFT, $created->status);
        $this->assertStringNotContainsString('<script>', $created->content);

        // Author can preview own draft
        $this->get(route('posts.show', $created))->assertOk()->assertSee('Chế độ xem trước');

        // Edit & submit for review
        $this->get(route('posts.edit', $created))->assertOk();
        $this->put(route('posts.update', $created), [
            'title' => 'Bài viết kiểm thử đã cập nhật',
            'category_id' => $cat->id,
            'content' => '<p>Nội dung sau khi đã chỉnh sửa chi tiết hơn nhiều.</p>',
            'action' => 'submit',
        ])->assertRedirect(route('my.posts'));
        $this->assertEquals(Post::PENDING, $created->fresh()->status);

        // My posts page
        $this->get(route('my.posts'))->assertOk()->assertSee('Bài viết kiểm thử đã cập nhật');

        // Cannot edit another user's post
        $adminPost = Post::where('user_id', $admin->id)->firstOrFail();
        $this->get(route('posts.edit', $adminPost))->assertForbidden();

        // Like, bookmark, comment, edit comment, delete comment on published post
        $pub = Post::published()->firstOrFail();
        $this->postJson(route('posts.like', $pub))->assertOk()->assertJsonStructure(['liked', 'count']);
        $this->postJson(route('posts.bookmark', $pub))->assertOk()->assertJsonStructure(['bookmarked']);

        $this->post(route('comments.store', $pub), ['content' => 'Bình luận kiểm thử rất chi tiết'])->assertRedirect();
        $comment = Comment::where('content', 'Bình luận kiểm thử rất chi tiết')->firstOrFail();
        $this->put(route('comments.update', $comment), ['content' => 'Bình luận đã được sửa'])->assertRedirect();
        $this->assertEquals('Bình luận đã được sửa', $comment->fresh()->content);
        $this->delete(route('comments.destroy', $comment))->assertRedirect();
        $this->assertDatabaseMissing('comments', ['id' => $comment->id]);

        // Follow author
        $this->postJson(route('authors.follow', $admin))->assertOk()->assertJsonStructure(['following', 'followers_count']);

        // Profile edit & update
        $this->get(route('profile.edit'))->assertOk();
        $this->put(route('profile.update'), [
            'name' => 'Trần Bình Updated',
            'email' => $binh->email,
            'bio' => 'Bio mới cập nhật',
        ])->assertRedirect();
        $this->assertEquals('Trần Bình Updated', $binh->fresh()->name);

        // Delete own post
        $this->delete(route('posts.destroy', $created))->assertRedirect(route('my.posts'));
        $this->assertDatabaseMissing('posts', ['id' => $created->id]);

        // Normal user blocked from admin
        $this->get(route('admin.dashboard'))->assertForbidden();
    }

    public function test_admin_pages_and_moderation_actions(): void
    {
        $admin = User::where('email', 'admin@gmail.com')->firstOrFail();
        $binh = User::where('email', 'binhtran@gmail.com')->firstOrFail();
        $cat = Category::firstOrFail();

        $this->actingAs($admin);

        // All admin GET screens return 200
        $this->get(route('admin.dashboard'))->assertOk();
        $this->get(route('admin.review'))->assertOk();
        $this->get(route('admin.posts.index'))->assertOk();
        $this->get(route('admin.posts.create'))->assertOk();
        $this->get(route('admin.users.index'))->assertOk();
        $this->get(route('admin.categories.index'))->assertOk();
        $this->get(route('admin.comments.index'))->assertOk();

        // Approve and reject pending posts
        $pending = Post::where('status', Post::PENDING)->take(2)->get();
        $this->post(route('admin.review.approve', $pending[0]))->assertRedirect();
        $this->assertEquals(Post::PUBLISHED, $pending[0]->fresh()->status);

        $this->post(route('admin.review.reject', $pending[1]), [
            'reject_reason' => 'Thiếu ví dụ minh họa cụ thể trong bài viết.',
        ])->assertRedirect();
        $this->assertEquals(Post::REJECTED, $pending[1]->fresh()->status);
        $this->assertNotNull($pending[1]->fresh()->reject_reason);

        // Admin create & edit & delete post
        $this->post(route('admin.posts.store'), [
            'title' => 'Bài viết tạo từ Admin Panel',
            'category_id' => $cat->id,
            'user_id' => $admin->id,
            'content' => '<p>Nội dung bài viết tạo trực tiếp bởi quản trị viên.</p>',
            'status' => 'published',
        ])->assertRedirect(route('admin.posts.index'));
        $adminCreated = Post::where('title', 'Bài viết tạo từ Admin Panel')->firstOrFail();
        $this->get(route('admin.posts.edit', $adminCreated))->assertOk();
        $this->post(route('admin.posts.bulk'), [
            'ids' => [$adminCreated->id],
            'bulk_action' => 'draft',
        ])->assertRedirect();
        $this->assertEquals(Post::DRAFT, $adminCreated->fresh()->status);

        // Category CRUD
        $this->post(route('admin.categories.store'), [
            'name' => 'DevOps & Cloud',
            'description' => 'Hạ tầng và triển khai',
        ])->assertRedirect();
        $newCat = Category::where('slug', 'devops-cloud')->firstOrFail();
        $this->put(route('admin.categories.update', $newCat), ['name' => 'DevOps Pro'])->assertRedirect();
        $this->delete(route('admin.categories.destroy', $newCat->fresh()))->assertRedirect();

        // Comment toggle & delete
        $comment = Comment::firstOrFail();
        $origStatus = $comment->status;
        $this->post(route('admin.comments.toggle', $comment))->assertRedirect();
        $this->assertNotEquals($origStatus, $comment->fresh()->status);

        // User management + self-protection
        $this->post(route('admin.users.toggle', $admin))->assertSessionHas('error');
        $this->post(route('admin.users.toggle', $binh))->assertRedirect();
        $this->assertEquals(User::STATUS_LOCKED, $binh->fresh()->status);
        $this->post(route('admin.users.toggle', $binh))->assertRedirect();
        $this->assertEquals(User::STATUS_ACTIVE, $binh->fresh()->status);

        // Sanitizer unit check
        $clean = HtmlSanitizer::clean('<p>Hello</p><script>bad()</script><a href="javascript:alert(1)">x</a><a href="https://example.com">ok</a>');
        $this->assertStringNotContainsString('script', $clean);
        $this->assertStringNotContainsString('javascript:', $clean);
        $this->assertStringContainsString('https://example.com', $clean);
    }

    public function test_author_can_report_comment_and_admin_can_accept_hide_delete_or_dismiss(): void
    {
        $binh = User::where('email', 'binhtran@gmail.com')->firstOrFail();
        $admin = User::where('email', 'admin@gmail.com')->firstOrFail();
        $other = User::where('email', 'chaule0110@gmail.com')->firstOrFail();

        $binhPost = Post::published()->where('user_id', $binh->id)->firstOrFail();

        // Người khác bình luận vào bài của Bình
        $c1 = Comment::create(['post_id' => $binhPost->id, 'user_id' => $other->id, 'content' => 'Bình luận spam cần ẩn']);
        $c2 = Comment::create(['post_id' => $binhPost->id, 'user_id' => $other->id, 'content' => 'Bình luận spam cần xóa']);
        $c3 = Comment::create(['post_id' => $binhPost->id, 'user_id' => $other->id, 'content' => 'Bình luận góp ý bình thường']);

        // Người không phải tác giả bài viết không được báo cáo -> 403
        $this->actingAs($other)
            ->post(route('comments.report', $c1), ['report_reason' => 'Thử báo cáo trái phép'])
            ->assertForbidden();

        // Tác giả (Bình) thấy nút Báo cáo và gửi báo cáo 3 bình luận
        $this->actingAs($binh)->get(route('posts.show', $binhPost))->assertOk()->assertSee('Báo cáo');
        foreach ([$c1, $c2, $c3] as $c) {
            $this->actingAs($binh)
                ->post(route('comments.report', $c), ['report_reason' => 'Bình luận vi phạm quy chuẩn cộng đồng'])
                ->assertRedirect();
            $this->assertTrue($c->fresh()->isPendingReport());
        }

        // Admin xem tab quản lý bình luận (mặc định tab reported)
        $this->actingAs($admin)
            ->get(route('admin.comments.index'))
            ->assertOk()
            ->assertSee('Bình luận spam cần ẩn');

        // 1) Admin chấp nhận báo cáo -> ẩn bình luận
        $this->actingAs($admin)->post(route('admin.comments.acceptHide', $c1))->assertRedirect();
        $this->assertEquals(Comment::HIDDEN, $c1->fresh()->status);
        $this->assertEquals(Comment::REPORT_RESOLVED, $c1->fresh()->report_status);
        // Bình luận bị ẩn không còn hiển thị trên trang chi tiết bài viết
        $this->get(route('posts.show', $binhPost))->assertDontSee('Bình luận spam cần ẩn');

        // 2) Admin chấp nhận báo cáo -> xóa vĩnh viễn bình luận
        $this->actingAs($admin)->delete(route('admin.comments.destroy', $c2))->assertRedirect();
        $this->assertDatabaseMissing('comments', ['id' => $c2->id]);

        // 3) Admin từ chối báo cáo -> giữ bình luận hiển thị
        $this->actingAs($admin)->post(route('admin.comments.dismiss', $c3))->assertRedirect();
        $this->assertEquals(Comment::VISIBLE, $c3->fresh()->status);
        $this->assertEquals(Comment::REPORT_DISMISSED, $c3->fresh()->report_status);
    }
}
