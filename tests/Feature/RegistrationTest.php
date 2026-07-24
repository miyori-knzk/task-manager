<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function 登録画面を表示できる(): void
    {
        $responce = $this->get(route('register'));

        $responce->assertStatus(200);
    }

    /** @test */
    public function 新規ユーザーを登録できる(): void
    {
        $responce = $this->post(route('register'),[
            'name' => 'テストユーザー',
            'email' => 'test@exsample.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $responce->assertRedirect(route('tasks.index'));
        $this->assertDatabaseHas('users', [
            'name' => 'テストユーザー',
            'email' => 'test@exsample.com',
        ]);

        $this->assertAuthenticated();

    }

    /** @test */
    public function 名前が空だとバリデーションエラーになる(): void
    {
        $responce = $this->post(route('register'),[
            'name' => '',
            'email' => 'test@exsample.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $responce->assertSessionHasErrors('name');
    }

    /** @test */
    public function メールアドレスが空だとバリデーションエラーになる(): void
    {
        $responce = $this->post(route('register'),[
            'name' => 'テストユーザー',
            'email' => '',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $responce->assertSessionHasErrors('email');
    }

    /** @test */
    public function 無効なメールアドレス形式だとバリデーションエラーになる(): void
    {
        User::factory()->create(['email' => 'existing@exsample.com']);

        $responce = $this->post(route('register'),[
            'name' => 'テストユーザー',
            'email' => 'invailed-email',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $responce->assertSessionHasErrors('email');
    }

    /** @test */
    public function 既に登録済みのメールアドレスだとバリデーションエラーになる(): void
    {
        User::factory()->create(['email' => 'existing@example.com']);

        $responce = $this->post(route('register'), [
            'name' => 'テストユーザー',
            'email' => 'existing@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $responce->assertSessionHasErrors('email');
    }



    /** @test */
    public function パスワードが8文字未満だとバリデーションエラーになる(): void
    {

        $responce = $this->post(route('register'),[
            'name' => 'テストユーザー',
            'email' => 'testg@exsample.com',
            'password' => 'short',
            'password_confirmation' => 'short',
        ]);

        $responce->assertSessionHasErrors('password');
    }

    /** @test */
    public function パスワードが一致しないとバリデーションエラーになる(): void
    {

        $responce = $this->post(route('register'),[
            'name' => 'テストユーザー',
            'email' => 'test@exsample.com',
            'password' => 'password123',
            'password_confirmation' => 'different-password',
        ]);

        $responce->assertSessionHasErrors('password');
    }

}
